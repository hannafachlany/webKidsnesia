<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ProdukController extends Controller
{
    public function index(Request $request)
    {
        $limit = 5;

        $search = $request->input('search');
        $pageEvent = $request->input('page_event', 1);
        $pageMerch = $request->input('page_merch', 1);

        // Ambil semua data dari API
        $eventResponse = Http::get('http://localhost:8000/api/admin/event');
        $merchResponse = Http::get('http://localhost:8000/api/admin/merch');

        $events = collect($eventResponse->json('listEvent') ?? []);
        $merches = collect($merchResponse->json('listMerchandise') ?? []);

        // Filter jika ada pencarian
        if ($search) {
            $events = $events->filter(function ($item) use ($search) {
                return str_contains(strtolower($item['namaEvent']), strtolower($search)) ||
                    str_contains(strtolower($item['deskripsiEvent']), strtolower($search));
            });

            $merches = $merches->filter(function ($item) use ($search) {
                return str_contains(strtolower($item['namaMerchandise']), strtolower($search)) ||
                    str_contains(strtolower($item['deskripsiMerchandise']), strtolower($search));
            });
        }

        // Hitung pagination
        $totalPagesEvent = ceil($events->count() / $limit);
        $totalPagesMerch = ceil($merches->count() / $limit);

        // Ambil data sesuai halaman
        $paginatedEvents = $events->slice(($pageEvent - 1) * $limit, $limit);
        $paginatedMerch = $merches->slice(($pageMerch - 1) * $limit, $limit);

        return view('admin.produk.dataproduk', [
            'events' => $paginatedEvents,
            'merches' => $paginatedMerch,
            'pageEvent' => $pageEvent,
            'pageMerch' => $pageMerch,
            'totalPagesEvent' => $totalPagesEvent,
            'totalPagesMerch' => $totalPagesMerch,
            'search' => $search
        ]);
    }

    public function storeEvent(Request $request)
    {
        $request->validate([
            'nama_event' => 'required|string',
            'harga_event' => 'required|numeric',
            'jadwal_event' => 'required|date',
            'deskripsi_event' => 'required|string',
            'kuota' => 'required|integer',
            'foto_event' => 'required|file|image|max:2048'
        ]);

        $file = $request->file('foto_event');

        // Format jadwal_event ke Y-m-d H:i:s
        $jadwalFormatted = date('Y-m-d H:i:s', strtotime($request->jadwal_event));

        $response = Http::attach(
            'foto_event',
            fopen($file->getPathname(), 'r'),
            $file->getClientOriginalName()
        )->post('http://localhost:8000/api/admin/event', [
            'nama_event' => $request->nama_event,
            'harga_event' => $request->harga_event,
            'jadwal_event' => $jadwalFormatted,
            'deskripsi_event' => $request->deskripsi_event,
            'kuota' => $request->kuota,
        ]);

        if ($response->successful()) {
            return redirect()->back()->with('success', 'Event berhasil ditambahkan!');
        } else {
            return redirect()->back()->with('error', 'Gagal menambahkan event. ' . $response->body());
        }
    }

    public function storeMerch(Request $request)
    {
        $request->validate([
            'nama_merchandise' => 'required|string',
            'harga_merchandise' => 'required|numeric',
            'deskripsi_merchandise' => 'required|string',
            'stok' => 'required|integer',
            'foto_merchandise' => 'required|file|image|max:2048'
        ]);

        $file = $request->file('foto_merchandise');

        $response = Http::attach(
            'foto_merchandise',
            fopen($file->getPathname(), 'r'),
            $file->getClientOriginalName()
        )->post('http://localhost:8000/api/admin/merch', [
            'nama_merchandise' => $request->nama_merchandise,
            'harga_merchandise' => $request->harga_merchandise,
            'deskripsi_merchandise' => $request->deskripsi_merchandise,
            'stok' => $request->stok,
        ]);

        if ($response->successful()) {
            return redirect()->back()->with('success', 'Merchandise berhasil ditambahkan!');
        } else {
            return redirect()->back()->with('error', 'Gagal menambahkan merchandise. ' . $response->body());
        }
    }

    public function showEvent($idEvent)
    {
        $response = Http::get("http://localhost:8000/api/admin/event/{$idEvent}");

        if ($response->successful()) {
            $event = $response->json('event'); // sesuaikan key jika API beda
            return response()->json(['event' => $event]);
        } else {
            return response()->json(['error' => 'Event tidak ditemukan'], 404);
        }
    }

}
