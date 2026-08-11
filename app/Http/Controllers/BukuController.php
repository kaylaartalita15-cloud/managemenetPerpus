<?php

namespace App\Http\Controllers;

use App\Models\buku;
use Illuminate\Http\Request;

class BukuController extends Controller
{
    public function index()
    {
        return view("buku.index");
    }
    
    public function create()
    {
        return view("buku.create");
    }
    
    public function store(Request $request){
        $request->validate([
            'judulBuku' => 'required',
            'author_id'=>  'required',
            'kategori_id'=>  'required',
            'stock'=>  'required',
        ]) ;
        buku::create(request()->all());
        return redirect('buku')->with('success','Buku berhasil di tambahkan.');
    }
}
