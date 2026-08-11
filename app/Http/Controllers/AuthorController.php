<?php

namespace App\Http\Controllers;

use App\Models\author;
use Illuminate\Http\Request;

class AuthorController extends Controller
{
    public function index()
    {
        return view("author.index");
    }

    public function create()
    {
        return view("author.create");
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
        ]);
        author::create($request->all());
        return redirect('/author')->with('success', 'Author berhasil ditambahkan.');
    }
}
