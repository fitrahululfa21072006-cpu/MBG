<?php

namespace App\Http\Controllers;

use App\Models\Penyaluran;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        // Query dasar untuk rekapitulasi berdasarkan tanggal
        $rekapQuery = Penyaluran::query();

        // Filter tanggal mulai
        if ($request->filled('tanggal_mulai')) {
            $rekapQuery->whereDate(
                'tanggal_penyaluran',
                '>=',
                $request->tanggal_mulai
            );
        }

        // Filter tanggal selesai
        if ($request->filled('tanggal_selesai')) {
            $rekapQuery->whereDate(
                'tanggal_penyaluran',
                '<=',
                $request->tanggal_selesai
            );
        }

        // Query untuk tabel laporan
        $query = (clone $rekapQuery)->with([
            'jadwalDistribusi.sekolah',
            'jadwalDistribusi.menuMakanan'
        ]);

        // Filter status untuk tabel laporan
        if ($request->filled('status') && $request->status !== 'Semua Status') {
            $query->where('status', $request->status);
        }

        // Mengambil data laporan
        $penyalurans = (clone $query)
            ->latest('tanggal_penyaluran')
            ->paginate(15)
            ->withQueryString();

        // Menghitung total data sesuai filter tabel
        $totalData = (clone $query)->count();

        // Menghitung total porsi sesuai filter tabel
        $totalPorsi = (clone $query)->sum('jumlah_disalurkan');

        // Rekapitulasi seluruh status berdasarkan filter tanggal
        $selesai = (clone $rekapQuery)
            ->where('status', 'Selesai')
            ->count();

        $dalamProses = (clone $rekapQuery)
            ->where('status', 'Dalam Proses')
            ->count();

        $tertunda = (clone $rekapQuery)
            ->where('status', 'Tertunda')
            ->count();

        return view('laporan.index', compact(
            'penyalurans',
            'totalPorsi',
            'totalData',
            'selesai',
            'dalamProses',
            'tertunda'
        ));
    }
}
