<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Admin;
use Illuminate\Support\Facades\DB; // ← TAMBAHKAN INI

class AuthController extends Controller
{
    // ==========================
    // LOGIN ADMIN & KASIR
    // ==========================
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
            'level' => 'required'
        ]);

        $admin = Admin::where('email', $request->email)
            ->where('level', $request->level)
            ->first();

        if (!$admin) {
            return response()->json([
                'success' => false,
                'message' => 'Email atau level tidak ditemukan.'
            ], 401);
        }

        // Jika akun belum diverifikasi (status = 'off')
        if ($admin->status === 'off') {
            return response()->json([
                'success' => false,
                'message' => 'Akun belum diverifikasi super admin.'
            ], 403);
        }

        // SUPER ADMIN: tidak ada batas login
        if ($admin->level === 'super_admin') {
            if ($admin->password !== $request->password) {
                return response()->json([
                    'success' => false,
                    'message' => 'Password salah untuk super admin.'
                ], 401);
            }

            // Aktifkan status (jika belum)
            $admin->status = 'on';
            $admin->save();

            return response()->json([
                'success' => true,
                'message' => 'Login super admin berhasil!',
                'admin' => $admin
            ]);
        }

        // KASIR / ADMIN BIASA
        if ($admin->status === 'blokir') {
            return response()->json([
                'success' => false,
                'message' => 'Akun kamu diblokir karena terlalu banyak percobaan login gagal.'
            ], 403);
        }

        // Cek password
        if ($admin->password !== $request->password) {
            $admin->login_attempts += 1;

            if ($admin->login_attempts >= 3) {
                $admin->status = 'blokir';
            }

            $admin->save();

            return response()->json([
                'success' => false,
                'message' => $admin->status === 'blokir'
                    ? 'Akun diblokir karena 3 kali salah password.'
                    : "Password salah. Percobaan ke-{$admin->login_attempts} dari 3."
            ], 401);
        }

        // Password benar → reset dan aktifkan
        $admin->login_attempts = 0;
        $admin->status = 'on';
        $admin->save();

        return response()->json([
            'success' => true,
            'message' => 'Login berhasil!',
            'admin' => $admin
        ]);
    }

    // ========================
    // REGISTER KASIR / ADMIN
    // ========================
  public function register(Request $request)
{
    $request->validate([
        'email' => 'required|email|unique:admin,email',
        'username' => 'required',
        'password' => 'required',
        'level' => 'required|in:kasir',
        'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
    ]);

    try {
        $gambarNama = null;

        if ($request->hasFile('gambar')) {
    $file = $request->file('gambar');
    $filename = time() . '.' . $file->getClientOriginalExtension(); // buat nama unik
    $file->move(public_path('images'), $filename); // ✅ simpan ke public/images/
    $gambarNama = $filename; // simpan nama file saja
}

        $id = DB::table('admin')->insertGetId([
            'email' => $request->email,
            'username' => $request->username,
            'password' => $request->password,
            'level' => $request->level,
            'status' => 'off',
            'login_attempts' => 0,
            'gambar' => $gambarNama, // ← HANYA NAMA FILE!
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Registrasi berhasil, menunggu verifikasi.',
            'data' => ['id' => $id]
        ]);

    } catch (\Exception $e) {
        \Log::error('Register gagal: ' . $e->getMessage());
        return response()->json([
            'success' => false,
            'message' => 'Gagal mendaftar. Coba lagi nanti.'
        ], 500);
    }
}

    // ========================
    // VERIFIKASI OLEH SUPER ADMIN
    // ========================
    public function verify(Request $request)
    {
        $request->validate([
            'id' => 'required|integer|exists:admin,id'
        ]);

        $admin = Admin::findOrFail($request->id);

        // Hanya verifikasi akun yang statusnya 'off'
        if ($admin->status !== 'off') {
            return response()->json([
                'success' => false,
                'message' => 'Akun ini sudah aktif atau diblokir.'
            ], 400);
        }

        $admin->status = 'on';
        $admin->save();

        return response()->json([
            'success' => true,
            'message' => 'Akun berhasil diverifikasi (status = on).'
        ]);
    }

    // ========================
    // LOGOUT
    // ========================
    public function logout(Request $request)
    {
        $request->validate(['id' => 'required|integer']);

        $admin = Admin::find($request->id);
        if ($admin) {
            $admin->status = 'off';
            $admin->save();
        }

        return response()->json([
            'success' => true,
            'message' => 'Logout berhasil.'
        ]);
    }

    // ========================
    // LUPA & RESET PASSWORD (opsional, sesuai kebutuhan)
    // ========================
    public function forgotPassword(Request $request)
    {
        $request->validate(['email' => 'required|email']);
        $admin = Admin::where('email', $request->email)->first();
        if (!$admin) {
            return response()->json(['success' => false, 'message' => 'Email tidak ditemukan'], 404);
        }
        return response()->json(['success' => true, 'email' => $admin->email]);
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $admin = Admin::where('email', $request->email)->first();
        if (!$admin) {
            return response()->json(['success' => false, 'message' => 'Email tidak valid'], 404);
        }

        $admin->password = $request->password;
        $admin->save();

        return response()->json(['success' => true, 'message' => 'Password berhasil direset']);
    }
}