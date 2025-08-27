{{-- File: resources/views/admin/faq/create.blade.php --}}

@extends('adminlte::page')

@section('title', 'Tambah FAQ')

@section('content_header')
    <h1>Tambah FAQ Baru</h1>
@stop

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ route('admin.faq.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="urutan">Urutan Tampil</label>
                <input type="number" name="urutan" class="form-control @error('urutan') is-invalid @enderror" id="urutan" value="{{ old('urutan') }}">
                @error('urutan') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="form-group">
                <label for="pertanyaan">Pertanyaan</label>
                <textarea name="pertanyaan" class="form-control @error('pertanyaan') is-invalid @enderror" id="pertanyaan" rows="3">{{ old('pertanyaan') }}</textarea>
                @error('pertanyaan') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="form-group">
                <label for="jawaban">Jawaban</label>
                <textarea name="jawaban" class="form-control @error('jawaban') is-invalid @enderror" id="jawaban" rows="5">{{ old('jawaban') }}</textarea>
                @error('jawaban') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('admin.faq.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@stop