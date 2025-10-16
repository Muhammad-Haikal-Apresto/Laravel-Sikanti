<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KegiatanFile extends Model
{
    use HasFactory;

    protected $fillable = [
        'kegiatan_id',
        'tipe',
        'tahap',
        'path',
        'original_name',
    ];

    public function Kegiatan()
    {
        return $this->belongsTo(Kegiatan::class);
    }

}
