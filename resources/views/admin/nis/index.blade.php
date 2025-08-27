@extends('adminlte::page')

@section('title', 'Generate Nomor Induk Siswa (NIS)')

@section('content_header')
    <h1>Generate Nomor Induk Siswa (NIS)</h1>
@stop

@section('content')

    @if(!$tapelAktif)
        <div class="alert alert-warning">
            Tidak ada Tahun Pelajaran yang aktif. Silakan aktifkan satu terlebih dahulu untuk bisa generate NIS.
        </div>
    @else
        <form action="{{ route('admin.nis.store') }}" method="POST">
            @csrf
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Daftar Calon Siswa (Lulus) Belum Punya NIS</h3>
                    <div class="card-tools">
                        <button type="submit" class="btn btn-success btn-sm">
                            <i class="fas fa-cog"></i> Generate NIS untuk yang Dipilih
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                    <div class="callout callout-info">
                        <h5><i class="icon fas fa-info"></i> Informasi</h5>
                        <p>Halaman ini menampilkan daftar siswa yang berstatus <strong>Lulus</strong> pada tahun pelajaran <strong>{{ $tapelAktif->nama }}</strong> dan belum memiliki NIS. Centang siswa yang ingin Anda buatkan NIS, lalu klik tombol "Generate".</p>
                        @php
        $tahunParts = explode('/', $tapelAktif->nama);
        $contohTahun = substr($tahunParts[0], -2) . substr($tahunParts[1], -2);
    @endphp
    
    <p>Format NIS: <strong>[Tahun Pelajaran][Kode Statis][Nomor Urut]</strong>. Contoh: <strong>{{ $contohTahun }}10001</strong></p>
                    </div>
                    
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th style="width: 10px"><input type="checkbox" id="check-all"></th>
                                <th>Nama Lengkap</th>
                                <th>NISN</th>
                                <th>Asal Sekolah</th>
                                <th>Jurusan Pilihan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($calonSiswa as $siswa)
                            <tr>
                                <td><input type="checkbox" name="pendaftar_ids[]" class="pendaftar-checkbox" value="{{ $siswa->id }}"></td>
                                <td>{{ $siswa->nama_lengkap }}</td>
                                <td>{{ $siswa->nisn }}</td>
                                <td>{{ $siswa->asal_sekolah }}</td>
                                <td>{{ $siswa->jurusan->nama_jurusan ?? 'N/A' }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center">Semua siswa yang lulus sudah memiliki NIS.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </form>
    @endif
@stop

@push('js')
<script>
    // Script untuk checkbox "Pilih Semua"
    $('#check-all').on('click', function() {
        $('.pendaftar-checkbox').prop('checked', $(this).prop('checked'));
    });
</script>
@endpush