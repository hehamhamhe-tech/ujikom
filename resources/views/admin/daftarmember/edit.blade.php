@extends('layouts.app')

@section('title', 'Edit Member')

@section('content')
<div class="card">
    <div class="card-header">
        <h3>Edit Member: {{ $daftarmember->NamaPelanggan }}</h3>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.daftarmember.update', $daftarmember->PelangganID) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="NamaPelanggan" class="form-label">Nama</label>
                <input type="text" class="form-control" id="NamaPelanggan" name="NamaPelanggan" value="{{ old('NamaPelanggan', $daftarmember->NamaPelanggan) }}" required>
            </div>

            <div class="mb-3">
                <label for="NomorTelepon" class="form-label">Telepon</label>
                <input type="text" class="form-control" id="NomorTelepon" name="NomorTelepon" value="{{ old('NomorTelepon', $daftarmember->NomorTelepon) }}">
            </div>

            <div class="mb-3">
                <label for="Alamat" class="form-label">Alamat</label>
                <textarea class="form-control" id="Alamat" name="Alamat" rows="3">{{ old('Alamat', $daftarmember->Alamat) }}</textarea>
            </div> 

            <button type="submit" class="btn btn-success">Simpan Perubahan</button>
            <a href="{{ route('admin.daftarmember-member') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection
