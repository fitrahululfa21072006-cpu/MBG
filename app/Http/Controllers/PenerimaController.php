<?php

namespace App\Http\Controllers;

use App\Models\Penerima;
use App\Models\Sekolah;
use Illuminate\Http\Request;

class PenerimaController extends Controller
{
    public function index(Request $request)
    {
        // Statistik penerima
        $totalPenerima = Penerima::count();

        $totalAktif = Penerima::where('status', 'Aktif')->count();

        $totalTidakAktif = Penerima::where('status', 'Tidak Aktif')->count();

        // Query data penerima
        $query = Penerima::with('sekolah');

        // Pencarian nama dan NISN
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('nama_penerima', 'like', "%{$search}%")
                  ->orWhere('nisn', 'like', "%{$search}%");
            });
        }

        // Filter status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Pagination
        $penerimas = $query->latest()
            ->paginate(10)
            ->withQueryString();

        return view('penerima.index', compact(
            'penerimas',
            'totalPenerima',
            'totalAktif',
            'totalTidakAktif'
        ));
    }

    public function create()
    {
        $sekolahs = Sekolah::orderBy('nama_sekolah')->get();

        return view('penerima.create', compact('sekolahs'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'sekolah_id' => 'required|exists:sekolahs,id',
            'nama_penerima' => 'required|string|max:255',
            'nisn' => 'nullable|string|max:255',
            'kelas' => 'required|string|max:50',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'tanggal_lahir' => 'nullable|date',
            'status' => 'required|in:Aktif,Tidak Aktif',
        ]);

        Penerima::create($data);

        return redirect()->route('penerima.index')
            ->with('success', 'Data penerima berhasil ditambahkan.');
    }

    public function show(Penerima $penerima)
    {
        $penerima->load('sekolah');

        return view('penerima.show', compact('penerima'));
    }

    public function edit(Penerima $penerima)
    {
        $sekolahs = Sekolah::orderBy('nama_sekolah')->get();

        return view('penerima.edit', compact('penerima', 'sekolahs'));
    }

    public function update(Request $request, Penerima $penerima)
    {
        $data = $request->validate([
            'sekolah_id' => 'required|exists:sekolahs,id',
            'nama_penerima' => 'required|string|max:255',
            'nisn' => 'nullable|string|max:255',
            'kelas' => 'required|string|max:50',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'tanggal_lahir' => 'nullable|date',
            'status' => 'required|in:Aktif,Tidak Aktif',
        ]);

        $penerima->update($data);

        return redirect()->route('penerima.index')
            ->with('success', 'Data penerima berhasil diperbarui.');
    }

    public function destroy(Penerima $penerima)
    {
        $penerima->delete();

        return redirect()->route('penerima.index')
            ->with('success', 'Data penerima berhasil dihapus.');
    }
}
