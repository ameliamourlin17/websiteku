<?php

namespace App\Http\Controllers;

use App\Models\Pegawai;
use App\Models\PemantauanForm;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));

        $forms = PemantauanForm::query()
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($w) use ($q) {
                    $w->where('no_ref', 'like', "%{$q}%")
                        ->orWhere('petugas_nama', 'like', "%{$q}%")
                        ->orWhere('business_area', 'like', "%{$q}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('pemantauan.dashboard', [
            'forms'   => $forms,
            'q'       => $q,
            'pegawai' => Pegawai::orderBy('nama')->get(),
        ]);
    }
}
