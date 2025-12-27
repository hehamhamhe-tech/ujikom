@extends('layouts.app')

@section('title', 'Laporan Stok Barang')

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
    <h2>Laporan Stok Barang</h2>
    <button onclick="window.print()" class="btn btn-secondary">Print</button>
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
                    <th>Status Stok</th>
                    <th>Nilai Stok</th>
                </tr>
            </thead>
            <tbody>
                @forelse($produk as $p)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $p->NamaProduk }}</td>
                        <td>Rp {{ number_format($p->Harga, 0, ',', '.') }}</td>
                        <td>{{ $p->Stok }}</td>
                        <td>
                            @if($p->Stok == 0)
                                <span class="badge bg-danger">HABIS</span>
                            @elseif($p->Stok < 10)
                                <span class="badge bg-warning">RENDAH</span>
                            @else
                                <span class="badge bg-success">NORMAL</span>
                            @endif
                        </td>
                        <td>Rp {{ number_format($p->Harga * $p->Stok, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted">Belum ada produk</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($produk->count() > 0)
        <div class="card-footer bg-light">
            <div class="row">
                <div class="col-md-6"></div>
                <div class="col-md-6">
                    <table class="table table-sm mb-0">
                        <tr>
                            <td colspan="5" class="text-end fw-bold">Total Produk</td>
                            <td class="fw-bold text-primary">
                            {{ $produk->count() }}

                            </td>
                        </tr>
                        <tr>
                            <td colspan="5" class="text-end fw-bold">Total Stok</td>
                            <td class="fw-bold text-primary">
                            {{ $produk->sum('Stok') }} unit
                        </td>
                        </tr>
                    <tfoot>
                         <tr>
                            <td colspan="5" class="text-end fw-bold">Total Nilai Stok</td>
                            <td class="fw-bold text-primary">
                                Rp {{ number_format($produk->sum(function($p){ return $p->Harga * $p->Stok; }), 0, ',', '.') }}
                            </td>
                        </tr>
                    </tfoot>
                    </table>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
