<?php

namespace App\Http\Controllers;

use App\Models\BahanBaku;
use Illuminate\Http\Request;

class BahanBakuController extends Controller
{
    // Nampilin halaman daftar bahan baku
    public function index()
    {
        $data = BahanBaku::all();
        return view('bahan_baku.index', compact('data'));
    }

    // Nampilin form buat nambah data baru
    public function create()
    {
        return view('bahan_baku.create');
    }

    // Nyimpen data dari form ke database
    public function store(Request $request)
    {
        BahanBaku::create($request->all());
        return redirect()->route('bahan-baku.index');
    }
}