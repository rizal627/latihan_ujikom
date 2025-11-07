@extends('layouts.master')
@section('content')
<div class="pc-container">
    <div class="pc-content">
        <div class="card">
            <div class="card-body">
                <h3>Edit Data Pembelian</h3>
                <form action="{{ route('pembelian.update', $pembelian->id_pembelian) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label>Nama</label>
                        <input type="text" name="nama" class="form-control" value="{{ old('nama', $pembelian->nama) }}">
                        @error('nama') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="mb-3">
                        <label>Telepon</label>
                        <input type="text" name="telepon" class="form-control" value="{{ old('telepon', $pembelian->telepon) }}">
                        @error('telepon') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="mb-3">
                        <label>Status</label>
                        <input type="text" name="status" class="form-control" value="{{ old('status', $pembelian->status) }}">
                        @error('status') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="mb-3">
                        <label>Diskon (%)</label>
                        <input type="text" name="diskon" class="form-control" value="{{ old('diskon', $pembelian->diskon) }}">
                        @error('diskon') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <button class="btn btn-primary">Simpan Perubahan</button>
                    <a href="{{ route('pembelian.index') }}" class="btn btn-secondary">Kembali</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
