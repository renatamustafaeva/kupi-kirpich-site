<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Пока не APP_ENV=production, сайт закрыт от индексации целиком. Вход и админка закрыты всегда. */
class NoIndex
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);
        if (! app()->isProduction() || $request->is('admin', 'admin/*', 'login', 'forgot-password', 'dashboard')) {
            $response->headers->set('X-Robots-Tag', 'noindex, nofollow');
        }

        return $response;
    }
}
