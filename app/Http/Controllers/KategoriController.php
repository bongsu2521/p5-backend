<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kategori;
use Illuminate\Support\Facades\Storage;

class KategoriController extends Controller
{
    public function index()
    {
        $kategori = Kategori::all();

        // Tambahkan full URL ke gambar jika ada
        $kategori->each(function ($item) {
            if ($item->gambar) {
                $item->gambar = asset('storage/' . $item->gambar);
            }
        });

        return response()->json([
            'success' => true,
            'data' => $kategori
        ]);
    }

    public function store(Request $request)
{
    // ✅ VALIDASI DENGAN PESAN ERROR CUSTOM
    $request->validate([
        'kategori' => 'required|string|max:255|unique:kategori,kategori',
        'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
    ], [
        'kategori.unique' => 'Nama kategori ini sudah ada. Silakan gunakan nama lain.',
        'kategori.required' => 'Nama kategori wajib diisi.'
    ]);

    $path = null;
    if ($request->hasFile('gambar')) {
        $path = $request->file('gambar')->store('kategori', 'public');
    }

    $kategori = Kategori::create([
        'kategori' => $request->kategori,
        'gambar' => $path
    ]);

    return response()->json([
        'success' => true,
        'data' => $kategori
    ]);
}


public function update(Request $request, $id)
{
    $request->validate([
        'kategori' => 'required|string|max:255|unique:kategori,kategori,' . $id,
        'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
    ]);

    $kategori = Kategori::findOrFail($id);

    if ($request->hasFile('gambar')) {
        // Hapus gambar lama jika ada
        if ($kategori->gambar) {
            \Storage::disk('public')->delete($kategori->gambar);
        }
        $kategori->gambar = $request->file('gambar')->store('kategori', 'public');
    }

    $kategori->kategori = $request->kategori;
    $kategori->save();

    return response()->json([
        'success' => true,
        'data' => $kategori
    ]);
}

    public function destroy($id)
    {
        $kategori = Kategori::find($id);

        if (!$kategori) {
            return response()->json([
                'success' => false,
                'message' => 'Kategori tidak ditemukan'
            ], 404);
        }

        // Hapus file gambar dari storage jika ada
        if ($kategori->gambar) {
            Storage::disk('public')->delete($kategori->gambar);
        }

        $kategori->delete();

        return response()->json([
            'success' => true,
            'message' => 'Kategori dihapus'
        ]);
    }
}