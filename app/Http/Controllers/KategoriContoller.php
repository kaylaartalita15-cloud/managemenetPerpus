<?php

namespace App\Http\Controllers;

use App\Models\kategori;
use Illuminate\Http\Request;

class KategoriContoller extends Controller
{
    public function index(){
        return view("kategori.index");
    }

    public function create(){
        return view("kategori.create");
    }

      public function store(Request $request){
        $request->validate([
            'namaKategori' => 'required',
           
        ]) ;
        kategori::create(request()->all());
        return redirect('kelas')->with('success','Kelas berhasil di tambahkan.');
    }
}
