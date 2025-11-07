@extends('layouts.master')
@section('content')
<div class="pc-container">
    <div class="pc-content">
        <div class="card">
            <div class="card-body">
                <!-- masukkan isi halaman di sini (table/form) -->
                <h3> kelola halaman resep
                    <a class="btn btn-primarykey" href="{{route('obat.index')}}">Tambah Data Obat</a>
                </h3>

            </div>

    <div class="card-body">
    <form action="{{ route('obat.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="nama_obat" class="form-label">Nama obat</label>
            <input type="text" class="form-control" name="nama_obat" id="nama_obat"
                aria-describedby="helpId" placeholder="" value="{{ old('nama_obat') }}" />
        </div>
        @error('nama_obat')
            <div class="alert alert-danger mt-2">{{ $message }}</div>
        @enderror

        <div class="mb-3">
            <label for="id_kategori" class="form-label">id kategori</label>
            <input type="text" class="form-control" name="id_kategori" id="id_kategori"
                aria-describedby="helpId" placeholder="" value="{{ old('id_kategori') }}" />
        </div>
        @error('id_kategori')
            <div class="alert alert-danger mt-2">{{ $message }}</div>
        @enderror

         <div class="mb-3">
            <label for="harga" class="form-label">harga</label>
            <input type="text" class="form-control" name="harga" id="harga"
                aria-describedby="helpId" placeholder="" value="{{ old('harga') }}" />
        </div>
        @error('harga')
            <div class="alert alert-danger mt-2">{{ $message }}</div>
        @enderror

         <div class="mb-3">
            <label for="satuan" class="form-label">satuan</label>
            <input type="text" class="form-control" name="satuan" id="satuan"
                aria-describedby="helpId" placeholder="" value="{{ old('satuan') }}" />
        </div>
        @error('satuan')
            <div class="alert alert-danger mt-2">{{ $message }}</div>
        @enderror

         <div class="mb-3">
            <label for="stok" class="form-label">stok</label>
            <input type="text" class="form-control" name="stok" id="stok"
                aria-describedby="helpId" placeholder="" value="{{ old('stok') }}" />
        </div>
        @error('stok')
            <div class="alert alert-danger mt-2">{{ $message }}</div>
        @enderror

         <div class="mb-3">
            <label for="tanggal_kadaluarsa" class="form-label">tanggal kadaluarsa</label>
            <input type="text" class="form-control" name="tanggal_kadaluarsa" id="tanggal_kadaluarsa"
                aria-describedby="helpId" placeholder="" value="{{ old('tanggal_kadaluarsa') }}" />
        </div>
        @error('tanggal_kadaluarsa')
            <div class="alert alert-danger mt-2">{{ $message }}</div>
        @enderror

        <button class="btn btn-primary" type="submit">Simpan</button>
        <a class="btn btn-warning" href="{{ route('obat.index') }}">Kembali ke Halaman User</a>
    </form>
</div>

        </div>
    </div>
</div>
@endsection
