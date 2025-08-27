@extends('adminlte::page')
@section('title', 'Edit Pendaftar')
@section('content_header')
    <h1>Edit Data: {{ $pendaftaran->nama_lengkap }}</h1>
@stop

@section('content')
<div class="card card-primary">
    <div class="card-header">
        <h3 class="card-title">Formulir Pendaftaran</h3>
    </div>
    <form action="{{ route('admin.pendaftaran.update', $pendaftaran) }}" method="POST">
        @csrf
        @method('PUT')
        @include('admin.pendaftaran._form')
    </form>
</div>
@stop