<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Support\Facades\Auth; // <-- Tambahkan ini

class LoginController extends Controller
{
    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @return string
     */
    protected function redirectTo()
    {
        // Ambil role dari user yang baru saja login
        $role = Auth::user()->role; 
    
        // Tentukan arah redirect berdasarkan role
        switch ($role) {
            case 'admin':
                return route('admin.dashboard');
            case 'siswa':
                return route('siswa.dashboard');
            default:
                return '/login'; // Halaman default jika role tidak dikenali
        }
    }

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        $this->middleware('auth')->only('logout');
    }

    /**
     * Menggunakan 'username' untuk login, bukan 'email'.
     */
    public function username()
    {
        return 'username';
    }
}