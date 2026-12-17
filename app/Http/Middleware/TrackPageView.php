<?php

namespace App\Http\Middleware;

use App\Models\PageView;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TrackPageView
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (
            $request->isMethod('GET')
            && !$request->is('admin*')
            && !$request->is('sitemap.xml')
            && !$request->is('robots.txt')
            && !$request->is('storage/*', 'yapay-zeka-ile-tasarla/gorsel/*', 'yapay-zeka-ile-tasarla/indir/*')
            && !$request->expectsJson()
            && str_contains((string) $response->headers->get('Content-Type'), 'text/html')
            && $response->getStatusCode() === 200
        ) {
            $ua = (string) $request->userAgent();
            if (!preg_match('/bot|crawl|spider|slurp|curl|wget/i', $ua)) {
                try {
                    PageView::create([
                        'page' => '/' . ltrim($request->path(), '/'),
                        'url' => $request->fullUrl(),
                        'ip' => $request->ip(),
                        'user_agent' => substr($ua, 0, 250),
                        'referer' => $request->header('referer') ? substr($request->header('referer'), 0, 250) : null,
                    ]);
                } catch (\Throwable $e) {
                    // Fail silently so page load is never interrupted
                }
            }
        }

        return $response;
    }
}
