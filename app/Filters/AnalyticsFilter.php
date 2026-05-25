<?php

namespace App\Filters;

use App\Libraries\AnalyticsTracker;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AnalyticsFilter implements FilterInterface
{
    // Extensions to skip (static assets)
    private const SKIP_EXTENSIONS = [
        'css', 'js', 'png', 'jpg', 'jpeg', 'gif', 'svg', 'ico',
        'woff', 'woff2', 'ttf', 'eot', 'map', 'pdf', 'zip', 'webp',
        'mp4', 'webm', 'ogg', 'mp3', 'wav',
    ];

    public function before(RequestInterface $request, $arguments = null)
    {
        try {
            // Skip non-HTTP requests (CLI)
            if (!($request instanceof \CodeIgniter\HTTP\IncomingRequest)) {
                return null;
            }

            $path = strtolower($request->getUri()->getPath());

            // Skip admin section (avoid polluting analytics with admin visits)
            // Use strpos to handle subdirectory installs (e.g. /kerala/public/index.php/admin/...)
            if (strpos($path, '/admin') !== false) {
                return null;
            }

            // Skip static asset files
            $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
            if ($ext !== '' && in_array($ext, self::SKIP_EXTENSIONS, true)) {
                return null;
            }

            // Skip AJAX calls (not real page views)
            if ($request->isAJAX()) {
                return null;
            }

            $tracker = new AnalyticsTracker();
            $tracker->track($request);

        } catch (\Throwable $e) {
            log_message('error', '[AnalyticsFilter] ' . $e->getMessage());
        }

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        return null;
    }
}
