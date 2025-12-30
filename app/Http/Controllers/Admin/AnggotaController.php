<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Anggota;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AnggotaController extends Controller
{
    /**
     * Menampilkan daftar semua anggota. (READ - Index)
     */
    public function index()
    {
        $anggota = Anggota::orderBy('no_anggota', 'desc')->paginate(10);
        return view('admin.anggota.index', compact('anggota'));
    }

    /**
     * Menampilkan formulir untuk membuat anggota baru. (CREATE)
     */
    public function create()
    {
        return view('admin.anggota.create');
    }

    /**
     * Menyimpan anggota baru ke database. (CREATE - Store)
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'alamat' => 'nullable|string',
            'no_telp' => 'required|string|max:20|unique:anggota,no_telp',
            'status' => 'required|in:Mahasiswa,Dosen,Dosen Luar,Non Aktif',
            'no_identitas' => 'nullable|string|max:50',
        ]);

        Anggota::create($request->all());

        return redirect()->route('admin.anggota.index')
                         ->with('success', 'Data anggota berhasil ditambahkan!');
    }

    /**
     * Menampilkan detail anggota. (READ - Show)
     */
    public function show(Anggota $anggotum) // Menggunakan model binding
    {
        return view('admin.anggota.show', compact('anggotum'));
    }

    /**
     * Menampilkan formulir untuk mengedit anggota. (UPDATE - Edit)
     */
    public function edit(Anggota $anggotum)
    {
        return view('admin.anggota.edit', compact('anggotum'));
    }

    /**
     * Memperbarui data anggota di database. (UPDATE)
     */
    public function update(Request $request, Anggota $anggotum)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'alamat' => 'nullable|string',
            // Pastikan no_telp unik, kecuali untuk anggota yang sedang di-edit
            'no_telp' => [
                'required',
                'string',
                'max:20',
                Rule::unique('anggota', 'no_telp')->ignore($anggotum->no_anggota, 'no_anggota'),
            ],
            'status' => 'required|in:Mahasiswa,Dosen,Dosen Luar,Non Aktif',
            'no_identitas' => 'nullable|string|max:50',
        ]);

        $anggotum->update($request->all());

        return redirect()->route('admin.anggota.index')
                         ->with('success', 'Data anggota berhasil diperbarui!');
    }

    /**
     * Menghapus anggota dari database. (DELETE)
     */
    public function destroy(Anggota $anggotum)
    {
        $anggotum->delete();
        return redirect()->route('admin.anggota.index')
                         ->with('success', 'Data anggota berhasil dihapus!');
    }
}