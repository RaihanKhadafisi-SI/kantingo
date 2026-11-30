<?php

namespace App\Http\Controllers;

use App\Models\Kantin;
use App\Models\Pesanan;
use Illuminate\Http\Request;

class AdminPesananController extends Controller
{
    public function index(Request $request)
    {
        $query = Pesanan::query()->with(['user', 'kantin']);

        // Filter status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter kantin
        if ($request->filled('kantin_id')) {
            $query->where('kantin_id', $request->kantin_id);
        }

        // Pencarian kode pesanan atau nama pembeli
        if ($request->filled('q')) {
            $kata = $request->q;

            $query->where(function ($q) use ($kata) {
                $q->where('kode_pesanan', 'like', "%{$kata}%")
                  ->orWhereHas('user', function ($u) use ($kata) {
                      $u->where('name', 'like', "%{$kata}%");
                  });
            });
        }

        $daftarPesanan = $query->latest()->paginate(10)->withQueryString();
        $daftarKantin  = Kantin::orderBy('nama_kantin')->get();

        $daftarStatus = ['menunggu', 'diproses', 'siap', 'selesai', 'dibatalkan'];

        return view('admin_pesanan.index', compact('daftarPesanan', 'daftarKantin', 'daftarStatus'));
    }

    public function show(Pesanan $pesanan)
    {
        $pesanan->load(['user', 'kantin', 'details']);

        return view('admin_pesanan.show', compact('pesanan'));
    }
}