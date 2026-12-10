<?php

namespace App\Http\Controllers;

use App\Models\Dokumentasi;
use App\Models\Sekolah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DokumentasiController extends Controller
{
    public function index(Request $request)
    {
        $query = Dokumentasi::with('sekolah')->latest();

        if ($request->filled('cari')) {
            $query->where('judul', 'like', '%' . $request->cari . '%');
        }

        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        $dokumentasis = $query->paginate(12)->withQueryString();

        $sekolahs = Sekolah::orderBy('nama_sekolah')->get();

        return view('dokumentasi.index', compact(
            'dokumentasis',
            'sekolahs'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'sekolah_id' => 'nullable|exists:sekolahs,id',
            'kategori' => 'required|string|max:100',
            'tanggal' => 'required|date',
            'media' => 'required|array|min:1|max:10',
            'media.*' => 'required|file|mimes:jpg,jpeg,png,webp,mp4|max:51200',
            'keterangan' => 'nullable|string',
        ]);

        unset($validated['media']);

        $files = $request->file('media');

        foreach ($files as $file) {
            $path = $file->store('dokumentasi', 'public');

            Dokumentasi::create(array_merge($validated, [
                'gambar' => $path,
            ]));
        }

        return redirect()->route('dokumentasi.index')
            ->with('success', count($files) . ' file dokumentasi berhasil ditambahkan.');
    }

    public function update(Request $request, Dokumentasi $dokumentasi)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'sekolah_id' => 'nullable|exists:sekolahs,id',
            'kategori' => 'required|string|max:100',
            'tanggal' => 'required|date',
            'gambar' => 'nullable|file|mimes:jpg,jpeg,png,webp,mp4|max:51200',
            'keterangan' => 'nullable|string',
        ]);

        if ($request->hasFile('gambar')) {
            Storage::disk('public')->delete($dokumentasi->gambar);

            $validated['gambar'] = $request->file('gambar')
                ->store('dokumentasi', 'public');
        }

        $dokumentasi->update($validated);

        return redirect()->route('dokumentasi.index')
            ->with('success', 'Dokumentasi berhasil diperbarui.');
    }

    public function destroy(Dokumentasi $dokumentasi)
    {
        Storage::disk('public')->delete($dokumentasi->gambar);

        $dokumentasi->delete();

        return redirect()->route('dokumentasi.index')
            ->with('success', 'Dokumentasi berhasil dihapus.');
    }
}
