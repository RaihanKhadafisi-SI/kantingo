<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <a href="{{ route('dashboard') }}" class="brand-link text-center">
        <i class="fas fa-utensils text-warning"></i>
        <span class="brand-text font-weight-bold">Kantin Go</span>
    </a>

    <div class="sidebar">
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="image">
                <i class="fas fa-user-circle fa-2x text-white"></i>
            </div>
            <div class="info">
                <a href="{{ route('profile.edit') }}" class="d-block">{{ auth()->user()->name }}</a>
                <small class="text-muted">{{ ucfirst(auth()->user()->role) }}</small>
            </div>
        </div>

        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">

                <li class="nav-item">
                    <a href="{{ route('dashboard') }}"
                       class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                @if (auth()->user()->isAdmin())
                    <li class="nav-header">MANAJEMEN KANTIN</li>

                    <li class="nav-item">
                        <a href="{{ route('kantin.index') }}"
                           class="nav-link {{ request()->routeIs('kantin.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-store"></i>
                            <p>Data Kantin</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('kategori.index') }}"
                           class="nav-link {{ request()->routeIs('kategori.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-tags"></i>
                            <p>Data Kategori</p>
                        </a>
                    </li>
                @endif

                @if (auth()->user()->isAdmin() || auth()->user()->isPenjual())
                    <li class="nav-header">{{ auth()->user()->isAdmin() ? 'MANAJEMEN MENU' : 'KANTIN SAYA' }}</li>

                    <li class="nav-item">
                        <a href="{{ route('menu.index') }}"
                           class="nav-link {{ request()->routeIs('menu.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-utensils"></i>
                            <p>Data Menu</p>
                        </a>
                    </li>
                @endif

                @if (auth()->user()->isAdmin())
                    <li class="nav-header">TRANSAKSI</li>

                    <li class="nav-item">
                        <a href="{{ route('admin-pesanan.index') }}"
                           class="nav-link {{ request()->routeIs('admin-pesanan.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-clipboard-list"></i>
                            <p>Semua Pesanan</p>
                        </a>
                    </li>
                @endif

                @if (auth()->user()->isPenjual())
                    <li class="nav-item">
                        <a href="{{ route('pesanan-masuk.index') }}"
                           class="nav-link {{ request()->routeIs('pesanan-masuk.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-clipboard-list"></i>
                            <p>Pesanan Masuk</p>
                        </a>
                    </li>
                @endif

                @if (auth()->user()->role === 'pembeli')
                    <li class="nav-header">BELANJA</li>

                    <li class="nav-item">
                        <a href="{{ route('katalog.index') }}"
                           class="nav-link {{ request()->routeIs('katalog.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-book-open"></i>
                            <p>Katalog Menu</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('keranjang.index') }}"
                           class="nav-link {{ request()->routeIs('keranjang.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-shopping-cart"></i>
                            <p>
                                Keranjang
                                @if (count(session('keranjang', [])) > 0)
                                    <span class="badge badge-warning right">{{ count(session('keranjang', [])) }}</span>
                                @endif
                            </p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('pesanan.index') }}"
                           class="nav-link {{ request()->routeIs('pesanan.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-receipt"></i>
                            <p>Pesanan Saya</p>
                        </a>
                    </li>
                @endif

                <li class="nav-header">LAPORAN</li>

                <li class="nav-item">
                    <a href="{{ route('laporan.index') }}"
                       class="nav-link {{ request()->routeIs('laporan.*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-chart-bar"></i>
                        <p>Laporan {{ ucfirst(auth()->user()->role) }}</p>
                    </a>
                </li>

            </ul>
        </nav>
    </div>
</aside>