@extends('adminlte::page')

@section('title', 'Tambah Alur Baru')

@section('content_header')
    <h1>Tambah Alur Pendaftaran Baru</h1>
@stop

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ route('admin.alur.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="order">Nomor Urut</label>
                <input type="number" name="order" class="form-control" id="order" placeholder="Contoh: 1" required>
            </div>
            <div class="form-group">
                <label for="title">Judul</label>
                <input type="text" name="title" class="form-control" id="title" placeholder="Contoh: 1. Buat Akun" required>
            </div>
            <div class="form-group">
                <label for="description">Deskripsi</label>
                <textarea name="description" class="form-control" id="description" rows="3" required></textarea>
            </div>
            <div class="form-group">
    <label for="icon">Kelas Ikon Font Awesome</label>
    <input type="text" name="icon" class="form-control" id="icon" 
           placeholder="Contoh: fas fa-user-graduate" required>
    <small class="form-text text-muted">
        Masukkan nama kelas dari <a href="https://fontawesome.com/search?m=free" target="_blank">Font Awesome</a>. Contoh: <code>fas fa-user-graduate</code>.
    </small>
</div>
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('admin.alur.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@stop