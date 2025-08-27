@extends('adminlte::page')

@section('title', 'Kelola Slider')

@section('content_header')
    <h1>Kelola Gambar Slider</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Daftar Gambar</h3>
            <div class="card-tools">
                {{-- Tombol untuk memicu modal tambah --}}
                <button type="button" class="btn btn-primary btn-sm" id="addButton">
                    <i class="fas fa-plus"></i> Tambah Gambar
                </button>
            </div>
        </div>
        <div class="card-body">
            {{-- Notifikasi Sukses --}}
             @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif

            {{-- Tabel Data Slider --}}
            <table class="table table-bordered table-hover" id="slider-table">
                <thead>
                    <tr>
                        <th style="width: 150px">Gambar</th>
                        <th>Judul</th>
                        <th>Keterangan</th>
                        <th style="width: 150px">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($sliders as $slider)
                    <tr>
                        <td>
                            {{-- Pastikan menggunakan Storage::url() untuk path gambar --}}
                            <img src="{{ Storage::url($slider->image_path) }}" alt="{{ $slider->title }}" class="img-thumbnail" width="150">
                        </td>
                        <td>{{ $slider->title }}</td>
                        <td>{{ $slider->caption }}</td>
                        <td>
                            <button class="btn btn-xs btn-info editButton" data-id="{{ $slider->id }}">Edit</button>
                            <form action="{{ route('admin.slider.destroy', $slider->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-xs btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- ================================================================================================================== -->
    <!-- Modal untuk Tambah dan Edit Slider -->
    <!-- ================================================================================================================== -->
    <div class="modal fade" id="sliderModal" tabindex="-1" role="dialog" aria-labelledby="sliderModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="sliderModalLabel">Tambah Gambar</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="sliderForm" method="POST" action="" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        {{-- Field ini akan diubah oleh JavaScript untuk menentukan method (POST/PUT) --}}
                        <input type="hidden" name="_method" id="methodField" value="POST">

                        <div class="form-group">
                            <label for="title">Judul (Opsional)</label>
                            <input type="text" name="title" id="title" class="form-control">
                        </div>
                        <div class="form-group">
                            <label for="caption">Keterangan (Opsional)</label>
                            <textarea name="caption" id="caption" class="form-control"></textarea>
                        </div>
                        <div class="form-group">
                            <label for="image">File Gambar</label>
                            <input type="file" name="image" id="image" class="form-control-file">
                            <small id="imageHelp" class="form-text text-muted">Kosongkan jika tidak ingin mengubah gambar saat edit.</small>
                        </div>
                        {{-- Container untuk menampilkan gambar saat ini (hanya saat edit) --}}
                        <div id="current-image-container" class="form-group" style="display: none;">
                            <label>Gambar Saat Ini:</label><br>
                            <img id="current-image" src="" alt="Gambar saat ini" class="img-thumbnail" width="150">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@stop


{{-- Perubahan: Menggunakan @push('js') daripada @section('js') untuk memastikan skrip dimuat setelah jQuery --}}
@push('js')
<script>
$(document).ready(function() {
    // === LOGIKA UNTUK TOMBOL TAMBAH ===
    $('#addButton').click(function() {
        // Reset form, set judul modal, dan siapkan untuk mode 'tambah'
        $('#sliderForm').trigger("reset");
        $('#sliderModalLabel').text("Tambah Gambar Baru");
        $('#sliderForm').attr('action', "{{ route('admin.slider.store') }}");
        $('#methodField').val('POST');
        $('#current-image-container').hide(); // Sembunyikan preview gambar
        $('#imageHelp').text('File gambar wajib diisi.'); // Ubah teks bantuan
        $('#image').prop('required', true); // Buat input file wajib diisi
        $('#sliderModal').modal('show');
    });

    // === LOGIKA UNTUK TOMBOL EDIT ===
    $('#slider-table').on('click', '.editButton', function() {
        var id = $(this).data('id');
        var url = "{{ url('admin/slider') }}/" + id;

        // Ambil data dari server menggunakan AJAX
        $.get(url, function(data) {
            // Isi form di modal dengan data yang diterima
            $('#sliderModalLabel').text("Edit Gambar Slider");
            $('#sliderForm').attr('action', "{{ url('admin/slider') }}/" + id);
            $('#methodField').val('PUT'); // Penting untuk method update
            $('#title').val(data.title);
            $('#caption').val(data.caption);
            $('#image').prop('required', false); // Buat input file tidak wajib saat edit
            $('#imageHelp').text('Kosongkan jika tidak ingin mengubah gambar saat edit.'); // Ubah teks bantuan

            // Tampilkan gambar saat ini jika ada
            if(data.image_path) {
                // Pastikan path diganti dengan benar untuk URL publik
                var imageUrl = "{{ Storage::url('') }}" + data.image_path.replace('public/', '');
                $('#current-image').attr('src', imageUrl);
                $('#current-image-container').show();
            } else {
                $('#current-image-container').hide();
            }
            
            $('#sliderModal').modal('show');
        });
    });
});
</script>
@endpush
