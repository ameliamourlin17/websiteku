<?php

namespace App\Http\Controllers;

use App\Models\Penandatangan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PenandatanganController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        Penandatangan::create($this->validasi($request));

        return back()->with('sukses', 'Penandatangan berhasil ditambahkan.');
    }

    public function update(Request $request, Penandatangan $penandatangan): RedirectResponse
    {
        $penandatangan->update($this->validasi($request));

        return back()->with('sukses', 'Penandatangan berhasil diperbarui.');
    }

    public function destroy(Penandatangan $penandatangan): RedirectResponse
    {
        $penandatangan->delete();

        return back()->with('sukses', 'Penandatangan dihapus.');
    }

    private function validasi(Request $request): array
    {
        return $request->validate([
            'nama'    => ['required', 'string', 'max:100'],
            'jabatan' => ['nullable', 'string', 'max:100'],
            'nipp'    => ['required', 'string', 'max:50'],
        ]);
    }
}
