@extends('adminlte::page')
@section('title', 'Data Pendaftar')
@section('content_header')
    <h1>Data Calon Peserta Didik Baru</h1>
@stop

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Daftar Pendaftar</h3>
        <div class="card-tools">
            <a href="{{ route('admin.pendaftaran.create') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus"></i> Tambah Pendaftar
            </a>
        </div>
    </div>
    <div class="card-body table-responsive">
<table id="pendaftar-table" class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>No. Resi</th>
            <th>Nama Lengkap & Kontak</th>
            <th>Info Pendaftaran</th>
            <th>Syarat Terkumpul</th>
            <th>Keterangan Syarat</th> {{-- <<< KOLOM BARU >>> --}}
            <th>Status</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($pendaftarans as $pendaftaran)
            <tr>
                <td>{{ $pendaftaran->nomor_resi }}</td>
                <td>
                    <strong>{{ $pendaftaran->nama_lengkap }}</strong><br>
                    <small>NISN: {{ $pendaftaran->nisn }}</small><br>
                    <small>WA: {{ $pendaftaran->no_wa }}</small>
                </td>
                <td>
                    <small>
                        Tahun: {{ $pendaftaran->tapel->nama ?? 'N/A' }} <br>
                        Jalur: {{ $pendaftaran->jalur->nama ?? 'N/A' }} <br>
                        Jurusan: {{ $pendaftaran->jurusan->nama_jurusan ?? 'N/A' }}
                    </small>
                </td>
                <td>
                    @if($pendaftaran->jalur && $pendaftaran->jalur->syarats->count() > 0)
                        @php
                            $dokumenTerunggahIds = $pendaftaran->dokumens->pluck('ppdb_syarat_id');
                        @endphp
                        <ul class="list-unstyled">
                            @foreach($pendaftaran->jalur->syarats as $syaratWajib)
                                <li>
                                    @if($dokumenTerunggahIds->contains($syaratWajib->id))
                                        <i class="fas fa-check-square text-success"></i>
                                    @else
                                        <i class="far fa-square text-muted"></i>
                                    @endif
                                    <span class="ml-1">{{ $syaratWajib->syarat }}</span>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <small class="text-muted">Tidak ada syarat.</small>
                    @endif
                </td>
                <td>
    @php
        // Mengambil jumlah syarat yang WAJIB untuk jalur pendaftar ini
        $jumlahSyaratWajib = $pendaftaran->jalur->syarats->count() ?? 0;

        // PERBAIKAN DI SINI:
        // Hanya hitung dokumen yang terhubung dengan syarat wajib (ppdb_syarat_id tidak kosong)
        $jumlahDokumenTerunggah = $pendaftaran->dokumens->whereNotNull('ppdb_syarat_id')->count();
    @endphp

    @if ($jumlahSyaratWajib == 0)
        <span class="badge badge-light">Tidak Ada Syarat</span>
    @elseif ($jumlahDokumenTerunggah >= $jumlahSyaratWajib)
        <span class="badge badge-success">Dokumen Lengkap</span>
    @elseif ($jumlahDokumenTerunggah > 0)
        <span class="badge badge-warning">Proses ({{ $jumlahDokumenTerunggah }}/{{ $jumlahSyaratWajib }})</span>
    @else
        <span class="badge badge-danger">Belum Ada Dokumen</span>
    @endif
</td>
<td>
    <div class="dropdown">
        @php
            $statusClass = [
                'pending' => 'secondary',
                'diverifikasi' => 'info',
                'lulus' => 'success',
                'tidak_lulus' => 'danger',
            ][$pendaftaran->status] ?? 'light';
        @endphp
        
        {{-- Tombol ini terlihat seperti badge biasa tapi bisa diklik untuk memunculkan menu --}}
        <button class="btn btn-xs badge badge-{{ $statusClass }} dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
            {{ ucfirst($pendaftaran->status) }}
        </button>

        {{-- Menu dropdown yang akan muncul --}}
        <div class="dropdown-menu">
            <h6 class="dropdown-header">Ubah Status</h6>
            <a class="dropdown-item status-update-link" href="#" data-status="pending" data-url="{{ route('admin.pendaftaran.updateStatus', $pendaftaran) }}">Pending</a>
            <a class="dropdown-item status-update-link" href="#" data-status="diverifikasi" data-url="{{ route('admin.pendaftaran.updateStatus', $pendaftaran) }}">Diverifikasi</a>
            <a class="dropdown-item status-update-link" href="#" data-status="lulus" data-url="{{ route('admin.pendaftaran.updateStatus', $pendaftaran) }}">Lulus</a>
            <a class="dropdown-item status-update-link" href="#" data-status="tidak_lulus" data-url="{{ route('admin.pendaftaran.updateStatus', $pendaftaran) }}">Tidak Lulus</a>
        </div>
    </div>
</td>
                <td>
                    <a href="{{ route('admin.pendaftaran.edit', $pendaftaran) }}" class="btn btn-info btn-xs mb-1 d-block">Edit</a>
                    <form action="{{ route('admin.pendaftaran.destroy', $pendaftaran) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus data ini?');">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-xs d-block w-100">Hapus</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
    </div>
</div>
@stop
@push('js')
    {{-- Tambahkan script DataTables untuk fungsionalitas pencarian dan sorting --}}
    <script>
    $(document).ready(function() {
    // Inisialisasi DataTables
    $('#pendaftar-table').DataTable();

    // Event listener untuk setiap link di dalam dropdown status
    $('#pendaftar-table').on('click', '.status-update-link', function(event) {
        event.preventDefault(); // Mencegah link pindah halaman

        var link = $(this);
        var url = link.data('url');
        var newStatus = link.data('status');
        
        // Ambil badge tombol utama untuk diubah nanti
        var statusBadge = link.closest('.dropdown').find('.dropdown-toggle');

        $.ajax({
            type: "POST", // Method tetap POST karena kita spoofing dengan PATCH
            url: url,
            data: {
                _token: '{{ csrf_token() }}',
                _method: 'PATCH',
                status: newStatus
            },
            success: function(response) {
                Swal.fire({
                    title: 'Berhasil!',
                    text: 'Status pendaftar berhasil diperbarui.',
                    icon: 'success',
                    timer: 1000,
                    showConfirmButton: false
                });
                
                // Ganti tampilan badge tanpa reload halaman
                const statusClasses = {
                    pending: 'badge-secondary',
                    diverifikasi: 'badge-info',
                    lulus: 'badge-success',
                    tidak_lulus: 'badge-danger'
                };
                
                // Hapus semua class warna lama dan tambahkan yang baru
                statusBadge.removeClass('badge-secondary badge-info badge-success badge-danger')
                           .addClass(statusClasses[newStatus]);
                
                // Ubah teks di dalam badge
                statusBadge.text(newStatus.charAt(0).toUpperCase() + newStatus.slice(1));
            },
            error: function(xhr) {
                 Swal.fire('Gagal!', 'Terjadi kesalahan saat mengubah status.', 'error');
            }
        });
    });
});
    </script>
    
@endpush