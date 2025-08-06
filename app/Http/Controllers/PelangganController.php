<?php
namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class PelangganController extends Controller
{
    public function index(Request $request)
    {
        $page = $request->query('page', 1);

        $response = Http::get(env('API_URL') . '/admin/pelanggan', ['page' => $page]);

        if ($response->successful()) {
            $data = $response->json();
            return view('admin.pelanggan.daftarpelanggan', [
                'pelanggans' => $data['pelanggans'],
                'page' => $data['currentPage'],
                'totalPages' => $data['totalPages']
            ]);
        }

        return back()->with('error', 'Gagal mengambil data pelanggan dari API.');
    }

    public function getPembayaranByMembershipId($id)
    {
        $response = Http::get(env('API_URL') . "/admin/pembayaran-membership/{$id}");

        if ($response->successful()) {
            return response()->json($response->json());
        }

        return response()->json([
            'error' => true,
            'message' => 'Gagal mengambil data dari API.'
        ], 500);
    }

    public function updateStatus(Request $request, $id)
    {
        $response = Http::put(env('API_URL') . "/admin/pembayaran-membership/{$id}", [
            'status_pembayaran' => $request->status_pembayaran
        ]);

        if ($response->successful()) {
            return response()->json(['error' => false, 'message' => 'Berhasil']);
        }

        return response()->json(['error' => true, 'message' => 'Gagal update status.'], 500);
    }

    public function destroy($id)
    {
        $response = Http::delete(env('API_URL') . "/admin/pelanggan/{$id}");

        if ($response->successful()) {
            return response()->json([
                'error' => false,
                'message' => 'Pelanggan berhasil dihapus.'
            ]);
        }

        return response()->json([
            'error' => true,
            'message' => 'Gagal menghapus pelanggan.'
        ], $response->status());
    }

}
