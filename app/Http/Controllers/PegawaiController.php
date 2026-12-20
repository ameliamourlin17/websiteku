<?php

namespace App\Http\Controllers;

use App\Models\Pegawai;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PegawaiController extends Controller
{
    public function create(): View
    {
        return view('pegawai.form', ['pegawai' => new Pegawai()]);
    }

    public function store(Request $request): RedirectResponse
    {
        Pegawai::create($this->validasi($request));

        return redirect(route('formulir.monitoring') . '#penandatangan')->with('sukses', 'Penandatangan berhasil ditambahkan.');
    }

    public function edit(Pegawai $pegawai): View
    {
        return view('pegawai.form', ['pegawai' => $pegawai]);
    }

    public function update(Request $request, Pegawai $pegawai): RedirectResponse
    {
        $pegawai->update($this->validasi($request));

        return redirect(route('formulir.monitoring') . '#penandatangan')->with('sukses', 'Data penandatangan diperbarui.');
    }

    public function destroy(Pegawai $pegawai): RedirectResponse
    {
        $pegawai->delete();

        return redirect(route('formulir.monitoring') . '#penandatangan')->with('sukses', 'Penandatangan dihapus.');
    }

    private function validasi(Request $request): array
    {
        return $request->validate([
            'nama'    => ['required', 'string', 'max:100'],
            'nipp'    => ['required', 'string', 'max:50'],
            'jabatan' => ['nullable', 'string', 'max:100'],
        ]);
    }
}
