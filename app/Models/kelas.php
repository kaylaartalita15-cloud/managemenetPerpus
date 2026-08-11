<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class kelas extends Model
{
    protected $fillable = [
        'namaKelas' ,
        'tingkat' ,
    ];
    public function siswa(){
        return $this->hasMany('siswa::class');
    }
}
