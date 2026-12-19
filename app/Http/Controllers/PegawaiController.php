<?php

namespace App\Http\Controllers;

use App\Models\Pegawai;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PegawaiController extends Controller
{
    public function index(): View
    {
        return view('pegawai.index', ['daftar' => Pegawai::orderBy('nama')->get()]);
    }

    public function create(): View
    {
        return view('pegawai.form', ['pegawai' => new Pegawai()]);
    }

    public function store(Request $request): RedirectResponse
    {
        Pegawai::create($this->validasi($request));

        return redirect()->route('pegawai.index')->with('sukses', 'Pegawai berhasil ditambahkan.');
    }

    public function edit(Pegawai $pegawai): View
    {
        return view('pegawai.form', ['pegawai' => $pegawai]);
    }

    public function update(Request $request, Pegawai $pegawai): RedirectResponse
    {
        $pegawai->update($this->validasi($request));

        return redirect()->route('pegawai.index')->with('sukses', 'Data pegawai diperbarui.');
    }

    public function destroy(Pegawai $pegawai): RedirectResponse
    {
        $pegawai->delete();

        return redirect()->route('pegawai.index')->with('sukses', 'Pegawai dihapus.');
    }

    private function validasi(Request $request): array
    {
        return $request->validate([
            'nama'    => ['required', 'string', 'max:100'],
            'nipp'    => ['nullable', 'string', 'max:50'],
            'jabatan' => ['nullable', 'string', 'max:100'],
        ]);
    }
}
