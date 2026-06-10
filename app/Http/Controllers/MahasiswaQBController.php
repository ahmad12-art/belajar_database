<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MahasiswaQBController extends Controller
{
    public function index()
    {
        $mahasiswa = DB::table('mahasiswas')
                        ->orderByDesc('id')
                        ->get();

        return view('qb.index', compact('mahasiswa'));
    }

    public function create()
    {
        return view('qb.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'nim' => 'required',
            'prodi' => 'required',
            'semester' => 'required|numeric'
        ]);

        DB::table('mahasiswas')->insert([
            'nama' => $request->nama,
            'nim' => $request->nim,
            'prodi' => $request->prodi,
            'semester' => $request->semester,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        return redirect()
                ->route('qb.index')
                ->with('success','Data berhasil ditambahkan');
    }

    public function edit($id)
    {
        $mahasiswa = DB::table('mahasiswas')
                        ->where('id',$id)
                        ->first();

        if(!$mahasiswa){
            abort(404);
        }

        return view('qb.edit', compact('mahasiswa'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required',
            'nim' => 'required',
            'prodi' => 'required',
            'semester' => 'required|numeric'
        ]);

        DB::table('mahasiswas')
            ->where('id',$id)
            ->update([
                'nama' => $request->nama,
                'nim' => $request->nim,
                'prodi' => $request->prodi,
                'semester' => $request->semester,
                'updated_at' => now()
            ]);

        return redirect()
                ->route('qb.index')
                ->with('success','Data berhasil diupdate');
    }

    public function destroy($id)
    {
        DB::table('mahasiswas')
            ->where('id',$id)
            ->delete();

        return redirect()
                ->route('qb.index')
                ->with('success','Data berhasil dihapus');
    }
}