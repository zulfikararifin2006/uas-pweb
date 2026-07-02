<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Pelanggan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // 1. Menampilkan Antarmuka Form Login
    public function showLogin()
    {
        return view('auth.login');
    }

    // 2. Memproses Validasi dan Pencocokan Kredensial Login
    public function processLogin(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ], [
            'email.required' => 'Alamat email tidak boleh dikosongkan.',
            'email.email' => 'Format penulisan email tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.'
        ]);

        // Melakukan percobaan pencocokan data ke dalam database
        if (Auth::attempt($credentials)) {
            // Regenerasi Session ID untuk menangani celah keamanan Session Fixation Attacks
            $request->session()->regenerate();

            // Mengalihkan pengguna ke halaman booking/lapangan padel
            return redirect()->intended('/booking')->with('sukses', 'Selamat datang di PadelZone! Silakan kelola jadwal main Anda.');
        }

        // Jika pencocokan gagal, kembalikan ke form login dengan pesan kesalahan eksplisit
        return back()->withErrors([
            'login_error' => 'Kombinasi alamat email atau kata sandi Anda salah.',
        ])->onlyInput('email');
    }

    // 3. Menampilkan Antarmuka Form Registrasi Pelanggan
    public function showRegister()
    {
        return view('auth.register');
    }

    // 4. Memproses Pendaftaran Akun Pelanggan Baru
    public function storeRegister(Request $request)
    {
        $request->validate([
            'name' => 'required|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed' // Input konfirmasi wajib bernama: password_confirmation
        ], [
            'email.unique' => 'Alamat email ini telah terdaftar di dalam sistem.',
            'password.confirmed' => 'Konfirmasi kata sandi baru Anda tidak cocok.'
        ]);

        // Enkripsi password menggunakan facade Hash::make sebelum disimpan
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'pelanggan' // Otomatis diset sebagai pelanggan biasa
        ]);

        Pelanggan::create([
            'nama'    => $request->name,
            'email'   => $request->email,
            'telepon' => '-', // Beri nilai default dulu karena di form register tidak ada input telepon
        ]);

        return redirect()->route('login')->with('sukses', 'Proses pendaftaran berhasil! Silakan masuk.');
    }

    // 5. Memproses Logout
    public function logout(Request $request)
    {
        Auth::logout();

        // Menghancurkan session data dan meregenerasi token CSRF agar aman
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('sukses', 'Anda telah berhasil keluar dari sistem PadelZone.');
    }
}
