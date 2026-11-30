@extends('layouts.admin')

@section('title', 'Detail Pesanan')
@section('judul', 'Detail Pesanan')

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
    <div class="row">
        {{-- Informasi pesanan --}}
        <div class="col-lg-4">
            <div class="card card-primary card-outline">
                <div class="card-header">
                    <h3 class="card-title">Informasi Pesanan</h3>
                </div>
                <div class="card-body">
                    <p class="mb-2">
                        <small class="text-muted">Kode Pesanan</small><br>
                        <strong>{{ $pesanan->kode_pesanan }}</strong>
                    </p>
                    <p class="mb-2">
                        <small class="text-muted">Status</small><br>
                        <span class="badge badge-{{ $warna[$pesanan->status] ?? 'secondary' }}">
                            {{ ucfirst($pesanan->status) }}
                        </span>
                    </p>
                    <p class="mb-2">
                        <small class="text-muted">Waktu Pesan</small><br>
                        {{ $pesanan->created_at->format('d M Y, H:i') }}
                    </p>
                    <p class="mb-2">
                        <small class="text-muted">Kantin</small><br>
                        {{ $pesanan->kantin->nama_kantin ?? '-' }}
                    </p>
                    <p class="mb-2">
                        <small class="text-muted">Pembeli</small><br>
                        {{ $pesanan->user->name ?? '-' }}<br>
                        <small class="text-muted">{{ $pesanan->user->email ?? '' }}</small>
                        @if (!empty($pesanan->user->no_hp))
                            <br><small class="text-muted">{{ $pesanan->user->no_hp }}</small>
                        @endif
                    </p>
                    <p class="mb-0">
                        <small class="text-muted">Catatan</small><br>
                        {{ $pesanan->catatan ?: '-' }}
                    </p>
                </div>
            </div>
        </div>

        {{-- Rincian item --}}
        <div class="col-lg-8">
            <div class="card card-primary card-outline">
                <div class="card-header">
                    <h3 class="card-title">Rincian Pesanan</h3>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table mb-0">
                            <thead class="thead-light">
                                <tr>
                                    <th>No</th>
                                    <th>Menu</th>
                                    <th class="text-right">Harga</th>
                                    <th class="text-center">Jumlah</th>
                                    <th class="text-right">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($pesanan->details as $item)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $item->nama_menu }}</td>
                                        <td class="text-right">Rp {{ number_format($item->harga_satuan, 0, ',', '.') }}</td>
                                        <td class="text-center">{{ $item->jumlah }}</td>
                                        <td class="text-right">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th colspan="4" class="text-right">Total</th>
                                    <th class="text-right">Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>

            <a href="{{ route('admin-pesanan.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
    </div>
@endsection