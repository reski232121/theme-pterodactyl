<?php

namespace Pterodactyl\Http\Middleware;

use Illuminate\Http\Request;
use Illuminate\Foundation\Application;

class LanguageMiddleware
{
    /**
     * LanguageMiddleware constructor.
     */
    public function __construct(private Application $app)
    {
    }

    /**
     * Handle an incoming request and set the user's preferred language.
     */
    public function handle(Request $request, \Closure $next): mixed
    {
        $this->app->setLocale($this->resolveLocale($request));

        return $next($request);
    }

    /**
     * Resolve the locale for the request.
     *
     * The admin panel is only shipped in English, so following the account
     * preference there would mix English labels with translated validation
     * messages. Client area requests keep using the account preference.
     */
    private function resolveLocale(Request $request): string
    {
        if ($request->is('admin', 'admin/*')) {
            return config('app.locale', 'en');
        }

        $user = $request->user();

        return $user->language ?? config('app.locale', 'en');
    }
}
