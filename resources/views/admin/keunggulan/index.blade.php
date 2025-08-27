{{-- File: resources/views/admin/keunggulan/index.blade.php --}}

@extends('adminlte::page')

@section('title', 'Manajemen Keunggulan')

@section('content_header')
    <h1>Manajemen Keunggulan</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Daftar Keunggulan</h3>
            <div class="card-tools">
                <a href="{{ route('admin.keunggulan.create') }}" class="btn btn-primary btn-sm">
                    <i class="fas fa-plus"></i> Tambah Keunggulan
                </a>
            </div>
        </div>
        <div class="card-body">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible">
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                    <h5><i class="icon fas fa-check"></i> Berhasil!</h5>
                    {{ session('success') }}
                </div>
            @endif
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th style="width: 10px">#</th>
                        <th>Urutan</th>
                        <th>Ikon</th>
                        <th>Judul</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($keunggulans as $keunggulan)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $keunggulan->urutan }}</td>
                            <td><i class="{{ $keunggulan->icon }} fa-fw"></i> ({{ $keunggulan->icon }})</td>
                            <td>{{ $keunggulan->judul }}</td>
                            <td>
                                <a href="{{ route('admin.keunggulan.edit', $keunggulan->id) }}" class="btn btn-xs btn-info">Edit</a>
                                <form action="{{ route('admin.keunggulan.destroy', $keunggulan->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus data ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-xs btn-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center">Tidak ada data.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@stop
