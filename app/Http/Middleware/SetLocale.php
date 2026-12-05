<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\App;

class SetLocale
{
    /**
     * Idiomas soportados por la aplicación.
     *
     * @var array<int, string>
     */
    protected $supportedLocales = ['es', 'en'];

    public function handle($request, Closure $next)
    {
        $locale = null;

        // 0. Si esta misma petición está cambiando el idioma, úsalo en la
        // respuesta para que Inertia reciba el valor nuevo en lugar del
        // anterior (la configuración se guarda después del middleware).
        if ($request->input('key') === 'locale') {
            $requested = $request->input('value');

            if (in_array($requested, $this->supportedLocales, true)) {
                $locale = $requested;
            }
        }

        // 1. Preferencia guardada del usuario autenticado.
        $user = auth()->user();
        if (!$locale && $user) {
            $config = $user->configuration ?? [];

            if (!empty($config['locale'])) {
                $locale = $config['locale'];
            }
        }

        // 2. Cookie del selector de idioma (sirve también para invitados).
        if (!$locale) {
            $locale = $request->cookie('locale');
        }

        // 3. Idioma por defecto de la aplicación.
        if (!$locale) {
            $locale = config('app.locale', 'es');
        }

        // Normaliza variantes tipo "en-US" o "en_US" a "en".
        if (is_string($locale) && $locale !== '') {
            $locale = strtolower(
                explode('-', str_replace('_', '-', $locale))[0]
            );
        }

        if (!in_array($locale, $this->supportedLocales, true)) {
            $locale = config('app.locale', 'es');
        }

        App::setLocale($locale);

        return $next($request);
    }
}
