<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Item;

/**
 * ItemController
 * 
 * Controller untuk mengelola operasi CRUD (Create, Read, Update, Delete) pada Item
 * Menyediakan akses melalui View (Web) dan API (JSON)
 */
class ItemController extends Controller
{
    /**
     * OPERASI READ - Menampilkan semua items
     * 
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // Ambil semua items, urutkan dari ID terbaru
        $items = Item::orderBy('id', 'desc')->get();
        
        return view('items.index', compact('items'));
    }

    /**
     * OPERASI CREATE - Simpan item baru
     * 
     * @param  Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        // Validasi input dari form
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'nullable|numeric|min:0'
        ]);

        // Simpan data ke database
        Item::create($validated);

        // Redirect kembali ke halaman index dengan pesan sukses
        return redirect()->route('items.index')->with('success', 'Item berhasil ditambahkan');
    }

    /**
     * OPERASI READ - Tampilkan form edit untuk item tertentu
     * 
     * @param  int $id
     * @return \Illuminate\View\View
     */
    public function edit($id)
    {
        // Cari item berdasarkan ID, jika tidak ada tampilkan 404
        $item = Item::findOrFail($id);

        return view('items.edit', compact('item'));
    }

    /**
     * OPERASI UPDATE - Perbarui data item
     * 
     * @param  Request $request
     * @param  int $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, $id)
    {
        // Validasi input dari form
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'nullable|numeric|min:0'
        ]);

        // Cari item dan update data
        $item = Item::findOrFail($id);
        $item->update($validated);

        // Redirect ke halaman index dengan pesan sukses
        return redirect()->route('items.index')->with('success', 'Item berhasil diperbarui');
    }

    /**
     * OPERASI DELETE - Hapus item
     * 
     * @param  int $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy($id)
    {
        // Cari dan hapus item
        Item::findOrFail($id)->delete();

        // Redirect kembali dengan pesan sukses
        return redirect()->route('items.index')->with('success', 'Item berhasil dihapus');
    }

    /**
     * ===================================
     * API ENDPOINTS - Untuk respons JSON
     * ===================================
     */

    /**
     * API - Ambil semua items dalam format JSON
     * 
     * @return \Illuminate\Http\JsonResponse
     */
    public function apiIndex()
    {
        $items = Item::orderBy('id', 'desc')->get();
        
        return response()->json([
            'success' => true,
            'data' => $items,
            'message' => 'Items berhasil diambil'
        ]);
    }

    /**
     * API - Tambah item baru dalam format JSON
     * 
     * @param  Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function apiStore(Request $request)
    {
        // Validasi input
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'nullable|numeric|min:0'
        ]);

        // Buat item baru
        $item = Item::create($validated);

        return response()->json([
            'success' => true,
            'data' => $item,
            'message' => 'Item berhasil dibuat'
        ], 201);
    }
}