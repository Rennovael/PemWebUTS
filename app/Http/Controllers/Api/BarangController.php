<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BarangController extends Controller
{
    // Menampilkan semua barang
    public function index()
    {
        return response()->json([
            'data' => Barang::with('kategori')->get()
        ]);
    }

    // Menyimpan barang baru beserta gambar
    public function store(Request $request)
    {
        $validated = $request->validate([
            'kategori_id' => 'required|exists:kategori,id',
            'nama' => 'required|string|max:150',
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'file' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:10240',
        ]);

        if ($request->hasFile('file')) {
            $validated['file_path'] = $request->file('file')
                ->store('barang', 'public');
        }

        unset($validated['file']);

        $barang = Barang::create($validated);

        return response()->json([
            'message' => 'Barang berhasil ditambahkan',
            'data' => $barang->load('kategori'),
            'file_url' => $barang->file_path
                ? asset('storage/' . $barang->file_path)
                : null
        ], 201);
    }

    // Menampilkan satu barang
    public function show(string $id)
    {
        $barang = Barang::with('kategori')->findOrFail($id);

        return response()->json([
            'data' => $barang,
            'file_url' => $barang->file_path
                ? asset('storage/' . $barang->file_path)
                : null
        ]);
    }

    // Mengubah barang beserta gambar
    public function update(Request $request, string $id)
    {
        $barang = Barang::findOrFail($id);

        $validated = $request->validate([
            'kategori_id' => 'sometimes|required|exists:kategori,id',
            'nama' => 'sometimes|required|string|max:150',
            'harga' => 'sometimes|required|numeric|min:0',
            'stok' => 'sometimes|required|integer|min:0',
            'file' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:10240',
        ]);

        if ($request->hasFile('file')) {
            if ($barang->file_path) {
                Storage::disk('public')->delete($barang->file_path);
            }

            $validated['file_path'] = $request->file('file')
                ->store('barang', 'public');
        }

        unset($validated['file']);

        $barang->update($validated);

        return response()->json([
            'message' => 'Barang berhasil diperbarui',
            'data' => $barang->load('kategori'),
            'file_url' => $barang->file_path
                ? asset('storage/' . $barang->file_path)
                : null
        ]);
    }

    // Menghapus barang beserta gambar
    public function destroy(string $id)
    {
        $barang = Barang::findOrFail($id);

        if ($barang->file_path) {
            Storage::disk('public')->delete($barang->file_path);
        }

        $barang->delete();

        return response()->json([
            'message' => 'Barang berhasil dihapus'
        ]);
    }
}