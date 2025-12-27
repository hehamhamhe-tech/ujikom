<?php
namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Pelanggan;
use Illuminate\Http\Request;

class PelangganController extends Controller
{

    public function index()
    {
        $pelanggan = Pelanggan::paginate(10);
        return view('petugas.pelanggan.index', ['pelanggan' => $pelanggan]);
    }

    
    public function create()
    {
        return view('petugas.pelanggan.create');
    }

    
    public function store(Request $request)
    {
        $request->validate([
            'NamaPelanggan' => 'required|string|max:255',
            'Alamat' => 'required|string',
            'NomorTelepon' => 'required|string|max:15'
        ]);

        Pelanggan::create($request->all());
        return redirect()->route('petugas.pelanggan.create')->with('success', 'Member berhasil ditambahkan');
    }
}
