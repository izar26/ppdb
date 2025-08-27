@extends('adminlte::page')

@section('title', 'Upload Dokumen Persyaratan')

@section('content_header')
    <h1>Upload Dokumen Persyaratan</h1>
@stop

@section('content')
    <div class="row">
        {{-- Kolom Kiri: Form Upload --}}
        <div class="col-md-5">
            <div class="card card-primary">
                <div class="card-header"><h3 class="card-title">Formulir Upload</h3></div>
                <form action="{{ route('siswa.dokumen.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="card-body">
                        @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                        @endif
                        @if($errors->any())
                        <div class="alert alert-danger">
                            <ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                        </div>
                        @endif

                        <div class="form-group">
                            <label for="ppdb_syarat_id">Pilih Jenis Dokumen</label>
                            <select name="ppdb_syarat_id" id="ppdb_syarat_id" class="form-control" required>
                                <option value="">-- Pilih --</option>
                                @foreach($syaratWajib as $syarat)
                                    <option value="{{ $syarat->id }}">{{ $syarat->syarat }}</option>
                                @endforeach
                                <option value="lainnya">Lainnya...</option>
                            </select>
                        </div>

                        <div class="form-group" id="keterangan-wrapper" style="display: none;">
                            <label for="keterangan">Keterangan Dokumen</label>
                            <input type="text" name="keterangan" id="keterangan" class="form-control" placeholder="Contoh: Sertifikat Lomba Catur">
                        </div>

                        <div class="form-group">
                            <label for="dokumen_file">Pilih File</label>
                            <div class="input-group">
                                <div class="custom-file">
                                    <input type="file" class="custom-file-input" id="dokumen_file" name="dokumen_file" required>
                                    <label class="custom-file-label" for="dokumen_file">Pilih file...</label>
                                </div>
                            </div>
                            <small class="form-text text-muted">Format: PDF, JPG, PNG. Maksimal 2MB.</small>
                        </div>
                    </div>
                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary"><i class="fas fa-upload"></i> Upload Dokumen</button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Kolom Kanan: Daftar Dokumen --}}
<div class="col-md-7">
    <div class="card">
        <div class="card-header"><h3 class="card-title">Dokumen Terunggah</h3></div>
        <div class="card-body p-0">
            <ul class="list-group list-group-flush">
                @forelse($dokumenTerunggah as $dokumen)
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <div>
                            <i class="fas fa-check-circle text-success"></i>
                            <strong>{{ $dokumen->syarat->syarat ?? $dokumen->keterangan }}</strong>
                            <br>
                            <small class="text-muted">{{ $dokumen->nama_file }}</small>
                        </div>
                        <div class="d-flex">
                            <a href="{{ asset('storage/' . $dokumen->path_file) }}" target="_blank" class="btn btn-secondary btn-sm mr-2">
                                <i class="fas fa-eye"></i> Lihat
                            </a>
                            {{-- <<< FORM HAPUS DITAMBAHKAN DI SINI >>> --}}
                            <form action="{{ route('siswa.dokumen.destroy', $dokumen) }}" method="POST" onsubmit="return confirm('Anda yakin ingin menghapus dokumen ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">
                                    <i class="fas fa-trash"></i> Hapus
                                </button>
                            </form>
                        </div>
                    </li>
                @empty
                    <li class="list-group-item text-center text-muted">Belum ada dokumen yang diunggah.</li>
                @endforelse
            </ul>
        </div>
    </div>
</div>
    </div>
@stop

@push('js')
<script>
$(document).ready(function() {
    // Tampilkan nama file di input setelah dipilih
    $('.custom-file-input').on('change', function() {
        let fileName = $(this).val().split('\\').pop();
        $(this).next('.custom-file-label').addClass("selected").html(fileName);
    });

    // Tampilkan/sembunyikan input keterangan jika "Lainnya" dipilih
    $('#ppdb_syarat_id').on('change', function() {
        if ($(this).val() === 'lainnya') {
            $('#keterangan-wrapper').slideDown();
        } else {
            $('#keterangan-wrapper').slideUp();
        }
    });
});
</script>
@endpush