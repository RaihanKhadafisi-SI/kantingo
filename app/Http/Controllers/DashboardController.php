<?php

namespace App\Http\Controllers;

use App\Models\DetailPesanan;
use App\Models\Kantin;
use App\Models\Menu;
use App\Models\Pesanan;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user  = $request->user();
        $peran = $user->role;

        // Kantin milik penjual (null untuk admin dan pembeli)
        $kantin = $peran === 'penjual' ? $user->kantin : null;

        // Query dasar pesanan sesuai peran
        $dasar = Pesanan::query();

        if ($peran === 'pembeli') {
            $dasar->where('user_id', $user->id);
        } elseif ($peran === 'penjual') {
            $dasar->where('kantin_id', $kantin?->id ?? 0);
        }

        // Fungsi kecil untuk menghitung pesanan per status
        $hitung = fn (array $status) => (clone $dasar)->whereIn('status', $status)->count();

        $pendapatan = (clone $dasar)->where('status', 'selesai')->sum('total_harga');
        $rupiah     = fn ($angka) => 'Rp ' . number_format($angka, 0, ',', '.');

        // Kartu statistik per peran
        if ($peran === 'admin') {
            $kartu = [
                ['label' => 'Total Pesanan',     'angka' => (clone $dasar)->count(), 'warna' => 'info',    'ikon' => 'fa-receipt'],
                ['label' => 'Total Pendapatan',  'angka' => $rupiah($pendapatan),    'warna' => 'success', 'ikon' => 'fa-money-bill-wave'],
                ['label' => 'Jumlah Kantin',     'angka' => Kantin::count(),         'warna' => 'warning', 'ikon' => 'fa-store'],
                ['label' => 'Jumlah Menu',       'angka' => Menu::count(),           'warna' => 'primary', 'ikon' => 'fa-utensils'],
            ];
        } elseif ($peran === 'penjual') {
            $kartu = [
                ['label' => 'Pesanan Baru',      'angka' => $hitung(['menunggu']),            'warna' => 'warning', 'ikon' => 'fa-bell'],
                ['label' => 'Sedang Diproses',   'angka' => $hitung(['diproses', 'siap']),    'warna' => 'info',    'ikon' => 'fa-spinner'],
                ['label' => 'Pesanan Selesai',   'angka' => $hitung(['selesai']),             'warna' => 'primary', 'ikon' => 'fa-check-circle'],
                ['label' => 'Total Pendapatan',  'angka' => $rupiah($pendapatan),             'warna' => 'success', 'ikon' => 'fa-money-bill-wave'],
            ];
        } else {
            $kartu = [
                ['label' => 'Total Pesanan',     'angka' => (clone $dasar)->count(),          'warna' => 'info',    'ikon' => 'fa-receipt'],
                ['label' => 'Sedang Berjalan',   'angka' => $hitung(['menunggu', 'diproses', 'siap']), 'warna' => 'warning', 'ikon' => 'fa-clock'],
                ['label' => 'Pesanan Selesai',   'angka' => $hitung(['selesai']),             'warna' => 'primary', 'ikon' => 'fa-check-circle'],
                ['label' => 'Total Belanja',     'angka' => $rupiah($pendapatan),             'warna' => 'success', 'ikon' => 'fa-shopping-bag'],
            ];
        }

        // Pesanan terbaru (6 data)
        $terbaru = (clone $dasar)
            ->with(['user', 'kantin'])
            ->latest()
            ->limit(6)
            ->get();

        // Menu terlaris (hanya untuk admin dan penjual)
        $terlaris = collect();

        if ($peran !== 'pembeli') {
            $terlaris = DetailPesanan::query()
                ->join('pesanans', 'pesanans.id', '=', 'detail_pesanans.pesanan_id')
                ->where('pesanans.status', '!=', 'dibatalkan')
                ->when($peran === 'penjual', fn ($q) => $q->where('pesanans.kantin_id', $kantin?->id ?? 0))
                ->selectRaw('detail_pesanans.nama_menu, SUM(detail_pesanans.jumlah) as terjual')
                ->groupBy('detail_pesanans.nama_menu')
                ->orderByDesc('terjual')
                ->limit(5)
                ->get();
        }

        return view('dashboard', compact('kartu', 'kantin', 'terbaru', 'terlaris'));
    }
}