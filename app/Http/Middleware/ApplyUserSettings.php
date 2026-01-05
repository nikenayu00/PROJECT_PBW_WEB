<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Session;

class ApplyUserSettings
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        // Apply timezone
        $timezone = Session::get('timezone', config('app.timezone', 'Asia/Jakarta'));
        Config::set('app.timezone', $timezone);
        date_default_timezone_set($timezone);

        // Apply language/locale
        $language = Session::get('language', 'id');
        App::setLocale($language);

        return $next($request);
    }
}
