{{-- resources/views/siswa/dashboard.blade.php --}}
@extends('adminlte::page')

@section('title', 'Dasbor Siswa')

@section('content_header')
    <h1>Dasbor Siswa, {{ Auth::user()->name }}</h1>
@stop

@section('content')
    <div class="row">
        <div class="col-md-8">
            <div class="card card-primary card-outline">
                <div class="card-body">
                    <h5 class="card-title"><strong>Informasi Pendaftaran Anda</strong></h5>
                    <p class="card-text mt-3">
                        Berikut adalah ringkasan data dan status pendaftaran Anda.
                    </p>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">
                            <b>Nomor Pendaftaran:</b> <span class="float-right">{{ $pendaftaran->nomor_resi }}</span>
                        </li>
                        <li class="list-group-item">
                            <b>NISN:</b> <span class="float-right">{{ $pendaftaran->nisn }}</span>
                        </li>
                        <li class="list-group-item">
                            <b>Jurusan Pilihan:</b> <span class="float-right">{{ $pendaftaran->jurusan->nama_jurusan ?? 'N/A' }}</span>
                        </li>
                    </ul>
                    <a href="{{ route('siswa.dokumen.index') }}" class="btn btn-primary mt-3">
                        <i class="fas fa-file-upload"></i> Lengkapi Dokumen Persyaratan
                    </a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            {{-- Kartu Status Pendaftaran --}}
            @php
                $statusInfo = [
                    'pending' => ['class' => 'secondary', 'icon' => 'fas fa-clock', 'text' => 'Pending'],
                    'diverifikasi' => ['class' => 'info', 'icon' => 'fas fa-search', 'text' => 'Diverifikasi'],
                    'lulus' => ['class' => 'success', 'icon' => 'fas fa-check-circle', 'text' => 'Lulus Seleksi'],
                    'tidak_lulus' => ['class' => 'danger', 'icon' => 'fas fa-times-circle', 'text' => 'Tidak Lulus'],
                ][$pendaftaran->status] ?? ['class' => 'light', 'icon' => 'fas fa-question-circle', 'text' => 'Unknown'];
            @endphp
            <div class="small-box bg-{{ $statusInfo['class'] }}">
                <div class="inner">
                    <h3>Status</h3>
                    <p>{{ $statusInfo['text'] }}</p>
                </div>
                <div class="icon">
                    <i class="{{ $statusInfo['icon'] }}"></i>
                </div>
                <span class="small-box-footer">
                    Status terakhir pendaftaran Anda
                </span>
            </div>
        </div>
    </div>
@stop