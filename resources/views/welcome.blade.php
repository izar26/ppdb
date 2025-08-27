<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    {{-- Mengambil judul dari database, dengan fallback jika data belum ada --}}
    <title>{{ $settings['nama_sekolah'] ?? 'PPDB Sekolah' }} - Tahun Ajaran {{ $settings['tahun_ajaran'] ?? '' }}</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

    <style>
        body { font-family: 'Poppins', sans-serif; }
        .timeline-item { position: relative; padding-bottom: 2rem; padding-left: 2.5rem; }
        .timeline-item:before { content: ''; position: absolute; left: 0; top: 0; width: 20px; height: 20px; border-radius: 50%; background-color: white; border: 4px solid #3b82f6; }
        .timeline-item:after { content: ''; position: absolute; left: 8px; top: 20px; width: 4px; height: 100%; background-color: #3b82f6; }
        .timeline-item:last-child:after { display: none; }
        details > summary { list-style: none; }
        details > summary::-webkit-details-marker { display: none; }
    </style>
</head>
<body class="bg-slate-50 text-slate-800">

    <header class="bg-white/80 backdrop-blur-lg fixed top-0 left-0 right-0 z-50 shadow-sm">
        <div class="container mx-auto px-4">
            <nav class="flex justify-between items-center py-4">
                <div class="flex items-center gap-2">
                    {{-- Logo dinamis dengan fallback --}}
                    @if(isset($settings['logo']))
                        <img src="{{ asset('storage/' . $settings['logo']) }}" alt="Logo Sekolah" class="h-10">
                    @else
                        <img src="https://via.placeholder.com/40" alt="Logo Sekolah" class="h-10">
                    @endif
                    <span class="font-bold text-lg text-slate-900">{{ $settings['nama_sekolah'] ?? '[Nama Sekolah]' }}</span>
                </div>
                <div class="hidden md:flex items-center gap-6">
                    <a href="#alur" class="text-slate-600 hover:text-blue-600">Alur</a>
                    <a href="#jadwal" class="text-slate-600 hover:text-blue-600">Jadwal</a>
                    <a href="#keunggulan" class="text-slate-600 hover:text-blue-600">Keunggulan</a>
                    <a href="#faq" class="text-slate-600 hover:text-blue-600">FAQ</a>
                    <a href="#kontak" class="text-slate-600 hover:text-blue-600">Kontak</a>
                     <a href="{{ route('pendaftar.publik') }}" class="text-gray-600 hover:text-blue-500">Lihat Pendaftar</a>
                </div>
                <a href="{{ route('login') }}" class="bg-blue-600 text-white font-semibold px-5 py-2 rounded-lg hover:bg-blue-700 transition-colors">
                    Login Siswa
                </a>
            </nav>
        </div>
    </header>

    <main>
         <section class="relative h-screen flex items-center justify-center text-center text-white">
        <!-- Swiper Carousel untuk Background -->
        <div class="swiper hero-swiper absolute inset-0 z-0">
            <div class="swiper-wrapper">
                @if(isset($hero) && $hero->isNotEmpty())
                    @foreach($hero as $item)
                    <div class="swiper-slide">
                        <img src="{{ Storage::url($item->image_path) }}" class="w-full h-full object-cover" alt="Hero Background">
                    </div>
                    @endforeach
                @else
                    <!-- Fallback Image jika tidak ada data di hero slider -->
                    <div class="swiper-slide">
                        <img src="https://images.unsplash.com/photo-1523050854058-8df90110c9f1?q=80&w=2070&auto=format&fit=crop" class="w-full h-full object-cover" alt="Gedung Sekolah">
                    </div>
                @endif
            </div>
            <!-- Swiper Navigation -->
            <div class="swiper-button-next"></div>
            <div class="swiper-button-prev"></div>
        </div>
        
        <!-- Gradient Overlay -->
        <div class="absolute inset-0 bg-gradient-to-t from-slate-900/60 via-slate-900/20 to-transparent z-10"></div>

        <!-- KONTEN TEKS STATIS (DI LUAR LOOP) -->
        <div class="relative z-20 px-4" data-aos="fade-up">
            <h1 class="text-4xl md:text-6xl font-extrabold mb-4 drop-shadow-lg">
                <!-- MENGAMBIL DATA DARI SETTINGS -->
                {{ $settings['hero_title'] ?? 'PPDB Telah Dibuka!' }}
            </h1>
            <h2 class="text-2xl md:text-4xl font-extrabold mb-4 drop-shadow-lg">
                <!-- MENGAMBIL DATA DARI SETTINGS -->
                Tahun {{ $tapelAktif['nama'] ?? 'Tahun Ini' }}
            </h2>
            <p class="text-lg md:text-xl max-w-3xl mx-auto mb-8 drop-shadow-md">
                <!-- MENGAMBIL DATA DARI SETTINGS -->
                {{ $settings['hero_subtitle'] ?? 'Bergabunglah dengan kami dan jadilah bagian dari generasi pemimpin masa depan.' }}
            </p>
            <a href="{{ route('pendaftaran.create') }}" class="bg-blue-600 text-white font-bold px-8 py-4 rounded-lg text-lg hover:bg-blue-700 transition-all transform hover:scale-105 shadow-lg hover:shadow-xl">
                DAFTAR SEKARANG <i class="fa-solid fa-arrow-right ml-2"></i>
            </a>

            <!-- Countdown Timer -->
            <div id="countdown" class="mt-12 flex justify-center items-center gap-4 md:gap-8 bg-white/20 backdrop-blur-sm p-4 rounded-xl max-w-2xl mx-auto border border-white/30">
                <div><span id="days" class="text-4xl font-bold">00</span><p class="text-sm font-light tracking-widest">HARI</p></div>
                <span class="text-4xl font-bold opacity-50">:</span>
                <div><span id="hours" class="text-4xl font-bold">00</span><p class="text-sm font-light tracking-widest">JAM</p></div>
                <span class="text-4xl font-bold opacity-50">:</span>
                <div><span id="minutes" class="text-4xl font-bold">00</span><p class="text-sm font-light tracking-widest">MENIT</p></div>
                <span class="text-4xl font-bold opacity-50">:</span>
                <div><span id="seconds" class="text-4xl font-bold">00</span><p class="text-sm font-light tracking-widest">DETIK</p></div>
            </div>
        </div>
    </section>

        <section id="alur" class="py-20">
    <div class="container mx-auto px-4 text-center">
        <h2 class="text-3xl font-bold mb-4 text-slate-900">Alur Pendaftaran Mudah</h2>
        <p class="text-slate-600 max-w-2xl mx-auto mb-12">Ikuti langkah sederhana untuk menjadi bagian dari kami.</p>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            
            {{-- Loop data dari database --}}
            @foreach ($alurs as $alur)
                <div class="bg-white p-8 rounded-xl shadow-lg" data-aos="fade-up" data-aos-delay="{{ $loop->iteration * 100 }}">
                    <div class="bg-blue-100 text-blue-600 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-6">
                         <i class="{{ $alur->icon }} fa-2x text-primary"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-2">{{ $alur->title }}</h3> {{-- Tampilkan judul --}}
                    <p class="text-slate-500">{{ $alur->description }}</p> {{-- Tampilkan deskripsi --}}
                </div>
            @endforeach

        </div>
    </div>
</section>
        {{-- Jadwal Penting (Looping dari database) --}}
        <section id="jadwal" class="py-20 bg-white">
            <div class="container mx-auto px-4">
                <h2 class="text-3xl font-bold mb-12 text-center text-slate-900">Jadwal Penting PPDB</h2>
                <div class="max-w-3xl mx-auto">
                    @forelse($jadwals as $jadwal)
                        <div class="timeline-item" data-aos="fade-left">
                            <h3 class="text-xl font-bold text-blue-600">{{ $jadwal->tanggal }}</h3>
                            <p class="font-semibold mt-1">{{ $jadwal->judul }}</p>
                            <p class="text-slate-500 text-sm">{{ $jadwal->deskripsi }}</p>
                        </div>
                    @empty
                        <p class="text-center text-slate-500">Jadwal akan segera diumumkan.</p>
                    @endforelse
                </div>
            </div>
        </section>
        
        {{-- Keunggulan (Looping dari database) --}}
        <section id="keunggulan" class="py-20">
             <div class="container mx-auto px-4 text-center">
                <h2 class="text-3xl font-bold mb-4 text-slate-900">Kenapa Memilih Kami?</h2>
                <p class="text-slate-600 max-w-2xl mx-auto mb-12">Kami berkomitmen memberikan pendidikan terbaik melalui fasilitas dan program unggulan.</p>
                 <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-left">
                    @forelse($keunggulans as $keunggulan)
                        <div class="bg-white p-6 rounded-lg shadow-md" data-aos="zoom-in">
                            <h3 class="text-lg font-bold mb-2"><i class="{{ $keunggulan->icon }} fa-fw mr-2 text-blue-600"></i>{{ $keunggulan->judul }}</h3>
                            <p class="text-slate-500">{{ $keunggulan->deskripsi }}</p>
                        </div>
                    @empty
                        <p class="text-center text-slate-500 md:col-span-3">Keunggulan sekolah akan segera ditampilkan.</p>
                    @endforelse
                 </div>
            </div>
        </section>

        {{-- FAQ (Looping dari database) --}}
        <section id="faq" class="py-20 bg-slate-50">
            <div class="container mx-auto px-4">
                <h2 class="text-3xl font-bold mb-12 text-center text-slate-900">Pertanyaan yang Sering Diajukan (FAQ)</h2>
                <div class="max-w-3xl mx-auto space-y-4">
                    @forelse($faqs as $faq)
                        <details class="bg-white p-6 rounded-lg shadow-md group" data-aos="fade-right">
                            <summary class="font-semibold text-lg cursor-pointer flex justify-between items-center">
                                {{ $faq->pertanyaan }}
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 transition-transform duration-300 group-open:rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                            </summary>
                            <p class="text-slate-600 mt-4">{{ $faq->jawaban }}</p>
                        </details>
                    @empty
                        <p class="text-center text-slate-500">FAQ akan segera tersedia.</p>
                    @endforelse
                </div>
            </div>
        </section>
    </main>

    <footer id="kontak" class="bg-gray-900 text-gray-300">
    <div class="container mx-auto px-6 py-16">
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-12">

            <div class="col-span-1 sm:col-span-2 md:col-span-1">
                <a href="/" class="flex items-center gap-3 mb-4">
                    {{-- Logo akan tampil jika sudah di-upload di pengaturan --}}
                    @if(!empty($settings['logo']))
                        <img src="{{ asset('storage/' . $settings['logo']) }}" alt="Logo Sekolah" class="h-10">
                    @endif
                    <span class="text-white text-xl font-bold">{{ $settings['nama_sekolah'] ?? 'Nama Sekolah' }}</span>
                </a>
                <p class="text-sm leading-relaxed">
                    {{ $settings['alamat_sekolah'] ?? 'Alamat sekolah belum diatur.' }}
                </p>
            </div>

            <div>
                <h4 class="text-white text-lg font-semibold mb-4">Tautan Cepat</h4>
                <ul class="space-y-3">
                    <li><a href="/" class="hover:text-blue-400 transition-colors duration-300">Beranda</a></li>
                    <li><a href="#alur" class="hover:text-blue-400 transition-colors duration-300">Alur Pendaftaran</a></li>
                    <li><a href="#faq" class="hover:text-blue-400 transition-colors duration-300">FAQ</a></li>
                    <li><a href="{{ route('login') }}" class="hover:text-blue-400 transition-colors duration-300">Login Siswa</a></li>
                </ul>
            </div>

            <div>
                <h4 class="text-white text-lg font-semibold mb-4">Hubungi Kami</h4>
                <ul class="space-y-4">
                    <li class="flex items-start gap-3">
                        <i class="fas fa-envelope mt-1 text-blue-400 fa-fw"></i>
                        <a href="mailto:{{ $settings['email_sekolah'] ?? '#' }}" class="hover:text-blue-400 transition-colors duration-300">
                            {{ $settings['email_sekolah'] ?? 'Email belum diatur' }}
                        </a>
                    </li>
                    <li class="flex items-start gap-3">
                        <i class="fab fa-whatsapp mt-1 text-blue-400 fa-fw"></i>
                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $settings['wa_sekolah'] ?? '') }}" target="_blank" class="hover:text-blue-400 transition-colors duration-300">
                            {{ $settings['wa_sekolah'] ?? 'WhatsApp belum diatur' }}
                        </a>
                    </li>
                </ul>
            </div>

            <div>
                <h4 class="text-white text-lg font-semibold mb-4">Ikuti Kami</h4>
                <div class="flex items-center gap-3">
                    @if(!empty($settings['link_instagram']))
                    <a href="{{ $settings['link_instagram'] }}" target="_blank" aria-label="Instagram" class="w-10 h-10 bg-gray-700 rounded-full flex items-center justify-center text-gray-300 hover:bg-pink-600 hover:text-white transition-all duration-300">
                        <i class="fab fa-instagram"></i>
                    </a>
                    @endif
                    @if(!empty($settings['link_facebook']))
                    <a href="{{ $settings['link_facebook'] }}" target="_blank" aria-label="Facebook" class="w-10 h-10 bg-gray-700 rounded-full flex items-center justify-center text-gray-300 hover:bg-blue-600 hover:text-white transition-all duration-300">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    @endif
                    @if(!empty($settings['link_youtube']))
                    <a href="{{ $settings['link_youtube'] }}" target="_blank" aria-label="YouTube" class="w-10 h-10 bg-gray-700 rounded-full flex items-center justify-center text-gray-300 hover:bg-red-600 hover:text-white transition-all duration-300">
                        <i class="fab fa-youtube"></i>
                    </a>
                    @endif
                    @if(!empty($settings['link_tiktok']))
                    <a href="{{ $settings['link_tiktok'] }}" target="_blank" aria-label="TikTok" class="w-10 h-10 bg-gray-700 rounded-full flex items-center justify-center text-gray-300 hover:bg-black hover:text-white transition-all duration-300">
                        <i class="fab fa-tiktok"></i>
                    </a>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="bg-black bg-opacity-30 py-4">
        <div class="container mx-auto px-6 text-center text-sm text-gray-500">
            &copy; {{ date('Y') }} {{ $settings['nama_sekolah'] ?? 'Nama Sekolah Anda' }}. All Rights Reserved.
        </div>
    </div>
