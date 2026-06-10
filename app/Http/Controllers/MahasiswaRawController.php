<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MahasiswaRawController extends Controller
{
    public function index()
    {
        $mahasiswa = DB::select(
            "SELECT * FROM mahasiswas ORDER BY id DESC"
        );

        return view('raw.index', compact('mahasiswa'));
    }

    public function create()
    {
        return view('raw.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'nim' => 'required',
            'prodi' => 'required',
            'semester' => 'required|numeric'
        ]);

        DB::insert(
            "INSERT INTO mahasiswas
            (nama,nim,prodi,semester,created_at,updated_at)
            VALUES(?,?,?,?,NOW(),NOW())",
            [
                $request->nama,
                $request->nim,
                $request->prodi,
                $request->semester
            ]
        );

        return redirect()
            ->route('raw.index')
            ->with('success','Data berhasil ditambahkan');
    }

    public function edit($id)
    {
        $mahasiswa = DB::select(
            "SELECT * FROM mahasiswas WHERE id = ?",
            [$id]
        );

        if(empty($mahasiswa))
        {
            abort(404);
        }

        return view('raw.edit', [
            'mahasiswa' => $mahasiswa[0]
        ]);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required',
            'nim' => 'required',
            'prodi' => 'required',
            'semester' => 'required|numeric'
        ]);

        DB::update(
            "UPDATE mahasiswas
            SET nama=?,
                nim=?,
                prodi=?,
                semester=?,
                updated_at=NOW()
            WHERE id=?",
            [
                $request->nama,
                $request->nim,
                $request->prodi,
                $request->semester,
                $id
            ]
        );

        return redirect()
            ->route('raw.index')
            ->with('success','Data berhasil diupdate');
    }

    public function destroy($id)
    {
        DB::delete(
            "DELETE FROM mahasiswas WHERE id=?",
            [$id]
        );

        return redirect()
            ->route('raw.index')
            ->with('success','Data berhasil dihapus');
    }
}