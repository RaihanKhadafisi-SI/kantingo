@extends('layouts.admin')

@php
    $judul = ['admin' => 'Laporan Admin', 'penjual' => 'Laporan Penjual', 'pembeli' => 'Laporan Pembeli'][$peran];
    $labelTotal = $peran === 'pembeli' ? 'Total Belanja' : 'Total Pendapatan';
    $warna = ['menunggu' => 'warning', 'diproses' => 'info', 'siap' => 'primary', 'selesai' => 'success', 'dibatalkan' => 'danger'];
    $rp = fn ($angka) => 'Rp ' . number_format($angka, 0, ',', '.');
    $waktu = fn ($w) => $w->locale('id')->translatedFormat('l, d M Y - H:i');
@endphp

@section('title', $judul)
@section('judul', $judul)

@push('styles')
<style>
    @media print {
        .tanpa-cetak, .main-footer, .breadcrumb { display: none !important; }
        .small-box .icon { display: none; }
        .small-box { border: 1px solid #999; }
        .card { break-inside: auto; box-shadow: none; }
    }
</style>
@endpush

@section('content')
    <p class="text-muted">
        @if ($peran === 'penjual')
            {{ $kantinSaya?->nama_kantin ?? 'Belum punya kantin' }} |
        @endif
        Periode: {{ request('dari') ?: 'awal' }} s.d. {{ request('sampai') ?: 'sekarang' }} |
        Dicetak: {{ $waktu(now()) }}
    </p>

    {{-- Filter --}}
    <div class="card card-primary card-outline tanpa-cetak">
        <div class="card-body">
            <form method="GET" action="{{ route('laporan.index') }}">
                <div class="form-row align-items-end">
                    <div class="col-md-2 mb-2">
                        <label>Dari tanggal</label>
                        <input type="date" name="dari" class="form-control" value="{{ request('dari') }}">
                    </div>
                    <div class="col-md-2 mb-2">
                        <label>Sampai tanggal</label>
                        <input type="date" name="sampai" class="form-control" value="{{ request('sampai') }}">
                    </div>
                    <div class="col-md-2 mb-2">
                        <label>Status</label>
                        <select name="status" class="form-control">
                            <option value="">Semua</option>
                            @foreach (array_keys($warna) as $s)
                                <option value="{{ $s }}" @selected(request('status') === $s)>{{ ucfirst($s) }}</option>
                            @endforeach
                        </select>
                    </div>
                    @if ($peran === 'admin')
                        <div class="col-md-2 mb-2">
                            <label>Kantin</label>
                            <select name="kantin_id" class="form-control">
                                <option value="">Semua</option>
                                @foreach ($kantins as $k)
                                    <option value="{{ $k->id }}" @selected((string) request('kantin_id') === (string) $k->id)>{{ $k->nama_kantin }}</option>
                                @endforeach
                            </select>
                        </div>
                    @endif
                    <div class="col-md-4 mb-2">
                        <button type="submit" class="btn btn-primary"><i class="fas fa-filter"></i> Tampilkan</button>
                        <a href="{{ route('laporan.index') }}" class="btn btn-secondary">Reset</a>
                        <button type="button" class="btn btn-success" onclick="window.print()"><i class="fas fa-print"></i> Cetak</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- Ringkasan --}}
    <div class="row">
        @foreach ([
            ['Jumlah Pesanan', $ringkasan['pesanan'], 'info', 'fa-receipt'],
            ['Pesanan Selesai', $ringkasan['selesai'], 'primary', 'fa-check-circle'],
            ['Dibatalkan', $ringkasan['dibatalkan'], 'danger', 'fa-times-circle'],
            [$labelTotal, $rp($ringkasan['total']), 'success', 'fa-money-bill-wave'],
        ] as [$label, $angka, $w, $ikon])
            <div class="col-lg-3 col-6">
                <div class="small-box bg-{{ $w }}">
                    <div class="inner">
                        <h3>{{ $angka }}</h3>
                        <p>{{ $label }}</p>
                    </div>
                    <div class="icon"><i class="fas {{ $ikon }}"></i></div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Riwayat --}}
    <div class="card card-primary card-outline">
        <div class="card-header">
            <h3 class="card-title">{{ $peran === 'pembeli' ? 'Riwayat Pembelian Saya' : 'Riwayat Pembeli' }}</h3>
        </div>
        <div class="card-body p-0 table-responsive">
            <table class="table table-striped mb-0">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Hari, Tanggal, Jam</th>
                        <th>Kode</th>
                        @if ($peran !== 'pembeli') <th>Pembeli</th> @endif
                        @if ($peran !== 'penjual') <th>Kantin</th> @endif
                        <th>Menu Dibeli</th>
                        <th>Total</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pesanans as $p)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $waktu($p->created_at) }}</td>
                            <td>{{ $p->kode_pesanan }}</td>
                            @if ($peran !== 'pembeli') <td>{{ $p->user?->name ?? '-' }}</td> @endif
                            @if ($peran !== 'penjual') <td>{{ $p->kantin?->nama_kantin ?? '-' }}</td> @endif
                            <td>
                                @foreach ($p->details as $d)
                                    <div>{{ $d->nama_menu }} x {{ $d->jumlah }}</div>
                                @endforeach
                            </td>
                            <td class="text-nowrap">{{ $rp($p->total_harga) }}</td>
                            <td><span class="badge badge-{{ $warna[$p->status] ?? 'secondary' }}">{{ ucfirst($p->status) }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-center text-muted">Belum ada pesanan pada periode ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="row">
        {{-- Rekap menu --}}
        <div class="col-md-6">
            <div class="card">
                <div class="card-header"><h3 class="card-title">{{ $peran === 'pembeli' ? 'Menu yang Saya Beli' : 'Rekap Menu Terjual' }}</h3></div>
                <div class="card-body p-0 table-responsive">
                    <table class="table mb-0">
                        <thead><tr><th>Menu</th><th>Jumlah</th><th>Nilai</th></tr></thead>
                        <tbody>
                            @forelse ($rekapMenu as $m)
                                <tr><td>{{ $m->nama }}</td><td>{{ $m->jumlah }}</td><td>{{ $rp($m->total) }}</td></tr>
                            @empty
                                <tr><td colspan="3" class="text-center text-muted">Belum ada data.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Rekap pembeli --}}
        @if ($peran !== 'pembeli')
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header"><h3 class="card-title">Rekap Pembeli</h3></div>
                    <div class="card-body p-0 table-responsive">
                        <table class="table mb-0">
                            <thead><tr><th>Pembeli</th><th>Pesanan</th><th>Belanja Selesai</th><th>Terakhir Pesan</th></tr></thead>
                            <tbody>
                                @forelse ($rekapPembeli as $b)
                                    <tr><td>{{ $b->nama }}</td><td>{{ $b->pesanan }}</td><td>{{ $rp($b->total) }}</td><td>{{ $b->terakhir->format('d/m/Y H:i') }}</td></tr>
                                @empty
                                    <tr><td colspan="4" class="text-center text-muted">Belum ada data.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @endif

        {{-- Rekap kantin --}}
        @if ($peran === 'admin')
            <div class="col-12">
                <div class="card">
                    <div class="card-header"><h3 class="card-title">Rekap per Kantin</h3></div>
                    <div class="card-body p-0 table-responsive">
                        <table class="table mb-0">
                            <thead><tr><th>Kantin</th><th>Pesanan</th><th>Pendapatan</th></tr></thead>
                            <tbody>
                                @forelse ($rekapKantin as $k)
                                    <tr><td>{{ $k->nama }}</td><td>{{ $k->pesanan }}</td><td>{{ $rp($k->total) }}</td></tr>
                                @empty
                                    <tr><td colspan="3" class="text-center text-muted">Belum ada data.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @endif
    </div>
@endsection