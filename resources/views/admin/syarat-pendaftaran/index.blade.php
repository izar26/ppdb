@extends('adminlte::page')
@section('title', 'Kelola Syarat Pendaftaran')
@section('content_header')
    <h1>Kelola Syarat Pendaftaran</h1>
@stop

@section('content')
    <div class="row">
        {{-- KOLOM KIRI: FORMULIR --}}
        <div class="col-md-4">
            <div class="card card-primary">
                <div class="card-header">
                    <h3 class="card-title">{{ isset($syaratToEdit) ? 'Edit Syarat' : 'Tambah Syarat Baru' }}</h3>
                </div>
                
                @if($tapelAktif)
                    <form action="{{ isset($syaratToEdit) ? route('admin.syarat-pendaftaran.update', $syaratToEdit->id) : route('admin.syarat-pendaftaran.store') }}" method="POST">
                        @csrf
                        @if(isset($syaratToEdit))
                            @method('PUT')
                        @endif

                        <div class="card-body">
                            <div class="form-group">
                                <label>Tahun Pendaftaran PPDB</label>
                                <input type="hidden" name="tapel_id" value="{{ $tapelAktif->id }}">
                                <input type="text" class="form-control" value="{{ $tapelAktif->nama }}" disabled>
                            </div>
                            <div class="form-group">
                                <label for="jalur_id">Jalur</label>
                                <select name="jalur_id" id="jalur_id" class="form-control @error('jalur_id') is-invalid @enderror" required>
                                    <option value="">-- Pilih Jalur --</option>
                                    @foreach($jalurs as $jalur)
                                    <option value="{{ $jalur->id }}" {{ old('jalur_id', $syaratToEdit->jalur_id ?? '') == $jalur->id ? 'selected' : '' }}>
                                        {{ $jalur->nama }}
                                    </option>
                                    @endforeach
                                </select>
                                @error('jalur_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="form-group">
                                <label for="syarat">Syarat</label>
                                <input type="text" name="syarat" class="form-control @error('syarat') is-invalid @enderror" id="syarat" value="{{ old('syarat', $syaratToEdit->syarat ?? '') }}" placeholder="Contoh: Photo Copy KK" required>
                                @error('syarat')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <div class="card-footer">
                            <button type="submit" class="btn btn-primary">{{ isset($syaratToEdit) ? 'Update' : 'Simpan' }}</button>
                            @if(isset($syaratToEdit))
                                <a href="{{ route('admin.syarat-pendaftaran.index') }}" class="btn btn-secondary">Batal</a>
                            @endif
                        </div>
                    </form>
                @else
                    <div class="card-body">
                        <div class="alert alert-warning">Tidak ada Tahun Pelajaran yang aktif.</div>
                    </div>
                @endif
            </div>
        </div>

        {{-- KOLOM KANAN: TABEL DATA --}}
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Daftar Syarat Pendaftaran</h3>
                </div>
                <div class="card-body table-responsive p-0">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Tahun Pelajaran</th>
                                <th>Nama Jalur</th>
                                <th>Nama Syarat</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($syarats as $syarat)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $syarat->tapel->nama ?? 'N/A' }}</td>
                                    <td>{{ $syarat->jalur->nama ?? 'N/A' }}</td>
                                    <td>{{ $syarat->syarat }}</td>
                                    <td>
                                        <a href="{{ route('admin.syarat-pendaftaran.index', ['action' => 'edit', 'id' => $syarat->id]) }}" class="btn btn-info btn-xs">Edit</a>
                                        <form action="{{ route('admin.syarat-pendaftaran.destroy', $syarat->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Anda yakin?');">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-xs">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-center">Belum ada data.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@stop