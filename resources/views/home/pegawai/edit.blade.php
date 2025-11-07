@extends('layouts.master')
@section('content')
<div class="pc-container">
    <div class="pc-content">
        <div class="card">
            <div class="card-body">
                <!-- masukkan isi halaman di sini (table/form) -->
                <h3> kelola halaman resep
                    <a class="btn btn-primarykey" href="{{route('pegawai.index')}}">Tambah Data Pegawai</a>
                </h3>

            </div>

    <div class="card-body">
    <form action="{{ route('pegawai.update' ,$pegawai->id ) }}" method="POST">
        @csrf
       <div class="mb-3">
            <label for="nama" class="form-label">Nama</label>
            <input type="text" class="form-control" name="nama_obat" id="nama"
                aria-describedby="helpId" placeholder="" value="{{  $pegawai->nama_ }}" />
        </div>
        @error('nama')
            <div class="alert alert-danger mt-2">{{ $message }}</div>
        @enderror

        <div class="mb-3">
            <label for="id_kategori" class="form-label">Alamat</label>
            <input type="text" class="form-control" name="alamat" id="alamat"
                aria-describedby="helpId" placeholder="" value="{{  $pegawai->alamat}}" />
        </div>
        @error('alamat')
            <div class="alert alert-danger mt-2">{{ $message }}</div>
        @enderror

         <div class="mb-3">
            <label for="telepon" class="form-label">telpon</label>
            <input type="text" class="form-control" name="telepon" id="telepon"
                aria-describedby="helpId" placeholder="" value="{{  $pegawai->telepon}}" />
        </div>
        @error('telepon')
            <div class="alert alert-danger mt-2">{{ $message }}</div>
        @enderror

         <div class="mb-3">
            <label for="supplier" class="form-label">supplier</label>
            <input type="text" class="form-control" name="supplier" id="supplier"
                aria-describedby="helpId" placeholder="" value="{{  $pegawai->supplier}}" />
        </div>
        @error('supplier')
            <div class="alert alert-danger mt-2">{{ $message }}</div>
        @enderror

        <button class="btn btn-primary" type="submit">Simpan</button>
        <a class="btn btn-warning" href="{{ route('pegawai.index') }}">Kembali ke Halaman Pegawai</a>
    </form>
</div>

        </div>
    </div>
</div>
@endsection
