<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DokumenSuratFile extends Model
{
    use HasFactory;

    protected $fillable = [
        'dokumen_surat_id',
        'path',
        'original_name',
    ];

    public function DokumenSurat()
    {
        return $this->belongsTo(DokumenSurat::class);
    }

}
