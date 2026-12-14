<?php

namespace App\Http\Controllers;

use App\Models\Kantin;
use App\Models\Pesanan;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'dari'      => ['nullable', 'date'],
            'sampai'    => ['nullable', 'date', 'after_or_equal:dari'],
            'status'    => ['nullable', 'in:menunggu,diproses,siap,selesai,dibatalkan'],
            'kantin_id' => ['nullable', 'integer'],
        ]);

        $user  = $request->user();
        $peran = $user->role;

        // Kantin milik penjual (null untuk admin dan pembeli)
        $kantinSaya = $peran === 'penjual' ? $user->kantin : null;

        // Pesanan yang boleh dilihat sesuai peran, lalu disaring
        $pesanans = Pesanan::with(['user', 'kantin', 'details'])
            ->when($peran === 'pembeli', fn ($q) => $q->where('user_id', $user->id))
            ->when($peran === 'penjual', fn ($q) => $q->where('kantin_id', $kantinSaya?->id ?? 0))
            ->when($peran === 'admin' && $request->filled('kantin_id'), fn ($q) => $q->where('kantin_id', $request->kantin_id))
            ->when($request->filled('dari'), fn ($q) => $q->whereDate('created_at', '>=', $request->dari))
            ->when($request->filled('sampai'), fn ($q) => $q->whereDate('created_at', '<=', $request->sampai))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->latest()
            ->get();

        $selesai = $pesanans->where('status', 'selesai');

        $ringkasan = [
            'pesanan'    => $pesanans->count(),
            'selesai'    => $selesai->count(),
            'dibatalkan' => $pesanans->where('status', 'dibatalkan')->count(),
            'total'      => $selesai->sum('total_harga'),
        ];

        // Rekap menu (pesanan yang dibatalkan tidak dihitung)
        $rekapMenu = $pesanans
            ->where('status', '!=', 'dibatalkan')
            ->flatMap(fn ($pesanan) => $pesanan->details)
            ->groupBy('nama_menu')
            ->map(fn ($baris, $nama) => (object) [
                'nama'   => $nama,
                'jumlah' => $baris->sum('jumlah'),
                'total'  => $baris->sum('subtotal'),
            ])
            ->sortByDesc('jumlah')
            ->values();

        // Rekap pembeli (untuk admin dan penjual)
        $rekapPembeli = $peran === 'pembeli' ? collect() : $pesanans
            ->groupBy('user_id')
            ->map(fn ($baris) => (object) [
                'nama'     => $baris->first()->user?->name ?? '-',
                'pesanan'  => $baris->count(),
                'total'    => $baris->where('status', 'selesai')->sum('total_harga'),
                'terakhir' => $baris->max('created_at'),
            ])
            ->sortByDesc('pesanan')
            ->values();

        // Rekap per kantin (khusus admin)
        $rekapKantin = $peran !== 'admin' ? collect() : $pesanans
            ->groupBy('kantin_id')
            ->map(fn ($baris) => (object) [
                'nama'    => $baris->first()->kantin?->nama_kantin ?? '-',
                'pesanan' => $baris->count(),
                'total'   => $baris->where('status', 'selesai')->sum('total_harga'),
            ])
            ->sortByDesc('total')
            ->values();

        $kantins = $peran === 'admin' ? Kantin::orderBy('nama_kantin')->get() : collect();

        return view('laporan.index', compact(
            'peran', 'kantinSaya', 'kantins', 'pesanans',
            'ringkasan', 'rekapMenu', 'rekapPembeli', 'rekapKantin'
        ));
    }
}