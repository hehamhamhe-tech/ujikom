@extends('layouts.app')

@section('title', 'History Transaksi')

@section('content')
<h2 class="mb-4">History Transaksi Penjualan</h2>

@if($penjualan->count() > 0)
    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>No. Faktur</th>
                        <th>Tanggal</th>
                        <th>Pelanggan</th>
                        <th>Total Harga</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($penjualan as $p)
                        <tr>
                            <td><strong>{{ str_pad($p->PenjualanID, 5, '0', STR_PAD_LEFT) }}</strong></td>
                            <td>{{ $p->TanggalPenjualan->format('d/m/Y ') }}</td>
                            <td>{{ $p->pelanggan ? $p->pelanggan->NamaPelanggan : 'Umum' }}</td>
                            <td>Rp {{ number_format($p->TotalHarga, 0, ',', '.') }}</td>
                            <td>
                                <a href="{{ route('petugas.transaksi.invoice', $p->PenjualanID) }}"
                                   class="btn btn-sm btn-info">Lihat</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{ $penjualan->links() }}
@else
    <div class="alert alert-info">
        Belum ada transaksi. <a href="{{ route('petugas.transaksi.create') }}" class="alert-link">Buat transaksi baru</a>
    </div>
@endif
@endsection
