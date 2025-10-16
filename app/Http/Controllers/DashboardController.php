<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\Kegiatan;
use App\Models\DokumenSurat;
use App\Models\DokumenLainnya;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Role check
        $isAdmin = $user->role === 'Admin';
        $isArsiparis = $user->role === 'Arsiparis';

        // Buat query dasar
        $kegiatanQuery = Kegiatan::query();
        $dokumenSuratQuery = DokumenSurat::query();
        $dokumenLainnyaQuery = DokumenLainnya::query();

        // Jika bukan admin/arsiparis, filter hanya milik dia
        if (! $isAdmin && ! $isArsiparis) {
            $kegiatanQuery->where('user_id', $user->id);
            $dokumenSuratQuery->where('user_id', $user->id);
            $dokumenLainnyaQuery->where('user_id', $user->id);
        }

        // Hitung data kegiatan
        $kegiatanAktif = (clone $kegiatanQuery)
            ->where('status_global', '!=', 'arsip_inaktif')
            ->count();

        $kegiatanFinal = (clone $kegiatanQuery)
            ->where('status_global', 'Finalisasi')
            ->count();

        $menungguValidasi = (clone $kegiatanQuery)
            ->where('status_global', 'like', 'proses%')
            ->count();

        // Hitung dokumen lainnya
        $totalDokumenSurat = $dokumenSuratQuery->count();
        $totalDokumenLainnya = $dokumenLainnyaQuery->count();

        // Total dokumen
        $totalDokumen = $kegiatanAktif + $totalDokumenSurat + $totalDokumenLainnya;

        return view('dashboard.pegawai', compact(
            'kegiatanFinal',
            'totalDokumenSurat',
            'totalDokumenLainnya',
            'totalDokumen',
            'kegiatanAktif',
            'menungguValidasi'
        ));
    }
}
