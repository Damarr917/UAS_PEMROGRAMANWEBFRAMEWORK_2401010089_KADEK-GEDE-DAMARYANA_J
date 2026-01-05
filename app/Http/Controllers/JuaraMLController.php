<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\facades\DB;

class JuaraMLController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = DB::table('juara_ml')->get();
        return view('juara.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('juara.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // validasi
        $request->validate([
            'nama_tim'       => 'required',
            'nama_turnamen'  => 'required',
            'tahun'          => 'required',
            'juara'          => 'required',
            'hadiah'         => 'required'
        ]);

        // insert
        DB::table('juara_ml')->insert([
            'nama_tim'       => $request->nama_tim,
            'nama_turnamen'  => $request->nama_turnamen,
            'tahun'          => $request->tahun,
            'juara'          => $request->juara,
            'hadiah'         => $request->hadiah,
            'created_at'     => now(),
            'updated_at'     => now(),
        ]);

        return redirect('/juara')->with('success', 'Data juara berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $data = DB::table('juara_ml')->where('id', $id)->first();
        return view('juara.edit', compact('data'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {

        // validasi
        $request->validate([
            'nama_tim'       => 'required',
            'nama_turnamen'  => 'required',
            'tahun'          => 'required',
            'juara'          => 'required',
            'hadiah'         => 'required'
        ]);
        
        // update
        DB::table('juara_ml')->where('id', $id)->update([
            'nama_tim'       => $request->nama_tim,
            'nama_turnamen'  => $request->nama_turnamen,
            'tahun'          => $request->tahun,
            'juara'          => $request->juara,
            'hadiah'         => $request->hadiah,
            'updated_at'     => now(),
        ]);

        return redirect('/juara')->with('success', 'Data juara berhasil diubah!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        DB::table('juara_ml')->where('id', $id)->delete();
        return redirect('/juara')->with('success', 'Data juara berhasil dihapus!');
    }
}
