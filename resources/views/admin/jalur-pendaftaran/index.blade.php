@extends('adminlte::page')

@section('title', 'Kelola Jalur Pendaftaran')

@section('content_header')
    <h1>Kelola Jalur Pendaftaran</h1>
@stop

@section('content')
    <div class="row">
        {{-- KOLOM KIRI: FORMULIR TAMBAH / EDIT --}}
        <div class="col-md-4">
            {{-- Card akan berubah judul dan action-nya tergantung kondisi --}}
            <div class="card card-primary">
                <div class="card-header">
                    <h3 class="card-title">{{ isset($jalurToEdit) ? 'Edit Jalur Pendaftaran' : 'Tambah Jalur Baru' }}</h3>
                </div>
                
                {{-- Form action akan dinamis --}}
                <form action="{{ isset($jalurToEdit) ? route('admin.jalur-pendaftaran.update', $jalurToEdit->id) : route('admin.jalur-pendaftaran.store') }}" method="POST">
                    @csrf
                    {{-- Jika ini mode edit, tambahkan method PUT --}}
                    @if(isset($jalurToEdit))
                        @method('PUT')
                    @endif

                    <div class="card-body">
                        <div class="form-group">
                            <label for="kode">Kode Jalur</label>
                            {{-- `old()` akan menangani data lama jika validasi gagal --}}
                            {{-- `?? ''` akan menangani saat membuat data baru --}}
                            <input type="text" name="kode" class="form-control @error('kode') is-invalid @enderror" id="kode" value="{{ old('kode', $jalurToEdit->kode ?? '') }}" required>
                            @error('kode')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="form-group">
                            <label for="nama">Nama Jalur</label>
                            <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror" id="nama" value="{{ old('nama', $jalurToEdit->nama ?? '') }}" required>
                            @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="form-group">
                            <label for="keterangan">Keterangan</label>
                            <textarea name="keterangan" class="form-control @error('keterangan') is-invalid @enderror" id="keterangan" rows="4">{{ old('keterangan', $jalurToEdit->keterangan ?? '') }}</textarea>
                            @error('keterangan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="form-group">
                            <label for="status">Status</label>
                            <select name="status" id="status" class="form-control @error('status') is-invalid @enderror" required>
                                {{-- `?? 1` membuat default status 'Aktif' saat membuat baru --}}
                                <option value="1" {{ old('status', $jalurToEdit->status ?? 1) == 1 ? 'selected' : '' }}>Aktif</option>
                                <option value="0" {{ old('status', $jalurToEdit->status ?? 1) == 0 ? 'selected' : '' }}>Tidak Aktif</option>
                            </select>
                            @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary">{{ isset($jalurToEdit) ? 'Update' : 'Simpan' }}</button>
                        {{-- Tampilkan tombol Batal hanya jika sedang mode edit --}}
                        @if(isset($jalurToEdit))
                            <a href="{{ route('admin.jalur-pendaftaran.index') }}" class="btn btn-secondary">Batal</a>
                        @endif
                    </div>
                </form>
            </div>
        </div>

        {{-- KOLOM KANAN: TABEL DATA --}}
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Daftar Jalur</h3>
                </div>
                <div class="card-body table-responsive p-0">
                    @if(session('success'))
                        <div class="alert alert-success m-3">{{ session('success') }}</div>
                    @endif
                    <table class="table table-hover text-nowrap">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Kode</th>
                                <th>Nama Jalur</th>
                                <th>Status</th>
                                <th style="width: 120px">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($jalurs as $jalur)
                                <tr>
                                    <td>{{ $jalur->id }}</td>
                                    <td>{{ $jalur->kode }}</td>
                                    <td>{{ $jalur->nama }}</td>
                                    <td>
    <form action="{{ route('admin.jalur-pendaftaran.toggleStatus', $jalur) }}" method="POST">
        @csrf
        @method('PATCH')
        <button type="submit" class="btn btn-xs badge badge-{{ $jalur->status ? 'success' : 'danger' }}" >
            {{ $jalur->status ? 'Aktif' : 'Tidak Aktif' }}
        </button>
    </form>
</td>
                                    <td>
                                        {{-- Tombol Edit sekarang mengarah ke halaman index dengan parameter --}}
                                        <a href="{{ route('admin.jalur-pendaftaran.index', ['action' => 'edit', 'id' => $jalur->id]) }}" class="btn btn-info btn-xs">Edit</a>
                                        <form action="{{ route('admin.jalur-pendaftaran.destroy', $jalur->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Anda yakin ingin menghapus data ini?');">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-xs">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center">Tidak ada data.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@stop