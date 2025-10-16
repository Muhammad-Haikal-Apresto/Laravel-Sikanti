<?php

namespace App\Http\Controllers;

use App\Models\Kegiatan;
use App\Models\DokumenSurat;
use App\Models\DokumenLainnya;

class ArsiparisDashboardController extends Controller
{
    public function index()
    {
        // Kegiatan aktif (bukan arsip_inaktif)
        $kegiatanAktif = Kegiatan::where('status_global', '!=', 'arsip_inaktif')->count();

        // Arsip inaktif
        $arsipInaktif = Kegiatan::where('status_global', 'arsip_inaktif')->count();

        // Menunggu validasi (khusus V4.Pelaporan)
        $menungguValidasi = Kegiatan::where('status_global', 'V4.Pelaporan')->count();

        // Dokumen lainnya
        $totalDokumenSurat = DokumenSurat::count();
        $totalDokumenLainnya = DokumenLainnya::count();

        $totalDokumen = $kegiatanAktif + $totalDokumenSurat + $totalDokumenLainnya;

        return view('dashboard.arsiparis', compact(
            'arsipInaktif',
            'menungguValidasi',
            'totalDokumenSurat',
            'totalDokumenLainnya',
            'totalDokumen',
            'kegiatanAktif'
        ));
    }
}
