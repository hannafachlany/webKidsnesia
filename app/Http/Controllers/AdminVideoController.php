<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AdminVideoController extends Controller
{
    protected $baseUrl;

    public function __construct()
    {
        $this->baseUrl = env('API_URL', 'http://localhost:8000/api') . '/admin';
    }

    public function index()
    {
        try {
            $response = Http::get($this->baseUrl . '/videos');
            
            if ($response->failed()) {
                Log::error('Failed to fetch videos from API', [
                    'status' => $response->status(),
                    'body' => $response->body()
                ]);
                abort(500, 'Gagal mengambil data video dari API');
            }

            $videos = $response->json('listVideo') ?? [];
            
            return view('admin.videos.index', compact('videos'));
        } catch (\Exception $e) {
            Log::error('Exception in index method: ' . $e->getMessage());
            abort(500, 'Terjadi kesalahan saat mengambil data video');
        }
    }

    public function store(Request $request)
    {
        Log::info('Store method called', $request->all());

        $data = $request->validate([
            'judul_video' => 'required|string|max:255',
            'deskripsi_video' => 'nullable|string',
            'file_video' => 'required|file|mimes:mp4,mov,avi|max:51200',
            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        try {
            $response = Http::attach(
                'file_video',
                file_get_contents($request->file('file_video')->getRealPath()),
                $request->file('file_video')->getClientOriginalName()
            );

            if ($request->hasFile('thumbnail')) {
                $response = $response->attach(
                    'thumbnail',
                    file_get_contents($request->file('thumbnail')->getRealPath()),
                    $request->file('thumbnail')->getClientOriginalName()
                );
            }

            $response = $response->post($this->baseUrl . '/videos', [
                'judul_video' => $data['judul_video'],
                'deskripsi_video' => $data['deskripsi_video'] ?? '',
            ]);

            if ($response->failed()) {
                Log::error('Failed to store video', [
                    'status' => $response->status(),
                    'body' => $response->body()
                ]);
                return back()->withErrors('Gagal upload video')->withInput();
            }
            
            return redirect()->route('admin.videos.index')->with('success', 'Video berhasil ditambahkan');
        } catch (\Exception $e) {
            Log::error('Exception in store method: ' . $e->getMessage());
            return back()->withErrors('Terjadi kesalahan saat upload video')->withInput();
        }
    }

    public function update(Request $request, $id)
    {
        Log::info('Update method called', ['id' => $id, 'data' => $request->all()]);

        $data = $request->validate([
            'judul_video' => 'required|string|max:255',
            'deskripsi_video' => 'nullable|string',
            'file_video' => 'nullable|file|mimes:mp4,mov,avi|max:51200',
            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        try {
            $http = Http::withHeaders(['Accept' => 'application/json']);

            if ($request->hasFile('file_video')) {
                $http = $http->attach(
                    'file_video',
                    file_get_contents($request->file('file_video')->getRealPath()),
                    $request->file('file_video')->getClientOriginalName()
                );
            }

            if ($request->hasFile('thumbnail')) {
                $http = $http->attach(
                    'thumbnail',
                    file_get_contents($request->file('thumbnail')->getRealPath()),
                    $request->file('thumbnail')->getClientOriginalName()
                );
            }

            $response = $http->post($this->baseUrl . "/videos/{$id}", [
                '_method' => 'PATCH',
                'judul_video' => $data['judul_video'],
                'deskripsi_video' => $data['deskripsi_video'] ?? '',
            ]);

            if ($response->failed()) {
                Log::error('Failed to update video', [
                    'status' => $response->status(),
                    'body' => $response->body()
                ]);
                return back()->withErrors('Gagal update video')->withInput();
            }

            return redirect()->route('admin.videos.index')->with('success', 'Video berhasil diupdate');
        } catch (\Exception $e) {
            Log::error('Exception in update method: ' . $e->getMessage());
            return back()->withErrors('Terjadi kesalahan saat update video')->withInput();
        }
    }

    public function destroy($id)
    {
        Log::info('Destroy method called', ['id' => $id]);

        try {
            $response = Http::withHeaders([
                'Accept' => 'application/json',
                'Content-Type' => 'application/json',
            ])->delete($this->baseUrl . "/videos/{$id}");

            Log::info('API Response', [
                'status' => $response->status(),
                'body' => $response->body(),
                'headers' => $response->headers()
            ]);

            if ($response->successful()) {
                Log::info('Video deleted successfully');
                return response()->json([
                    'success' => true,
                    'message' => 'Video berhasil dihapus.'
                ]);
            } else {
                Log::error('Failed to delete video from API', [
                    'status' => $response->status(),
                    'body' => $response->body()
                ]);
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal menghapus video dari API.',
                    'debug' => [
                        'status' => $response->status(),
                        'body' => $response->body()
                    ]
                ], 500);
            }
        } catch (\Exception $e) {
            Log::error('Exception in destroy method: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat menghapus video.',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}