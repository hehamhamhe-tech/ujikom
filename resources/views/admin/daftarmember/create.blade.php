@extends('layouts.app')

@section('title', 'Tambah Member')

@section('content')
<div class="card">
    <div class="card-header">
        <h3>Tambah Member Baru</h3>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.daftarmember.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label for="NamaPelanggan" class="form-label">Nama</label>
                <input type="text" class="form-control" id="NamaPelanggan" name="NamaPelanggan" value="{{ old('NamaPelanggan') }}" required>
            </div>

            <div class="mb-3">
                <label for="NomorTelepon" class="form-label">Telepon</label>
                <input type="text" class="form-control" id="NomorTelepon" name="NomorTelepon" value="{{ old('NomorTelepon') }}">
            </div>

            <div class="mb-3">
                <label for="Alamat" class="form-label">Alamat</label>
                <textarea class="form-control" id="Alamat" name="Alamat" rows="3">{{ old('Alamat') }}</textarea>
            </div>

            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('admin.daftarmember-member') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection
