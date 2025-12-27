@extends('layouts.app')

@section('title', 'Kelola Produk')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Kelola Produk</h2>
    <a href="{{ route('admin.produk.create') }}" class="btn btn-primary">+ Tambah Produk</a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Nama Produk</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($produk as $p)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $p->NamaProduk }}</td>
                        <td>Rp {{ number_format($p->Harga, 0, ',', '.') }}</td>
                        <td><span class="badge @if($p->Stok > 0) bg-success @else bg-danger @endif">{{ $p->Stok }}</span></td>
                        <td>
                            <a href="{{ route('admin.produk.edit', $p->ProdukID) }}" class="btn btn-sm btn-warning">Edit</a>
                            <form action="{{ route('admin.produk.destroy', $p->ProdukID) }}" method="POST" style="display:inline;">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin?')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@endsection
