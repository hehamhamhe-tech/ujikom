<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use App\Models\Penjualan;
use App\Models\DetailPenjualan;
use App\Models\Pelanggan;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Exception;

class TransaksiController extends Controller
{

    // Form transaksi penjualan
    public function create()
    {
        $produk = Produk::where('Stok', '>', 0)->get();
        $pelanggan = Pelanggan::all();
        return view('petugas.transaksi.create', [
            'produk' => $produk,
            'pelanggan' => $pelanggan
        ]);
    }

    // Proses transaksi
    public function store(Request $request)
    {
        $validated = $request->validate([
            'PelangganID' => 'nullable|integer',
            'items' => 'required|array',
            'items.*.ProdukID' => 'required|integer',
            'items.*.JumlahProduk' => 'required|integer|min:1',
        ]);

        try {
            DB::beginTransaction();

            $totalHarga = 0;

            // Hitung total harga
            foreach ($validated['items'] as $item) {
                $produk = Produk::findOrFail($item['ProdukID']);
                $totalHarga += $produk->Harga * $item['JumlahProduk'];
            }

         $diskon = 0;

            if ($validated['PelangganID']) {
                $pelanggan = Pelanggan::findOrFail($validated['PelangganID']);
                
                if ($totalHarga >= 500000) {
                    $diskon = 15; 
                } elseif ($totalHarga >= 100000) {
                    $diskon = 10;
                } else {
                    $diskon = 0; 
                }
            }

            $totalSetelahDiskon = $totalHarga - ($totalHarga * $diskon / 100);

            // penjualan
            $penjualan = Penjualan::create([
                'PelangganID' => $validated['PelangganID'] ?? null,
                'TanggalPenjualan' => now(),
                'TotalHarga' => $totalSetelahDiskon,
                'PelangganDiskon' => $diskon,
            ]);

            // detail penjualan
            foreach ($validated['items'] as $item) {
                $produk = Produk::findOrFail($item['ProdukID']);

                // Validasi stok
                if ($produk->Stok < $item['JumlahProduk']) {
                    throw new Exception("Stok {$produk->NamaProduk} tidak cukup!");
                }

                // Kurangi stok
                $produk->decrement('Stok', $item['JumlahProduk']);

                // Buat detail penjualan
                DetailPenjualan::create([
                    'PenjualanID' => $penjualan->PenjualanID,
                    'ProdukID' => $produk->ProdukID,
                    'JumlahProduk' => $item['JumlahProduk'],
                    'Subtotal' => $produk->Harga * $item['JumlahProduk'],
                ]);
            }

            DB::commit();

            return redirect()->route('petugas.transaksi.invoice', $penjualan->PenjualanID)
                           ->with('success', 'Transaksi berhasil diproses!');
        } catch (Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error: ' . $e->getMessage());
        }
    }


    // struk
    public function invoice($id)
    {
        $penjualan = Penjualan::with('detailPenjualan.produk', 'pelanggan')->findOrFail($id);
        return view('petugas.transaksi.invoice', ['penjualan' => $penjualan]);
    }

    // Laporan transaksi
    public function laporan(Request $request)
    {
        $query = Penjualan::query();

        if ($request->tanggal_mulai && $request->tanggal_akhir) {
            $query->whereBetween('TanggalPenjualan', [
                $request->tanggal_mulai . ' 00:00:00',
                $request->tanggal_akhir . ' 23:59:59'
            ]);
        }

        $penjualan = $query->with('pelanggan', 'detailPenjualan')
                           ->orderBy('TanggalPenjualan', 'desc')
                           ->get();
        return view('petugas.transaksi.laporan', ['penjualan' => $penjualan]);
    }

    public function history()
    {
        $penjualan = \App\Models\Penjualan::with(['pelanggan'])->latest()->paginate(10);
        return view('petugas.transaksi.history', compact('penjualan'));
    }

    public function historyAdmin()
    {
        $penjualan = \App\Models\Penjualan::with(['pelanggan'])->latest()->get();
        return view('petugas.transaksi.history', compact('penjualan'));
    }

public function searchProducts(Request $request)
{
    if (strlen($request->q) < 2) {
        return response()->json([]);
    }

    return response()->json(
        \App\Models\Produk::where('NamaProduk', 'like', "%{$request->q}%")
            ->where('Stok', '>', 0)
            ->select('ProdukID as id', 'NamaProduk as nama', 'Harga as harga', 'Stok as stok')
            ->limit(10)
            ->get()
    );
}
}
