<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Siswa;
use App\Models\Kelas;

class SiswaController extends Controller
{
    public function index()
    {
        $data = Siswa::all();
        return view('Siswa.index', compact('data'));
    }

    public function create()
    {
        $kelas = Kelas::all();
        return view('Siswa.create', compact('kelas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kelas_id' => 'required',
            'nis' => 'required',
            'nama_siswa' => 'required',
            'jenis_kelamin' => 'required',
            'tanggal_lahir' => 'required',
            'alamat' => 'required',
            'email' => 'required',
            'no_telepon' => 'required',
        ]);

        Siswa::create([
            'kelas_id' => $request->kelas_id,
            'nis' => $request->nis,
            'nama_siswa' =>$request->nama_siswa,
            'jenis_kelamin' => $request->jenis_kelamin,
            'tanggal_lahir' => $request->tanggal_lahir,
            'alamat' =>$request->alamat,
            'email' => $request->email,
            'no_telepon' => $request->no_telepon,
        ]);
        return redirect()->route('Siswa.index')->with('success', 'Siswa berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $siswa = Siswa::findOrFail($id);
         $kelas = Kelas::all();
        return view('Siswa.edit', compact('siswa','kelas'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'kelas_id' => 'required',
            'nis' => 'required| unique:siswa,nis,' .$id,
            'nama_siswa' => 'required',
            'jenis_kelamin' => 'required',
            'tanggal_lahir' => 'required',
            'alamat' => 'required',
            'email' => 'required',
            'no_telepon' => 'required',
        ]);


        $Siswa = Siswa::findOrFail($id);
        $Siswa->update($request->all());
        
        return redirect()->route('Siswa.index')->with('success', 'Siswa berhasil diubah.');
    }

    public function destroy($id)
    {
        $Siswa = Siswa::findOrFail($id);
        $Siswa->delete();
        return redirect()->route('Siswa.index')->with('success', 'Siswa berhasil dihapus.');
    }
}