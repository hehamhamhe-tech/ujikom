<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Penjualan;
use App\Models\Produk;
use App\Models\Pelanggan;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $totalPenjualan = Penjualan::sum('TotalHarga');
        $totalTransaksi = Penjualan::count();
        $totalProduk = Produk::count();
        $totalPelanggan = Pelanggan::count();

        return view('admin.dashboard', [
            'totalPenjualan' => $totalPenjualan,
            'totalTransaksi' => $totalTransaksi,
            'totalProduk' => $totalProduk,
            'totalPelanggan' => $totalPelanggan
        ]);
    }
}