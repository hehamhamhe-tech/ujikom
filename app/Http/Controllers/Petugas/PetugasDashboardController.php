<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Penjualan;
use Illuminate\Http\Request;

class PetugasDashboardController extends Controller
{
    public function index()
    {
        $hariIni = Penjualan :: whereDate('TanggalPenjualan', now())->sum('TotalHarga');

        return view('petugas.dashboard', ['hariIni' => $hariIni]);
    }
}
