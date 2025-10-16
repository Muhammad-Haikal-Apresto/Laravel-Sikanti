<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Kegiatan extends Model
{
    use HasFactory;

    protected $table = 'kegiatan';

    protected $fillable = [
        'user_id', 
        // Tahap 1: Perencanaan
        'nomor_kegiatan',
        'nama_kegiatan',
        'tanggal_kegiatan',
        'ketua_kegiatan',
        'tempat_kegiatan',
        'tim_kerja',
        'proposal',
        'kerangka_acuan_kerja',
        'rencana_anggaran_biaya',
        // Tahap 2: Dokumen Pendukung
        'dokumen_pendukung',
        // Tahap 3: Dokumentasi
        'materi',
        'daftar_hadir',
        'notula',
        'dokumentasi',
        // Tahap 4: Pelaporan
        'laporan_akhir',
        'status_global'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function validasiKegiatan()
    {
        return $this->hasMany(ValidasiKegiatan::class);
    }

    public function isTahapValid($tahap)
    {
        $roles = match ($tahap) {
            1 => ['Kepala Balai', 'Pejabat Pembuat Komitmen'],
            2, 3 => ['Satuan Pengawas Internal'],
            4 => ['Pejabat Pelaporan'],
            default => [],
        };

        foreach ($roles as $role) {
            if (!$this->validasiKegiatan->where('tahap', $tahap)->where('peran', $role)->where('status', 'validasi')->first()) {
                return false;
            }
        }

        return true;
    }

    public function files()
    {
        return $this->hasMany(KegiatanFile::class);
    }
}
