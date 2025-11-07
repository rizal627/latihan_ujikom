@extends('layouts.master')
@section('content')
<div class="pc-container">
    <div class="pc-content">
        <div class="card">
            <div class="card-body">
                <!-- masukkan isi halaman di sini (table/form) -->
                <h3> kelola halaman resep
                    <a class="btn btn-primarykey" href="{{route('pegawai.index')}}">Tambah Data Obat</a>
                </h3>

            </div>

    <div class="card-body">
    <form action="{{ route('pegawai.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="nama" class="form-label">Nama</label>
            <input type="text" class="form-control" name="nama" id="nama"
                aria-describedby="helpId" placeholder="" value="{{ old('nama') }}" />
        </div>
        @error('nama')
            <div class="alert alert-danger mt-2">{{ $message }}</div>
        @enderror

        <div class="mb-3">
            <label for="alamat" class="form-label">alamat</label>
            <input type="text" class="form-control" name="alamat" id="alamat"
                aria-describedby="helpId" placeholder="" value="{{ old('alamat') }}" />
        </div>
        @error('alamat')
            <div class="alert alert-danger mt-2">{{ $message }}</div>
        @enderror

         <div class="mb-3">
            <label for="telepon" class="form-label">telepon</label>
            <input type="text" class="form-control" name="telepon" id="telepon"
                aria-describedby="helpId" placeholder="" value="{{ old('telepon') }}" />
        </div>
        @error('telepon')
            <div class="alert alert-danger mt-2">{{ $message }}</div>
        @enderror

         <div class="mb-3">
            <label for="supplier" class="form-label">supplier</label>
            <input type="text" class="form-control" name="supplier" id="supplier"
                aria-describedby="helpId" placeholder="" value="{{ old('supplier') }}" />
        </div>
        @error('supplier')
            <div class="alert alert-danger mt-2">{{ $message }}</div>
        @enderror


        <button class="btn btn-primary" type="submit">Simpan</button>
        <a class="btn btn-warning" href="{{ route('pegawai.index') }}">Kembali ke Halaman User</a>
    </form>
</div>

        </div>
    </div>
</div>
@endsection
