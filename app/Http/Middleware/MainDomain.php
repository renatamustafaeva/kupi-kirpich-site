<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Один адрес у сайта: все, что не APP_URL (технический домен, www, http), навсегда ведет на ту же страницу основного. Включать после выпуска сертификата: с редиректом его не выдадут. */
class MainDomain
{
    public function handle(Request $request, Closure $next): Response
    {
        $main = rtrim((string) config('app.url'), '/');
        // .well-known нужен для выпуска сертификата, формы и редактор отправляются без редиректа.
        if (config('app.redirect_to_main') && $request->isMethodSafe() && ! $request->is('.well-known/*') && $request->getSchemeAndHttpHost() !== $main) {
            return redirect()->away($main.$request->getRequestUri(), 301);
        }

        return $next($request);
    }
}
