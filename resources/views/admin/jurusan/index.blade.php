@extends('adminlte::page')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <h2>Kelola Jurusan</h2>
            <hr>
            <a href="{{ route('admin.jurusan.create') }}" class="btn btn-primary mb-3">Tambah Jurusan Baru</a>

            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Jurusan</th>
                        <th>Keterangan</th>
                        <th width="280px">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($jurusans as $jurusan)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $jurusan->nama_jurusan }}</td>
                        <td>{{ $jurusan->keterangan }}</td>
                        <td>
                            <form action="{{ route('admin.jurusan.destroy',$jurusan->id) }}" method="POST">
                                <a class="btn btn-sm btn-info" href="{{ route('admin.jurusan.edit',$jurusan->id) }}">Edit</a>
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            {!! $jurusans->links() !!}
        </div>
    </div>
</div>
@endsection