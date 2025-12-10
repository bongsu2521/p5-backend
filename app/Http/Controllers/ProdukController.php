<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB; 
use Milon\Barcode\Facades\DNS1D;

class ProdukController extends Controller
{
    /**
     * Menampilkan daftar produk.
     * Dapat difilter berdasarkan kategori_id.
     */
    public function index(Request $request)
{
    $query = Produk::query();

    // Filter berdasarkan kategori_id
    if ($request->filled('kategori_id')) {
        $query->where('fid_kategori', $request->kategori_id);
    }

    // ✅ Filter berdasarkan nama_produk (untuk cek duplikat)
    if ($request->filled('nama_produk')) {
        $query->where('nama_produk', 'LIKE', $request->nama_produk);
    }

    // ✅ Kecualikan ID tertentu (untuk edit)
        if ($request->filled('exclude_id')) {
            $query->where('id', '!=', $request->exclude_id);
        }

    return response()->json([
        'success' => true,
        'data' => $query->get()
    ]);
}

    /**
     * Menyimpan produk baru.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_produk' => 'required|string|max:255',
            'stok' => 'required|integer|min:0',
            'modal' => 'required|numeric|min:0',
            'harga_jual' => 'required|numeric|min:0',
            'keuntungan' => 'required|numeric|min:0',
            'fid_kategori' => 'required|exists:kategori,id',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
            'deskripsi' => 'nullable|string',
            'ketersediaan' => 'required|in:tersedia,habis',
            'estimasi' => 'required|in:langsung_ambil,menunggu_7_hari'
        ]);

        // Generate barcode unik
        $barcode = 'PROD-' . strtoupper(substr(md5(time() . rand()), 0, 8));

        $gambarPath = null;
        if ($request->hasFile('gambar')) {
            $gambarPath = $request->file('gambar')->store('produk', 'public');
        }

        $produk = Produk::create([
            'nama_produk' => $request->nama_produk,
            'stok' => $request->stok,
            'modal' => $request->modal,
            'harga_jual' => $request->harga_jual,
            'keuntungan' => $request->keuntungan,
            'fid_kategori' => $request->fid_kategori,
            'gambar' => $gambarPath,
            'deskripsi' => $request->deskripsi,
            'ketersediaan' => $request->ketersediaan,
            'estimasi' => $request->estimasi,
            'barcode' => $barcode
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Produk berhasil ditambahkan.',
            'data' => $produk
        ], 201);
    }

    /**
     * Memperbarui produk.
     */
    public function update(Request $request, $id)
    {
        $produk = Produk::find($id);

        if (!$produk) {
            return response()->json([
                'success' => false,
                'message' => 'Produk tidak ditemukan.'
            ], 404);
        }

        // Generate barcode jika belum ada
        if (!$produk->barcode) {
            $produk->barcode = 'PROD-' . strtoupper(substr(md5(time() . $id . rand()), 0, 8));
            $produk->save();
        }

        $validated = $request->validate([
            'nama_produk' => 'sometimes|required|string|max:255',
            'stok' => 'sometimes|required|integer|min:0',
            'modal' => 'sometimes|required|numeric|min:0',
            'harga_jual' => 'sometimes|required|numeric|min:0',
            'keuntungan' => 'sometimes|required|numeric|min:0',
            'fid_kategori' => 'sometimes|required|exists:kategori,id',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
            'deskripsi' => 'nullable|string',
            'ketersediaan' => 'sometimes|required|in:tersedia,habis',
            'estimasi' => 'sometimes|required|in:langsung_ambil,menunggu_7_hari'
        ]);

        // Handle penggantian gambar
        $gambarPath = $produk->gambar;
        if ($request->hasFile('gambar')) {
            // Hapus gambar lama jika ada
            if ($produk->gambar) {
                Storage::disk('public')->delete($produk->gambar);
            }
            $gambarPath = $request->file('gambar')->store('produk', 'public');
        }

        $produk->update(array_merge($validated, ['gambar' => $gambarPath]));

        return response()->json([
            'success' => true,
            'message' => 'Produk berhasil diperbarui.',
            'data' => $produk
        ]);
    }

    /**
     * Menghapus produk.
     */
      public function kurangiStok(Request $request)
{
    $request->validate([
        'items' => 'required|array',
        'items.*.id' => 'required|exists:produk,id',
        'items.*.quantity' => 'required|integer|min:1',
    ]);

    foreach ($request->items as $item) {
        DB::table('produk')
            ->where('id', $item['id'])
            ->decrement('stok', $item['quantity']);
    }

    return response()->json(['success' => true, 'message' => 'Stok berhasil diperbarui']);
}

    public function destroy($id)
    {
        $produk = Produk::find($id);

        if (!$produk) {
            return response()->json(['success' => false, 'message' => 'Produk tidak ditemukan'], 404);
        }

        if ($produk->stok > 0) {
            return response()->json([
                'success' => false,
                'message' => 'Produk ini masih memiliki stok. Tunggu hingga stok habis.'
            ], 400);
        }

        // Hapus foto jika ada
        if ($produk->gambar && Storage::disk('public')->exists('profile/' . $produk->gambar)) {
            Storage::disk('public')->delete('profile/' . $produk->gambar);
        }

        $produk->delete();

        return response()->json([
            'success' => true,
            'message' => 'Produk dihapus'
        ]);
    }

    /**
     * [Opsional] Upload gambar terpisah (biasanya untuk editor WYSIWYG).
     */
    public function upload(Request $request)
    {
        $request->validate([
            'file' => 'required|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        // Lebih aman: simpan di storage/app/public/uploads
        $path = $request->file('file')->store('uploads', 'public');
        $url = Storage::url($path);

        return response()->json([
            'success' => true,
            'filename' => basename($path),
            'url' => $url
        ]);
    }

    /**
     * Menghasilkan barcode dalam format gambar PNG.
     */
    public function generateBarcode($id)
    {
        $produk = Produk::find($id);

        if (!$produk) {
            abort(404, 'Produk tidak ditemukan.');
        }

        if (!$produk->barcode) {
            $produk->barcode = 'PROD-' . strtoupper(substr(md5(time() . $id . rand()), 0, 8));
            $produk->save();
        }

        // Generate dan return sebagai gambar PNG
        $barcodeData = DNS1D::getBarcodePNG($produk->barcode, 'C39');
        return response($barcodeData)
            ->header('Content-Type', 'image/png')
            ->header('Cache-Control', 'public, max-age=86400'); // cache 1 hari
    }
}