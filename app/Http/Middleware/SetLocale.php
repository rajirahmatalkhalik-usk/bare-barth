<?php

namespace App\Http\Middleware;

use Carbon\Carbon;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Menentukan bahasa tampilan: pilihan pengunjung (sesi) → default APP_LOCALE (en).
 * Versi 1 = English (teks dasar di view), versi 2 = Indonesia (lang/id.json).
 * Panel admin selalu Bahasa Indonesia.
 */
class SetLocale
{
    public const SUPPORTED = ['en' => 'English', 'id' => 'Bahasa Indonesia'];

    public function handle(Request $request, Closure $next): Response
    {
        $locale = $request->session()->get('locale', config('app.locale'));
        if (! array_key_exists($locale, self::SUPPORTED)) {
            $locale = 'en';
        }

        // Panel admin hanya tersedia dalam Bahasa Indonesia
        if ($request->is('admin', 'admin/*')) {
            $locale = 'id';
        }

        app()->setLocale($locale);
        Carbon::setLocale($locale);

        return $next($request);
    }
}
