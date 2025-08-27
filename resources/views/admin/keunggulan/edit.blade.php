{{-- File: resources/views/admin/keunggulan/edit.blade.php --}}

@extends('adminlte::page')

@section('title', 'Edit Keunggulan')

@section('content_header')
    <h1>Edit Keunggulan</h1>
@stop

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ route('admin.keunggulan.update', $keunggulan->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label for="urutan">Urutan Tampil</label>
                <input type="number" name="urutan" class="form-control @error('urutan') is-invalid @enderror" id="urutan" value="{{ old('urutan', $keunggulan->urutan) }}">
                @error('urutan') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="form-group">
                <label for="icon">Ikon (Font Awesome)</label>
                <input type="text" name="icon" class="form-control @error('icon') is-invalid @enderror" id="icon" value="{{ old('icon', $keunggulan->icon) }}" placeholder="Contoh: fas fa-star">
                <small class="form-text text-muted">Gunakan class dari Font Awesome 5. Contoh: fas fa-book, fas fa-users.</small>
                @error('icon') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="form-group">
                <label for="judul">Judul Keunggulan</label>
                <input type="text" name="judul" class="form-control @error('judul') is-invalid @enderror" id="judul" value="{{ old('judul', $keunggulan->judul) }}">
                @error('judul') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="form-group">
                <label for="deskripsi">Deskripsi</label>
                <textarea name="deskripsi" class="form-control @error('deskripsi') is-invalid @enderror" id="deskripsi" rows="3">{{ old('deskripsi', $keunggulan->deskripsi) }}</textarea>
                @error('deskripsi') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <button type="submit" class="btn btn-primary">Update</button>
            <a href="{{ route('admin.keunggulan.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@stop