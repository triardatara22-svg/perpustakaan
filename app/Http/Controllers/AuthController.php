<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User; 
use Illuminate\Support\Facades\Hash; 

class AuthController extends Controller
{
    // --- LOGIN ADMIN ---
    
    public function showLoginAdmin() {
        return view('auth.login_admin');
    }

    public function loginAdmin(Request $request) {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return back()->withErrors(['email' => 'Email Admin tidak terdaftar!'])->withInput();
        }

        if ($user->role !== 'admin') {
            return back()->with('error', 'Maaf, akun ini bukan akun Admin!');
        }

        if (!Hash::check($request->password, $user->password)) {
            return back()->withErrors(['password' => 'Password Admin salah!'])->withInput();
        }

        Auth::login($user);
        $request->session()->regenerate();
        return redirect()->route('buku.index');
    }


    // --- LOGIN PENGHUNI ---

    public function showLoginPenghuni() {
        return view('auth.login_penghuni');
    }

    public function loginPenghuni(Request $request) {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $remember = $request->has('remember');
        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return back()->withErrors(['email' => 'Email tidak terdaftar!'])->withInput();
        }

        if (Hash::check($request->password, $user->password)) {
            Auth::login($user, $remember);
            $request->session()->regenerate();
            return redirect()->route('buku.index', ['display' => 'penghuni']);
        }

        return back()->withErrors(['password' => 'Password yang kamu masukkan salah!'])->withInput();
    }


    // --- REGISTER PENGHUNI ---

    public function showRegisterPenghuni() {
        return view('auth.register_penghuni');
    }

    public function registerPenghuni(Request $request) {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
        ], [
            'email.unique' => 'Email ini sudah dipakai, kak! Pakai email lain ya.',
            'password.min' => 'Password minimal 6 karakter ya!',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'penghuni', 
        ]);

        return redirect()->route('login.penghuni')->with('success', 'Akun Kos Cilado berhasil dibuat! Silakan login ✨');
    }


    // --- FITUR UPDATE PASSWORD (UNTUK ADMIN) ---
    // Fungsi ini dipanggil saat Admin ingin mereset password penghuni

    public function updatePassword(Request $request, $id) {
        $request->validate([
            'password' => 'required|min:6'
        ]);

        $user = User::find($id);

        if ($user) {
            $user->password = Hash::make($request->password);
            $user->save();

            return back()->with('success', 'Password ' . $user->name . ' berhasil diperbarui! ✅');
        }

        return back()->with('error', 'User tidak ditemukan!');
    }


    // --- LOGOUT ---

    public function logout(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('pilihan.login');
    }
}