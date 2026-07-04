<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureFullVersionAccess
{
    public function handle(Request $request, Closure $next, string $feature = 'Fitur'): Response
    {
        if (! config('demo.enabled')) {
            return $next($request);
        }

        $message = 'Anda sedang dalam mode demo, berlangganan untuk mendapatkan akses lengkap.';

        return redirect()->route('dashboard')
            ->with('error', $message)
            ->with('upgrade_cta', true);
    }
}
