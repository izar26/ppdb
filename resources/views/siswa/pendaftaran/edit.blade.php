@extends('adminlte::page')

@section('title', 'Edit Data Pendaftaran')

@section('content_header')
    <h1>Lengkapi & Perbarui Formulir Pendaftaran</h1>
@stop

@section('content')
@if(session('success'))
        <div class="alert alert-success alert-dismissible">
            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
            <h5><i class="icon fas fa-check"></i> Berhasil!</h5>
            {{ session('success') }}
        </div>
    @endif
<div class="card card-primary">
    <div class="card-header">
        <h3 class="card-title">Formulir Perubahan Data</h3>
    </div>
    <form action="{{ route('siswa.pendaftaran.update') }}" method="POST">
        @csrf
        @method('PUT')

        <div class="card-body">
            @if ($errors->any())
                <div class="alert alert-danger">
                    <h6><i class="icon fas fa-ban"></i> Terjadi Kesalahan!</h6>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Data Pendaftaran (Bagian ini tidak bisa diubah siswa) --}}
            <fieldset class="border p-3 mb-3 bg-light">
                <legend class="w-auto px-2 h6">Info Pendaftaran (Tidak Dapat Diubah)</legend>
                <div class="row">
                    <div class="form-group col-md-4">
                        <label>Tahun Pelajaran</label>
                        <input type="text" class="form-control" value="{{ $pendaftaran->tapel->nama ?? 'N/A' }}" disabled>
                    </div>
                     <div class="form-group col-md-4">
                        <label>Nomor Urut</label>
                        <input type="text" class="form-control" value="{{ $pendaftaran->nomor_urut }}" disabled>
                    </div>
                    <div class="form-group col-md-4">
                        <label>Nomor Resi</label>
                        <input type="text" class="form-control" value="{{ $pendaftaran->nomor_resi }}" disabled>
                    </div>
                </div>
            </fieldset>

            {{-- Data Diri Siswa (Bisa diubah siswa) --}}
            <fieldset class="border p-3 mb-3">
                <legend class="w-auto px-2 h6">Data Diri Siswa</legend>
                <div class="row">
                    <div class="form-group col-md-6">
                        <label for="nama_lengkap">Nama Lengkap</label>
                        <input type="text" name="nama_lengkap" class="form-control" value="{{ old('nama_lengkap', $pendaftaran->nama_lengkap) }}" required>
                    </div>
                    <div class="form-group col-md-6">
                        <label for="nisn">NISN</label>
                        <input type="text" name="nisn" class="form-control" value="{{ old('nisn', $pendaftaran->nisn) }}" required>
                    </div>
                    <div class="form-group col-md-4">
                        <label for="tempat_lahir">Tempat Lahir</label>
                        <input type="text" name="tempat_lahir" class="form-control" value="{{ old('tempat_lahir', $pendaftaran->tempat_lahir) }}" required>
                    </div>
                    <div class="form-group col-md-4">
                        <label for="tanggal_lahir">Tanggal Lahir</label>
                        <input type="date" name="tanggal_lahir" class="form-control" value="{{ old('tanggal_lahir', $pendaftaran->tanggal_lahir) }}" required>
                    </div>
                    <div class="form-group col-md-4">
                        <label for="jenis_kelamin">Jenis Kelamin</label>
                        <select name="jenis_kelamin" id="jenis_kelamin" class="form-control" required>
                            <option value="Laki-laki" {{ old('jenis_kelamin', $pendaftaran->jenis_kelamin) == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="Perempuan" {{ old('jenis_kelamin', $pendaftaran->jenis_kelamin) == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                    </div>
                </div>
            </fieldset>

            {{-- Data Sekolah & Jurusan (Bisa diubah siswa) --}}
            <fieldset class="border p-3 mb-3">
                <legend class="w-auto px-2 h6">Asal Sekolah & Pilihan Jurusan</legend>
                <div class="row">
                    <div class="form-group col-md-4">
                        <label for="asal_sekolah">Asal Sekolah</label>
                        <input type="text" name="asal_sekolah" class="form-control" value="{{ old('asal_sekolah', $pendaftaran->asal_sekolah) }}" required>
                    </div>
                    <div class="form-group col-md-4">
                        <label for="jurusan_id">Pilihan Jurusan</label>
                        <select name="jurusan_id" id="jurusan_id" class="form-control" required>
                            @foreach($jurusans as $jurusan)
                            <option value="{{ $jurusan->id }}" {{ old('jurusan_id', $pendaftaran->jurusan_id) == $jurusan->id ? 'selected' : '' }}>{{ $jurusan->nama_jurusan }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group col-md-4">
                        <label for="jalur_id">Jalur Pendaftaran</label>
                        <select name="jalur_id" class="form-control">
                            <option value="">-- Pilih Jalur --</option>
                            @foreach($jalurs as $jalur)
                            <option value="{{ $jalur->id }}" {{ old('jalur_id', $pendaftaran->jalur_id) == $jalur->id ? 'selected' : '' }}>{{ $jalur->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </fieldset>
            
            {{-- Data Orang Tua & Alamat (Bisa diubah siswa) --}}
            <fieldset class="border p-3 mb-3">
                <legend class="w-auto px-2 h6">Data Orang Tua & Alamat</legend>
                <div class="row">
                     <div class="form-group col-md-6">
                        <label for="nama_ayah">Nama Ayah</label>
                        <input type="text" name="nama_ayah" class="form-control" value="{{ old('nama_ayah', $pendaftaran->nama_ayah) }}" required>
                    </div>
                    <div class="form-group col-md-6">
                        <label for="nama_ibu">Nama Ibu</label>
                        <input type="text" name="nama_ibu" class="form-control" value="{{ old('nama_ibu', $pendaftaran->nama_ibu) }}" required>
                    </div>
                     <div class="form-group col-md-12">
                        <label for="no_wa">No. WhatsApp</label>
                        <input type="text" name="no_wa" class="form-control" value="{{ old('no_wa', $pendaftaran->no_wa) }}" required>
                    </div>
                    <div class="form-group col-md-12">
                        <label for="alamat">Alamat (Jalan/Kampung)</label>
                        <textarea name="alamat" class="form-control" rows="2">{{ old('alamat', $pendaftaran->alamat) }}</textarea>
                    </div>
                    <div class="form-group col-md-6">
                        <label for="desa">Desa/Kelurahan</label>
                        <input type="text" name="desa" class="form-control" value="{{ old('desa', $pendaftaran->desa) }}">
                    </div>
                    <div class="form-group col-md-6">
                        <label for="kecamatan">Kecamatan</label>
                        <input type="text" name="kecamatan" class="form-control" value="{{ old('kecamatan', $pendaftaran->kecamatan) }}">
                    </div>
                    <div class="form-group col-md-4">
                        <label for="kabupaten">Kabupaten/Kota</label>
                        <input type="text" name="kabupaten" class="form-control" value="{{ old('kabupaten', $pendaftaran->kabupaten) }}">
                    </div>
                     <div class="form-group col-md-4">
                        <label for="provinsi">Provinsi</label>
                        <input type="text" name="provinsi" class="form-control" value="{{ old('provinsi', $pendaftaran->provinsi) }}">
                    </div>
                     <div class="form-group col-md-4">
                        <label for="kode_pos">Kode Pos</label>
                        <input type="text" name="kode_pos" class="form-control" value="{{ old('kode_pos', $pendaftaran->kode_pos) }}">
                    </div>
                </div>
            </fieldset>

        </div>
        <div class="card-footer">
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            {{-- <a href="{{ route('siswa.dashboard') }}" class="btn btn-secondary">Kembali ke Dasbor</a> --}}
        </div>
    </form>
</div>
@stop