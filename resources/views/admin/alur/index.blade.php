@extends('adminlte::page')

@section('title', 'Kelola Alur Pendaftaran')

@section('content_header')
    <h1>Kelola Alur Pendaftaran</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Daftar Langkah Alur</h3>
            <div class="card-tools">
                <a href="{{ route('admin.alur.create') }}" class="btn btn-primary btn-sm">
                    <i class="fas fa-plus"></i> Tambah Alur Baru
                </a>
            </div>
        </div>
        <div class="card-body p-0">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th style="width: 10px">Urutan</th>
                        <th style="width: 80px">Ikon</th>
                        <th>Judul</th>
                        <th>Deskripsi</th>
                        <th style="width: 120px">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($alurs as $alur)
                        <tr>
                            <td>{{ $alur->order }}</td>
                            <td>
                                <div class="bg-blue-100 text-blue-600 w-16 h-16 rounded-full flex items-center justify-center mx-auto">
                                    {!! $alur->icon !!}
                                </div>
                            </td>
                            <td>{{ $alur->title }}</td>
                            <td>{{ $alur->description }}</td>
                            <td>
                                <a href="{{ route('admin.alur.edit', $alur->id) }}" class="btn btn-info btn-xs">Edit</a>
                                <form action="{{ route('admin.alur.destroy', $alur->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Anda yakin ingin menghapus data ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-xs">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center">Belum ada data alur.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@stop

@push('css')
    {{-- Karena kita menggunakan class Tailwind di preview, kita perlu CDN-nya di halaman admin --}}
    <script src="https://cdn.tailwindcss.com"></script>
@endpush