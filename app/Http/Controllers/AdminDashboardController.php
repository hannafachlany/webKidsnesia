<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log; // untuk mencatat log error atau info

class AdminDashboardController extends Controller
{
    // Menampilkan halaman dashboard utama admin
    public function index(Request $request)
    {
        $admin = session('admin'); // Ambil data admin dari session
        $namaAdmin = $admin['nama'] ?? 'Admin'; // Jika tidak ada, fallback ke 'Admin'

        // Default nilai awal dashboard
        $jumlahPelanggan = 0;
        $jumlahPembayaran = 0;
        $totalPembayaranTiket = 0;
        $jumlahPembayaranMerch = 0;
        $totalPembayaranMerch = 0;
        $jumlahTiketTerjual = 0;

        try {
            // Ambil data statistik dashboard dari API
            $response = Http::get('http://localhost:8000/api/admin/dashboard/stats');

            // Jika response sukses
            if ($response->successful()) {
                $data = $response->json('data'); // Ambil data 'data' dari JSON

                // Ambil data pelanggan
                $jumlahPelanggan = $data['jumlahPelanggan'] ?? 0;

                // Data Tiket Event
                $jumlahPembayaran = $data['pembayaranTiketEvent']['jumlahPembayaran'] ?? 0;
                $totalPembayaranTiket = $data['pembayaranTiketEvent']['totalRupiah'] ?? 0;

                // Data Merchandise
                $jumlahPembayaranMerch = $data['pembayaranMerch']['jumlahBarangDibeli'] ?? 0;
                $totalPembayaranMerch = $data['pembayaranMerch']['totalRupiah'] ?? 0;

                // Jumlah tiket terjual (semua event)
                $jumlahTiketTerjual = $data['jumlahTiketTerjual'] ?? 0;
            }
        } catch (\Exception $e) {
            // Jika gagal ambil API, fallback ambil jumlah pelanggan dari database
            $jumlahPelanggan = DB::table('pelanggan')->count();
        }

        // Tampilkan ke view admin.dashboard
        return view('admin.dashboard', compact(
            'namaAdmin',
            'jumlahPelanggan',
            'jumlahPembayaran',
            'totalPembayaranTiket',
            'jumlahPembayaranMerch',
            'totalPembayaranMerch',
            'jumlahTiketTerjual'
        ));
    }

    // Fungsi untuk filter statistik berdasarkan tanggal (via AJAX)
    public function filterStats(Request $request)
    {
        $tanggal = $request->query('tanggal'); // Ambil tanggal dari parameter URL (?tanggal=...)

        try {
            // Panggil API untuk statistik berdasarkan tanggal
            $response = Http::get('http://localhost:8000/api/admin/dashboard/stats-by-date?tanggal=' . $tanggal);

            if ($response->successful()) {
                $data = $response->json('data');

                // Catat log data yang diterima (debugging)
                Log::info('Filtered Stats Response:', $data);

                return response()->json([
                    'error' => false,
                    'message' => 'Data filter berhasil diambil.',
                    'data' => [
                        'pembelianEvent' => [
                            'jumlahPembelian' => $data['pembelianEvent']['jumlahPembelian'] ?? 0,
                            'totalRupiah' => $data['pembelianEvent']['totalRupiah'] ?? 0,
                        ],
                        'pembelianMerch' => [
                            'jumlahPembelian' => $data['pembelianMerch']['jumlahPembelian'] ?? 0,
                            'totalRupiah' => $data['pembelianMerch']['totalRupiah'] ?? 0,
                        ]
                    ]
                ]);
            } else {
                // Catat error jika response tidak sukses
                Log::error('Filtered stats gagal: status response tidak sukses.', [
                    'status' => $response->status()
                ]);
            }
        } catch (\Exception $e) {
            // Catat log error jika ada exception saat fetch API
            Log::error('Exception saat ambil data filter:', [
                'message' => $e->getMessage()
            ]);

            return response()->json([
                'error' => true,
                'message' => 'Terjadi kesalahan saat mengambil data filter.'
            ], 500);
        }

        // Fallback jika response tidak sukses tapi tidak error
        return response()->json([
            'error' => true,
            'message' => 'Request gagal ke API statistik.',
        ]);
    }

    // Tampilkan halaman laporan admin
    public function laporanView()
    {
        return view('admin.laporan');
    }
}
