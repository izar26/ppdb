@extends('adminlte::page')

@section('title', 'Laporan Pendaftaran')

@section('content_header')
    <h1>Laporan Pendaftaran</h1>
@stop

@section('content')

@if(!$tapelAktif)
    <div class="alert alert-warning">
        Tidak ada Tahun Pelajaran yang aktif. Laporan tidak dapat ditampilkan.
    </div>
@else
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Laporan untuk Tahun Pelajaran Aktif: <strong>{{ $tapelAktif->nama }}</strong></h3>
            <div class="card-tools">
                {{-- <<< TOMBOL CETAK DITAMBAHKAN DI SINI >>> --}}
                <button onclick="window.print();" class="btn btn-default">
                    <i class="fas fa-print"></i> Cetak Laporan
                </button>
            </div>
        </div>
        <div class="card-body">
            {{-- Statistik Utama --}}
            <div class="row">
                <div class="col-lg-4 col-6">
                    <div class="small-box bg-info">
                        <div class="inner">
                            <h3>{{ $data['totalPendaftar'] ?? 0 }}</h3>
                            <p>Total Pendaftaran</p>
                        </div>
                        <div class="icon"><i class="fas fa-users"></i></div>
                    </div>
                </div>
                <div class="col-lg-4 col-6">
                    <div class="small-box bg-primary">
                        <div class="inner">
                            <h3>{{ $data['jumlahLaki'] ?? 0 }}</h3>
                            <p>Jumlah Pendaftar Laki-laki</p>
                        </div>
                        <div class="icon"><i class="fas fa-male"></i></div>
                    </div>
                </div>
                <div class="col-lg-4 col-6">
                    <div class="small-box bg-pink">
                        <div class="inner">
                            <h3>{{ $data['jumlahPerempuan'] ?? 0 }}</h3>
                            <p>Jumlah Pendaftar Perempuan</p>
                        </div>
                        <div class="icon"><i class="fas fa-female"></i></div>
                    </div>
                </div>
            </div>

            {{-- Laporan Detail --}}
            <div class="row">
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-header"><h3 class="card-title">Pendaftar per Jalur</h3></div>
                        <div class="card-body p-0">
                            <table class="table table-striped">
                                <tbody>
                                    @forelse($data['laporanPerJalur'] as $item)
                                    <tr>
                                        <td>{{ $item->nama_jalur }}</td>
                                        <td class="text-right"><span class="badge bg-primary">{{ $item->jumlah }}</span></td>
                                    </tr>
                                    @empty
                                    <tr><td>Tidak ada data.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-header"><h3 class="card-title">Pendaftar per Jurusan</h3></div>
                        <div class="card-body p-0">
                            <table class="table table-striped">
                                <tbody>
                                    @forelse($data['laporanPerJurusan'] as $item)
                                    <tr>
                                        <td>{{ $item->nama_jurusan }}</td>
                                        <td class="text-right"><span class="badge bg-info">{{ $item->jumlah }}</span></td>
                                    </tr>
                                    @empty
                                    <tr><td>Tidak ada data.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card">
                        {{-- Judul kartu sesuai permintaan Anda --}}
                        <div class="card-header"><h3 class="card-title">Siswa yang Sudah Registrasi per Jurusan</h3></div>
                        <div class="card-body p-0">
                             <table class="table table-striped">
                                <tbody>
                                    @forelse($data['laporanPesertaDidik'] as $item)
                                    <tr>
                                        <td>{{ $item->nama_jurusan }}</td>
                                        <td class="text-right"><span class="badge bg-success">{{ $item->jumlah }}</span></td>
                                    </tr>
                                    @empty
                                    <tr><td>Tidak ada data.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endif

@stop

{{-- <<< CSS UNTUK PRINT DITAMBAHKAN DI SINI >>> --}}
@push('css')
<style>
    @media print {
        /* Sembunyikan elemen yang tidak perlu */
        .main-sidebar, 
        .main-header, 
        .content-header, 
        .main-footer, 
        .card-tools {
            display: none !important;
        }

        /* Atur agar konten memenuhi halaman cetak */
        .content-wrapper {
            margin-left: 0 !important;
            padding: 0 !important;
        }

        .card {
            border: 1px solid #dee2e6 !important;
            box-shadow: none !important;
            page-break-inside: avoid; /* Mencegah card terpotong di antara halaman */
        }
        
        body {
            font-size: 11pt; /* Ukuran font yang lebih ideal untuk cetak */
        }

        /* --- PERBAIKAN UNTUK KOTAK STATISTIK (small-box) --- */
        .row {
            display: block !important; /* Ubah flexbox menjadi block saat print */
        }
        .col-lg-4, .col-md-4 {
            width: 100% !important; /* Buat setiap kolom memenuhi lebar halaman */
            float: none !important;
            display: block !important;
        }
        
        .small-box {
            background-color: #f8f9fa !important; /* Beri warna latar abu-abu terang */
            color: #000 !important; /* Pastikan teks berwarna hitam */
            border: 1px solid #ccc;
            margin-bottom: 15px;
            box-shadow: none;
        }
        
        .small-box .icon {
            display: none; /* Sembunyikan ikon besar di belakang */
        }

        .small-box h3, .small-box p {
            color: #000 !important; /* Paksa teks menjadi hitam */
        }
        
        .badge {
            border: 1px solid #666; /* Beri border pada badge agar terlihat */
        }

        /* Pastikan link tidak berwarna biru dan bergaris bawah */
        a {
            color: inherit !important;
            text-decoration: none !important;
        }
    }
</style>
@endpush