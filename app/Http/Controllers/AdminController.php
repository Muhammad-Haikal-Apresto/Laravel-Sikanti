<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Kegiatan;
use App\Models\DokumenSurat;
use App\Models\DokumenLainnya;

class AdminController extends Controller
{
    public function index()
    {
        $totalUser = User::count();

        // Kegiatan aktif (bukan arsip_inaktif)
        $kegiatanAktif = Kegiatan::where('status_global', '!=', 'arsip_inaktif')->count();
        $kegiatanFinal = Kegiatan::where('status_global', 'Finalisasi')->count();

        $totalDokumenSurat = DokumenSurat::count();
        $totalDokumenLainnya = DokumenLainnya::count();

        // Total semua dokumen
        $totalDokumen = $kegiatanAktif + $totalDokumenSurat + $totalDokumenLainnya;

        // Dokumen yang menunggu validasi (contoh status prosesX)
        $menungguValidasi = Kegiatan::where('status_global', 'like', 'proses%')->count();

        return view('dashboard.admin', compact(
            'totalUser',
            'kegiatanFinal',
            'totalDokumenSurat',
            'totalDokumenLainnya',
            'totalDokumen',
            'kegiatanAktif',
            'menungguValidasi'
        ));
    }
}
