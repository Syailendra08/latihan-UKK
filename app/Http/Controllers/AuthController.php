<?php

namespace App\Http\Controllers;

use App\Models\User;
use Auth;
use Hash;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'identity' => 'required',
            'password' => 'required',
        ], [
            'identity.required' => 'Email atau NIS/NIP wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $field = filter_var($request->identity, FILTER_VALIDATE_EMAIL)
            ? 'email'
            : 'nis_nip';

        if (
            Auth::attempt([
                $field => $request->identity,
                'password' => $request->password,
            ], $request->boolean('remember'))
        ) {

            $request->session()->regenerate();

            if (Auth::user()->role === 'admin') {
                return redirect()->route('admin.dashboard')
                    ->with('success', 'Selamat datang Admin!');
            } elseif (Auth::user()->role === 'petugas') {
                return redirect()->route('petugas.dashboard')
                    ->with('success', 'Selamat datang Petugas!');
            } else {
                return redirect()->route('murid.dashboard')
                    ->with('success', 'Selamat datang!');
            }
        }

        return back()
            ->withErrors([
                'identity' => 'Email/NIS/NIP atau password salah.',
            ])
            ->onlyInput('identity');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|min:3|max:100',
            'nis_nip' => 'required|unique:users,nis_nip',
            'email' => 'required|email|unique:users,email',
            'department' => 'nullable|max:100',
            'password' => 'required|min:8|confirmed',
        ], [
            'name.required' => 'Nama Wajib diisi.',
            'name.min' => 'Nama minimal 3 karakter.',
            'nis_nip.required' => 'NIS/NIP wajib diisi',
            'nis_nip.unique' => 'NIS/NIP sudah terdaftar',
            'email.email' => 'Format Email tidak valid.',
            'email.required' => 'Email wajib diisi.',
            'email.unique' => 'Alamat Email sudah terdaftar',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 8 Karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $createData = User::create([
            'name' => $request->name,
            'nis_nip' => $request->nis_nip,
            'email' => $request->email,
            'department' => $request->department,
            'password' => Hash::make($request->password),
            'role' => 'murid',
        ]);

        if ($createData) {
            return redirect()->route('login')->with('success', 'Registrasi berhasil! silahkan login.');
        }
        return back()->with('failed', 'Registrasi gagal. Silahkan coba lagi.');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'Berhasil logout dari InventaAlat.');
    }
}
