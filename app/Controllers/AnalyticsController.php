<?php

namespace App\Controllers;

use App\Models\ClickModel;

class AnalyticsController extends BaseController
{
    private function adminGuard(): bool
    {
        return session()->get('user_role') === 'admin';
    }

    private function db()
    {
        return db_connect();
    }

    // ──────────────────────────────────────────────────────────────────────────
    // Dashboard page
    // ──────────────────────────────────────────────────────────────────────────

    public function dashboard()
    {
        if (!$this->adminGuard()) {
            return redirect()->to('/admin/login');
        }
        $pageTitle    = 'Analytics';
        $pageSubtitle = 'Website Traffic & Visitor Insights';
        ob_start();
        echo view('admin/analytics');
        $content = ob_get_clean();
        return view('layouts/admin_layout', compact('content', 'pageTitle', 'pageSubtitle'));
    }

    // ──────────────────────────────────────────────────────────────────────────
    // AJAX: Overview KPI cards
    // ──────────────────────────────────────────────────────────────────────────

    public function overview()
    {
        if (!$this->adminGuard()) {
            return $this->response->setJSON(['error' => 'Unauthorized'])->setStatusCode(401);
        }

        $today     = date('Y-m-d');
        $yesterday = date('Y-m-d', strtotime('-1 day'));
        $db        = $this->db();

        $todayVisits = $db->table('analytics_sessions')
            ->where('DATE(created_at)', $today)
            ->countAllResults();

        $todayUnique = (int)($db->query(
            'SELECT COUNT(DISTINCT visitor_id) AS cnt FROM analytics_sessions WHERE DATE(created_at) = ?',
            [$today]
        )->getRow()?->cnt ?? 0);

        $todayPV = $db->table('analytics_page_views')
            ->where('DATE(created_at)', $today)
            ->countAllResults();

        $bounceRow = $db->query(
            'SELECT AVG(is_bounce) * 100 AS rate FROM analytics_sessions WHERE DATE(created_at) = ?',
            [$today]
        )->getRow();
        $bounceRate = round((float)($bounceRow?->rate ?? 0), 1);

        $durRow = $db->query(
            'SELECT AVG(duration) AS avg FROM analytics_sessions WHERE DATE(created_at) = ? AND duration IS NOT NULL',
            [$today]
        )->getRow();
        $avgDuration = $this->fmtDuration((int)($durRow?->avg ?? 0));

        $fiveMinAgo  = date('Y-m-d H:i:s', strtotime('-5 minutes'));
        $activeUsers = (int)($db->query(
            'SELECT COUNT(DISTINCT visitor_id) AS cnt FROM analytics_sessions
             WHERE start_time >= ? OR end_time >= ?',
            [$fiveMinAgo, $fiveMinAgo]
        )->getRow()?->cnt ?? 0);

        $yesterdayVisits = $db->table('analytics_sessions')
            ->where('DATE(created_at)', $yesterday)
            ->countAllResults();
        $visitChange = $yesterdayVisits > 0
            ? round((($todayVisits - $yesterdayVisits) / $yesterdayVisits) * 100, 1)
            : ($todayVisits > 0 ? 100 : 0);

        $totalAllTime = $db->table('analytics_sessions')->countAllResults();
        $totalVisitors = (int)($db->query(
            'SELECT COUNT(DISTINCT visitor_id) AS cnt FROM analytics_visitors'
        )->getRow()?->cnt ?? 0);

        return $this->response->setJSON([
            'today_visits'    => $todayVisits,
            'unique_visitors' => $todayUnique,
            'page_views'      => $todayPV,
            'bounce_rate'     => $bounceRate,
            'avg_duration'    => $avgDuration,
            'active_users'    => $activeUsers,
            'visit_change'    => $visitChange,
            'total_all_time'  => $totalAllTime,
            'total_visitors'  => $totalVisitors,
        ]);
    }

    // ──────────────────────────────────────────────────────────────────────────
    // AJAX: Traffic trend chart data
    // ──────────────────────────────────────────────────────────────────────────

    public function trafficChart()
    {
        if (!$this->adminGuard()) {
            return $this->response->setJSON(['error' => 'Unauthorized'])->setStatusCode(401);
        }

        $range     = (int)min(max((int)($this->request->getGet('range') ?? 30), 7), 365);
        $startDate = date('Y-m-d', strtotime("-{$range} days"));

        $rows = $this->db()->query(
            'SELECT DATE(created_at) AS date,
                    COUNT(*) AS visits,
                    COUNT(DISTINCT visitor_id) AS unique_visitors,
                    SUM(is_bounce = 0) AS engaged
             FROM analytics_sessions
             WHERE DATE(created_at) >= ?
             GROUP BY DATE(created_at)
             ORDER BY date ASC',
            [$startDate]
        )->getResultArray();

        // Build full date range (fill gaps with zeros)
        $map = [];
        foreach ($rows as $r) {
            $map[$r['date']] = $r;
        }

        $labels  = [];
        $visits  = [];
        $unique  = [];
        $engaged = [];

        for ($i = $range; $i >= 0; $i--) {
            $d        = date('Y-m-d', strtotime("-{$i} days"));
            $labels[] = $d;
            $visits[]  = (int)($map[$d]['visits']           ?? 0);
            $unique[]  = (int)($map[$d]['unique_visitors']  ?? 0);
            $engaged[] = (int)($map[$d]['engaged']          ?? 0);
        }

        return $this->response->setJSON(compact('labels', 'visits', 'unique', 'engaged'));
    }

