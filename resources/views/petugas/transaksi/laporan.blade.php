@extends('layouts.app')

@section('title', 'Laporan Transaksi')

@section('content')
<style>
    @media print {
        .sidebar, nav, header, .btn, .no-print {
            display: none !important;
        }

        
        .table-responsive table th:last-child,
        .table-responsive table td:last-child {
            display: none !important;
        }

        .card-footer table th:last-child,
        .card-footer table td:last-child {
            display: table-cell !important;
        }

        body, .container, .container-fluid, .content, .card {
            width: 100% !important;
            margin: 0 !important;
            padding: 0 !important;
            background-color: white !important;
            box-shadow: none !important;
            border: none !important;
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }
    }
</style>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Laporan Transaksi Penjualan</h2>
    <button onclick="window.print()" class="btn btn-secondary">Print</button>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('petugas.laporan-transaksi') }}" class="row g-3">
            <div class="col-md-4">
                <label class="form-label">Dari Tanggal</label>
                <input type="date" class="form-control" name="tanggal_mulai" value="{{ request('tanggal_mulai') }}">
            </div>
            <div class="col-md-4">
                <label class="form-label">Sampai Tanggal</label>
                <input type="date" class="form-control" name="tanggal_akhir" value="{{ request('tanggal_akhir') }}">
            </div>
            <div class="col-md-4 d-flex align-items-end">
                <button type="submit" class="btn btn-primary w-100">Filter</button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>No. Faktur</th>
                    <th>Tanggal</th>
                    <th>Pelanggan</th>
                    <th>Subtotal</th>
                    <th>Diskon (%)</th>
                    <th>Total Bayar</th>
                </tr>
            </thead>
            <tbody>
                @forelse($penjualan as $p)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ str_pad($p->PenjualanID, 5, '0', STR_PAD_LEFT) }}</td>
                        <td>{{ $p->TanggalPenjualan->format('d/m/Y') }}</td>
                        <td>{{ $p->pelanggan ? $p->pelanggan->NamaPelanggan : 'Umum' }}</td>
                        <td>Rp {{ number_format($p->detailPenjualan->sum('Subtotal'), 0, ',', '.') }}</td>
                        <td>{{ $p->PelangganDiskon }}%</td>
                        <td><strong>Rp {{ number_format($p->TotalHarga, 0, ',', '.') }}</strong></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted">Tidak ada data</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($penjualan->count() > 0)
        <div class="card-footer bg-light">
            <div class="row">
                <div class="col-md-6"></div>
                <div class="col-md-6">
                    <table class="table table-sm mb-0">
                        <tr>
                            <td><strong>Total Transaksi:</strong></td>
                            <td class="text-end"><strong>{{ $penjualan->count() }}</strong></td>
                        </tr>
                        <tr>
                            <td><strong>Total Penjualan:</strong></td>
                            <td class="text-end"><strong>Rp {{ number_format($penjualan->sum('TotalHarga'), 0, ',', '.') }}</strong></td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
