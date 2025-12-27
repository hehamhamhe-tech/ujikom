@extends('layouts.app')

@section('title', 'Petugas Dashboard')

@section('content')

<div class="balanced-container">
    <div class="balanced-header">
        <h1 class="balanced-title">Dashboard Petugas Kasir</h1>
        <p class="balanced-subtitle">Selamat datang, {{ auth()->user()->nama_user }}!</p>
    </div>

    <!-- Statistik -->
    <div class="stats-grid">
        <div class="stat-card primary">
            <div class="stat-title">Penjualan Hari Ini</div>
            <div class="stat-value">Rp {{ number_format($hariIni, 0, ',', '.') }}</div>
        </div>
        <div class="stat-card success">
            <div class="stat-title">Menu Cepat</div>
            <a href="{{ route('petugas.transaksi.create') }}" class="btn-light">Transaksi Baru</a>
        </div>
        <div class="stat-card info">
            <div class="stat-title">Manajemen Member</div>
            <a href="{{ route('petugas.pelanggan.create') }}" class="btn-light">Lihat Member</a>
        </div>
    </div>

    <div class="content-grid">
        <div class="panel">
            <div class="panel-header">
                <h2 class="panel-title">Panduan Cepat</h2>
            </div>
            <div class="panel-body">
                <ol>
                    <li>Pilih menu "Transaksi" untuk membuat transaksi penjualan baru</li>
                    <li>Pilih produk dan masukkan jumlah yang akan dijual</li>
                    <li>Jika pelanggan adalah member, pilih di dropdown untuk mendapat diskon otomatis</li>
                    <li>Proses transaksi dan cetak struk/faktur</li>
                    <li>Lihat history transaksi di menu "History"</li>
                </ol>
            </div>
        </div>

        <div class="panel">
            <div class="panel-header">
                <h2 class="panel-title">Fitur Diskon Member</h2>
            </div>
            <div class="panel-body">
                <p><strong>Diskon Otomatis Berlaku:</strong></p>
                <ul>
                    <li>Pembelian ≥ Rp 100.000 = Diskon 10%</li>
                    <li>Pembelian ≥ Rp 500.000 = Diskon 15%</li>
                </ul>
                <p class="access-note">
                    Diskon hanya berlaku untuk pelanggan yang terdaftar sebagai member.
                </p>
            </div>
        </div>
    </div>
</div>

<script>
    document.querySelectorAll('.stat-card').forEach(card => {
        card.addEventListener('mouseenter', () => {
            card.style.transform = 'translateY(-4px)';
        });
        card.addEventListener('mouseleave', () => {
            card.style.transform = 'translateY(0)';
        });
    });
</script>
@endsection