    // ──────────────────────────────────────────────────────────────────────────
    // AJAX: Traffic sources breakdown
    // ──────────────────────────────────────────────────────────────────────────

    public function sources()
    {
        if (!$this->adminGuard()) {
            return $this->response->setJSON(['error' => 'Unauthorized'])->setStatusCode(401);
        }

        $days      = (int)($this->request->getGet('days') ?? 30);
        $startDate = date('Y-m-d', strtotime("-{$days} days"));

        $rows = $this->db()->query(
            'SELECT traffic_source AS source, COUNT(*) AS count
             FROM analytics_sessions
             WHERE DATE(created_at) >= ?
             GROUP BY traffic_source
             ORDER BY count DESC',
            [$startDate]
        )->getResultArray();

        return $this->response->setJSON($rows);
    }

    // ──────────────────────────────────────────────────────────────────────────
    // AJAX: Device / Browser / OS breakdown
    // ──────────────────────────────────────────────────────────────────────────

    public function devices()
    {
        if (!$this->adminGuard()) {
            return $this->response->setJSON(['error' => 'Unauthorized'])->setStatusCode(401);
        }

        $days      = (int)($this->request->getGet('days') ?? 30);
        $startDate = date('Y-m-d', strtotime("-{$days} days"));
        $db        = $this->db();

        $devices = $db->query(
            'SELECT v.device_type, COUNT(DISTINCT s.id) AS count
             FROM analytics_sessions s
             JOIN analytics_visitors v ON s.visitor_id = v.visitor_id
             WHERE DATE(s.created_at) >= ?
             GROUP BY v.device_type
             ORDER BY count DESC',
            [$startDate]
        )->getResultArray();

        $browsers = $db->query(
            'SELECT v.browser, COUNT(DISTINCT s.id) AS count
             FROM analytics_sessions s
             JOIN analytics_visitors v ON s.visitor_id = v.visitor_id
             WHERE DATE(s.created_at) >= ?
             GROUP BY v.browser
             ORDER BY count DESC
             LIMIT 8',
            [$startDate]
        )->getResultArray();

        $os = $db->query(
            'SELECT v.os, COUNT(DISTINCT s.id) AS count
             FROM analytics_sessions s
             JOIN analytics_visitors v ON s.visitor_id = v.visitor_id
             WHERE DATE(s.created_at) >= ?
             GROUP BY v.os
             ORDER BY count DESC',
            [$startDate]
        )->getResultArray();

        return $this->response->setJSON(compact('devices', 'browsers', 'os'));
    }

    // ──────────────────────────────────────────────────────────────────────────
    // AJAX: Top pages
    // ──────────────────────────────────────────────────────────────────────────

    public function topPages()
    {
        if (!$this->adminGuard()) {
            return $this->response->setJSON(['error' => 'Unauthorized'])->setStatusCode(401);
        }

        $days      = (int)($this->request->getGet('days') ?? 30);
        $limit     = (int)min((int)($this->request->getGet('limit') ?? 10), 50);
        $startDate = date('Y-m-d', strtotime("-{$days} days"));

        $rows = $this->db()->query(
            'SELECT page_url,
                    COUNT(*) AS views,
                    COUNT(DISTINCT visitor_id) AS unique_views,
                    ROUND(AVG(time_on_page)) AS avg_time,
                    SUM(is_entry) AS entries,
                    SUM(is_exit)  AS exits
             FROM analytics_page_views
             WHERE DATE(created_at) >= ?
             GROUP BY page_url
             ORDER BY views DESC
             LIMIT ?',
            [$startDate, $limit]
        )->getResultArray();

        return $this->response->setJSON($rows);
    }

    // ──────────────────────────────────────────────────────────────────────────
    // AJAX: Real-time active users
    // ──────────────────────────────────────────────────────────────────────────

    public function realtime()
    {
        if (!$this->adminGuard()) {
            return $this->response->setJSON(['error' => 'Unauthorized'])->setStatusCode(401);
        }

        $fiveMinAgo = date('Y-m-d H:i:s', strtotime('-5 minutes'));
        $db         = $this->db();

        $activeCount = (int)($db->query(
            'SELECT COUNT(DISTINCT visitor_id) AS cnt
             FROM analytics_sessions
             WHERE start_time >= ? OR end_time >= ?',
            [$fiveMinAgo, $fiveMinAgo]
        )->getRow()?->cnt ?? 0);

        $recentPages = $db->query(
            'SELECT pv.page_url, pv.created_at, v.device_type, v.country, v.browser
             FROM analytics_page_views pv
             JOIN analytics_visitors v ON pv.visitor_id = v.visitor_id
             WHERE pv.created_at >= ?
             ORDER BY pv.created_at DESC
             LIMIT 15',
            [$fiveMinAgo]
        )->getResultArray();

        return $this->response->setJSON([
            'active_users' => $activeCount,
            'recent_pages' => $recentPages,
            'timestamp'    => date('H:i:s'),
        ]);
    }

