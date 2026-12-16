<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class DfarmOrCustomAuth
{
    /**
     * Mengizinkan akses jika user login melalui guard 'custom' ATAU memiliki session dfarm_embed yang valid.
     * Menambahkan header CSP frame-ancestors agar aman ditampilkan di dalam iframe DFarm.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $isCustomAuth = Auth::guard('custom')->check();
        $isDfarmEmbed = $request->session()->get('dfarm_embed') === true;

        if (!$isCustomAuth && !$isDfarmEmbed) {
            return redirect('/login');
        }

        /** @var Response $response */
        $response = $next($request);

        if ($isDfarmEmbed) {
            $ancestors = trim((string) config('dfarm.frame_ancestors', "'self'"));
            $response->headers->set('Content-Security-Policy', "frame-ancestors {$ancestors};");
            $response->headers->remove('X-Frame-Options');
        }

        return $response;
    }
}

