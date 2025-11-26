<?php

namespace App\Http\Controllers;

use App\Models\OrderLaundry;
use App\Models\Pelanggan;
use Illuminate\Http\Request;

class OrderLaundryController extends Controller
{
    public function index()
    {
        return view('orderan');
    }

    public function getData()
    {
        try {
            $orders = OrderLaundry::with('pelanggan')
                ->select('id_order', 'id_pelanggan', 'no_order', 'tanggal_masuk', 'tanggal_selesai', 'jenis_laundry', 'berat', 'total_harga', 'status', 'catatan')
                ->orderBy('created_at', 'desc')
                ->get();

            return response()->json([
                'success' => true,
                'data' => $orders
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to load data',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'id_pelanggan' => 'required|exists:pelanggan,id_pelanggan',
                'no_order' => 'required|string|unique:order_laundry,no_order',
                'tanggal_masuk' => 'required|date',
                'tanggal_selesai' => 'required|date',
                'jenis_laundry' => 'required|in:reguler,express,kilat',
                'berat' => 'required|numeric|min:0.1',
                'total_harga' => 'required|numeric|min:0',
                'status' => 'required|in:pending,dicuci,disetrika,selesai,diambil',
                'catatan' => 'nullable|string'
            ]);

            $order = OrderLaundry::create($request->all());

            return response()->json([
                'success' => true,
                'message' => 'Order berhasil ditambahkan!',
                'data' => $order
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
        try {
            $order = OrderLaundry::with('pelanggan')->findOrFail($id);
            return response()->json($order);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Order not found',
                'error' => $e->getMessage()
            ], 404);
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $request->validate([
                'id_pelanggan' => 'required|exists:pelanggan,id_pelanggan',
                'no_order' => 'required|string|unique:order_laundry,no_order,' . $id . ',id_order',
                'tanggal_masuk' => 'required|date',
                'tanggal_selesai' => 'required|date',
                'jenis_laundry' => 'required|in:reguler,express,kilat',
                'berat' => 'required|numeric|min:0.1',
                'total_harga' => 'required|numeric|min:0',
                'status' => 'required|in:pending,dicuci,disetrika,selesai,diambil',
                'catatan' => 'nullable|string'
            ]);

            $order = OrderLaundry::findOrFail($id);
            $order->update($request->all());

            return response()->json([
                'success' => true,
                'message' => 'Order berhasil diupdate!',
                'data' => $order
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error updating data',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $order = OrderLaundry::findOrFail($id);
            $order->delete();

            return response()->json([
                'success' => true,
                'message' => 'Order berhasil dihapus!'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error deleting data',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function getPelanggan()
    {
        try {
            $pelanggan = Pelanggan::select('id_pelanggan', 'nama')->get();
            return response()->json([
                'success' => true,
                'data' => $pelanggan
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to load pelanggan',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}