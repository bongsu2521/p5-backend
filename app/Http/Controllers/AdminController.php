<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function index()
    {
        return DB::table('admin')->get();
    }

    public function show($id)
    {
        $admin = DB::table('admin')->where('id', $id)->first();
        if (!$admin) {
            return response()->json(['success' => false, 'message' => 'Akun tidak ditemukan'], 404);
        }
        return response()->json($admin);
    }

    public function update(Request $request, $id)
{
    $target = DB::table('admin')->where('id', $id)->first();
    if (!$target) {
        return response()->json(['success' => false, 'message' => 'Akun tidak ditemukan'], 404);
    }

    // Hanya super admin yang bisa edit super admin
    if ($target->level === 'super_admin') {
        $currentUserId = $request->header('X-User-ID');
if (!$currentUserId || $currentUserId != $id) {
    return response()->json([
        'success' => false,
        'message' => 'Akun ini sedang digunakan oleh orang lain. Anda hanya bisa mengedit profil Anda sendiri.'
    ], 403);
}
    }

    $data = [
        'username' => $request->username,
        'email' => $request->email
    ];

    if ($request->filled('password')) {
        $data['password'] = $request->password;
    }

    if ($request->hasFile('gambar')) {
        $path = $request->file('gambar')->store('admin', 'public');
        $data['gambar'] = $path;
    }

    // Pastikan login_attempts tetap ada
    $data['login_attempts'] = $target->login_attempts; // ← AMAN!

    DB::table('admin')->where('id', $id)->update($data);
    return response()->json(['success' => true, 'message' => 'Profil diperbarui']);
}

    public function destroy($id)
{
    $target = DB::table('admin')->where('id', $id)->first();
    if (!$target) {
        return response()->json(['success' => false, 'message' => 'Akun tidak ditemukan'], 404);
    }
    if ($target->level === 'super_admin') {
        return response()->json(['success' => false, 'message' => 'Tidak bisa hapus super admin'], 403);
    }

    DB::table('admin')->where('id', $id)->delete();
    return response()->json(['success' => true, 'message' => 'Akun dihapus']);
}

    public function activate($id)
    {
        $target = DB::table('admin')->where('id', $id)->first();
        if (!$target) {
            return response()->json(['success' => false, 'message' => 'Akun tidak ditemukan'], 404);
        }
        if ($target->level === 'super_admin') {
            return response()->json(['success' => false, 'message' => 'Super admin tidak bisa diubah'], 400);
        }

        DB::table('admin')->where('id', $id)->update([
            'status' => 'on',
            'login_attempts' => 0
        ]);
        return response()->json(['success' => true, 'message' => 'Akun diaktifkan']);
    }

    public function deactivate($id)
    {
        $target = DB::table('admin')->where('id', $id)->first();
        if (!$target) {
            return response()->json(['success' => false, 'message' => 'Akun tidak ditemukan'], 404);
        }
        if ($target->level === 'super_admin') {
            return response()->json(['success' => false, 'message' => 'Super admin tidak bisa dinonaktifkan'], 400);
        }

        DB::table('admin')->where('id', $id)->update(['status' => 'off']);
        return response()->json(['success' => true, 'message' => 'Akun dinonaktifkan']);
    }
}
