@extends('layouts.master')
@section('content')
<div class="pc-container">
    <div class="pc-content">
        <div class="card">
            <div class="card-body">
                <!-- masukkan isi halaman di sini (table/form) -->
                <h3> kelola halaman resep
                    <a class="btn btn-primarykey" href="{{route('pegawai.create')}}">Tambah Data</a>
                </h3>
                <div class="card-header">
    <h3>Sample Table</h3>
</div>

<div class="card-body">
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <td>#</td>
                <td>Nama </td>
                <td>Telepon</td>
                <td>status</td>
                 <td>Diskon</td>

            </tr>
        </thead>
        <tbody>
            @foreach ($pembelian as $e)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $e->nama }}</td>
                <td>{{ $e->telepon}}</td>
                <td>{{ $e->status }}</td>
                <td>{{ $e->diskon}}</td>



                <td>
                    <a class="btn btn-warning" href="{{ route('pembelian.edit', $e->id)}}">Edit</a>
                    <a class="btn btn-danger"
                        onclick="return confirm('yakin mau hapus data ini ?')"
                        href="{{ route('pegawai.destroy', $e->id)}}">hapus</a>

                      </td>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
            </div>
        </div>
    </div>
</div>
<div class="card-header">
    @if (session('success'))
        <div class="alert alert-info">
            {{ session('success') }}
        </div>
    @endif
    <h3>Table User
        <a class="btn btn-primary" href="{{ route('pegawai.index') }}">Tambah Data User</a>
    </h3>
</div>
@endsection
