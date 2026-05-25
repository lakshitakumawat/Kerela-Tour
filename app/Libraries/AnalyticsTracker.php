<?php

namespace App\Libraries;

use App\Models\VisitorModel;
use App\Models\AnalyticsSessionModel;
use App\Models\PageViewModel;
use CodeIgniter\HTTP\IncomingRequest;

class AnalyticsTracker
{
    protected VisitorModel         $visitorModel;
    protected AnalyticsSessionModel $sessionModel;
    protected PageViewModel        $pageViewModel;

    protected array $botSignatures = [
        'bot', 'crawl', 'slurp', 'spider', 'mediapartners', 'googlebot',
        'bingbot', 'yandexbot', 'ahrefsbot', 'semrushbot', 'mj12bot',
        'dotbot', 'rogerbot', 'facebookexternalhit', 'twitterbot',
        'linkedinbot', 'telegrambot', 'curl/', 'wget/', 'python-requests',
        'go-http-client', 'apache-httpclient', 'scrapy', 'postmanruntime',
        'headlesschrome', 'phantomjs', 'lighthouse', 'pingdom',
    ];

    protected array $socialDomains = [
        'facebook.com', 'fb.com', 'instagram.com', 'twitter.com', 'x.com',
        'linkedin.com', 'youtube.com', 'tiktok.com', 'pinterest.com',
        'reddit.com', 'snapchat.com', 't.me', 'telegram.org', 'whatsapp.com',
    ];

    protected array $searchDomains = [
        'google.', 'bing.com', 'yahoo.com', 'duckduckgo.com', 'baidu.com',
        'yandex.', 'ask.com', 'ecosia.org', 'qwant.com', 'search.brave.com',
    ];

    public function __construct()
    {
        $this->visitorModel  = new VisitorModel();
        $this->sessionModel  = new AnalyticsSessionModel();
        $this->pageViewModel = new PageViewModel();
    }

    public function track(IncomingRequest $request): void
    {
        try {
            $ua = (string)$request->getUserAgent();
            if ($this->isBot($ua)) {
                return;
            }

            $ip       = $this->getClientIp($request);
            $now      = date('Y-m-d H:i:s');
            $pageUrl  = '/' . ltrim($request->getUri()->getPath(), '/');
            $referrer = (string)($request->getServer('HTTP_REFERER') ?? '');
            $utm      = $this->extractUtm($request);
            $uaParsed = $this->parseUserAgent($ua);
            $lang     = substr((string)($request->getServer('HTTP_ACCEPT_LANGUAGE') ?? 'en'), 0, 5);

            // Visitor identification via cookie
            $visitorId = $this->getVisitorId();
            $this->upsertVisitor($visitorId, $ip, $ua, $uaParsed, $lang, $now);

            // Session management
            $ciSession         = \Config\Services::session();
            $analyticsSessionId = $ciSession->get('_atk_sid');
            $isNewSession       = false;

            if (empty($analyticsSessionId)) {
                $analyticsSessionId = md5($visitorId . $ip . microtime(true));
                $ciSession->set('_atk_sid',   $analyticsSessionId);
                $ciSession->set('_atk_start', $now);
                $ciSession->set('_atk_pages', 0);
                $isNewSession = true;
            }

            $pageCount = (int)($ciSession->get('_atk_pages') ?? 0) + 1;
            $ciSession->set('_atk_pages', $pageCount);

            $source = $this->determineSource($referrer, $utm);
            $userId = $ciSession->get('user_id');

            // Update time_on_page for previous page view in this session
            if (!$isNewSession) {
                $prevView = $this->pageViewModel
                    ->where('session_id', $analyticsSessionId)
                    ->orderBy('created_at', 'DESC')
                    ->first();
                if ($prevView && empty($prevView['time_on_page'])) {
                    $elapsed = strtotime($now) - strtotime($prevView['created_at']);
                    $this->pageViewModel->update($prevView['id'], ['time_on_page' => max(1, $elapsed)]);
                }
            }

            if ($isNewSession) {
                $this->sessionModel->insert([
                    'session_id'     => $analyticsSessionId,
                    'visitor_id'     => $visitorId,
                    'user_id'        => $userId ?: null,
                    'start_time'     => $now,
                    'entry_page'     => $pageUrl,
                    'exit_page'      => $pageUrl,
                    'page_count'     => 1,
                    'is_bounce'      => 1,
                    'traffic_source' => $source,
                    'referrer_url'   => $referrer ?: null,
                    'utm_source'     => $utm['source']   ?? null,
                    'utm_medium'     => $utm['medium']   ?? null,
                    'utm_campaign'   => $utm['campaign'] ?? null,
                    'utm_term'       => $utm['term']     ?? null,
                    'utm_content'    => $utm['content']  ?? null,
                    'created_at'     => $now,
                ]);
            } else {
                $sessionStart = $ciSession->get('_atk_start');
                $duration     = $sessionStart ? max(1, strtotime($now) - strtotime($sessionStart)) : null;

                \Config\Services::db()
                    ->table('analytics_sessions')
                    ->where('session_id', $analyticsSessionId)
                    ->update([
                        'end_time'   => $now,
                        'exit_page'  => $pageUrl,
                        'page_count' => $pageCount,
                        'is_bounce'  => ($pageCount > 1) ? 0 : 1,
                        'duration'   => $duration,
                        'user_id'    => $userId ?: null,
                    ]);
            }

            // Record page view
            $this->pageViewModel->insert([
                'session_id' => $analyticsSessionId,
                'visitor_id' => $visitorId,
                'user_id'    => $userId ?: null,
                'page_url'   => $pageUrl,
                'is_entry'   => $isNewSession ? 1 : 0,
                'created_at' => $now,
            ]);

            // Async geo-location (cached 24h per IP)
            $this->resolveGeo($visitorId, $ip);

        } catch (\Throwable $e) {
            log_message('error', '[AnalyticsTracker] ' . $e->getMessage());
        }
    }

