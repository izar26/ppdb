{{-- File: resources/views/admin/faq/edit.blade.php --}}

@extends('adminlte::page')

@section('title', 'Edit FAQ')

@section('content_header')
    <h1>Edit FAQ</h1>
@stop

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ route('admin.faq.update', $faq->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label for="urutan">Urutan Tampil</label>
                <input type="number" name="urutan" class="form-control @error('urutan') is-invalid @enderror" id="urutan" value="{{ old('urutan', $faq->urutan) }}">
                @error('urutan') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="form-group">
                <label for="pertanyaan">Pertanyaan</label>
                <textarea name="pertanyaan" class="form-control @error('pertanyaan') is-invalid @enderror" id="pertanyaan" rows="3">{{ old('pertanyaan', $faq->pertanyaan) }}</textarea>
                @error('pertanyaan') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="form-group">
                <label for="jawaban">Jawaban</label>
                <textarea name="jawaban" class="form-control @error('jawaban') is-invalid @enderror" id="jawaban" rows="5">{{ old('jawaban', $faq->jawaban) }}</textarea>
                @error('jawaban') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <button type="submit" class="btn btn-primary">Update</button>
            <a href="{{ route('admin.faq.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@stop
