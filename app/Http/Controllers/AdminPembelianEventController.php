<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;

class AdminPembelianEventController extends Controller
{
    // Untuk menampilkan semua pembelian
    public function index()
    {
        $response = Http::get('http://localhost:8000/api/admin/pembelian-event');

        if ($response->successful()) {
            $data = $response->json();

            return view('admin.pembelian.event.index', [
                'pembelian' => $data['data'] ?? []
            ]);
        } else {
            return view('admin.pembelian.event.index', [
                'pembelian' => [],
                'error' => 'Gagal mengambil data dari API.'
            ]);
        }
    }

    // Untuk ambil detail pembelian
    public function show($id)
    {
        $response = Http::get("http://localhost:8000/api/admin/pembelian-event/{$id}");
        $data = $response->json();

        return response()->json([
            'detail' => $data,
        ]);
    }

    // Untuk ambil data pembayaran langsung via id_pembayaran
    public function showPembayaran($id)
    {
        $response = Http::get("http://localhost:8000/api/admin/pembayaran-event/{$id}");

        if ($response->successful()) {
            return response()->json($response->json());
        }

        return response()->json([
            'error' => true,
            'message' => 'Data pembayaran tidak ditemukan'
        ], 404);
    }
}
