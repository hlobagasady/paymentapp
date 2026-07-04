<?php

namespace App\Http\Controllers;

use App\Http\Requests\Auth\LoginRequest;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function create(): View
    {
        $product = Product::active()->latest()->first();

        return view('auth.login', [
            'loginPromo' => [
                'hasImage' => file_exists(public_path('images/login-promo.jpg')),
                'imageUrl' => asset('images/login-promo.jpg'),
                'name' => $product?->name ?? 'Menu Favorit',
                'price' => $product?->formatted_price ?? 'Rp 0',
                'category' => $product?->category ?? 'Promo unggulan',
            ],
        ]);
    }

    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();
        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'))
            ->with('success', 'Login berhasil. Selamat datang kembali.');
    }

    public function destroy(): RedirectResponse
    {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'Anda berhasil logout.');
    }
}
