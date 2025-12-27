<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    public function index()
    {
        $produk = Produk::paginate(10);
        return view('admin.produk.index', ['produk' => $produk]);
    }

    public function create()
    {
        return view('admin.produk.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'NamaProduk' => 'required|string|max:255',
            'Harga' => 'required|numeric|min:1000',
            'Stok' => 'required|integer|min:0'
        ]);

        Produk::create($request->all());
        return redirect()->route('admin.produk.index')->with('success', 'Produk berhasil ditambahkan');
    }

    public function edit($id)
    {
        $produk = Produk::find($id);
        return view('admin.produk.edit', ['produk' => $produk]);
    }

 
    public function update(Request $request, $id)
    {
        $request->validate([
            'NamaProduk' => 'required|string|max:255',
            'Harga' => 'required|numeric|min:1000',
            'Stok' => 'required|integer|min:0'
        ]);

        $produk = Produk::find($id);
        $produk->update($request->all());
        return redirect()->route('admin.produk.index')->with('success', 'Produk berhasil diperbarui');
    }


    public function destroy($id)
    {
        Produk::find($id)->delete();
        return redirect()->route('admin.produk.index')->with('success', 'Produk berhasil dihapus');
    }

    public function laporanStok()
    {
        $produk = Produk::all();
        return view('admin.laporan.stok', ['produk' => $produk]);
    }
}