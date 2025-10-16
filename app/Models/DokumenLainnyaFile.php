<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DokumenLainnyaFile extends Model
{
    use HasFactory;

    protected $fillable = [
        'dokumen_lainnya_id',
        'path',
        'original_name',
    ];

    public function DokumenLainnya()
    {
        return $this->belongsTo(DokumenLainnya::class);
    }

}
