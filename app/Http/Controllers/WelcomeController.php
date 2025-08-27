<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;

use App\Models\Faq;
use App\Models\Jadwal;
use App\Models\Keunggulan;
use App\Models\Setting;
use App\Models\HeroSlider;
use App\Models\Tapel;
use App\Models\Alur;
use App\Models\Pendaftaran;

class WelcomeController extends Controller
{
    public function index()
    {
        // Ambil semua settings dan ubah menjadi array asosiatif (key => value)
        $settings = Setting::all()->pluck('value', 'key')->toArray();

        $tapelAktif = Tapel::where('status', 1)->first();
        // Ambil data yang berulang (repeater)
        $jadwals = Jadwal::orderBy('urutan', 'asc')->get();
        $keunggulans = Keunggulan::orderBy('urutan', 'asc')->get();
        $faqs = Faq::orderBy('urutan', 'asc')->get();
        $hero = HeroSlider::orderBy('order')->get(); 
        $alurs = Alur::orderBy('order', 'asc')->get();

        return view('welcome', compact('settings', 'jadwals', 'keunggulans', 'faqs', 'hero', 'alurs', 'tapelAktif'));
    }

    public function pendaftar()
    {
        // Ambil tahun pelajaran yang aktif
        $tapelAktif = Tapel::where('status', 1)->first();
        
        $pendaftarans = collect(); // Buat koleksi kosong sebagai default

        if ($tapelAktif) {
            // Ambil data pendaftar dari tapel aktif yang statusnya tidak 'pending'
            $pendaftarans = Pendaftaran::with('jurusan')
                ->where('tapel_id', $tapelAktif->id)
                // ->where('status', '!=', 'pending')
                ->orderBy('nama_lengkap', 'asc')
                ->get();
        }

        return view('pendaftar', compact('pendaftarans', 'tapelAktif'));
    }
}