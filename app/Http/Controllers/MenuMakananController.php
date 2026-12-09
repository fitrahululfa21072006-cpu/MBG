<?php

namespace App\Http\Controllers;

use App\Models\MenuMakanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MenuMakananController extends Controller
{
    public function index()
    {
        $menuMakanans = MenuMakanan::latest()->paginate(10);
        return view('menu-makanan.index', compact('menuMakanans'));
    }

    public function create()
    {
        return view('menu-makanan.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_menu' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'kategori' => 'nullable|string|max:100',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'komposisi' => 'nullable|string',
            'kalori' => 'required|integer|min:0',
            'harga' => 'required|numeric|min:0',
            'tanggal_menu' => 'nullable|date',
            'status' => 'required|in:Aktif,Tidak Aktif',
        ]);

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('menu-makanan', 'public');
        }

        MenuMakanan::create($data);

        return redirect()->route('menu-makanan.index')
            ->with('success', 'Menu makanan berhasil ditambahkan.');
    }

    public function show(MenuMakanan $menuMakanan)
    {
        return view('menu-makanan.show', compact('menuMakanan'));
    }

    public function edit(MenuMakanan $menuMakanan)
    {
        return view('menu-makanan.edit', compact('menuMakanan'));
    }

    public function update(Request $request, MenuMakanan $menuMakanan)
    {
        $data = $request->validate([
            'nama_menu' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'kategori' => 'nullable|string|max:100',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'komposisi' => 'nullable|string',
            'kalori' => 'required|integer|min:0',
            'harga' => 'required|numeric|min:0',
            'tanggal_menu' => 'nullable|date',
            'status' => 'required|in:Aktif,Tidak Aktif',
        ]);

        if ($request->hasFile('gambar')) {
            if ($menuMakanan->gambar) {
                Storage::disk('public')->delete($menuMakanan->gambar);
            }

            $data['gambar'] = $request->file('gambar')->store('menu-makanan', 'public');
        }

        $menuMakanan->update($data);

        return redirect()->route('menu-makanan.index')
            ->with('success', 'Menu makanan berhasil diperbarui.');
    }

    public function destroy(MenuMakanan $menuMakanan)
    {
        if ($menuMakanan->gambar) {
            Storage::disk('public')->delete($menuMakanan->gambar);
        }

        $menuMakanan->delete();

        return redirect()->route('menu-makanan.index')
            ->with('success', 'Menu makanan berhasil dihapus.');
    }
}
