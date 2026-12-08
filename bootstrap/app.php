<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        channels: __DIR__.'/../routes/channels.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // Atrás de um proxy que termina o HTTPS (Coolify/Traefik, Nginx) o
        // contentor recebe HTTP. Sem confiar em X-Forwarded-Proto/Host/Port o
        // Laravel gera URLs e redirects http:// (CSS/JS bloqueados como
        // "mixed content", login a falhar). '*': a app só é acessível pelo proxy.
        $middleware->trustProxies(
            at: '*',
            headers: \Illuminate\Http\Request::HEADER_X_FORWARDED_FOR
                | \Illuminate\Http\Request::HEADER_X_FORWARDED_HOST
                | \Illuminate\Http\Request::HEADER_X_FORWARDED_PORT
                | \Illuminate\Http\Request::HEADER_X_FORWARDED_PROTO,
        );
        $middleware->web(append: [
            \App\Http\Middleware\EnsureCurrentUnit::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        // API: 404 em JSON simples (sem stack trace), também com APP_DEBUG=true.
        $exceptions->render(function (\Symfony\Component\HttpKernel\Exception\NotFoundHttpException $e, \Illuminate\Http\Request $request) {
            if ($request->is('api/*')) {
                return response()->json(['message' => 'Recurso não encontrado.'], 404);
            }
        });
    })->create();
