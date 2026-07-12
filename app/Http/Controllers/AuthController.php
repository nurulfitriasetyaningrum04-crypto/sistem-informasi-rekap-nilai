<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    /**
     * ===========================
     * HALAMAN LOGIN
     * ===========================
     */

    public function loginAdmin()
    {
        return view('auth.login-admin');
    }

    public function loginDosen()
    {
        return view('auth.login-dosen');
    }

    public function loginMahasiswa()
    {
        return view('auth.login-mahasiswa');
    }

    /**
     * ===========================
     * PROSES LOGIN ADMIN
     * ===========================
     */

    public function loginAdminProcess(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $credentials = [
            'username' => $request->username,
            'password' => $request->password,
            'role' => 'admin',
        ];

        if (Auth::attempt($credentials)) {

            $request->session()->regenerate();

            return redirect()->route('admin.dashboard');
        }

        return back()->with('error', 'NIP atau Password salah.');
    }

    /**
     * ===========================
     * PROSES LOGIN DOSEN
     * ===========================
     */

    public function loginDosenProcess(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $credentials = [
            'username' => $request->username,
            'password' => $request->password,
            'role' => 'dosen',
        ];

        if (Auth::attempt($credentials)) {

            $request->session()->regenerate();

            return redirect()->route('dosen.dashboard');
        }

        return back()->with('error', 'NIP atau Password salah.');
    }

    /**
     * ===========================
     * PROSES LOGIN MAHASISWA
     * ===========================
     */

    public function loginMahasiswaProcess(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $credentials = [
            'username' => $request->username,
            'password' => $request->password,
            'role' => 'mahasiswa',
        ];

        if (Auth::attempt($credentials)) {

            $request->session()->regenerate();

            return redirect()->route('mahasiswa.dashboard');
        }

        return back()->with('error', 'NIM atau Password salah.');
    }

    /**
     * ===========================
     * LOGOUT
     * ===========================
     */

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}