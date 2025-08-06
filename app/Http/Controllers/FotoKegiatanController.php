<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class FotoKegiatanController extends Controller
{
    public function index()
    {
        $data = [];
        $eventList = [];
        
        // Ambil data foto kegiatan
        try {
            $response = Http::get(env('API_URL') . '/admin/detail-event');

            if ($response->successful()) {
                $json = $response->json();

                if (is_array($json) && isset($json['detailEventList'])) {
                    $data = $json['detailEventList'];
                } else {
                    Log::warning('❗ Format response detail-event tidak sesuai', ['response' => $json]);
                }
            } else {
                Log::error('❌ Gagal request ke /admin/detail-event', ['status' => $response->status()]);
            }
        } catch (\Exception $e) {
            Log::error('❌ Exception saat ambil detail-event: ' . $e->getMessage());
        }

        // Ambil daftar event untuk dropdown
        try {
            $eventResponse = Http::get(env('API_URL') . '/admin/event');

            if ($eventResponse->successful()) {
                $decoded = $eventResponse->json(); // sudah otomatis decode ke array

                if (is_array($decoded) && isset($decoded['listEvent']) && is_array($decoded['listEvent'])) {
                    $eventList = $decoded['listEvent'];
                } else {
                    Log::warning('Format response /admin/event tidak sesuai:', ['response' => $decoded]);
                }
            } else {
                Log::error('Request ke /admin/event gagal:', ['status' => $eventResponse->status()]);
            }
        } catch (\Exception $e) {
            Log::error('Gagal ambil event list: ' . $e->getMessage());
        }

        return view('admin.foto_kegiatan.index', compact('data', 'eventList'));
    }


    public function store(Request $request)
    {
        $request->validate([
        'id_event' => 'required',
        'foto_kegiatan' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ], [
            'id_event.required' => 'Event harus dipilih.',
            'foto_kegiatan.required' => 'Foto kegiatan wajib diunggah.',
            'foto_kegiatan.image' => 'File yang diunggah harus berupa gambar.',
            'foto_kegiatan.mimes' => 'Format gambar harus jpg, jpeg, atau png.',
            'foto_kegiatan.max' => 'Ukuran gambar tidak boleh lebih dari 2MB.',
        ]);

        try {
            $foto = $request->file('foto_kegiatan');

            $response = Http::attach(
                'foto_kegiatan',
                file_get_contents($foto->getRealPath()),
                $foto->getClientOriginalName()
            )->post(env('API_URL') . '/admin/detail-event', [
                'id_event' => $request->id_event,
            ]);

            if ($response->successful()) {
                if ($request->ajax()) {
                    return response()->json([
                        'error' => false,
                        'message' => 'Foto kegiatan berhasil ditambahkan.'
                    ]);
                }
                return redirect()->back()->with('success', 'Foto kegiatan berhasil ditambahkan.');
            } else {
                if ($request->ajax()) {
                    return response()->json([
                        'error' => true,
                        'message' => 'Gagal menambahkan foto kegiatan.'
                    ], 400);
                }
                Log::error('Gagal tambah foto kegiatan: ', [
                    'status' => $response->status(),
                    'body' => $response->body()
                ]);
                return redirect()->back()->with('error', 'Gagal menambahkan foto kegiatan.');
            }
        } catch (\Exception $e) {
            if ($request->ajax()) {
                return response()->json([
                    'error' => true,
                    'message' => 'Terjadi kesalahan saat mengupload foto.'
                ], 500);
            }

            Log::error('Gagal upload foto kegiatan: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Terjadi kesalahan saat mengupload foto.');
        }
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'id_event' => 'required',
            'foto_kegiatan' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ], [
            'id_event.required' => 'Event harus dipilih.',
            'foto_kegiatan.image' => 'File yang diunggah harus berupa gambar.',
            'foto_kegiatan.mimes' => 'Format gambar harus jpg, jpeg, atau png.',
            'foto_kegiatan.max' => 'Ukuran gambar tidak boleh lebih dari 2MB.',
        ]);

        try {
            $form = [
                ['name' => 'id_event', 'contents' => $request->id_event],
                ['name' => '_method', 'contents' => 'PATCH'], // penting untuk override method
            ];

            if ($request->hasFile('foto_kegiatan')) {
                $foto = $request->file('foto_kegiatan');
                $form[] = [
                    'name' => 'foto_kegiatan',
                    'contents' => fopen($foto->getRealPath(), 'r'),
                    'filename' => $foto->getClientOriginalName(),
                ];
            }

            $response = Http::asMultipart()
                ->post(env('API_URL') . "/admin/detail-event/{$id}", $form);

            if ($response->successful()) {
                return response()->json([
                    'error' => false,
                    'message' => 'Foto kegiatan berhasil diperbarui.',
                    'data' => $response->json('data')
                ]);
            } else {
                Log::error('Gagal update foto kegiatan', [
                    'status' => $response->status(),
                    'body' => $response->body()
                ]);
                return response()->json([
                    'error' => true,
                    'message' => 'Gagal update foto kegiatan.'
                ], 400);
            }
        } catch (\Exception $e) {
            Log::error('Exception saat update foto kegiatan: ' . $e->getMessage());
            return response()->json([
                'error' => true,
                'message' => 'Terjadi kesalahan saat mengupdate foto kegiatan.'
            ], 500);
        }
    }



    public function destroy($id)
    {
        try {
            $response = Http::delete(env('API_URL') . "/admin/detail-event/{$id}");

            if ($response->successful()) {
                return response()->json([
                    'error' => false,
                    'message' => 'Foto kegiatan berhasil dihapus.'
                ]);
            } else {
                Log::error('Gagal menghapus foto kegiatan', [
                    'status' => $response->status(),
                    'body' => $response->body()
                ]);

                return response()->json([
                    'error' => true,
                    'message' => 'Gagal menghapus foto kegiatan.'
                ], 400);
            }
        } catch (\Exception $e) {
            Log::error('Exception saat menghapus foto kegiatan: ' . $e->getMessage());

            return response()->json([
                'error' => true,
                'message' => 'Terjadi kesalahan saat menghapus foto kegiatan.'
            ], 500);
        }
    }


}




