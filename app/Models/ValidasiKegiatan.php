<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ValidasiKegiatan extends Model
{
    use HasFactory;

    protected $table = 'validasi_kegiatan';

    protected $fillable = [
        'kegiatan_id',
        'user_id',
        'tahap',
        'peran',
        'status',
        'catatan',
        'versi',
    ];

    // Relasi ke kegiatan
    public function kegiatan()
    {
        return $this->belongsTo(Kegiatan::class);
    }

    // Relasi ke user (validator)
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
