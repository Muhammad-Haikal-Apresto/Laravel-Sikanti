<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DokumenLainnya extends Model
{
    use HasFactory;
    
    protected $table = 'dokumen_lainnya';

    protected $fillable = [
        'nomor_dokumen',
        'nama_dokumen',
        'tanggal_dokumen',
        'file_dokumen',
        'user_id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    
    public function files()
    {
        return $this->hasMany(DokumenLainnyaFile::class);
    }
    
}

