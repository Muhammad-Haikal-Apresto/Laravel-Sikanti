<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DokumenSurat extends Model
{
    use HasFactory;

    protected $table = 'dokumen_surat';
    protected $dates = ['tanggal_surat'];

    protected $fillable = [
        'nomor_surat',
        'instansi_pengirim',
        'tanggal_surat',
        'perihal',
        'category_id',
        'sub_category_id',
        'unggah_surat',
        'user_id',
    ];
    public function user()
{
    return $this->belongsTo(User::class, 'user_id');
}

public function category()
{
    return $this->belongsTo(Category::class, 'category_id');
}

public function files()
{
    return $this->hasMany(DokumenSuratFile::class);
}

public function subCategory()
{
    return $this->belongsTo(Category::class, 'sub_category_id');
}


}

