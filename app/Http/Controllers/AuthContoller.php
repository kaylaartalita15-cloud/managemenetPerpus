<?php

namespace App\Http\Controllers;

use App\Models\author;
use Illuminate\Http\Request;

class AuthContoller extends Controller
{
    public function index()
    {
        return view("auth.index");
    }
    
    public function create()
    {
        return view("auth.create");
    }
    public function store(Request $request){
        $request->validate([
            'namaAuthor' => 'required',
           
        ]) ;
        author::create(request()->all());
        return redirect('kelas')->with('success','Kelas berhasil di tambahkan.');
    }
}   
