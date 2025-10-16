<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\Kegiatan;
use App\Models\DokumenSurat;
use App\Models\DokumenLainnya;
use App\Http\Controllers\Controller;

class PimpinanDashboardController extends Controller
{
    public function index()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $peran = $user->role; // Pastikan di User model ada kolom 'peran'

        // Base Query untuk kegiatan
        $kegiatanQuery = Kegiatan::query();

        // Hitung menunggu validasi
        $menungguValidasiQuery = clone $kegiatanQuery;
        switch ($peran) {
            case 'Kepala Balai':
                $menungguValidasiQuery->where(function ($q) {
                    $q->where('status_global', 'proses')
                      ->orWhere('status_global', 'R1.Kepala');
                });
                break;

            case 'Pejabat Pembuat Komitmen':
                $menungguValidasiQuery->where(function ($q) {
                    $q->where('status_global', 'V1.Kepala')
                      ->orWhere('status_global', 'R1.PPK')
                      ->orWhere(function ($sub) {
                          $sub->where('status_global', 'proses')
                              ->whereHas('validasiKegiatan', function ($q) {
                                  $q->where('peran', 'Kepala Balai')
                                    ->where('status', 'validasi')
                                    ->where('tahap', 1);
                              });
                      });
                });
                break;

            case 'Satuan Pengawas Internal':
                $menungguValidasiQuery->where(function ($q) {
                    $q->where(function ($sub) {
                        $sub->whereIn('status_global', ['proses2', 'R2.SPI'])
                            ->whereDoesntHave('validasiKegiatan', function ($q2) {
                                $q2->where('peran', 'Satuan Pengawas Internal')
                                    ->where('tahap', 2)
                                    ->whereIn('status', ['validasi', 'revisi']);
                            });
                    })
                    ->orWhere(function ($sub) {
                        $sub->whereIn('status_global', ['proses3', 'R3.SPI'])
                            ->whereDoesntHave('validasiKegiatan', function ($q2) {
                                $q2->where('peran', 'Satuan Pengawas Internal')
                                    ->where('tahap', 3)
                                    ->whereIn('status', ['validasi', 'revisi']);
                            });
                    });
                });
                break;

            case 'Pejabat Pelaporan':
                $menungguValidasiQuery->where(function ($q) {
                    $q->whereIn('status_global', ['proses4', 'R1.Pelaporan']);
                });
                break;

            default:
                $menungguValidasiQuery->whereRaw('0 = 1'); // Tidak ada
                break;
        }

        $menungguValidasi = $menungguValidasiQuery->count();

        // Yang sudah dia validasi
        $sudahValidasi = $user->validasiKegiatan()
            ->where('status', 'validasi')
            ->count();

        // Hitung juga total dokumen lainnya
        if (in_array($peran, ['Admin', 'Arsiparis'])) {
            // Admin dan Arsiparis bisa lihat semua
            $totalDokumenSurat = DokumenSurat::count();
            $totalDokumenLainnya = DokumenLainnya::count();
        } else {
            // User lain hanya bisa lihat dokumen mereka sendiri
            $totalDokumenSurat = DokumenSurat::where('user_id', $user->id)->count();
            $totalDokumenLainnya = DokumenLainnya::where('user_id', $user->id)->count();
        }

        // Hitung kegiatan aktif (semua role bisa lihat semua)
        $kegiatanAktif = Kegiatan::where('status_global', '!=', 'arsip_inaktif')->count();

        // Total dokumen
        $totalDokumen = $kegiatanAktif + $totalDokumenSurat + $totalDokumenLainnya;

        return view('dashboard.pimpinan', compact(
            'menungguValidasi',
            'sudahValidasi',
            'totalDokumen',
            'totalDokumenSurat',
            'totalDokumenLainnya',
            'kegiatanAktif'
        ));
    }
}
