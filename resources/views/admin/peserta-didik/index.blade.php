@extends('adminlte::page')
@section('title', 'Daftar Peserta Didik Baru')
@section('content_header')
    <h1>Daftar Peserta Didik Baru</h1>
@stop

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">
            Tahun Pendaftaran PPDB : 
            <span class="badge badge-success">{{ $tapelAktif->nama ?? 'Tidak Ada' }}</span>
        </h3>
        <div class="card-tools">
            {{-- Tombol export bisa ditambahkan di sini nanti --}}
        </div>
    </div>
    <div class="card-body table-responsive">
        <table id="table-peserta" class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nomor Resi</th>
                    <th>NIS</th>
                    <th>Tanggal Daftar</th>
                    <th>Nama Lengkap</th>
                    <th>L/P</th>
                    <th>Jurusan</th>
                    <th>Asal Sekolah</th>
                    <th>Penempatan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($pesertaDidik as $peserta)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $peserta->nomor_resi }}</td>
                        <td><strong>{{ $peserta->nis }}</strong></td>
                        <td>{{ \Carbon\Carbon::parse($peserta->tanggal_daftar)->format('d M Y') }}</td>
                        <td>{{ $peserta->nama_lengkap }}</td>
                        <td>{{ $peserta->jenis_kelamin == 'Laki-laki' ? 'L' : 'P' }}</td>
                        <td>{{ $peserta->jurusan->nama_jurusan ?? 'N/A' }}</td>
                        <td>{{ $peserta->asal_sekolah }}</td>
                        <td>
                            @if($peserta->penempatan)
                                <span class="badge badge-success">Sudah ditempatkan</span>
                            @else
                                <span class="badge badge-danger">Belum ditempatkan</span>
                            @endif
                        </td>
                        <td>
                            {{-- Tombol untuk aksi penempatan kelas akan kita buat di sini selanjutnya --}}
                            <button class="btn btn-primary btn-xs" disabled>Tempatkan Kelas</button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@stop

@push('js')
<script>
    $(document).ready(function() {
        $('#table-peserta').DataTable();
    });
</script>
@endpush