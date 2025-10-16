<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kegiatan;
use App\Models\ValidasiKegiatan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Pagination\LengthAwarePaginator;

class ValidasiKegiatanController extends Controller
{

public function index(Request $request)
{
    $user = Auth::user();
    $peran = $user->role;

    $query = Kegiatan::with('validasiKegiatan');

    switch ($peran) {
        case 'Kepala Balai':
            $query->where(function ($q) {
                $q->where('status_global', 'proses')
                  ->orWhere('status_global', 'R1.Kepala');
            });
            break;

        case 'Pejabat Pembuat Komitmen':
            $query->where(function ($q) {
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
            $query->where(function ($q) {
                // Tahap 2
                $q->where(function ($sub) {
                    $sub->whereIn('status_global', ['proses2', 'R2.SPI'])
                        ->whereDoesntHave('validasiKegiatan', function ($q2) {
                            $q2->where('peran', 'Satuan Pengawas Internal')
                                ->where('tahap', 2)
                                ->whereIn('status', ['validasi', 'revisi']);
                        });
                })
                // OR Tahap 3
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
            $query->where(function ($q) {
                $q->whereIn('status_global', ['proses4', 'R1.Pelaporan']);
            });
            break;

        case 'Arsiparis':
            $query->where('status_global', 'V4.Pelaporan');
            break;
    }

    // Filter untuk peran selain SPI
    if (!in_array($peran, ['Satuan Pengawas Internal'])) {
        $tahap = match ($peran) {
            'Kepala Balai', 'Pejabat Pembuat Komitmen' => 1,
            'Pejabat Pelaporan' => 4,
            'Arsiparis' => 5,
            default => null,
        };

        if ($tahap) {
            $query->whereDoesntHave('validasiKegiatan', function ($q) use ($peran, $tahap) {
                $q->where('peran', $peran)
                  ->where('tahap', $tahap)
                  ->whereIn('status', ['validasi', 'revisi']);
            });
        }
    }

    // Filter pencarian
    if ($request->filled('search')) {
        $search = $request->search;
        $query->where(function ($q) use ($search) {
            $q->where('nomor_kegiatan', 'like', "%{$search}%")
              ->orWhere('nama_kegiatan', 'like', "%{$search}%")
              ->orWhere('ketua_kegiatan', 'like', "%{$search}%");
        });
    }

    $perPage = $request->get('perPage', 10);
    if ($perPage === 'all') {
        $allItems = $query->get();
        $page = $request->get('page', 1);
        $perPage = $allItems->count();
        $kegiatan = new LengthAwarePaginator(
            $allItems->forPage($page, $perPage),
            $allItems->count(),
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );
    } else {
        $perPage = intval($perPage) > 0 ? intval($perPage) : 10;
        $kegiatan = $query->paginate($perPage)->appends($request->except('page'));
    }

    return view('validasi.index', compact('kegiatan'));
}


public function riwayat(Request $request, $kegiatanId)
{
    $kegiatan = Kegiatan::findOrFail($kegiatanId);

    $perPage = $request->get('perPage', 10);
    $search = $request->get('search');

    $query = ValidasiKegiatan::where('kegiatan_id', $kegiatanId)
        ->orderBy('created_at', 'asc');

    if ($search) {
        $query->where('created_at', 'like', "%{$search}%");
    }

    if ($perPage === 'all') {
        $allItems = $query->get();
        $page = $request->get('page', 1);
        $perPage = $allItems->count();

        $riwayat = new LengthAwarePaginator(
            $allItems->forPage($page, $perPage),
            $allItems->count(),
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );
    } else {
        $perPage = is_numeric($perPage) && intval($perPage) > 0 ? intval($perPage) : 10;
        $riwayat = $query->paginate($perPage)->appends($request->except('page'));
    }

    return view('validasi.riwayat', compact('kegiatan', 'riwayat'));
}



    public function form($kegiatanId, $tahap)
    {
        $kegiatan = Kegiatan::findOrFail($kegiatanId);
        return view('validasi.form', compact('kegiatan', 'tahap'));
    }

    public function store(Request $request, $kegiatanId, $tahap)
    {
        $user = Auth::user();
        $peranUser = $user->role;

        $request->validate([
            'status' => 'required|in:validasi,revisi',
            'catatan' => $request->status === 'revisi' ? 'required|string|max:500' : 'nullable|string|max:500',
        ]);

        // Simpan log validasi
        ValidasiKegiatan::create([
            'kegiatan_id' => $kegiatanId,
            'user_id' => $user->id,
            'tahap' => $tahap,
            'peran' => $peranUser,
            'status' => $request->status,
            'catatan' => $request->catatan,
            'versi' => (ValidasiKegiatan::where('kegiatan_id', $kegiatanId)
                ->where('peran', $peranUser)->max('versi') ?? 0) + 1,
        ]);

        $kegiatan = Kegiatan::with('validasiKegiatan')->findOrFail($kegiatanId);
        $status = $request->status;

        // ================================
        // Tahap 1 (Kepala Balai & PPK)
        // ================================
        if ($tahap == 1) {
            $kepala = $kegiatan->validasiKegiatan
                ->where('tahap', 1)
                ->where('peran', 'Kepala Balai')
                ->sortByDesc('created_at')
                ->first();

            $ppk = $kegiatan->validasiKegiatan
                ->where('tahap', 1)
                ->where('peran', 'Pejabat Pembuat Komitmen')
                ->sortByDesc('created_at')
                ->first();

            if ($status === 'revisi') {
                if ($peranUser === 'Kepala Balai') {
                    $kegiatan->update(['status_global' => 'R1.Kepala']);
                } elseif ($peranUser === 'Pejabat Pembuat Komitmen') {
                    $kegiatan->update(['status_global' => 'R1.PPK']);
                }
            } elseif ($status === 'validasi') {
                if ($peranUser === 'Kepala Balai') {
                    $kegiatan->update(['status_global' => 'V1.Kepala']);
                } elseif ($peranUser === 'Pejabat Pembuat Komitmen') {
                    $kegiatan->update(['status_global' => 'V1.PPK']);
                }

                // Lulus Tahap 1 jika dua-duanya sudah validasi
                if (
                    $kepala && $kepala->status === 'validasi' &&
                    $ppk && $ppk->status === 'validasi'
                ) {
                    $kegiatan->update(['status_global' => 'V1.PPK']);
                }
            }
        }

        // ================================
        // Tahap 2 (SPI)
        // ================================
        // Tahap 2
if ($tahap == 2 && $peranUser === 'Satuan Pengawas Internal') {
    if ($status === 'validasi') {
        $kegiatan->update(['status_global' => 'V2.SPI']);
    } elseif ($status === 'revisi') {
        $kegiatan->update(['status_global' => 'R2.SPI']);
    }
}

// Tahap 3
if ($tahap == 3 && $peranUser === 'Satuan Pengawas Internal') {
    if ($status === 'validasi') {
        $kegiatan->update(['status_global' => 'V3.SPI']);
    } elseif ($status === 'revisi') {
        $kegiatan->update(['status_global' => 'R3.SPI']);
    }
}

if ($tahap == 4 && $peranUser === 'Pejabat Pelaporan') {
    if ($status === 'validasi') {
        $kegiatan->update(['status_global' => 'V4.Pelaporan']);
    } elseif ($status === 'revisi') {
        $kegiatan->update(['status_global' => 'R4.Pelaporan']);
    }
}

if ($tahap == 5 && $peranUser === 'Arsiparis') {
    if ($status === 'validasi') {
        $kegiatan->update(['status_global' => 'Finalisasi']);
    }
}

        return redirect()->route('validasi.index')->with('success', 'Validasi berhasil disimpan.');
    }
}
