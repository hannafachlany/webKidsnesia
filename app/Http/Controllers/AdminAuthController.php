<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class AdminAuthController extends Controller
{
    // Menampilkan halaman login admin
    public function showLoginForm()
    {
        return view('admin.login'); // Menampilkan file Blade: resources/views/admin/login.blade.php
    }

    // Proses login admin
    public function login(Request $request)
    {
        // Validasi form login: username dan password wajib diisi
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        // Mencari data admin berdasarkan username dan password (plaintext)
        $admin = DB::table('admin')
                    ->where('username', $request->username)
                    ->where('password', $request->password) // ⚠️ Password masih plaintext!
                    ->first();

        if ($admin) {
            // Jika ditemukan, simpan data admin ke dalam session
            Session::put('admin', [
                'id' => $admin->id_admin,
                'nama' => $admin->nama_lengkap,
            ]);

            // Arahkan ke dashboard admin dengan pesan sukses
            return redirect()->route('admin.dashboard')->with('success', 'Login sukses!');
        } else {
            // Jika tidak ditemukan, redirect kembali ke login dengan pesan error
            return redirect()->back()->with('error', 'Username atau password salah');
        }
    }

    // Proses logout admin
    public function logout()
    {
        // Hapus session admin
        Session::forget('admin');

        // Redirect ke halaman login dengan pesan sukses
        return redirect()->route('admin.login')->with('success', 'Berhasil logout');
    }
}
