<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class kategori extends Model
{
    protected $fillable = [
    "namaKategori",
    ];

    public function buku(){
        return $this->hasMany(buku::class, 'kategori_id');
    }
}
