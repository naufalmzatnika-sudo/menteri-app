<?php

namespace App\Http\Controllers;

use App\Models\Menteri;
use Illuminate\Http\Request;

class MenteriController extends Controller
{
    // READ: tampilkan semua data
    public function index()
    {
        $menteris = Menteri::orderBy('nama')->get();
        return view('menteri.index', compact('menteris'));
    }

    // CREATE: tampilkan form tambah
    public function create()
    {
        return view('menteri.create');
    }

    // CREATE: simpan data baru
    public function store(Request $request)
    {
        Menteri::create($this->validated($request));
        return redirect()->route('menteri.index')
            ->with('success', 'Data menteri berhasil ditambahkan.');
    }

    // UPDATE: tampilkan form edit
    public function edit(Menteri $menteri)
    {
        return view('menteri.edit', compact('menteri'));
    }

    // UPDATE: simpan perubahan
    public function update(Request $request, Menteri $menteri)
    {
        $menteri->update($this->validated($request));
        return redirect()->route('menteri.index')
            ->with('success', 'Data menteri berhasil diperbarui.');
    }

    // DELETE: hapus data
    public function destroy(Menteri $menteri)
    {
        $menteri->delete();
        return redirect()->route('menteri.index')
            ->with('success', 'Data menteri berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'nama'          => 'required|string|max:255',
            'tanggal_lahir' => 'required|date|before:today',
            'jabatan'       => 'required|string|max:255',
        ]);
    }
}