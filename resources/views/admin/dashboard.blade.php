@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="card h-100 border-primary border-start border-4">
            <div class="card-body">
                <small class="text-secondary text-uppercase fw-bold">Total Penjualan</small>
                <h3 class="fw-bold text-white mt-2">Rp {{ number_format($totalPenjualan, 0, ',', '.') }}</h3>
                <i class="fas fa-wallet position-absolute end-0 top-0 m-3 text-primary opacity-25 fa-3x"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card h-100 border-success border-start border-4">
            <div class="card-body">
                <small class="text-secondary text-uppercase fw-bold">Total Transaksi</small>
                <h3 class="fw-bold text-white mt-2">{{ $totalTransaksi }}</h3>
                <i class="fas fa-shopping-basket position-absolute end-0 top-0 m-3 text-success opacity-25 fa-3x"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card h-100 border-warning border-start border-4">
            <div class="card-body">
                <small class="text-secondary text-uppercase fw-bold">Total Produk</small>
                <h3 class="fw-bold text-white mt-2">{{ $totalProduk }}</h3>
                <i class="fas fa-box-open position-absolute end-0 top-0 m-3 text-warning opacity-25 fa-3x"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card h-100 border-info border-start border-4">
            <div class="card-body">
                <small class="text-secondary text-uppercase fw-bold">Total Member</small>
                <h3 class="fw-bold text-white mt-2">{{ $totalPelanggan }}</h3>
                <i class="fas fa-users position-absolute end-0 top-0 m-3 text-info opacity-25 fa-3x"></i>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Grafik Penjualan</span>
            </div>
            <div class="card-body">
                <canvas id="chartPenjualan" height="100"></canvas>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-header">
                Menu Cepat
            </div>
            <div class="card-body">
                <a href="{{ route('admin.produk.create') }}" class="btn btn-outline-primary w-100 mb-3 text-start">
                    <i class="fas fa-plus me-2"></i> Tambah Produk Baru
                </a>
                <a href="{{ route('admin.users.index') }}" class="btn btn-outline-info w-100 mb-3 text-start">
                    <i class="fas fa-user-plus me-2"></i> Tambah User
                </a>
                <div class="alert alert-dark d-flex align-items-center m-0">
                    <i class="fas fa-info-circle me-2 text-warning"></i>
                    <small>Pastikan stok barang selalu dicek berkala.</small>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Grafik Dummy biar keren
    const ctx = document.getElementById('chartPenjualan');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'],
            datasets: [{
                label: 'Pendapatan',
                data: [150000, 300000, 250000, 400000, 350000, 500000, 600000],
                borderColor: '#3b82f6',
                backgroundColor: 'rgba(59, 130, 246, 0.1)',
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            plugins: { legend: { display: false } },
            scales: {
                y: { grid: { color: '#334155' }, ticks: { color: '#cbd5e1' } },
                x: { grid: { display: false }, ticks: { color: '#cbd5e1' } }
            }
        }
    });
</script>
@endsection