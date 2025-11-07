@extends('layouts.master')
@section('content')
<div class="pc-container">
    <div class="pc-content">
        <div class="card">
            <div class="card-body">
                <!-- masukkan isi halaman di sini (table/form) -->
                <h3> kelola halaman resep
                    <a class="btn btn-primarykey" href="{{route('resep.index')}}">Tambah Data Resep</a>
                </h3>

            </div>

    <div class="card-body">
    <form action="{{ route('resep.update' ,$resep->id ) }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="notta" class="form-label">Notta</label>
            <input type="text" class="form-control" name="notta" id="notta"
                aria-describedby="helpId" placeholder="" value="{{ $resep->notta }}" />
        </div>
        @error('notta')
            <div class="alert alert-danger mt-2">{{ $message }}</div>
        @enderror

        <div class="mb-3">
            <label for="email" class="form-label">Fre_obat</label>
            <input type="text" class="form-control" name="fre_obat" id="fre_obat"
                aria-describedby="helpId" placeholder="" value="{{ $resep->fre_obat }}"  />
        </div>
        @error('fre_obat')
            <div class="alert alert-danger mt-2">{{ $message }}</div>
        @enderror

        <button class="btn btn-primary" type="submit">Simpan</button>
        <a class="btn btn-warning" href="{{ route('resep.index') }}">Kembali ke Halaman User</a>
    </form>
</div>

        </div>
    </div>
</div>
@endsection
