<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    public function index()
    {
        if (session('login')) {
            return $this->redirectByRole();
        }

        return view('auth.login');
    }


    public function authenticate(Request $request)
    {
        $data = $request->validate([
            'identifier' => 'required|string',
            'password' => 'required|string',
        ]);

        // Cek akun admin terlebih dahulu
        $user = Admin::where('username', $data['identifier'])->first();
        $role = 'admin';

        // Kalau bukan admin, cek akun siswa
        if (!$user) {
            $user = Siswa::where('nisn', $data['identifier'])->first();
            $role = 'siswa';
        }

        if (!$user || !Hash::check($data['password'], $user->password)) {
            return back()
                ->withErrors(['login' => 'Username/NISN atau password salah.'])
                ->withInput($request->only('identifier'));
        }

        $request->session()->regenerate();

        $request->session()->put([
            'login' => true,
            'user_id' => $user->id,
            'role' => $role,
            'nama' => $role === 'admin' ? $user->username : $user->nama,
        ]);

        return $role === 'admin'
            ? redirect()->route('admin.dashboard')
            : redirect()->route('siswa.dashboard');
    }


    public function logout(Request $request)
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
    private function redirectByRole()
    {
        if (session('role') === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        return redirect()->route('siswa.dashboard');
    }
}
