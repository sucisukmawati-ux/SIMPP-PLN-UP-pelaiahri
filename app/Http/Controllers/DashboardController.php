<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $totalPelanggan = Pelanggan::query()->count();
        $nomorTeleponCount = Pelanggan::query()
            ->whereNotNull('nomor_telepon')
            ->where('nomor_telepon', '!=', '')
            ->count();
        $lokasiCount = Pelanggan::query()
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->count();
        $tagihanCount = Pelanggan::query()->whereNotNull('total_tagihan')->count();
        $totalTagihan = (float) Pelanggan::query()->sum('total_tagihan');
        $tarifSummary = Pelanggan::query()
            ->selectRaw("COALESCE(NULLIF(tarif, ''), 'Tidak diketahui') AS tarif, COUNT(*) AS jumlah")
            ->groupBy('tarif')
            ->orderByDesc('jumlah')
            ->get();
        $laporanPelanggan = Pelanggan::query()
            ->orderByDesc('created_at')
            ->orderBy('nama')
            ->limit(10)
            ->get([
                'idpel',
                'id_pelanggan',
                'nama',
                'tarif',
                'daya',
                'nomor_telepon',
                'total_tagihan',
                'created_at',
            ]);

        return view('dashboard', compact(
            'totalPelanggan',
            'nomorTeleponCount',
            'lokasiCount',
            'tagihanCount',
            'totalTagihan',
            'tarifSummary',
            'laporanPelanggan',
        ));
    }
}
