<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = ['nama_kategori', 'parent_id'];

    // relasi subkategori
    public function subcategories()
    {
        return $this->hasMany(Category::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(Category::class, 'parent_id');
    }

    // relasi kategori induk
    public function parent()
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }
}