</footer>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <!-- Swiper JS -->
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script>
    const swiper = new Swiper('.swiper', {
        loop: true,
        autoplay: {
            delay: 5000,
            disableOnInteraction: false,
        },
        pagination: {
            el: '.swiper-pagination',
            clickable: true,
        },
        navigation: {
            nextEl: '.swiper-button-next',
            prevEl: '.swiper-button-prev',
        }
    });
</script>


    <script>
        AOS.init({ duration: 800, once: true });

        // Ambil tanggal dari database, dengan fallback jika tidak ada
        const countdownDate = new Date("{{ $settings['countdown_date'] ?? 'Jan 1, 2027 00:00:00' }}").getTime();
        
        const countdownElement = document.getElementById("countdown");
        if (countdownElement) {
            const x = setInterval(function() {
                const now = new Date().getTime();
                const distance = countdownDate - now;

                if (distance < 0) {
                    clearInterval(x);
                    countdownElement.innerHTML = "<div class='text-xl font-bold'>PENDAFTARAN TELAH DITUTUP</div>";
                    return; 
                }

                const days = Math.floor(distance / (1000 * 60 * 60 * 24));
                const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                const seconds = Math.floor((distance % (1000 * 60)) / 1000);

                document.getElementById("days").innerText = days.toString().padStart(2, '0');
                document.getElementById("hours").innerText = hours.toString().padStart(2, '0');
                document.getElementById("minutes").innerText = minutes.toString().padStart(2, '0');
                document.getElementById("seconds").innerText = seconds.toString().padStart(2, '0');
                
            }, 1000);
        }
    </script>
</body>
</html>
