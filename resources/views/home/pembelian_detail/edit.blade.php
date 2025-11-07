@extends('layouts.master')
@section('content')
<div class="pc-container">
    <div class="pc-content">
        <div class="card">
            <div class="card-body">
                <!-- masukkan isi halaman di sini (table/form) -->
                <h3> kelola halaman resep
                    <a class="btn btn-primarykey" href="{{route('pembelian_detail.index')}}">Tambah Data Pegawai</a>
                </h3>

            </div>

    <div class="card-body">
    <form action="{{ route('pembelian_detail.update' ,$pegawai->id ) }}" method="POST">
        @csrf
       <div class="mb-3">
            <label for="id_pembelian" class="form-label">id_pembelian</label>
            <input type="text" class="form-control" name="id_pembelian" id="id_pembelian"
                aria-describedby="helpId" placeholder="" value="{{  $pegawai->id_pembelian}}" />
        </div>
        @error('id_pembelian')
            <div class="alert alert-danger mt-2">{{ $message }}</div>
        @enderror

        <div class="mb-3">
            <label for="id_pegawai" class="form-label">id_pegawai</label>
            <input type="text" class="form-control" name="telepon" id="id_pegawai"
                aria-describedby="helpId" placeholder="" value="{{  $pegawai->id_pegawai}}" />
        </div>
        @error('id_pegawai')
            <div class="alert alert-danger mt-2">{{ $message }}</div>
        @enderror

         <div class="mb-3">
            <label for="id_resep" class="form-label">id_resep</label>
            <input type="text" class="form-control" name="id_resep" id="id_resep"
                aria-describedby="helpId" placeholder="" value="{{  $pegawai->status}}" />
        </div>
        @error('id_resep')
            <div class="alert alert-danger mt-2">{{ $message }}</div>
        @enderror

         <div class="mb-3">
            <label for="diskon" class="form-label">diskon</label>
            <input type="text" class="form-control" name="diskon" id="dis"
                aria-describedby="helpId" placeholder="" value="{{  $pegawai->diskon}}" />
        </div>
        @error('diskon')
            <div class="alert alert-danger mt-2">{{ $message }}</div>
        @enderror

        <button class="btn btn-primary" type="submit">Simpan</button>
        <a class="btn btn-warning" href="{{ route('pembelian.index') }}">Kembali ke Halaman Pegawai</a>
    </form>
</div>

        </div>
    </div>
</div>
@endsection
