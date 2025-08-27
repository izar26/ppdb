<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SiswaMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // Cek apakah user sudah login dan role-nya adalah 'siswa'
        if (auth()->check() && auth()->user()->role == 'siswa') {
            return $next($request);
        }
        // Jika tidak, tendang ke halaman login
        return redirect('/login');
    }
}