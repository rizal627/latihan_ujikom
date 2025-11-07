@extends('layouts.master')
@section('content')
<div class="pc-container">
    <div class="pc-content">
        <div class="card">
            <div class="card-body">
                <!-- masukkan isi halaman di sini (table/form) -->
                <h3> kelola halaman resep
                    <a class="btn btn-primarykey" href="{{route('obat.create')}}">Tambah Data</a>
                </h3>
                <div class="card-header">
    <h3>Sample Table</h3>
</div>

<div class="card-body">
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <td>#</td>
                <td>Nama obat</td>
                <td>id_kategori</td>
                <td>Harga</td>
                 <td>satuan</td>
                  <td>stok</td>
                   <td>tanggal_kadaluarsa</td>
            </tr>
        </thead>
        <tbody>
            @foreach ($obat as $o)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $o->nama_obat }}</td>
                <td>{{ $o->id_kategori }}</td>
                <td>{{ $o->harga }}</td>
                <td>{{ $o->satuan }}</td>
                <td>{{ $o->stok }}</td>
                <td>{{ $o->tanggal_kadaluarsa}}</td>

                <td>
                    <a class="btn btn-warning" href="{{ route('obat.edit', $o->id)}}">Edit</a>
                    <a class="btn btn-danger"
                        onclick="return confirm('yakin mau hapus data ini ?')"
                        href="{{ route('obat.destroy', $o->id)}}">hapus</a>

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
        <a class="btn btn-primary" href="{{ route('obat.index') }}">Tambah Data User</a>
    </h3>
</div>
@endsection
