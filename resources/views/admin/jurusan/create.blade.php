@extends('adminlte::page')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-8">
            <h2>Tambah Jurusan Baru</h2>
            <hr>
            <form action="{{ route('admin.jurusan.store') }}" method="POST">
                @csrf
                <div class="form-group mb-3">
                    <label for="nama_jurusan">Nama Jurusan</label>
                    <input type="text" name="nama_jurusan" class="form-control @error('nama_jurusan') is-invalid @enderror" value="{{ old('nama_jurusan') }}" required>
                    @error('nama_jurusan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group mb-3">
                    <label for="keterangan">Keterangan (Opsional)</label>
                    <textarea name="keterangan" class="form-control">{{ old('keterangan') }}</textarea>
                </div>
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('admin.jurusan.index') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</div>
@endsection