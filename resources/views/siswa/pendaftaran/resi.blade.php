{{-- resources/views/siswa/pendaftaran/resi.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bukti Pendaftaran - {{ $pendaftaran->nama_lengkap }}</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body { font-family: 'Times New Roman', Times, serif; }
        .header { text-align: center; border-bottom: 2px solid black; padding-bottom: 10px; margin-bottom: 20px; }
        .header img { width: 80px; float: left; }
        .header h4, .header h5 { margin: 0; }
        .content-table th { width: 35%; }
        @media print {
            .no-print { display: none; }
            body { -webkit-print-color-adjust: exact; }
        }
    </style>
</head>
<body>
    <div class="container mt-4">
        <div class="header">
            @if(!empty($settings['logo']))
                <img src="{{ asset('storage/' . $settings['logo']) }}" alt="Logo Sekolah">
            @endif
            <h4>PANITIA PENERIMAAN PESERTA DIDIK BARU (PPDB)</h4>
            <h5>{{ $settings['nama_sekolah'] ?? 'NAMA SEKOLAH' }}</h5>
            <p class="mb-0 small">{{ $settings['alamat_sekolah'] ?? 'Alamat Sekolah Anda' }}</p>
        </div>

        <h5 class="text-center mb-4"><u>BUKTI PENDAFTARAN</u></h5>
        
        <table class="table table-sm table-borderless content-table">
            <tbody>
                <tr>
                    <th>Nomor Pendaftaran / Resi</th>
                    <td>: {{ $pendaftaran->nomor_resi }}</td>
                </tr>
                <tr>
                    <th>Tanggal Daftar</th>
                    <td>: {{ \Carbon\Carbon::parse($pendaftaran->tanggal_daftar)->isoFormat('DD MMMM YYYY') }}</td>
                </tr>
                <tr>
                    <th>Nama Lengkap</th>
                    <td>: {{ $pendaftaran->nama_lengkap }}</td>
                </tr>
                <tr>
                    <th>NISN</th>
                    <td>: {{ $pendaftaran->nisn }}</td>
                </tr>
                <tr>
                    <th>Asal Sekolah</th>
                    <td>: {{ $pendaftaran->asal_sekolah }}</td>
                </tr>
                 <tr>
                    <th>Jalur Pendaftaran</th>
                    <td>: {{ $pendaftaran->jalur->nama ?? 'Umum' }}</td>
                </tr>
                <tr>
                    <th>Pilihan Jurusan</th>
                    <td>: {{ $pendaftaran->jurusan->nama_jurusan ?? 'N/A' }}</td>
                </tr>
            </tbody>
        </table>

        <div class="mt-4">
            <p><strong>Syarat-syarat yang harus dibawa saat daftar ulang:</strong></p>
            <ol>
                @if($pendaftaran->jalur && $pendaftaran->jalur->syarats->count() > 0)
                    @foreach($pendaftaran->jalur->syarats as $syarat)
                        <li>{{ $syarat->syarat }}</li>
                    @endforeach
                @else
                    <li>Tidak ada syarat khusus.</li>
                @endif
            </ol>
        </div>

        <div class="row mt-5">
            <div class="col-8"></div>
            <div class="col-4 text-center">
                <p>Panitia PPDB,</p>
                <br><br><br>
                <p><strong>(___________________)</strong></p>
            </div>
        </div>

        <div class="text-center mt-4 no-print">
            <button onclick="window.print();" class="btn btn-primary">Cetak Resi</button>
            <a href="{{ route('siswa.dashboard') }}" class="btn btn-secondary">Kembali ke Dasbor</a>
        </div>
    </div>
</body>
</html>