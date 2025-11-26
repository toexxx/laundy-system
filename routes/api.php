<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\OrderLaundryController;
use Illuminate\Support\Facades\DB;

Route::get('/pelanggan', [PelangganController::class, 'getData']);
Route::post('/pelanggan', [PelangganController::class, 'store']);
Route::get('/pelanggan/{id}', [PelangganController::class, 'show']);
Route::put('/pelanggan/{id}', [PelangganController::class, 'update']);
Route::delete('/pelanggan/{id}', [PelangganController::class, 'destroy']);

Route::get('/orderan', [OrderLaundryController::class, 'getData']);
Route::post('/orderan', [OrderLaundryController::class, 'store']);
Route::get('/orderan/{id}', [OrderLaundryController::class, 'show']);
Route::put('/orderan/{id}', [OrderLaundryController::class, 'update']);
Route::delete('/orderan/{id}', [OrderLaundryController::class, 'destroy']);
Route::get('/orderan-pelanggan/data', [OrderLaundryController::class, 'getPelanggan']);

// TAMBAHKAN ROUTE UNTUK STATUS ORDERAN
Route::get('/status-orderan', function () {
    try {
        // Query untuk mendapatkan data status orderan
        $statusOrderan = DB::table('order_laundry as o')
            ->leftJoin('pelanggan as p', 'o.id_pelanggan', '=', 'p.id_pelanggan')
            ->select(
                'o.id_order',
                'o.no_order',
                'o.tanggal_masuk',
                'o.status',
                'o.updated_at',
                'p.nama as nama_pelanggan',
                'p.no_telepon'
            )
            ->orderBy('o.updated_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $statusOrderan
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Failed to load status data',
            'error' => $e->getMessage()
        ], 500);
    }
});

// Route untuk update status orderan
Route::put('/status-orderan/{id}', function ($id, Request $request) {
    try {
        $request->validate([
            'status' => 'required|in:pending,dicuci,disetrika,selesai,diambil'
        ]);

        $updated = DB::table('order_laundry')
            ->where('id_order', $id)
            ->update([
                'status' => $request->status,
                'updated_at' => now()
            ]);

        if ($updated) {
            return response()->json([
                'success' => true,
                'message' => 'Status berhasil diupdate'
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Orderan tidak ditemukan'
        ], 404);

    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Gagal mengupdate status',
            'error' => $e->getMessage()
        ], 500);
    }
});