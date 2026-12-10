<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SystemManagementController extends Controller
{
    public function index(Request $request)
    {
        $modules = [
            ['nama' => 'Data Sekolah', 'deskripsi' => 'Mengelola informasi sekolah penerima MBG.', 'kategori' => 'Data Master', 'icon' => 'bi-building', 'url' => 'sekolah.index'],
            ['nama' => 'Data Penerima', 'deskripsi' => 'Mengelola data siswa penerima manfaat MBG.', 'kategori' => 'Data Master', 'icon' => 'bi-people', 'url' => 'penerima.index'],
            ['nama' => 'Menu Makanan', 'deskripsi' => 'Mengelola daftar menu makanan bergizi.', 'kategori' => 'Operasional', 'icon' => 'bi-egg-fried', 'url' => 'menu-makanan.index'],
            ['nama' => 'Jadwal Distribusi', 'deskripsi' => 'Mengatur jadwal distribusi makanan.', 'kategori' => 'Operasional', 'icon' => 'bi-calendar-check', 'url' => 'jadwal-distribusi.index'],
            ['nama' => 'Penyaluran', 'deskripsi' => 'Memantau proses penyaluran MBG.', 'kategori' => 'Operasional', 'icon' => 'bi-truck', 'url' => 'penyaluran.index'],
            ['nama' => 'Laporan', 'deskripsi' => 'Melihat dan mencetak laporan MBG.', 'kategori' => 'Laporan', 'icon' => 'bi-file-earmark-bar-graph', 'url' => 'laporan.index'],
        ];

        $search = trim((string) $request->query('search', ''));
        $kategori = $request->query('kategori', '');

        $filteredModules = collect($modules)->filter(function ($module) use ($search, $kategori) {
            $matchSearch = $search === '' || str_contains(strtolower($module['nama']), strtolower($search));
            $matchKategori = $kategori === '' || $module['kategori'] === $kategori;
            return $matchSearch && $matchKategori;
        });

        $totalModul = count($modules);
        $totalAktif = count($modules);
        $totalKategori = collect($modules)->pluck('kategori')->unique()->count();

        return view('system-management.index', compact(
            'filteredModules', 'totalModul', 'totalAktif', 'totalKategori'
        ));
    }
}
