<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pelanggan;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    public function index()
    {
        $members = Pelanggan::paginate(10);
        return view('admin.daftarmember.member', compact('members'));
    }

    public function create()
    {
        return view('admin.daftarmember.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'NamaPelanggan' => 'required|string|max:255',
            'NomorTelepon' => 'nullable|string|max:20|unique:pelanggan,NomorTelepon',
            'Alamat' => 'nullable|varchar',
        ]);

        Pelanggan::create($validated);

        return redirect()->route('admin.daftarmember-member')->with('success', 'Member berhasil ditambahkan.');
    }


    public function edit(Pelanggan $daftarmember)
    {
        return view('admin.daftarmember.edit', compact('daftarmember'));
    }

    public function update(Request $request, Pelanggan $daftarmember)
    {
        $validated = $request->validate([
            'NamaPelanggan' => 'required|string|max:255',
            'NomorTelepon' => 'nullable|string|max:20|unique:pelanggan,NomorTelepon,' . $daftarmember->PelangganID . ',PelangganID',
            'Alamat' => 'nullable|string',
        ]);

        $daftarmember->update($validated);

        return redirect()->route('admin.daftarmember-member')->with('success', 'Member berhasil diperbarui.');
    }


    public function destroy(Pelanggan $daftarmember)
    {
        $daftarmember->delete();

        return redirect()->route('admin.daftarmember-member')->with('success', 'Member berhasil dihapus.');
    }
}
