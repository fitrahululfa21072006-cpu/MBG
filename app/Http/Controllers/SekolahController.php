<?php

namespace App\Http\Controllers;

use App\Models\Sekolah;
use Illuminate\Http\Request;

class SekolahController extends Controller
{
    // Menampilkan daftar sekolah, pencarian, filter, dan statistik
    public function index(Request $request)
    {
        $query = Sekolah::query();

        // Pencarian berdasarkan nama sekolah atau NPSN
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('nama_sekolah', 'like', "%{$search}%")
                  ->orWhere('npsn', 'like', "%{$search}%");
            });
        }

        // Filter berdasarkan kecamatan
        if ($request->filled('kecamatan')) {
            $query->where('kecamatan', $request->kecamatan);
        }

        // Filter berdasarkan kabupaten
        if ($request->filled('kabupaten')) {
            $query->where('kabupaten', $request->kabupaten);
        }

        $sekolahs = $query->latest()
            ->paginate(10)
            ->withQueryString();

        // Statistik keseluruhan sekolah
        $totalSekolah = Sekolah::count();
        $totalSiswa = Sekolah::sum('jumlah_siswa');

        $totalKecamatan = Sekolah::distinct()
            ->count('kecamatan');

        $totalKabupaten = Sekolah::distinct()
            ->count('kabupaten');

        // Daftar pilihan filter
        $daftarKecamatan = Sekolah::select('kecamatan')
            ->distinct()
            ->orderBy('kecamatan')
            ->pluck('kecamatan');

        $daftarKabupaten = Sekolah::select('kabupaten')
            ->distinct()
            ->orderBy('kabupaten')
            ->pluck('kabupaten');

        return view('sekolah.index', compact(
            'sekolahs',
            'totalSekolah',
            'totalSiswa',
            'totalKecamatan',
            'totalKabupaten',
            'daftarKecamatan',
            'daftarKabupaten'
        ));
    }

    // Form tambah sekolah
    public function create()
    {
        return view('sekolah.create');
    }

    // Menyimpan data sekolah
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_sekolah' => 'required|string|max:255',
            'npsn' => 'required|string|max:255|unique:sekolahs,npsn',
            'alamat' => 'required|string',
            'kecamatan' => 'required|string|max:255',
            'kabupaten' => 'required|string|max:255',
            'nama_kepala_sekolah' => 'nullable|string|max:255',
            'no_telepon' => 'nullable|string|max:20',
            'jumlah_siswa' => 'required|integer|min:0',
        ]);

        Sekolah::create($validated);

        return redirect()->route('sekolah.index')
            ->with('success', 'Data sekolah berhasil ditambahkan!');
    }

    // Menampilkan detail sekolah
    public function show(Sekolah $sekolah)
    {
        return view('sekolah.show', compact('sekolah'));
    }

    // Form edit sekolah
    public function edit(Sekolah $sekolah)
    {
        return view('sekolah.edit', compact('sekolah'));
    }

    // Memperbarui data sekolah
    public function update(Request $request, Sekolah $sekolah)
    {
        $validated = $request->validate([
            'nama_sekolah' => 'required|string|max:255',
            'npsn' => 'required|string|max:255|unique:sekolahs,npsn,' . $sekolah->id,
            'alamat' => 'required|string',
            'kecamatan' => 'required|string|max:255',
            'kabupaten' => 'required|string|max:255',
            'nama_kepala_sekolah' => 'nullable|string|max:255',
            'no_telepon' => 'nullable|string|max:20',
            'jumlah_siswa' => 'required|integer|min:0',
        ]);

        $sekolah->update($validated);

        return redirect()->route('sekolah.index')
            ->with('success', 'Data sekolah berhasil diperbarui!');
    }

    // Menghapus data sekolah
    public function destroy(Sekolah $sekolah)
    {
        $sekolah->delete();

        return redirect()->route('sekolah.index')
            ->with('success', 'Data sekolah berhasil dihapus!');
    }
}
