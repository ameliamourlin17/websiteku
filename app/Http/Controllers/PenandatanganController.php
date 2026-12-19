<?php

namespace App\Http\Controllers;

use App\Models\Penandatangan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PenandatanganController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        Penandatangan::create($this->data($request));

        return back()->with('sukses', 'Penandatangan ditambahkan.');
    }

    public function update(Request $request, Penandatangan $penandatangan): RedirectResponse
    {
        $penandatangan->update($this->data($request));

        return back()->with('sukses', 'Penandatangan diperbarui.');
    }

    public function destroy(Penandatangan $penandatangan): RedirectResponse
    {
        $penandatangan->delete();

        return back()->with('sukses', 'Penandatangan dihapus.');
    }

    private function data(Request $request): array
    {
        return $request->validate([
            'nama'    => ['required', 'string', 'max:100'],
            'nipp'    => ['required', 'string', 'max:50'],
            'jabatan' => ['nullable', 'string', 'max:150'],
            'ttd'     => ['nullable', 'string', 'max:500000', 'regex:/^data:image\/png;base64,[A-Za-z0-9+\/=]+$/'],
        ]);
    }
}
