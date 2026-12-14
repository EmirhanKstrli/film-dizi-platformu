<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminCheck
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next)
    {
        // Giriş yapılmış mı ve is_admin sütunu 1 mi?
        if (auth()->check() && auth()->user()->is_admin == 1) {
            return $next($request); // Kapıyı aç, geçsin
        }

        // Admin değilse ana sayfaya geri gönder ve hata mesajı ver
        return redirect('/')->with('error', 'Bu sayfaya erişim yetkiniz yok!');
    }
}
