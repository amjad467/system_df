<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->trustProxies(at: '*');
        $middleware->web(append: [
            \App\Http\Middleware\CheckBlockedIp::class,
            \App\Http\Middleware\DetectMaliciousTraffic::class,
            \App\Http\Middleware\EnsureUserIsActive::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (\Illuminate\Session\TokenMismatchException $e, \Illuminate\Http\Request $request) {
            $msg = 'کاتی پەڕەکە بەسەرچوو (تۆکنی پاراستن نوێکرایەوە)، تکایە دووبارە هەوڵبدەرەوە.';
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => $msg], 419);
            }

            $target = url()->previous();
            if (!$target || $target === $request->fullUrl()) {
                $target = auth()->check() ? route('dashboard') : route('login');
            }

            return redirect($target)
                ->withInput($request->except(['_token', 'password', 'password_confirmation']))
                ->with('error', $msg);
        });
    })->create();
