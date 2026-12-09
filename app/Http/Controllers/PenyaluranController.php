<?php

namespace App\Http\Controllers;

use App\Models\Penyaluran;
use App\Models\JadwalDistribusi;
use Illuminate\Http\Request;

class PenyaluranController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'status' => 'nullable|in:Dalam Proses,Selesai,Tertunda',
        ]);

        $status = $request->query('status');

        $penyalurans = Penyaluran::with([
            'jadwalDistribusi.sekolah',
            'jadwalDistribusi.menuMakanan'
        ])
        ->when($status, function ($query, $status) {
            $query->where('status', $status);
        })
        ->latest()
        ->paginate(10)
        ->withQueryString();

        return view('penyaluran.index', compact(
            'penyalurans',
            'status'
        ));
    }

    public function create()
    {
        $jadwals = JadwalDistribusi::with([
            'sekolah',
            'menuMakanan'
        ])->latest()->get();

        $penyaluran = null;

        return view('penyaluran.create', compact(
            'jadwals',
            'penyaluran'
        ));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'jadwal_distribusi_id' => 'required|exists:jadwal_distribusis,id',
            'jumlah_disalurkan' => 'required|integer|min:1',
            'tanggal_penyaluran' => 'required|date',
            'jam_penyaluran' => 'nullable',
            'petugas' => 'nullable|string|max:255',
            'status' => 'required|in:Dalam Proses,Selesai,Tertunda',
            'keterangan' => 'nullable|string',
        ]);

        Penyaluran::create($data);

        $pesan = match ($data['status']) {
            'Selesai' => 'Penyaluran berhasil dicatat dan berstatus Selesai.',
            'Tertunda' => 'Penyaluran berhasil dicatat dengan status Tertunda.',
            default => 'Penyaluran berhasil dicatat dan sedang Dalam Proses.',
        };

        return redirect()->route('penyaluran.index')
            ->with('success', $pesan);
    }

    public function show(Penyaluran $penyaluran)
    {
        $penyaluran->load([
            'jadwalDistribusi.sekolah',
            'jadwalDistribusi.menuMakanan'
        ]);

        return view('penyaluran.show', compact('penyaluran'));
    }

    public function edit(Penyaluran $penyaluran)
    {
        $jadwals = JadwalDistribusi::with([
            'sekolah',
            'menuMakanan'
        ])->latest()->get();

        return view('penyaluran.edit', compact(
            'penyaluran',
            'jadwals'
        ));
    }

    public function update(Request $request, Penyaluran $penyaluran)
    {
        $data = $request->validate([
            'jadwal_distribusi_id' => 'required|exists:jadwal_distribusis,id',
            'jumlah_disalurkan' => 'required|integer|min:1',
            'tanggal_penyaluran' => 'required|date',
            'jam_penyaluran' => 'nullable',
            'petugas' => 'nullable|string|max:255',
            'status' => 'required|in:Dalam Proses,Selesai,Tertunda',
            'keterangan' => 'nullable|string',
        ]);

        $penyaluran->update($data);

        $pesan = match ($data['status']) {
            'Selesai' => 'Status penyaluran berhasil diperbarui menjadi Selesai.',
            'Tertunda' => 'Status penyaluran berhasil diperbarui menjadi Tertunda.',
            default => 'Status penyaluran berhasil diperbarui menjadi Dalam Proses.',
        };

        return redirect()->route('penyaluran.index')
            ->with('success', $pesan);
    }

    public function destroy(Penyaluran $penyaluran)
    {
        $penyaluran->delete();

        return redirect()->route('penyaluran.index')
            ->with('success', 'Data penyaluran berhasil dihapus.');
    }
}
