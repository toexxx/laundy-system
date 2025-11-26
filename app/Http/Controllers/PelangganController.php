<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use Illuminate\Http\Request;

class PelangganController extends Controller
{
    public function index()
    {
        $pelanggan = Pelanggan::all();
        return view('pelanggan', compact('pelanggan'));
    }

    public function store(Request $request)
{
    try {
        $request->validate([
            'nama' => 'required|string|max:100',
            'no_telepon' => 'nullable|string|max:20',
            'alamat' => 'nullable|string',
            'tanggal_daftar' => 'required|date',
        ]);

        $pelanggan = Pelanggan::create([
            'nama' => $request->nama,
            'no_telepon' => $request->no_telepon,
            'alamat' => $request->alamat,
            'tanggal_daftar' => $request->tanggal_daftar ?? now()->format('Y-m-d'),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Pelanggan berhasil ditambahkan!',
            'data' => $pelanggan
        ]);

    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Error saving data',
            'error' => $e->getMessage()
        ], 500);
    }
}

    public function show($id)
{
    $pelanggan = Pelanggan::findOrFail($id);
    return response()->json($pelanggan);
}

public function update(Request $request, $id)
{
    $request->validate([
        'nama' => 'required|string|max:100',
        'no_telepon' => 'nullable|string|max:20',
        'alamat' => 'nullable|string',
        'tanggal_daftar' => 'required|date',
    ]);

    $pelanggan = Pelanggan::findOrFail($id);
    $pelanggan->update($request->all());

    return response()->json(['success' => 'Pelanggan berhasil diupdate!']);
}

public function destroy($id)
{
    $pelanggan = Pelanggan::findOrFail($id);
    $pelanggan->delete();

    return response()->json(['success' => 'Pelanggan berhasil dihapus!']);
}
public function getData()
{
    try {
        $pelanggan = Pelanggan::select(
            'id_pelanggan',  // PASTIKAN KOLOM INI ADA
            'nama', 
            'no_telepon', 
            'alamat', 
            'tanggal_daftar',
            'created_at'
        )->orderBy('created_at', 'desc')->get();
        
        return response()->json([
            'success' => true,
            'data' => $pelanggan
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Failed to load data',
            'error' => $e->getMessage()
        ], 500);
    }
}
}