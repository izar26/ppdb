{{-- File: resources/views/admin/faq/index.blade.php --}}

@extends('adminlte::page')

@section('title', 'Manajemen FAQ')

@section('content_header')
    <h1>Manajemen FAQ (Pertanyaan yang Sering Diajukan)</h1>
@stop

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Daftar FAQ</h3>
        <div class="card-tools">
            <a href="{{ route('admin.faq.create') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus"></i> Tambah FAQ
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
                    <th>Pertanyaan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($faqs as $faq)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $faq->urutan }}</td>
                        <td>{{ $faq->pertanyaan }}</td>
                        <td>
                            <a href="{{ route('admin.faq.edit', $faq->id) }}" class="btn btn-xs btn-info">Edit</a>
                            <form action="{{ route('admin.faq.destroy', $faq->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus data ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-xs btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center">Tidak ada data.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@stop