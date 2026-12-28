<?php

namespace App\Http\Controllers;

use App\Models\Wisatawan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AuthWisatawanController extends Controller
{
    private const WEB_ROLES = [
        'admin',
        'pemilik_wisata',
        'pemilik_penginapan',
        'tour_guide',
    ];

    private const REGISTER_ROLES = [
        'pemilik_wisata',
        'pemilik_penginapan',
        'tour_guide',
    ];

    public function showLogin()
    {
        if (session()->has('user_id') && in_array(session('user_role'), self::WEB_ROLES, true)) {
            return $this->redirectByRole(session('user_role'));
        }

        return view('login');
    }

    public function showRegister()
    {
        if (session()->has('user_id') && in_array(session('user_role'), self::WEB_ROLES, true)) {
            return $this->redirectByRole(session('user_role'));
        }

        return view('register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:wisatawans,email',
            'password' => 'required|string|min:6|confirmed',
            'no_hp' => 'nullable|string|max:20',
            'alamat' => 'nullable|string|max:500',
            'role' => ['required', Rule::in(self::REGISTER_ROLES)],
        ]);

        Wisatawan::create([
            'nama' => $validated['nama'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'no_hp' => $validated['no_hp'] ?? null,
            'alamat' => $validated['alamat'] ?? null,
            'role' => $validated['role'],
        ]);

        return redirect()->route('login')
            ->with('success', 'Registrasi mitra berhasil. Silakan login ke portal pengelola.');
    }

    public function login(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $user = Wisatawan::where('email', $validated['email'])->first();

        if (!$user || !Hash::check($validated['password'], $user->password)) {
            return back()
                ->withInput($request->only('email'))
                ->with('error', 'Email atau password salah.');
        }

        if ($user->role === 'wisatawan') {
            return back()
                ->withInput($request->only('email'))
                ->with('error', 'Akun wisatawan hanya digunakan di aplikasi mobile SIPGAR (Flutter). Portal web ini khusus untuk Pengelola dan Admin.');
        }

        if (!in_array($user->role, self::WEB_ROLES, true)) {
            return back()
                ->withInput($request->only('email'))
                ->with('error', 'Role akun tidak dikenali untuk portal web.');
        }

        $request->session()->regenerate();

        session([
            'user_id' => $user->id,
            'user_nama' => $user->nama,
            'user_email' => $user->email,
            'user_role' => $user->role,
        ]);

        return $this->redirectByRole($user->role);
    }

    public function logout(Request $request)
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'Anda telah berhasil logout.');
    }

    private function redirectByRole(string $role)
    {
        return match ($role) {
            'admin' => redirect()->route('admin.dashboard'),
            'pemilik_wisata' => redirect()->route('pemilik-wisata.dashboard'),
            'pemilik_penginapan' => redirect()->route('pemilik-penginapan.dashboard'),
            'tour_guide' => redirect()->route('tour-guide.dashboard'),
            default => redirect()->route('login'),
        };
    }
}
