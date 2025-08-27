{{-- resources/views/pendaftar.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Pendaftar - PPDB {{ $settings['nama_sekolah'] ?? 'Sekolah' }}</title>

    {{-- TailwindCSS & Font Awesome --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    {{-- Google Fonts: Poppins --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    {{-- CSS untuk DataTables --}}
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.6/css/dataTables.tailwindcss.min.css">
    
    <style>
        body { 
            font-family: 'Poppins', sans-serif; 
            background-color: #f8fafc; /* slate-50 */
        }
        /* Kustomisasi styling DataTables agar menyatu dengan Tailwind */
        .dataTables_wrapper .dataTables_length, .dataTables_wrapper .dataTables_filter, .dataTables_wrapper .dataTables_info, .dataTables_wrapper .dataTables_paginate {
            padding: 1rem;
        }
        .dataTables_wrapper .dataTables_filter input {
            border-radius: 0.5rem;
            border: 1px solid #cbd5e1; /* slate-300 */
            padding: 0.5rem 0.75rem;
        }
        .dataTables_wrapper .dataTables_paginate .paginate_button {
            padding: 0.5rem 0.75rem;
            border-radius: 0.5rem;
        }
        .dataTables_wrapper .dataTables_paginate .paginate_button.current {
            background-color: #4f46e5; /* indigo-600 */
            color: white !important;
            border: 1px solid #4f46e5;
        }
    </style>
</head>
<body class="text-slate-800">

    <div class="container mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="bg-white rounded-xl shadow-xl overflow-hidden">
            <div class="p-6 sm:p-8">

                {{-- Header: Judul dan Tombol Kembali --}}
                <div class="flex flex-col sm:flex-row justify-between sm:items-center mb-6 border-b border-slate-200 pb-6">
                    <div>
                        <h1 class="text-2xl sm:text-3xl font-bold text-slate-900">
                            Daftar Calon Siswa Terdaftar ✨
                        </h1>
                        @if($tapelAktif)
                            <p class="mt-1 text-slate-500">Tahun Pelajaran {{ $tapelAktif->nama }}</p>
                        @else
                            <p class="mt-1 text-slate-500">Saat ini tidak ada pendaftaran yang aktif.</p>
                        @endif
                    </div>
                    
                    {{-- Tombol Kembali ke Halaman Utama --}}
                    <a href="{{ url('/') }}" class="mt-4 sm:mt-0 inline-flex items-center gap-x-2 px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-all duration-300 shadow-sm">
                        <i class="fas fa-arrow-left fa-sm"></i>
                        Kembali ke Beranda
                    </a>
                </div>

                {{-- Wrapper untuk Tabel agar bisa scroll horizontal di mobile --}}
                <div class="overflow-x-auto">
                    <table id="tabel-pendaftar" class="w-full text-sm">
                        <thead class="bg-slate-50 text-slate-600">
                            <tr>
                                <th class="p-4 font-semibold text-left">No.</th>
                                <th class="p-4 font-semibold text-left">No Pendaftaran</th>
                                <th class="p-4 font-semibold text-left">Nama Lengkap</th>
                                <th class="p-4 font-semibold text-left">Asal Sekolah</th>
                                <th class="p-4 font-semibold text-left">Pilihan Jurusan</th>
                                <th class="p-4 font-semibold text-left">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200">
                            @forelse ($pendaftarans as $pendaftar)
                            <tr class="hover:bg-slate-50 transition-colors duration-200">
                                <td class="p-4 text-slate-500">{{ $loop->iteration }}</td>
                                <td class="p-4 text-slate-700 font-mono">{{ $pendaftar->nomor_resi }}</td>
                                <td class="p-4 font-semibold text-slate-900">{{ $pendaftar->nama_lengkap }}</td>
                                <td class="p-4 text-slate-700">{{ $pendaftar->asal_sekolah }}</td>
                                <td class="p-4 text-slate-700">{{ $pendaftar->jurusan->nama_jurusan ?? 'N/A' }}</td>
                                <td class="p-4">
                                    @php
                                        // Definisikan kelas badge berdasarkan status
                                        $statusConfig = [
                                            'diverifikasi' => ['class' => 'bg-blue-100 text-blue-800', 'text' => 'Diverifikasi'],
                                            'lulus' => ['class' => 'bg-green-100 text-green-800', 'text' => 'Lulus'],
                                            'tidak_lulus' => ['class' => 'bg-red-100 text-red-800', 'text' => 'Tidak Lulus'],
                                            'default' => ['class' => 'bg-gray-100 text-gray-800', 'text' => ucfirst(str_replace('_', ' ', $pendaftar->status))]
                                        ];
                                        $config = $statusConfig[$pendaftar->status] ?? $statusConfig['default'];
                                    @endphp
                                    <span class="px-3 py-1 font-medium leading-tight rounded-full text-xs {{ $config['class'] }}">
                                        {{ $config['text'] }}
                                    </span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="p-4 text-center text-slate-500">
                                    Belum ada data pendaftar untuk ditampilkan.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>

    {{-- JS untuk jQuery dan DataTables --}}
    <script src="https://code.jquery.com/jquery-3.7.0.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.tailwindcss.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#tabel-pendaftar').DataTable({
                "language": {
                    "url": "https://cdn.datatables.net/plug-ins/1.13.6/i18n/id.json"
                },
                "pageLength": 10, // Menampilkan 10 data per halaman
                "lengthMenu": [ [10, 25, 50, -1], [10, 25, 50, "Semua"] ]
            });
        });
    </script>
</body>
</html>