<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;

class SetLocale
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        // Récupérer ?lang=fr ou ?lang=en
        $locale = $request->query('lang');

        // Si pas défini, utiliser la langue par défaut définie dans config/app.php
        if (! $locale) {
            $locale = config('app.locale');
        }

        // Appliquer au système
        App::setLocale($locale);

        return $next($request);
    }
}