    public function isBot(string $ua): bool
    {
        if (empty($ua)) {
            return true;
        }
        $lower = strtolower($ua);
        foreach ($this->botSignatures as $sig) {
            if (strpos($lower, $sig) !== false) {
                return true;
            }
        }
        return false;
    }

    protected function getVisitorId(): string
    {
        $cookie = $_COOKIE['_atv'] ?? null;
        if ($cookie && strlen($cookie) === 32 && ctype_xdigit($cookie)) {
            return $cookie;
        }
        $newId = md5(uniqid('', true) . mt_rand());
        setcookie('_atv', $newId, time() + (86400 * 365), '/', '', false, true);
        $_COOKIE['_atv'] = $newId;
        return $newId;
    }

    protected function getClientIp(IncomingRequest $request): string
    {
        $headers = [
            'HTTP_CLIENT_IP', 'HTTP_X_FORWARDED_FOR', 'HTTP_X_FORWARDED',
            'HTTP_FORWARDED_FOR', 'HTTP_FORWARDED', 'REMOTE_ADDR',
        ];
        foreach ($headers as $h) {
            $ip = $request->getServer($h);
            if ($ip) {
                $ip = trim(explode(',', $ip)[0]);
                if (filter_var($ip, FILTER_VALIDATE_IP)) {
                    return $ip;
                }
            }
        }
        return '127.0.0.1';
    }

    protected function upsertVisitor(
        string $visitorId,
        string $ip,
        string $ua,
        array  $parsed,
        string $lang,
        string $now
    ): void {
        $existing = $this->visitorModel->where('visitor_id', $visitorId)->first();
        if ($existing) {
            $this->visitorModel
                ->where('visitor_id', $visitorId)
                ->set(['last_visit' => $now, 'total_visits' => $existing['total_visits'] + 1])
                ->update();
        } else {
            $this->visitorModel->insert([
                'visitor_id'   => $visitorId,
                'ip_address'   => $ip,
                'device_type'  => $parsed['device'],
                'browser'      => $parsed['browser'],
                'os'           => $parsed['os'],
                'user_agent'   => substr($ua, 0, 500),
                'language'     => $lang,
                'first_visit'  => $now,
                'last_visit'   => $now,
                'total_visits' => 1,
            ]);
        }
    }

