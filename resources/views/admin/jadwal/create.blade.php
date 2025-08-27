{{-- ================================================================== --}}
{{-- === File: resources/views/admin/jadwal/create.blade.php (Dipercantik) === --}}
{{-- ================================================================== --}}

@extends('adminlte::page')

@section('title', 'Tambah Jadwal Baru')

@section('content_header')
    <h1>Tambah Jadwal Baru</h1>
@stop

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ route('admin.jadwal.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="urutan">Urutan Tampil</label>
                <input type="number" name="urutan" class="form-control @error('urutan') is-invalid @enderror" id="urutan" value="{{ old('urutan') }}" placeholder="Contoh: 1">
                @error('urutan') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="form-group">
                <label for="tanggal">Tanggal</label>
                <input type="text" name="tanggal" class="form-control @error('tanggal') is-invalid @enderror" id="tanggal" value="{{ old('tanggal') }}" placeholder="Contoh: 1 - 20 Agustus 2026">
                @error('tanggal') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="form-group">
                <label for="judul">Judul Kegiatan</label>
                <input type="text" name="judul" class="form-control @error('judul') is-invalid @enderror" id="judul" value="{{ old('judul') }}" placeholder="Contoh: Pendaftaran & Pengisian Formulir Online">
                @error('judul') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="form-group">
                <label for="deskripsi">Deskripsi Singkat</label>
                <textarea name="deskripsi" class="form-control @error('deskripsi') is-invalid @enderror" id="deskripsi" rows="3">{{ old('deskripsi') }}</textarea>
                @error('deskripsi') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('admin.jadwal.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@stop