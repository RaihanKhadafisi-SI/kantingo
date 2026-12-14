@extends('layouts.admin')

@section('title', 'Katalog Menu')
@section('judul', 'Katalog Menu')

@section('content')
    {{-- Tanggal dan jam pemesanan --}}
    <div class="alert alert-info">
        <i class="fas fa-clock"></i> Waktu pemesanan: <strong id="waktu"></strong>
    </div>

    {{-- Menu per hari --}}
    <div class="mb-3">
        @foreach (\App\Models\Menu::HARI as $h)
            <a href="{{ request()->fullUrlWithQuery(['hari' => $h, 'page' => null]) }}"
               class="btn btn-sm mb-1 {{ $hari === $h ? 'btn-primary' : 'btn-outline-primary' }}">
                {{ $h }}{{ $h === $hariIni ? ' (hari ini)' : '' }}
            </a>
        @endforeach
    </div>

    <div class="card card-primary card-outline">
        <div class="card-body">
            <form method="GET" action="{{ route('katalog.index') }}" class="form-inline">
                <input type="hidden" name="hari" value="{{ $hari }}">
                <input type="text" name="cari" value="{{ request('cari') }}"
                       class="form-control mr-2 mb-2" placeholder="Cari nama menu...">

                <select name="kategori_id" class="form-control mr-2 mb-2">
                    <option value="">Semua kategori</option>
                    @foreach ($kategoris as $kategori)
                        <option value="{{ $kategori->id }}" {{ request('kategori_id') == $kategori->id ? 'selected' : '' }}>
                            {{ $kategori->nama_kategori }}
                        </option>
                    @endforeach
                </select>

                <select name="kantin_id" class="form-control mr-2 mb-2">
                    <option value="">Semua kantin</option>
                    @foreach ($kantins as $kantin)
                        <option value="{{ $kantin->id }}" {{ request('kantin_id') == $kantin->id ? 'selected' : '' }}>
                            {{ $kantin->nama_kantin }}
                        </option>
                    @endforeach
                </select>

                <button type="submit" class="btn btn-info mr-1 mb-2">
                    <i class="fas fa-search"></i> Cari
                </button>
                <a href="{{ route('katalog.index') }}" class="btn btn-secondary mb-2">Reset</a>
            </form>
        </div>
    </div>

    <div class="row">
        @forelse ($menus as $menu)
            <div class="col-lg-3 col-md-4 col-sm-6 d-flex">
                <div class="card w-100">
                    @if ($menu->foto)
                        <img src="{{ asset('storage/' . $menu->foto) }}" alt="{{ $menu->nama_menu }}"
                             class="card-img-top" style="height:160px;object-fit:cover;">
                    @else
                        <div class="d-flex align-items-center justify-content-center bg-light text-muted"
                             style="height:160px;">
                            <i class="fas fa-hamburger fa-4x"></i>
                        </div>
                    @endif

                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title font-weight-bold mb-1">{{ $menu->nama_menu }}</h5>
                        <small class="text-muted mb-2">
                            <i class="fas fa-store"></i> {{ $menu->kantin->nama_kantin ?? '-' }}
                            &middot; {{ $menu->kategori->nama_kategori ?? '-' }}
                        </small>

                        @if ($menu->deskripsi)
                            <p class="card-text small text-muted mb-2">{{ $menu->deskripsi }}</p>
                        @endif

                        <div class="mt-auto">
                            @if ($menu->adaPadaHari($hari))
                                <span class="badge badge-success mb-2">Tersedia hari {{ $hari }}</span>
                            @else
                                <span class="badge badge-danger mb-2">Tidak tersedia hari {{ $hari }}</span>
                            @endif
                            <small class="d-block text-muted mb-1">
                                Dijual: {{ $menu->hari_tersedia ? implode(', ', $menu->daftarHari()) : 'setiap hari' }}
                            </small>
                            <h5 class="text-success font-weight-bold mb-1">
                                Rp {{ number_format($menu->harga, 0, ',', '.') }}
                            </h5>
                            <small class="text-muted d-block mb-2">Stok: {{ $menu->stok }}</small>

                            @if ($hari === $hariIni && $menu->adaPadaHari())
                                <form action="{{ route('keranjang.tambah') }}" method="POST" class="form-inline">
                                    @csrf
                                    <input type="hidden" name="menu_id" value="{{ $menu->id }}">
                                    <input type="number" name="jumlah" value="1" min="1" max="{{ $menu->stok }}"
                                           class="form-control form-control-sm mr-2" style="width:70px;">
                                    <button type="submit" class="btn btn-primary btn-sm">
                                        <i class="fas fa-cart-plus"></i> Tambah
                                    </button>
                                </form>
                            @else
                                <button type="button" class="btn btn-secondary btn-sm" disabled>
                                    <i class="fas fa-ban"></i> Tidak bisa dipesan
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info text-center">
                    Belum ada menu.
                </div>
            </div>
        @endforelse
    </div>

    <div class="clearfix">
        {{ $menus->links('pagination::bootstrap-4') }}
    </div>
@endsection

@push('scripts')
<script>
    function jam() {
        document.getElementById('waktu').textContent = new Date().toLocaleString('id-ID', {
            timeZone: 'Asia/Jakarta', weekday: 'long', day: 'numeric', month: 'long',
            year: 'numeric', hour: '2-digit', minute: '2-digit', second: '2-digit'
        }) + ' WIB';
    }
    jam();
    setInterval(jam, 1000);
</script>
@endpush