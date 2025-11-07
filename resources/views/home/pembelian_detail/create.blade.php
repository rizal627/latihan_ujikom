@extends('layouts.master')
@section('content')
<div class="pc-container">
    <div class="pc-content">
        <div class="card">
            <div class="card-body">
                <!-- masukkan isi halaman di sini (table/form) -->
                <h3> kelola halaman resep
                    <a class="btn btn-primarykey" href="{{route('pembelian_detail.index')}}">Tambah Data Pembelian</a>
                </h3>

            </div>

    <div class="card-body">
    <form action="{{ route('pembelian_detail.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="nama" class="form-label">N</label>
            <input type="text" class="form-control" name="id_pembelian" id="id_pembelian"
                aria-describedby="helpId" placeholder="" value="{{ old('id_pembelian') }}" />
        </div>
        @error('id_pembelian')
            <div class="alert alert-danger mt-2">{{ $message }}</div>
        @enderror

        <div class="mb-3">
            <label for="id_pegawai" class="form-label">id_pegawai</label>
            <input type="text" class="form-control" name="id_pegawai" id="id_pegawai"
                aria-describedby="helpId" placeholder="" value="{{ old('id_pegawai') }}" />
        </div>
        @error('id_pegawai')
            <div class="alert alert-danger mt-2">{{ $message }}</div>
        @enderror

         <div class="mb-3">
            <label for="id_resep" class="form-label">id_resep</label>
            <input type="text" class="form-control" name="id_resep" id="id_resep"
                aria-describedby="helpId" placeholder="" value="{{ old('id_resep') }}" />
        </div>
        @error('id_resep')
            <div class="alert alert-danger mt-2">{{ $message }}</div>
        @enderror

         <div class="mb-3">
            <label for="jumlah" class="form-label">jumlah</label>
            <input type="text" class="form-control" name="jumlah" id="jumlah"
                aria-describedby="helpId" placeholder="" value="{{ old('jumlah') }}" />
        </div>
        @error('jumlah')
            <div class="alert alert-danger mt-2">{{ $message }}</div>
        @enderror


        <button class="btn btn-primary" type="submit">Simpan</button>
        <a class="btn btn-warning" href="{{ route('pembelian_detail.index') }}">Kembali ke Halaman User</a>
    </form>
</div>

        </div>
    </div>
</div>
@endsection
