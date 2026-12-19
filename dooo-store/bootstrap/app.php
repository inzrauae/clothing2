<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // Signed-out visitors go to the matching sign-in page (admin panel or customer account)
        $middleware->redirectGuestsTo(fn (Request $request) => $request->is('admin', 'admin/*') ? route('admin.login') : route('account.login'));
        // Signed-in visitors opening a sign-in page go to their dashboard
        $middleware->redirectUsersTo(fn (Request $request) => $request->is('account', 'account/*') ? route('account.index') : route('admin.dashboard'));
        // Trust cPanel / Cloudflare proxies so HTTPS URLs are generated correctly
        $middleware->trustProxies(at: '*');
        // Security: optional http→https redirect, and security headers (CSP etc.) on every response
        $middleware->prepend(\App\Http\Middleware\ForceHttps::class);
        $middleware->append(\App\Http\Middleware\SecurityHeaders::class);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
