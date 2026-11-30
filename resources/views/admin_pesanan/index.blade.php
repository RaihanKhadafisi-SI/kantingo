@extends('layouts.admin')

@section('title', 'Semua Pesanan')
@section('judul', 'Semua Pesanan')

@php
    $warna = [
        'menunggu'   => 'warning',
        'diproses'   => 'info',
        'siap'       => 'primary',
        'selesai'    => 'success',
        'dibatalkan' => 'danger',
    ];
@endphp

@section('content')
    {{-- Filter dan pencarian --}}
    <div class="card card-primary card-outline">
        <div class="card-body">
            <form method="GET" action="{{ route('admin-pesanan.index') }}">
                <div class="row">
                    <div class="col-md-4 mb-2">
                        <input type="text" name="q" class="form-control"
                               placeholder="Cari kode pesanan atau nama pembeli"
                               value="{{ request('q') }}">
                    </div>
                    <div class="col-md-3 mb-2">
                        <select name="status" class="form-control">
                            <option value="">Semua status</option>
                            @foreach ($daftarStatus as $s)
                                <option value="{{ $s }}" {{ request('status') === $s ? 'selected' : '' }}>
                                    {{ ucfirst($s) }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3 mb-2">
                        <select name="kantin_id" class="form-control">
                            <option value="">Semua kantin</option>
                            @foreach ($daftarKantin as $k)
                                <option value="{{ $k->id }}" {{ (string) request('kantin_id') === (string) $k->id ? 'selected' : '' }}>
                                    {{ $k->nama_kantin }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2 mb-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-search"></i> Cari
                        </button>
                        <a href="{{ route('admin-pesanan.index') }}" class="btn btn-secondary">
                            <i class="fas fa-undo"></i>
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- Tabel pesanan --}}
    <div class="card card-primary card-outline">
        <div class="card-header">
            <h3 class="card-title">Daftar Semua Pesanan</h3>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="thead-light">
                        <tr>
                            <th>No</th>
                            <th>Kode</th>
                            <th>Pembeli</th>
                            <th>Kantin</th>
                            <th>Total</th>
                            <th class="text-center">Status</th>
                            <th>Waktu</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($daftarPesanan as $pesanan)
                            <tr>
                                <td>{{ $daftarPesanan->firstItem() + $loop->index }}</td>
                                <td><strong>{{ $pesanan->kode_pesanan }}</strong></td>
                                <td>{{ $pesanan->user->name ?? '-' }}</td>
                                <td>{{ $pesanan->kantin->nama_kantin ?? '-' }}</td>
                                <td>Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}</td>
                                <td class="text-center">
                                    <span class="badge badge-{{ $warna[$pesanan->status] ?? 'secondary' }}">
                                        {{ ucfirst($pesanan->status) }}
                                    </span>
                                </td>
                                <td>{{ $pesanan->created_at->format('d M Y, H:i') }}</td>
                                <td class="text-center">
                                    <a href="{{ route('admin-pesanan.show', $pesanan) }}" class="btn btn-sm btn-info">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-4">
                                    Tidak ada pesanan yang cocok.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if ($daftarPesanan->hasPages())
            <div class="card-footer">
                {{ $daftarPesanan->links('pagination::bootstrap-4') }}
            </div>
        @endif
    </div>
@endsection