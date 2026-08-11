<?php

namespace App\Http\Controllers;

use App\Models\siswa;
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    public function index()
    {
        return view("siswa.index");
    }
    
    public function create()
    {
        return view("siswa.create");
    }

        public function store(Request $request){
        $request->validate([
            'nama' => 'required|',
            'nis'=>  'required',
            'kelas_id'=>  'required',
        ]) ;
        siswa::create(request()->all());
        return redirect('kelas')->with('success','Kelas berhasil di tambahkan.');
    }
}
