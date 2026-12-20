<?php

namespace App\Http\Controllers;

use App\Models\Pegawai;
use App\Models\PemantauanForm;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    // Dashboard: kartu statistik + aktivitas terbaru
    public function index(): View
    {
        return view('formulir.dashboard', [
            'totalKategori' => 1,
            'jenisFormulir' => 1,
            'terisiBulanIni' => PemantauanForm::whereYear('created_at', now()->year)
                ->whereMonth('created_at', now()->month)->count(),
            'totalPengguna' => Pegawai::count(),
            'aktivitas' => PemantauanForm::latest()->take(5)->get(),
        ]);
    }

    // Katalog formulir
    public function katalog(): View
    {
        return view('formulir.katalog', ['total' => PemantauanForm::count()]);
    }

    // Daftar formulir monitoring + data penandatangan
    public function monitoring(Request $request): View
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
            'forms' => $forms,
            'q' => $q,
            'pegawai' => Pegawai::orderBy('nama')->get(),
        ]);
    }
}
