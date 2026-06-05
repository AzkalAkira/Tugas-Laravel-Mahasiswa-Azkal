<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public function index()
    {
        $data = Mahasiswa::all();
        return view('mahasiswa.index', compact('data'));
    }

    public function create()
    {
        return view('mahasiswa.create');
    }

    public function store(Request $request)
    {
        Mahasiswa::create([
            'npm' => $request->npm,
            'nama' => $request->nama
        ]);

        return redirect('/mahasiswa');
    }

    public function edit($id)
    {
        $data = Mahasiswa::find($id);
        return view('mahasiswa.edit', compact('data'));
    }

    public function update(Request $request, $id)
    {
        $data = Mahasiswa::find($id);

        $data->update([
            'npm' => $request->npm,
            'nama' => $request->nama
        ]);

        return redirect('/mahasiswa');
    }

    public function destroy($id)
    {
        Mahasiswa::find($id)->delete();

        return redirect('/mahasiswa');
    }
}