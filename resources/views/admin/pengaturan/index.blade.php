@extends('adminlte::page')

@section('title', 'Pengaturan Aplikasi')

@push('css')
    <style>
        /* Membuat transisi antar tab lebih mulus */
        .tab-content .tab-pane {
            transition: opacity 0.3s ease-in-out;
        }
        .nav-pills .nav-link.active {
            background-color: #007bff !important;
            box-shadow: 0 2px 10px rgba(0, 123, 255, 0.5) !important;
        }
        .nav-pills .nav-link {
            color: #495057;
            transition: all 0.2s ease-in-out;
        }
        .nav-pills .nav-link:not(.active):hover {
            transform: translateX(3px);
            background-color: #f8f9fa;
        }
    </style>
@endpush

@section('content_header')
    <div class="row mb-2">
        <div class="col-sm-6">
            <h1 class="m-0 text-dark">Pengaturan Aplikasi</h1>
            <p class="text-muted">Atur konfigurasi umum, tampilan, dan fungsionalitas utama aplikasi Anda.</p>
        </div>
        <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Beranda</a></li>
                <li class="breadcrumb-item active">Pengaturan</li>
            </ol>
        </div>
    </div>
@stop

@section('content')
<div class="container-fluid">
    <form action="{{ route('admin.pengaturan.update') }}" method="POST" enctype="multipart/form-data">
        @csrf

        {{-- Pesan Sukses --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="icon fas fa-check-circle fa-fw"></i> <strong>Berhasil!</strong> {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif
        
        <div class="row">
            {{-- KOLOM KIRI: NAVIGASI VERTIKAL --}}
            <div class="col-md-3">
                <div class="card card-primary card-outline shadow-sm">
                    <div class="card-body p-0">
                        <div class="nav flex-column nav-pills" id="v-pills-tab" role="tablist" aria-orientation="vertical">
                            <a class="nav-link active p-3" id="v-pills-umum-tab" data-toggle="pill" href="#v-pills-umum" role="tab" aria-controls="v-pills-umum" aria-selected="true">
                                <i class="fas fa-cogs fa-fw mr-2"></i>Pengaturan Umum
                            </a>
                            <a class="nav-link p-3" id="v-pills-tampilan-tab" data-toggle="pill" href="#v-pills-tampilan" role="tab" aria-controls="v-pills-tampilan" aria-selected="false">
                                <i class="fas fa-paint-brush fa-fw mr-2"></i>Tampilan Depan
                            </a>
                            <a class="nav-link p-3" id="v-pills-kontak-tab" data-toggle="pill" href="#v-pills-kontak" role="tab" aria-controls="v-pills-kontak" aria-selected="false">
                                <i class="fas fa-address-book fa-fw mr-2"></i>Kontak & Medsos
                            </a>
                            <a class="nav-link p-3" id="v-pills-countdown-tab" data-toggle="pill" href="#v-pills-countdown" role="tab" aria-controls="v-pills-countdown" aria-selected="false">
                                <i class="fas fa-stopwatch fa-fw mr-2"></i>Hitung Mundur
                            </a>
                            <a class="nav-link p-3 bg-light" id="v-pills-simpan-tab" data-toggle="pill" href="#v-pills-simpan" role="tab" aria-controls="v-pills-simpan" aria-selected="false">
                                <i class="fas fa-save fa-fw mr-2 text-primary"></i>Simpan Perubahan
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            {{-- KOLOM KANAN: KONTEN PENGATURAN --}}
            <div class="col-md-9">
                <div class="tab-content" id="v-pills-tabContent">
                    
                    <div class="tab-pane fade show active" id="v-pills-umum" role="tabpanel" aria-labelledby="v-pills-umum-tab">
                        <div class="card card-light card-outline shadow-sm">
                            <div class="card-header">
                                <h3 class="card-title font-weight-bold">Informasi Dasar Sekolah</h3>
                            </div>
                            <div class="card-body">
                                <div class="form-group">
                                    <label for="nama_sekolah">Nama Sekolah</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-school"></i></span></div>
                                        <input type="text" name="nama_sekolah" class="form-control @error('nama_sekolah') is-invalid @enderror" value="{{ old('nama_sekolah', $settings['nama_sekolah'] ?? '') }}">
                                        @error('nama_sekolah') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="tahun_ajaran_id">Tahun Ajaran Aktif</label>
                                    <div class="input-group" data-toggle="tooltip" data-placement="top" title="Tahun Ajaran diatur dari menu terpisah.">
                                        <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-lock"></i></span></div>
                                        <select name="tahun_ajaran_id" class="form-control" disabled>
                                            @foreach ($tapels as $tapel)
                                                <option value="{{ $tapel->id }}" @if(isset($settings['tahun_ajaran_id']) && $settings['tahun_ajaran_id'] == $tapel->id) selected @endif>{{ $tapel->nama }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="v-pills-tampilan" role="tabpanel" aria-labelledby="v-pills-tampilan-tab">
                        <div class="card card-light card-outline shadow-sm">
                            <div class="card-header">
                                <h3 class="card-title font-weight-bold">Personalisasi Halaman Depan</h3>
                            </div>
                            <div class="card-body">
                                <p class="text-muted">Atur judul, deskripsi, dan logo yang akan tampil di halaman utama website.</p>
                                <div class="row">
                                    <div class="col-lg-7">
                                        <div class="form-group">
                                            <label for="hero_title">Judul Utama (Hero Title)</label>
                                            <input type="text" name="hero_title" class="form-control @error('hero_title') is-invalid @enderror" value="{{ old('hero_title', $settings['hero_title'] ?? '') }}">
                                            @error('hero_title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                        </div>
                                        <div class="form-group">
                                            <label for="hero_subtitle">Sub-judul (Hero Subtitle)</label>
                                            <textarea name="hero_subtitle" class="form-control @error('hero_subtitle') is-invalid @enderror" rows="4">{{ old('hero_subtitle', $settings['hero_subtitle'] ?? '') }}</textarea>
                                            @error('hero_subtitle') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                        </div>
                                    </div>
                                    <div class="col-lg-5">
                                        <div class="form-group text-center">
                                            <label>Logo Sekolah</label>
                                            <div class="mb-2">
                                                <img id="logo-preview" src="{{ isset($settings['logo']) ? asset('storage/' . $settings['logo']) : 'https://via.placeholder.com/150' }}" alt="Pratinjau Logo" class="img-thumbnail" width="150" style="max-height: 150px; object-fit: contain;">
                                            </div>
                                            <div class="custom-file">
                                                <input type="file" name="logo" class="custom-file-input @error('logo') is-invalid @enderror" id="logo">
                                                <label class="custom-file-label" for="logo">Pilih logo baru...</label>
                                                @error('logo') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                            </div>
                                            <small class="form-text text-muted mt-2">Maks: 1MB. Kosongkan jika tidak ingin mengubah.</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="tab-pane fade" id="v-pills-kontak" role="tabpanel" aria-labelledby="v-pills-kontak-tab">
                        <div class="card card-light card-outline shadow-sm">
                            <div class="card-header">
                                <h3 class="card-title font-weight-bold">Informasi Kontak & Tautan Media Sosial</h3>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="alamat_sekolah">Alamat Sekolah</label>
                                            <textarea name="alamat_sekolah" class="form-control" rows="3" placeholder="Masukkan alamat lengkap sekolah">{{ old('alamat_sekolah', $settings['alamat_sekolah'] ?? '') }}</textarea>
                                        </div>
                                        <div class="form-group">
                                            <label for="email_sekolah">Email Sekolah</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-envelope"></i></span></div>
                                                <input type="email" name="email_sekolah" class="form-control" placeholder="contoh: info@sekolah.sch.id" value="{{ old('email_sekolah', $settings['email_sekolah'] ?? '') }}">
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label for="wa_sekolah">No. WhatsApp</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fab fa-whatsapp"></i></span></div>
                                                <input type="text" name="wa_sekolah" class="form-control" placeholder="contoh: 081234567890" value="{{ old('wa_sekolah', $settings['wa_sekolah'] ?? '') }}">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="link_instagram">Link Instagram</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fab fa-instagram"></i></span></div>
                                                <input type="url" name="link_instagram" class="form-control" placeholder="https://instagram.com/sekolah" value="{{ old('link_instagram', $settings['link_instagram'] ?? '') }}">
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label for="link_facebook">Link Facebook</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fab fa-facebook"></i></span></div>
                                                <input type="url" name="link_facebook" class="form-control" placeholder="https://facebook.com/sekolah" value="{{ old('link_facebook', $settings['link_facebook'] ?? '') }}">
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label for="link_youtube">Link YouTube</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fab fa-youtube"></i></span></div>
                                                <input type="url" name="link_youtube" class="form-control" placeholder="https://youtube.com/c/sekolah" value="{{ old('link_youtube', $settings['link_youtube'] ?? '') }}">
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label for="link_tiktok">Link TikTok</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fab fa-tiktok"></i></span></div>
                                                <input type="url" name="link_tiktok" class="form-control" placeholder="https://tiktok.com/@sekolah" value="{{ old('link_tiktok', $settings['link_tiktok'] ?? '') }}">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="v-pills-countdown" role="tabpanel" aria-labelledby="v-pills-countdown-tab">
                        <div class="card card-light card-outline shadow-sm">
                            <div class="card-header"><h3 class="card-title font-weight-bold">Waktu Mundur Pendaftaran</h3></div>
                            <div class="card-body">
                                <p class="text-muted">Tentukan batas akhir pendaftaran yang akan ditampilkan sebagai hitung mundur di halaman depan.</p>
                                <div class="form-group">
                                    <label for="countdown_date_picker">Tanggal & Waktu Penutupan</label>
                                    <div class="input-group date" id="countdown_date_picker" data-target-input="nearest">
                                        <input type="text" name="countdown_date" class="form-control datetimepicker-input @error('countdown_date') is-invalid @enderror" data-target="#countdown_date_picker" value="{{ old('countdown_date', $settings['countdown_date'] ?? '') }}">
                                        <div class="input-group-append" data-target="#countdown_date_picker" data-toggle="datetimepicker">
                                            <div class="input-group-text"><i class="fa fa-calendar-alt"></i></div>
                                        </div>
                                    </div>
                                    @error('countdown_date') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="v-pills-simpan" role="tabpanel" aria-labelledby="v-pills-simpan-tab">
                        <div class="card card-light card-outline shadow-sm">
                            <div class="card-body text-center">
                                <i class="fas fa-info-circle fa-3x text-primary mb-3"></i>
                                <h4 class="font-weight-bold">Konfirmasi Perubahan</h4>
                                <p class="text-muted mx-auto" style="max-width: 400px;">
                                    Anda akan menyimpan semua perubahan yang dibuat di semua bagian. Pastikan data yang Anda masukkan sudah benar.
                                </p>
                                <button type="submit" class="btn btn-primary btn-lg mt-3">
                                    <i class="fas fa-save mr-2"></i>Ya, Simpan Semua Perubahan
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@stop

@push('js')
    {{-- Dependensi & Plugin Date/Time Picker (Tempus Dominus) --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/locale/id.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/tempusdominus-bootstrap-4/5.39.0/js/tempusdominus-bootstrap-4.min.js"></script>

    <script>
        $(function () { // Shorthand for $(document).ready(function() {
            // Aktifkan tooltip Bootstrap
            $('[data-toggle="tooltip"]').tooltip();

            // Script untuk menampilkan nama file pada custom file input
            $('.custom-file-input').on('change', function() {
                let fileName = $(this).val().split('\\').pop();
                $(this).next('.custom-file-label').addClass("selected").html(fileName || 'Pilih logo baru...');
            });

            // Script untuk pratinjau gambar logo
            $('#logo').on('change', function(event) {
                if (event.target.files && event.target.files[0]) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        $('#logo-preview').attr('src', e.target.result);
                    }
                    reader.readAsDataURL(event.target.files[0]);
                }
            });

            // Inisialisasi Tempus Dominus Date/Time Picker
            $('#countdown_date_picker').datetimepicker({
                icons: { time: 'far fa-clock', date: 'far fa-calendar-alt', up: 'fas fa-arrow-up', down: 'fas fa-arrow-down', previous: 'fas fa-chevron-left', next: 'fas fa-chevron-right', today: 'far fa-calendar-check', clear: 'far fa-trash-alt', close: 'fas fa-times' },
                locale: 'id',
                format: 'YYYY-MM-DD HH:mm:ss',
                sideBySide: true,
                buttons: { showToday: true, showClear: true, showClose: true }
            });
        });
    </script>
@endpush