@extends('adminlte::page')
@section('title', 'Tambah Pendaftar')
@section('content_header')
    <h1>Tambah Data Pendaftar Baru</h1>
@stop

@section('content')
<div class="card card-primary">
    <div class="card-header">
        <h3 class="card-title">Formulir Pendaftaran</h3>
    </div>
    <form action="{{ route('admin.pendaftaran.store') }}" method="POST">
        @csrf
        @include('admin.pendaftaran._form')
    </form>
</div>
@stop