@extends('layouts.app')

@section('title', 'Edit Produk')

@section('content')
<div class="row">
    <div class="col-md-6">
        <h2 class="mb-4">Edit Produk</h2>

        <div class="card">
            <div class="card-body">
                <form action="{{ route('admin.produk.update', $produk->ProdukID) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="NamaProduk" class="form-label">Nama Produk</label>
                        <input type="text" class="form-control @error('NamaProduk') is-invalid @enderror"
                               id="NamaProduk" name="NamaProduk" value="{{ old('NamaProduk', $produk->NamaProduk) }}" required>
                        @error('NamaProduk')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="Harga" class="form-label">Harga (Rp)</label>
                        <input type="number" class="form-control @error('Harga') is-invalid @enderror"
                               id="Harga" name="Harga" value="{{ old('Harga', $produk->Harga) }}" step="1000" required>
                        @error('Harga')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="Stok" class="form-label">Stok</label>
                        <input type="number" class="form-control @error('Stok') is-invalid @enderror"
                               id="Stok" name="Stok" value="{{ old('Stok', $produk->Stok) }}" required>
                        @error('Stok')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary">Update</button>
                    <a href="{{ route('admin.produk.index') }}" class="btn btn-secondary">Batal</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
