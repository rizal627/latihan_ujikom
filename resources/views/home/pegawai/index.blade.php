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
                <td>Alamat</td>
                <td>Telepon</td>
                 <td>Supplier</td>

            </tr>
        </thead>
        <tbody>
            @foreach ($pegawai as $p)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $p->nama }}</td>
                <td>{{ $p->alamat}}</td>
                <td>{{ $p->telepon }}</td>
                <td>{{ $p->supplier }}</td>



                <td>
                    <a class="btn btn-warning" href="{{ route('pegawai.edit', $p->id)}}">Edit</a>
                    <a class="btn btn-danger"
                        onclick="return confirm('yakin mau hapus data ini ?')"
                        href="{{ route('pegawai.destroy', $p->id)}}">hapus</a>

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
