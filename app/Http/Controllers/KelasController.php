<?php

namespace App\Http\Controllers;

use App\Models\kelas;
use Illuminate\Http\Request;

class KelasController extends Controller
{
    public function index()
    {
        return view("kelas.index");
    }
    
    public function create()
    {
        return view("kelas.create");
    }
    
    public function store(Request $request){
        $request->validate([
            'namaKelas' => 'required',
            'tingkat'=>  'required',
        ]) ;
        kelas::create(request()->all());
        return redirect('kelas')->with('success','Kelas berhasil di tambahkan.');
    }
}
