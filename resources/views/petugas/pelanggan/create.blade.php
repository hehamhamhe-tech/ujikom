@extends('layouts.app')

@section('title', 'Tambah Member')

@section('content')
<div class="row">
    <div class="col-md-6">
        <h2 class="mb-4">Tambah Member Baru</h2>

        <div class="card">
            <div class="card-body">
                <form action="{{ route('petugas.pelanggan.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="NamaPelanggan" class="form-label">Nama Member</label>
                        <input type="text" class="form-control @error('NamaPelanggan') is-invalid @enderror"
                               id="NamaPelanggan" name="NamaPelanggan" value="{{ old('NamaPelanggan') }}" required>
                        @error('NamaPelanggan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="NomorTelepon" class="form-label">No. Telepon</label>
                        <input type="text" class="form-control @error('NomorTelepon') is-invalid @enderror"
                               id="NomorTelepon" name="NomorTelepon" value="{{ old('NomorTelepon') }}"
                               placeholder="08xxxxxxxxxx" required>
                        @error('NomorTelepon')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="Alamat" class="form-label">Alamat</label>
                        <textarea class="form-control @error('Alamat') is-invalid @enderror"
                                  id="Alamat" name="Alamat" rows="4" required>{{ old('Alamat') }}</textarea>
                        @error('Alamat')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <a href="{{ route('petugas.pelanggan.create') }}" class="btn btn-secondary">Batal</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