    // ──────────────────────────────────────────────────────────────────────────
    // AJAX: Geographic breakdown
    // ──────────────────────────────────────────────────────────────────────────

    public function geography()
    {
        if (!$this->adminGuard()) {
            return $this->response->setJSON(['error' => 'Unauthorized'])->setStatusCode(401);
        }

        $days      = (int)($this->request->getGet('days') ?? 30);
        $startDate = date('Y-m-d', strtotime("-{$days} days"));

        $rows = $this->db()->query(
            'SELECT v.country, COUNT(DISTINCT s.id) AS visits
             FROM analytics_sessions s
             JOIN analytics_visitors v ON s.visitor_id = v.visitor_id
             WHERE DATE(s.created_at) >= ? AND v.country IS NOT NULL
             GROUP BY v.country
             ORDER BY visits DESC
             LIMIT 20',
            [$startDate]
        )->getResultArray();

        return $this->response->setJSON($rows);
    }

    // ──────────────────────────────────────────────────────────────────────────
    // AJAX: Recent visitors table
    // ──────────────────────────────────────────────────────────────────────────

    public function recentVisitors()
    {
        if (!$this->adminGuard()) {
            return $this->response->setJSON(['error' => 'Unauthorized'])->setStatusCode(401);
        }

        $rows = $this->db()->query(
            'SELECT s.created_at, s.traffic_source, s.entry_page, s.page_count,
                    s.duration, s.is_bounce, v.country, v.city,
                    v.device_type, v.browser, v.os
             FROM analytics_sessions s
             JOIN analytics_visitors v ON s.visitor_id = v.visitor_id
             ORDER BY s.created_at DESC
             LIMIT 25'
        )->getResultArray();

        return $this->response->setJSON($rows);
    }

    // ──────────────────────────────────────────────────────────────────────────
    // POST: Track click/heatmap data from JS beacon
    // ──────────────────────────────────────────────────────────────────────────

    public function trackClick()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(400);
        }

        $data      = $this->request->getJSON(true);
        $sessionId = session()->get('_atk_sid') ?? '';

        if ($sessionId && !empty($data['page_url'])) {
            (new ClickModel())->insert([
                'session_id'   => $sessionId,
                'page_url'     => substr($data['page_url']    ?? '/', 0, 500),
                'x_percent'    => (float)($data['x']          ?? 0),
                'y_percent'    => (float)($data['y']          ?? 0),
                'element_tag'  => substr($data['tag']         ?? '', 0, 50),
                'element_text' => substr($data['text']        ?? '', 0, 200),
                'created_at'   => date('Y-m-d H:i:s'),
            ]);
        }

        return $this->response->setJSON(['ok' => true]);
    }

    // ──────────────────────────────────────────────────────────────────────────
    // CSV export
    // ──────────────────────────────────────────────────────────────────────────

    public function exportCsv()
    {
        if (!$this->adminGuard()) {
            return redirect()->to('/admin/login');
        }

        $days      = (int)($this->request->getGet('days') ?? 30);
        $startDate = date('Y-m-d', strtotime("-{$days} days"));

        $rows = $this->db()->query(
            'SELECT s.created_at AS "Date", s.traffic_source AS "Source",
                    s.entry_page AS "Entry Page", s.exit_page AS "Exit Page",
                    s.page_count AS "Pages", s.duration AS "Duration (s)",
                    s.is_bounce AS "Bounce", v.country AS "Country",
                    v.city AS "City", v.device_type AS "Device",
                    v.browser AS "Browser", v.os AS "OS"
             FROM analytics_sessions s
             JOIN analytics_visitors v ON s.visitor_id = v.visitor_id
             WHERE DATE(s.created_at) >= ?
             ORDER BY s.created_at DESC',
            [$startDate]
        )->getResultArray();

        $csv = '';
        if (!empty($rows)) {
            $csv .= implode(',', array_map(fn($k) => '"' . $k . '"', array_keys($rows[0]))) . "\n";
            foreach ($rows as $row) {
                $csv .= implode(',', array_map(fn($v) => '"' . str_replace('"', '""', (string)($v ?? '')) . '"', $row)) . "\n";
            }
        }

        $filename = 'analytics_' . $startDate . '_to_' . date('Y-m-d') . '.csv';
        return $this->response
            ->setHeader('Content-Type', 'text/csv; charset=UTF-8')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->setBody($csv);
    }

    // ──────────────────────────────────────────────────────────────────────────
    // Helper
    // ──────────────────────────────────────────────────────────────────────────

    private function fmtDuration(int $sec): string
    {
        if ($sec < 60) return $sec . 's';
        return floor($sec / 60) . 'm ' . ($sec % 60) . 's';
    }
}