    protected function resolveGeo(string $visitorId, string $ip): void
    {
        // Skip localhost
        if (in_array($ip, ['127.0.0.1', '::1', '0.0.0.0'], true)) {
            \Config\Services::db()
                ->table('analytics_visitors')
                ->where('visitor_id', $visitorId)
                ->where('country IS NULL', null, false)
                ->update(['country' => 'Local', 'city' => 'Localhost']);
            return;
        }

        $cache    = \Config\Services::cache();
        $cacheKey = 'geo_' . md5($ip);
        $geo      = $cache->get($cacheKey);

        if ($geo === null) {
            $geo = $this->fetchGeo($ip);
            $cache->save($cacheKey, $geo, 86400);
        }

        if (!empty($geo['country'])) {
            $visitor = $this->visitorModel->where('visitor_id', $visitorId)->first();
            if ($visitor && empty($visitor['country'])) {
                \Config\Services::db()
                    ->table('analytics_visitors')
                    ->where('visitor_id', $visitorId)
                    ->update([
                        'country' => $geo['country'] ?? null,
                        'region'  => $geo['region']  ?? null,
                        'city'    => $geo['city']     ?? null,
                    ]);
            }
        }
    }

    protected function fetchGeo(string $ip): array
    {
        try {
            $ctx      = stream_context_create(['http' => ['timeout' => 2, 'ignore_errors' => true]]);
            $response = @file_get_contents("http://ip-api.com/json/{$ip}?fields=status,country,regionName,city", false, $ctx);
            if ($response) {
                $data = json_decode($response, true);
                if (is_array($data) && ($data['status'] ?? '') === 'success') {
                    return [
                        'country' => $data['country']    ?? null,
                        'region'  => $data['regionName'] ?? null,
                        'city'    => $data['city']       ?? null,
                    ];
                }
            }
        } catch (\Throwable $e) {
            // silently fail — geo is non-critical
        }
        return [];
    }

    public function parseUserAgent(string $ua): array
    {
        // Device
        $device = 'desktop';
        if (preg_match('/(tablet|ipad|playbook|silk)|(android(?!.*mobile))/i', $ua)) {
            $device = 'tablet';
        } elseif (preg_match('/(Mobile|iPhone|iPod|BlackBerry|IEMobile|Opera Mini|Android.*Mobile|Windows Phone)/i', $ua)) {
            $device = 'mobile';
        }

        // Browser (order matters — Edge/OPR before Chrome)
        $browser = 'Other';
        if (preg_match('/Edg[e\/]/i', $ua))                               $browser = 'Edge';
        elseif (preg_match('/OPR\/|Opera\//i', $ua))                      $browser = 'Opera';
        elseif (preg_match('/SamsungBrowser/i', $ua))                     $browser = 'Samsung';
        elseif (preg_match('/Chrome\/\d/i', $ua))                         $browser = 'Chrome';
        elseif (preg_match('/Firefox\/\d/i', $ua))                        $browser = 'Firefox';
        elseif (preg_match('/Safari\/\d/i', $ua) && !str_contains(strtolower($ua), 'chrome')) $browser = 'Safari';
        elseif (preg_match('/MSIE|Trident/i', $ua))                       $browser = 'IE';

        // OS
        $os = 'Other';
        if (preg_match('/Windows NT 1[01]/i', $ua))       $os = 'Windows 10/11';
        elseif (preg_match('/Windows NT/i', $ua))         $os = 'Windows';
        elseif (preg_match('/iPhone|iPad|iPod/i', $ua))   $os = 'iOS';
        elseif (preg_match('/Macintosh|Mac OS X/i', $ua)) $os = 'macOS';
        elseif (preg_match('/Android/i', $ua))            $os = 'Android';
        elseif (preg_match('/Linux/i', $ua))              $os = 'Linux';

        return ['device' => $device, 'browser' => $browser, 'os' => $os];
    }

    protected function extractUtm(IncomingRequest $request): array
    {
        return [
            'source'   => $request->getGet('utm_source'),
            'medium'   => $request->getGet('utm_medium'),
            'campaign' => $request->getGet('utm_campaign'),
            'term'     => $request->getGet('utm_term'),
            'content'  => $request->getGet('utm_content'),
        ];
    }

    protected function determineSource(string $referrer, array $utm): string
    {
        if (!empty($utm['source'])) {
            $medium = strtolower($utm['medium'] ?? '');
            if (in_array($medium, ['cpc', 'ppc', 'paid', 'paidsearch'], true)) return 'paid';
            if ($medium === 'email') return 'email';
            return 'referral';
        }

        if (empty($referrer)) {
            return 'direct';
        }

        foreach ($this->searchDomains as $domain) {
            if (stripos($referrer, $domain) !== false) return 'organic';
        }
        foreach ($this->socialDomains as $domain) {
            if (stripos($referrer, $domain) !== false) return 'social';
        }
        return 'referral';
    }
}
