@extends('layouts.app')

@section('title', 'Tambah Produk')

@section('content')
<div class="row">
    <div class="col-md-6">
        <h2 class="mb-4">Tambah Produk Baru</h2>

        <div class="card">
            <div class="card-body">
                <form action="{{ route('admin.produk.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="NamaProduk" class="form-label">Nama Produk</label>
                        <input type="text" class="form-control @error('NamaProduk') is-invalid @enderror"
                               id="NamaProduk" name="NamaProduk" value="{{ old('NamaProduk') }}" required>
                        @error('NamaProduk')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="Harga" class="form-label">Harga (Rp)</label>
                        <input type="number" class="form-control @error('Harga') is-invalid @enderror"
                               id="Harga" name="Harga" value="{{ old('Harga') }}" step="1000" required>
                        @error('Harga')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="Stok" class="form-label">Stok</label>
                        <input type="number" class="form-control @error('Stok') is-invalid @enderror"
                               id="Stok" name="Stok" value="{{ old('Stok') }}" required>
                        @error('Stok')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <a href="{{ route('admin.produk.index') }}" class="btn btn-secondary">Batal</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
