@extends('adminlte::page')

@section('title', 'Kelola Kuota PPDB')

@section('content_header')
    <h1>Kelola Kuota PPDB</h1>
@stop

@section('content')
    <div class="row">
        {{-- KOLOM KIRI: FORMULIR TAMBAH / EDIT --}}
<div class="col-md-4">
    <div class="card card-primary">
        <div class="card-header">
            <h3 class="card-title">{{ isset($quotaToEdit) ? 'Edit Kuota' : 'Tambah Kuota Baru' }}</h3>
        </div>
        
        {{-- Logika untuk menentukan tapel mana yang akan digunakan di form --}}
        @php
            // Jika mode edit, gunakan tapel dari data kuota. Jika mode tambah, gunakan tapel yang aktif.
            $formTapel = isset($quotaToEdit) ? $quotaToEdit->tapel : $tapelAktif;
        @endphp

        {{-- Cek apakah ada tahun pelajaran yang bisa digunakan (baik untuk edit maupun tambah) --}}
        @if($formTapel)
            <form action="{{ isset($quotaToEdit) ? route('admin.ppdb-quota.update', $quotaToEdit->id) : route('admin.ppdb-quota.store') }}" method="POST">
                @csrf
                @if(isset($quotaToEdit))
                    @method('PUT')
                @endif

                <div class="card-body">
                    @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible">
                         <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                        <h5><i class="icon fas fa-ban"></i> Terjadi Kesalahan!</h5>
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                    {{-- Input Tahun Pelajaran (Disabled) --}}
                    <div class="form-group">
                        <label for="tapel_id">Tahun Pelajaran</label>
                        {{-- Input tersembunyi ini akan mengirim ID yang benar --}}
                        <input type="hidden" name="tapel_id" value="{{ $formTapel->id }}">
                        {{-- Input teks ini hanya untuk tampilan dan tidak bisa diubah --}}
                        <input type="text" class="form-control" id="tapel_display" value="{{ $formTapel->nama }}" disabled>
                    </div>

                    {{-- Dropdown Jurusan --}}
                    <div class="form-group">
                        <label for="keahlian_id">Jurusan (Program Keahlian)</label>
                        <select name="keahlian_id" id="keahlian_id" class="form-control @error('keahlian_id') is-invalid @enderror" required>
                            <option value="">-- Pilih Jurusan --</option>
                            @foreach($jurusans as $jurusan)
                            <option value="{{ $jurusan->id }}" {{ old('keahlian_id', $quotaToEdit->keahlian_id ?? '') == $jurusan->id ? 'selected' : '' }}>
                                {{ $jurusan->keterangan }}
                            </option>
                            @endforeach
                        </select>
                        @error('keahlian_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    {{-- Input Jumlah Kelas --}}
                    <div class="form-group">
                        <label for="jumlah_kelas">Jumlah Kelas</label>
                        <input type="number" name="jumlah_kelas" class="form-control @error('jumlah_kelas') is-invalid @enderror" id="jumlah_kelas" value="{{ old('jumlah_kelas', $quotaToEdit->jumlah_kelas ?? '') }}" required>
                        @error('jumlah_kelas')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    {{-- Input Total Kuota --}}
                    <div class="form-group">
                        <label for="quota">Total Kuota Siswa</label>
                        <input type="number" name="quota" class="form-control @error('quota') is-invalid @enderror" id="quota" value="{{ old('quota', $quotaToEdit->quota ?? '') }}" required>
                        @error('quota')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="card-footer">
                    <button type="submit" class="btn btn-primary">{{ isset($quotaToEdit) ? 'Update' : 'Simpan' }}</button>
                    @if(isset($quotaToEdit))
                        <a href="{{ route('admin.ppdb-quota.index') }}" class="btn btn-secondary">Batal</a>
                    @endif
                </div>
            </form>
        @else
            {{-- Pesan ini hanya akan muncul saat mode tambah JIKA tidak ada tapel aktif --}}
            <div class="card-body">
                <div class="alert alert-warning">
                    <h5><i class="icon fas fa-exclamation-triangle"></i> Perhatian!</h5>
                    Tidak ada Tahun Pelajaran yang aktif. Silakan aktifkan satu terlebih dahulu untuk bisa menambah kuota baru.
                </div>
            </div>
        @endif
    </div>
</div>

        {{-- KOLOM KANAN: TABEL DATA --}}
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Daftar Kuota per Jurusan</h3>
                </div>
                <div class="card-body table-responsive p-0">
                    @if(session('success'))
                        <div class="alert alert-success m-3">{{ session('success') }}</div>
                    @endif
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Tahun Pelajaran</th>
                                <th>Nama Jurusan</th>
                                <th>Jml. Kelas</th>
                                <th>Kuota</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($quotas as $quota)
                                <tr>
                                    <td>{{ $quota->tapel->nama ?? 'N/A' }}</td>
                                    <td>{{ $quota->jurusan->keterangan ?? 'N/A' }}</td>
                                    <td>{{ $quota->jumlah_kelas }}</td>
                                    <td>{{ $quota->quota }}</td>
                                    <td>
                                        <a href="{{ route('admin.ppdb-quota.index', ['action' => 'edit', 'id' => $quota->id]) }}" class="btn btn-info btn-xs">Edit</a>
                                        <form action="{{ route('admin.ppdb-quota.destroy', $quota) }}" method="POST" class="d-inline" onsubmit="return confirm('Anda yakin?');">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-xs">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-center">Belum ada data kuota.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@stop