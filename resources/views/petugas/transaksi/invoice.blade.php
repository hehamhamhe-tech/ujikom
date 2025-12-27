@extends('layouts.app')

@section('title', 'Invoice Penjualan')

@section('content')
<style>
    @media print {
        .sidebar, nav, header, .btn, .no-print {
            display: none !important;
        }

        body, .container, .container-fluid, .content, .card {
            background-color: white !important;
            width: 100% !important;
            margin: 0 !important;
            padding: 0 !important;
            box-shadow: none !important;
            border: none !important;
        }

        .card-header {
            background-color: white !important; 
            color: black !important; 
            border-bottom: 2px solid black !important;
            text-align: center;
        }

        table {
            color: black !important;
        }
    }
</style>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-primary text-white text-center">
                <h4 class="mb-0">FAKTUR / STRUK PENJUALAN</h4>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong>No. Faktur:</strong> {{ str_pad($penjualan->PenjualanID, 5, '0', STR_PAD_LEFT) }}<br>
                        <strong>Tanggal:</strong> {{ date('d/m/Y', strtotime($penjualan->TanggalPenjualan)) }}
                    </div>
                    <div class="col-md-6 text-end">
                        @if($penjualan->pelanggan)
                            <strong>Pelanggan:</strong> {{ $penjualan->pelanggan->NamaPelanggan }}<br>
                            <strong>No. Telp:</strong> {{ $penjualan->pelanggan->NomorTelepon }}
                        @else
                            <strong>Pelanggan:</strong> Umum
                        @endif
                    </div>
                </div>

                <hr>

                <table class="table table-sm">
                    <thead class="table-light">
                        <tr>
                            <th>Produk</th>
                            <th class="text-end">Harga</th>
                            <th class="text-end">Qty</th>
                            <th class="text-end">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($penjualan->detailPenjualan as $detail)
                            <tr>
                                <td>{{ $detail->produk->NamaProduk }}</td>
                                <td class="text-end">Rp {{ number_format($detail->produk->Harga, 0, ',', '.') }}</td>
                                <td class="text-end">{{ $detail->JumlahProduk }}</td>
                                <td class="text-end">Rp {{ number_format($detail->Subtotal, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <hr>

                <!-- Summary -->
                <div class="row">
                    <div class="col-md-6"></div>
                    <div class="col-md-6">
                        <table class="table table-sm mb-0">
                            <tr>
                                <td><strong>Subtotal:</strong></td>
                                <td class="text-end">Rp {{ number_format($penjualan->detailPenjualan->sum('Subtotal'), 0, ',', '.') }}</td>
                            </tr>
                            @if($penjualan->PelangganDiskon > 0)
                                <tr class="table-warning">
                                    <td><strong>Diskon ({{ $penjualan->PelangganDiskon }}%):</strong></td>
                                    <td class="text-end">- Rp {{ number_format($penjualan->detailPenjualan->sum('Subtotal') * $penjualan->PelangganDiskon / 100, 0, ',', '.') }}</td>
                                </tr>
                            @endif
                            <tr class="table-active">
                                <td><strong>TOTAL:</strong></td>
                                <td class="text-end"><strong>Rp {{ number_format($penjualan->TotalHarga, 0, ',', '.') }}</strong></td>
                            </tr>
                        </table>
                    </div>
                </div>

                <hr>
                <p class="text-center text-muted small mt-4">Terima kasih atas pembelian Anda!</p>

                <div class="mt-4 text-center">
                    <button onclick="window.print()" class="btn btn-secondary me-2">Cetak</button>
                    <a href="{{ route('petugas.transaksi.create') }}" class="btn btn-primary">Transaksi Baru</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
