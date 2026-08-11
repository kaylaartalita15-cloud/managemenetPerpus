<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class buku extends Model
{
    protected $fillables = [    
        'judulBuku',
        'author_id',
        'kategori_id',
        'stock',
    ] ;
    public function author(){
        return $this->belongsTo('another::class');
    }

    public function kategori(){
        return $this->belongsTo('kategori::class');
       }
}
