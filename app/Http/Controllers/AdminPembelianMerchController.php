<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;

class AdminPembelianMerchController extends Controller
{
    // Menampilkan semua pembelian merchandise
    public function index()
    {
        $response = Http::get('http://localhost:8000/api/admin/pembelian-merch');

        if ($response->successful()) {
            $data = $response->json();

            // Kirim data ke Blade
            return view('admin.pembelian.merch.index', [
                'pembelian' => $data['data'] ?? [],
                'debug_json' => json_encode($data)
            ]);
        } else {
            return view('admin.pembelian.merch.index', [
                'pembelian' => [],
                'debug_json' => json_encode(['error' => true, 'message' => 'API gagal'])
            ]);
        }
    }


    // Menampilkan detail pembelian
    public function show($id)
    {
        $response = Http::get("http://localhost:8000/api/admin/pembelian-merch/{$id}");
        $data = $response->json();

        return response()->json([
            'detail' => $data,
        ]);
    }

    // Menampilkan detail pembayaran
    public function showPembayaran($id)
    {
        $response = Http::get("http://localhost:8000/api/admin/pembayaran-merch/{$id}");
        
        if ($response->successful()) {
            return response()->json($response->json());
        }

        return response()->json([
            'error' => true,
            'message' => 'Data pembayaran tidak ditemukan'
        ], 404);
    }
}
