<?php

namespace App\Http\Controllers;

use App\Models\PemantauanForm;
use App\Models\Penandatangan;
use Illuminate\View\View;

class HalamanController extends Controller
{
    public function dashboard(): View
    {
        return view('dashboard', [
            'jenisFormulir' => count(config('formulir.katalog', [])),
            'totalFormulir' => PemantauanForm::count(),
            'bulanIni'      => PemantauanForm::whereYear('created_at', now()->year)
                ->whereMonth('created_at', now()->month)->count(),
            'totalTtd'      => Penandatangan::count(),
            'terbaru'       => PemantauanForm::latest()->limit(5)->get(),
            'penandatangan' => Penandatangan::orderBy('nama')->get(),
        ]);
    }

    public function katalog(): View
    {
        $katalog = collect(config('formulir.katalog', []))->map(function (array $k) {
            $k['jumlah'] = isset($k['model']) ? $k['model']::count() : 0;

            return $k;
        });

        return view('katalog', compact('katalog'));
    }
}
