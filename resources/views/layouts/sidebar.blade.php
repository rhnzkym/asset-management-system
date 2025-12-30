<!-- Font Awesome versi 6 -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

<style>
    .sidebar-custom .nav-link,
    .sidebar-custom .sidebar-heading,
    .sidebar-custom .sidebar-brand-text {
        color: #fff !important;
    }
</style>

<ul class="navbar-nav sidebar sidebar-dark accordion" id="accordionSidebar" style="background-color: #2e9323;">


    <!-- Sidebar - Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center"
        href="{{ Auth::user()->role === 'user' ? '/assets' : '/dashboard' }}">
        <div class="sidebar-brand-icon rotate-n-15">
            <i class="fas fa-boxes"></i>
        </div>
        <div class="sidebar-brand-text mx-3">Manajemen Aset</div>
    </a>

    <!-- Divider -->
    <hr class="sidebar-divider my-0">

    <!-- Nav Item - Dashboard -->
    <li class="nav-item {{ request()->is('dashboard*') ? 'active' : '' }}">
        <a class="nav-link" href="/dashboard">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Dashboard</span></a>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider">

    <!-- Heading -->
    <div class="sidebar-heading">
        Manajemen Data
    </div>

    <!-- Nav Item - Pages Collapse Menu -->
    <li class="nav-item {{ request()->is('location*') ? 'active' : '' }}">
        <a class="nav-link " href="/locations">
            <i class="fa-solid fa-location-dot"></i>
            <span>Lokasi</span></a>
    </li>
    <li class="nav-item {{ request()->is('room*') ? 'active' : '' }}">
        <a class="nav-link " href="/rooms">
            <i class="fa-solid fa-house"></i>
            <span>Ruangan</span></a>
    </li>
    <!-- Nav Item - Aset Collapse Menu -->
    <li
        class="nav-item {{ request()->is('item*') || request()->is('consumable-assets*') || request()->is('stock-transactions*') || request()->is('stock-plannings*') || request()->is('stock-alerts') ? 'active' : '' }}">
        <a class="nav-link {{ request()->is('item*') || request()->is('consumable-assets*') || request()->is('stock-transactions*') || request()->is('stock-plannings*') || request()->is('stock-alerts') ? '' : 'collapsed' }}"
            href="#" data-bs-toggle="collapse" data-bs-target="#collapseAset"
            aria-expanded="{{ request()->is('item*') || request()->is('consumable-assets*') || request()->is('stock-transactions*') || request()->is('stock-plannings*') || request()->is('stock-alerts') ? 'true' : 'false' }}"
            aria-controls="collapseAset">
            <i class="fa-solid fa-list"></i>
            <span>Aset</span>
        </a>
        <div id="collapseAset"
            class="collapse {{ request()->is('item*') || request()->is('consumable-assets*') || request()->is('stock-transactions*') || request()->is('stock-plannings*') || request()->is('stock-alerts') ? 'show' : '' }}"
            aria-labelledby="headingAset" data-bs-parent="#accordionSidebar">
            <div class="py-2 collapse-inner rounded" style="background-color: rgba(255, 255, 255, 0.1);">
                <h6 class="collapse-header text-light">Manajemen Aset:</h6>
                <a class="collapse-item text-light {{ request()->is('item*') ? 'active' : '' }}" href="/item"
                    style="color: rgba(255, 255, 255, 0.8) !important;">Aset Tetap</a>
                <a class="collapse-item text-light {{ request()->is('consumable-assets*') ? 'active' : '' }}"
                    href="{{ route('consumable-assets.index') }}"
                    style="color: rgba(255, 255, 255, 0.8) !important;">Aset Habis Pakai</a>
                <div class="collapse-divider" style="border-color: rgba(255, 255, 255, 0.2);"></div>
                <h6 class="collapse-header text-light">Transaksi Stok:</h6>
                <a class="collapse-item text-light {{ request()->is('stock-transactions') ? 'active' : '' }}"
                    href="{{ route('stock-transactions.index') }}"
                    style="color: rgba(255, 255, 255, 0.8) !important;">Riwayat Transaksi</a>
                <a class="collapse-item text-light {{ request()->is('stock-transactions/stock-in*') ? 'active' : '' }}"
                    href="{{ route('stock-transactions.stock-in-form') }}"
                    style="color: rgba(255, 255, 255, 0.8) !important;">Stok Masuk</a>
                <a class="collapse-item text-light {{ request()->is('stock-transactions/stock-out*') ? 'active' : '' }}"
                    href="{{ route('stock-transactions.stock-out-form') }}"
                    style="color: rgba(255, 255, 255, 0.8) !important;">Stok Keluar</a>
                <div class="collapse-divider" style="border-color: rgba(255, 255, 255, 0.2);"></div>
                <div class="collapse-divider" style="border-color: rgba(255, 255, 255, 0.2);"></div>
                <h6 class="collapse-header text-light">Planning Stok:</h6>
                <a class="collapse-item text-light {{ request()->is('stock-alerts') ? 'active' : '' }}"
                    href="{{ route('stock-plannings.alerts') }}" style="color: rgba(255, 255, 255, 0.8) !important;">
                    <i class="fas fa-exclamation-triangle"></i> Peringatan Stok
                    @php
                        $criticalStockCount = \App\Models\ConsumableAsset::where('is_active', true)
                            ->whereColumn('stok_saat_ini', '<=', 'minimum_stok')
                            ->count();
                    @endphp
                    @if($criticalStockCount > 0)
                        <span class="badge badge-danger badge-pill ml-2">{{ $criticalStockCount }}</span>
                    @endif
                </a>
                <a class="collapse-item text-light {{ request()->is('stock-plannings*') ? 'active' : '' }}"
                    href="{{ route('stock-plannings.index') }}"
                    style="color: rgba(255, 255, 255, 0.8) !important;">Rencana Pembelian</a>
            </div>
        </div>
    </li>
    <li class="nav-item {{ request()->is('category*') ? 'active' : '' }}">
        <a class="nav-link " href="/category">
            <i class="fas fa-fw fa-table"></i>
            <span>Kategori</span></a>
    </li>

    <hr class="sidebar-divider">
    <div class="sidebar-heading">
        Manajemen Peminjaman
    </div>
    <li class="nav-item {{ request()->is('borrow*') ? 'active' : '' }}">
        <a class="nav-link " href="/borrow">
            <i class="fa-solid fa-table-cells-large"></i>
            <span>Daftar Peminjaman</span></a>
    </li>

    @if (Auth::user()->role === 'admin' || Auth::user()->role === 'receptionist')
        <li class="nav-item {{ request()->is('assets*') ? 'active' : '' }}">
            <a class="nav-link" href="http://127.0.0.1:8000/assets">
                <i class="fas fa-boxes"></i>
                <span>Assets</span></a>
        </li>
    @endif

    @if (Auth::user()->role === 'super_admin')
        <hr class="sidebar-divider">
        <div class="sidebar-heading">
            Manajemen Pengguna
        </div>
        <li class="nav-item {{ request()->is('user') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('user.index') }}">
                <i class="fa-solid fa-users"></i>
                <span>Pengguna</span></a>
        </li>
        <li class="nav-item {{ request()->is('user/pending') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('user.pending') }}">
                <i class="fa-solid fa-user-clock"></i>
                <span>Permintaan Pendaftaran</span></a>
        </li>
        <li class="nav-item {{ request()->is('receptionist/create') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('receptionist.create') }}">
                <i class="fa-solid fa-user-plus"></i>
                <span>Tambah Resepsionis</span></a>
        </li>

        <hr class="sidebar-divider">
        <div class="sidebar-heading">
            Sistem
        </div>
        <li class="nav-item {{ request()->is('trash*') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('trash.index') }}">
                <i class="fas fa-ban"></i>
                <span>Item Nonaktif</span></a>
        </li>
    @endif



</ul>