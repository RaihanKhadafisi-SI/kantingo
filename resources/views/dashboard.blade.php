@extends('layouts.admin')

@section('title', 'Dashboard')
@section('judul', 'Dashboard')

@php
    $peran = auth()->user()->role;

    $warna = [
        'menunggu'   => 'warning',
        'diproses'   => 'info',
        'siap'       => 'primary',
        'selesai'    => 'success',
        'dibatalkan' => 'danger',
    ];
@endphp

@section('content')
    <div class="card card-primary card-outline">
        <div class="card-body">
            <h4 class="font-weight-bold mb-1">Selamat datang, {{ auth()->user()->name }}!</h4>
            <p class="mb-0">
                Anda masuk sebagai <strong>{{ ucfirst($peran) }}</strong> di aplikasi Kantin Go.
            </p>
        </div>
    </div>

    @if ($peran === 'penjual' && empty($kantin))
        <div class="alert alert-warning">
            <i class="fas fa-exclamation-triangle"></i>
            Akun Anda belum terhubung dengan kantin ini. Silakan hubungi admin untuk dibuatkan kantin terlebih dahulu.
        </div>
    @endif

    {{-- Kartu statistik --}}
    <div class="row">
        @foreach ($kartu as $k)
            <div class="col-lg-3 col-md-6">
                <div class="small-box bg-{{ $k['warna'] }}">
                    <div class="inner">
                        <h3 style="font-size: 1.9rem;">{{ $k['angka'] }}</h3>
                        <p>{{ $k['label'] }}</p>
                    </div>
                    <div class="icon">
                        <i class="fas {{ $k['ikon'] }}"></i>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="row">
        {{-- Pesanan terbaru --}}
        <div class="{{ $peran === 'pembeli' ? 'col-12' : 'col-lg-8' }}">
            <div class="card card-primary card-outline">
                <div class="card-header">
                    <h3 class="card-title">Pesanan Terbaru</h3>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="thead-light">
                                <tr>
                                    <th>Kode</th>
                                    @if ($peran === 'pembeli')
                                        <th>Kantin</th>
                                    @else
                                        <th>Pembeli</th>
                                    @endif
                                    <th>Total</th>
                                    <th class="text-center">Status</th>
                                    <th>Waktu</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($terbaru as $pesanan)
                                    <tr>
                                        <td><strong>{{ $pesanan->kode_pesanan }}</strong></td>
                                        <td>
                                            @if ($peran === 'pembeli')
                                                {{ $pesanan->kantin->nama_kantin ?? '-' }}
                                            @else
                                                {{ $pesanan->user->name ?? '-' }}
                                            @endif
                                        </td>
                                        <td>Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}</td>
                                        <td class="text-center">
                                            <span class="badge badge-{{ $warna[$pesanan->status] ?? 'secondary' }}">
                                                {{ ucfirst($pesanan->status) }}
                                            </span>
                                        </td>
                                        <td>{{ $pesanan->created_at->format('d M Y, H:i') }}</td>
                                        <td class="text-center">
                                            @if ($peran === 'pembeli')
                                                <a href="{{ route('pesanan.show', $pesanan) }}" class="btn btn-sm btn-info">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                            @elseif ($peran === 'penjual')
                                                <a href="{{ route('pesanan-masuk.show', $pesanan) }}" class="btn btn-sm btn-info">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                            @elseif (Route::has('admin-pesanan.index'))
                                                <a href="{{ route('admin-pesanan.index') }}" class="btn btn-sm btn-info">
                                                    <i class="fas fa-list"></i>
                                                </a>
                                            @else
                                                -
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-muted py-4">
                                            Belum ada pesanan.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        {{-- Menu terlaris (tidak untuk pembeli) --}}
        @if ($peran !== 'pembeli')
            <div class="col-lg-4">
                <div class="card card-primary card-outline">
                    <div class="card-header">
                        <h3 class="card-title">Menu Terlaris</h3>
                    </div>
                    <div class="card-body p-0">
                        <ul class="list-group list-group-flush">
                            @forelse ($terlaris as $item)
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <span>
                                        <strong>{{ $loop->iteration }}.</strong> {{ $item->nama_menu }}
                                    </span>
                                    <span class="badge badge-success badge-pill">{{ $item->terjual }} terjual</span>
                                </li>
                            @empty
                                <li class="list-group-item text-center text-muted py-4">
                                    Belum ada data penjualan.
                                </li>
                            @endforelse
                        </ul>
                    </div>
                </div>
            </div>
        @endif
    </div>
@endsection