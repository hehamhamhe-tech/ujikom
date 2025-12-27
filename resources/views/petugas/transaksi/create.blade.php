@extends('layouts.app')

@section('title', 'Transaksi Penjualan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold text-dark">Transaksi Penjualan</h2>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card shadow-sm border-0">
            <div class="card-header py-3 border-bottom">
                <h5 class="mb-0 fw-bold text-secondary">Form Transaksi</h5>
            </div>
            <div class="card-body p-4">
                <form id="formTransaksi" action="{{ route('petugas.transaksi.store') }}" method="POST">
                    @csrf

                    <div class="mb-4">
                        <label for="PelangganID" class="form-label fw-bold">Pelanggan/Member</label>
                        <select class="form-select" id="PelangganID" name="PelangganID">
                            <option value="">-- Pelanggan Umum --</option>
                            @foreach($pelanggan as $p)
                                <option value="{{ $p->PelangganID }}">{{ $p->NamaPelanggan }} ({{ $p->NomorTelepon }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="table-responsive mb-4">
                        <table class="table table-bordered table-hover align-middle" id="tableProduk">
                            <thead class="table-light">
                                <tr>
                                    <th>Produk</th>
                                    <th style="width: 150px;">Harga</th>
                                    <th style="width: 100px;" class="text-center">Qty</th>
                                    <th style="width: 150px;">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody id="itemsList">
                                <tr id="emptyRow">
                                    <td colspan="5" class="text-center py-4 text-muted">
                                        Tambahkan produk...
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="card bg-light border-0">
                        <div class="card-body">
                            <label class="form-label fw-bold small">Tambah Item</label>
                            
                            <div class="row g-2">
                                <div class="col-md-6 position-relative">
                                    <input type="text" id="product_search" class="form-control" placeholder="Cari nama produk..." autocomplete="off">
                                    
                                    <div id="product-results" class="list-group position-absolute w-100 shadow mt-1" 
                                         style="display: none; max-height: 200px; overflow-y: auto; z-index: 1000;">
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <input type="number" id="qtyInput" class="form-control" placeholder="Jml" min="1" value="1">
                                </div>

                                <div class="col-md-3">
                                    <button type="button" class="btn btn-success w-100" onclick="tambahItem()">
                                        + Tambah
                                    </button>
                                </div>
                            </div>

                            <input type="hidden" id="selected_product_id" name="product_id" value="">
                        </div>
                    </div>

                    <div id="hiddenInputsContainer"></div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-light py-3 border-bottom">
                <h5 class="mb-0 fw-bold text-secondary">Pembayaran</h5>
            </div>
            <div class="card-body p-4">
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Total Item</span>
                    <span class="fw-bold" id="totalItem">0</span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Total Harga</span>
                    <span class="fw-bold" id="totalHarga">Rp 0</span>
                </div>
                <div class="d-flex justify-content-between mb-3 border-bottom pb-3">
                    <span class="text-muted">Diskon Member</span>
                    <span class="fw-bold text-success" id="diskonInfo">0%</span>
                </div>
                
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <span class="h5 mb-0 fw-bold">Total Tagihan</span>
                    <span class="h3 mb-0 fw-bold text-primary" id="totalBayar">Rp 0</span>
                </div>

                <div class="mb-3">
                    <label for="uangBayar" class="form-label fw-bold">Uang Diterima (Rp)</label>
                    <input type="number" id="uangBayar" class="form-control form-control-lg border-primary" placeholder="0">
                </div>

                <div class="d-flex justify-content-between align-items-center p-3 bg-light rounded mb-4">
                    <span class="fw-bold text-secondary">Kembalian</span>
                    <span class="h4 mb-0 fw-bold text-secondary" id="labelKembalian">Rp 0</span>
                </div>

                <button type="button" id="btnProses" class="btn btn-primary w-100 py-2 fw-bold" onclick="submitForm()" disabled>
                    Proses Transaksi
                </button>
            </div>
        </div>
    </div>
</div>

<script>
let items = [];
let totalTagihanGlobal = 0; 

function number_format(num) {
    return new Intl.NumberFormat('id-ID').format(num);
}

document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('product_search');
    const resultsDiv = document.getElementById('product-results');
    const qtyInput = document.getElementById('qtyInput');
    const uangBayarInput = document.getElementById('uangBayar'); 
    const btnProses = document.getElementById('btnProses');
    const labelKembalian = document.getElementById('labelKembalian');
    
    let selectedProduct = null;

    uangBayarInput.addEventListener('input', hitungKembalian);

    function hitungKembalian() {
        const uangMasuk = parseFloat(uangBayarInput.value) || 0;

        if (uangMasuk === 0) {
            labelKembalian.textContent = 'Rp 0';
            labelKembalian.className = 'h4 mb-0 fw-bold text-secondary'; 
            btnProses.disabled = true;
            return; 
        }

        const kembalian = uangMasuk - totalTagihanGlobal;

        if (kembalian >= 0) {
            labelKembalian.textContent = 'Rp ' + number_format(kembalian);
            labelKembalian.className = 'h4 mb-0 fw-bold text-success';
            
            if (items.length > 0) {
                btnProses.disabled = false;
            }
        } 
        else {
            labelKembalian.textContent = '- Rp ' + number_format(Math.abs(kembalian));
            labelKembalian.className = 'h4 mb-0 fw-bold text-danger';
            btnProses.disabled = true;
        }
    }

    searchInput.addEventListener('input', async () => {
        const q = searchInput.value.trim();
        resultsDiv.style.display = 'none';
        if (q.length < 2) return;

        try {
            const res = await fetch("{{ route('petugas.produk.search') }}?q=" + encodeURIComponent(q));
            const products = await res.json();

            resultsDiv.innerHTML = products.length
                ? products.map(p => `
                    <button type="button" class="list-group-item list-group-item-action"
                         data-id="${p.id}" data-nama="${p.nama}" data-harga="${p.harga}" data-stok="${p.stok}">
                        <div class="fw-bold">${p.nama}</div>
                        <small class="text-muted">Rp ${number_format(p.harga)} • Stok: ${p.stok}</small>
                    </button>
                  `).join('')
                : '<div class="list-group-item text-muted">Produk tidak ditemukan</div>';

            resultsDiv.style.display = 'block';
        } catch (e) {
            console.error(e);
            resultsDiv.innerHTML = '<div class="list-group-item text-danger">Gagal memuat produk</div>';
            resultsDiv.style.display = 'block';
        }
    });

    resultsDiv.addEventListener('click', (e) => {
        const el = e.target.closest('[data-id]');
        if (!el) return;
        selectedProduct = {
            id: el.dataset.id,
            nama: el.dataset.nama,
            harga: parseFloat(el.dataset.harga),
            stok: parseInt(el.dataset.stok)
        };
        searchInput.value = selectedProduct.nama;
        resultsDiv.style.display = 'none';
        qtyInput.focus();
    });

    document.addEventListener('click', (e) => {
        if (!resultsDiv.contains(e.target) && e.target !== searchInput) {
            resultsDiv.style.display = 'none';
        }
    });

    window.tambahItem = () => {
        const qty = parseInt(qtyInput.value);
        if (!selectedProduct) return alert('Pilih produk terlebih dahulu!');
        if (qty < 1) return alert('Jumlah minimal 1');
        if (qty > selectedProduct.stok) return alert(`Stok tidak cukup! Tersedia: ${selectedProduct.stok}`);

        items.push({ ...selectedProduct, JumlahProduk: qty, ProdukID: selectedProduct.id });
        renderTable();
        searchInput.value = '';
        qtyInput.value = '1';
        selectedProduct = null;
        searchInput.focus();
    };

    function renderTable() {
        const tbody = document.getElementById('itemsList');
        if (items.length === 0) {
            tbody.innerHTML = '<tr id="emptyRow"><td colspan="5" class="text-center py-4 text-muted">Tambahkan produk...</td></tr>';
            updateRingkasan();
            return;
        }

        tbody.innerHTML = items.map((item, i) => {
            const subtotal = item.harga * item.JumlahProduk;
            return `
                <tr>
                    <td>${item.nama}</td>
                    <td>Rp ${number_format(item.harga)}</td>
                    <td class="text-center">${item.JumlahProduk}</td>
                    <td>Rp ${number_format(subtotal)}</td>
                    <td class="text-center">
                       
                    </td>
                </tr>
            `;
        }).join('');
        updateRingkasan();
    }

    function updateRingkasan() {
        const totalHarga = items.reduce((sum, item) => sum + item.harga * item.JumlahProduk, 0);
        const pelangganID = document.getElementById('PelangganID').value;
        const diskon = pelangganID
            ? (totalHarga >= 500000 ? 15 : totalHarga >= 100000 ? 10 : 0)
            : 0;
        
        totalTagihanGlobal = totalHarga - (totalHarga * diskon / 100);

        document.getElementById('totalItem').textContent = items.length;
        document.getElementById('totalHarga').textContent = 'Rp ' + number_format(totalHarga);
        document.getElementById('diskonInfo').textContent = diskon + '%';
        document.getElementById('totalBayar').textContent = 'Rp ' + number_format(totalTagihanGlobal);

        hitungKembalian();
    }

    window.submitForm = () => {
        const form = document.getElementById('formTransaksi');
        if (items.length === 0) return alert('Tambahkan minimal 1 produk!');
        
        const uangMasuk = parseFloat(uangBayarInput.value) || 0;
        if (uangMasuk < totalTagihanGlobal) return alert('Uang pembayaran kurang!');

        const container = document.getElementById('hiddenInputsContainer');
        container.innerHTML = '';

        const pelangganID = document.getElementById('PelangganID').value;
        const totalHarga = items.reduce((sum, item) => sum + item.harga * item.JumlahProduk, 0);
        const diskonValue = pelangganID ? (totalHarga >= 500000 ? 15 : totalHarga >= 100000 ? 10 : 0) : 0;

        container.innerHTML = `
            <input type="hidden" name="PelangganID" value="${pelangganID || ''}">
            <input type="hidden" name="Diskon" value="${diskonValue}">
            <input type="hidden" name="Bayar" value="${uangMasuk}">
            <input type="hidden" name="Kembalian" value="${uangMasuk - totalTagihanGlobal}">
        `;

        items.forEach((item, i) => {
            container.innerHTML += `
                <input type="hidden" name="items[${i}][ProdukID]" value="${item.ProdukID}">
                <input type="hidden" name="items[${i}][JumlahProduk]" value="${item.JumlahProduk}">
            `;
        });

        form.submit();
    };

    qtyInput.addEventListener('keypress', (e) => {
        if (e.key === 'Enter') {
            e.preventDefault();
            tambahItem();
        }
    });

    document.getElementById('PelangganID').addEventListener('change', updateRingkasan);
});
</script>
@endsection