<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class author extends Model
{
    protected $fillable = [
        'namaAuthor',
    ];

    public function buku()
    {
        return $this->hasMany('buku::class');
    }

}
