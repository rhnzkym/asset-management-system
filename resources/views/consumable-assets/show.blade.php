@extends('layouts.app')

@section('content')
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Detail Aset Habis Pakai</h1>
        <div class="d-flex" style="gap: 0.5rem;">
            <a href="{{ route('consumable-assets.edit', $consumableAsset->id) }}" class="btn btn-sm btn-warning shadow-sm">
                <i class="fas fa-edit fa-sm text-white-50"></i> Edit
            </a>
            <a href="{{ route('consumable-assets.index') }}" class="btn btn-sm btn-secondary shadow-sm">
                <i class="fas fa-arrow-left fa-sm text-white-50"></i> Kembali
            </a>
        </div>
    </div>

    <div class="row">
        <!-- Asset Information -->
        <div class="col-lg-8">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Informasi Barang</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <td class="font-weight-bold">Nama Barang:</td>
                                    <td>{{ $consumableAsset->nama_barang }}</td>
                                </tr>
                                <tr>
                                    <td class="font-weight-bold">Kode Barang:</td>
                                    <td><span class="badge badge-secondary">{{ $consumableAsset->kode_barang }}</span></td>
                                </tr>
                                <tr>
                                    <td class="font-weight-bold">Satuan:</td>
                                    <td>{{ $consumableAsset->satuan }}</td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <td class="font-weight-bold">Stok Awal:</td>
                                    <td>{{ number_format($consumableAsset->stok_awal) }} {{ $consumableAsset->satuan }}</td>
                                </tr>
                                <tr>
                                    <td class="font-weight-bold">Stok Saat Ini:</td>
                                    <td>
                                        <span class="badge badge-{{ $consumableAsset->stock_status_badge }}">
                                            {{ number_format($consumableAsset->stok_saat_ini) }} {{ $consumableAsset->satuan }}
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="font-weight-bold">Minimum Stok:</td>
                                    <td>{{ number_format($consumableAsset->minimum_stok) }} {{ $consumableAsset->satuan }}</td>
                                </tr>
                                <tr>
                                    <td class="font-weight-bold">Reorder Point:</td>
                                    <td>{{ number_format($consumableAsset->reorder_point) }} {{ $consumableAsset->satuan }}</td>
                                </tr>
                                <tr>
                                    <td class="font-weight-bold">Ditambahkan:</td>
                                    <td>{{ $consumableAsset->created_at->format('d/m/Y H:i') }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                    
                    @if($consumableAsset->deskripsi)
                    <div class="mt-3">
                        <h6 class="font-weight-bold">Deskripsi:</h6>
                        <p class="text-muted">{{ $consumableAsset->deskripsi }}</p>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Recent Transactions -->
            <div class="card shadow mt-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">Transaksi Terbaru</h6>
                    <a href="{{ route('stock-transactions.index') }}?asset_filter={{ $consumableAsset->id }}" class="btn btn-sm btn-outline-primary">
                        Lihat Semua
                    </a>
                </div>
                <div class="card-body">
                    @if($recentTransactions->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead class="table-light">
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Jenis</th>
                                    <th>Jumlah</th>
                                    <th>Stok Sebelum</th>
                                    <th>Stok Sesudah</th>
                                    <th>Keterangan</th>
                                    <th>User</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentTransactions as $transaction)
                                <tr>
                                    <td>{{ $transaction->transaction_date->format('d/m/Y') }}</td>
                                    <td>
                                        @if($transaction->transaction_type === 'in')
                                            <span class="badge badge-success">
                                                <i class="fas fa-arrow-down"></i> Masuk
                                            </span>
                                        @else
                                            <span class="badge badge-warning">
                                                <i class="fas fa-arrow-up"></i> Keluar
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="font-weight-bold {{ $transaction->transaction_type === 'in' ? 'text-success' : 'text-warning' }}">
                                            {{ $transaction->transaction_type === 'in' ? '+' : '-' }}{{ number_format($transaction->quantity) }}
                                        </span>
                                    </td>
                                    <td>{{ number_format($transaction->stock_before) }}</td>
                                    <td>{{ number_format($transaction->stock_after) }}</td>
                                    <td class="text-start">
                                        @if($transaction->transaction_type === 'out')
                                            <div>
                                                <strong>{{ $transaction->recipient_name }}</strong>
                                            </div>
                                            @if($transaction->purpose)
                                                <small class="text-muted">{{ $transaction->purpose }}</small>
                                            @endif
                                        @else
                                            <small class="text-muted">{{ $transaction->notes ?: 'Penambahan stok' }}</small>
                                        @endif
                                    </td>
                                    <td>
                                        <small>{{ $transaction->user->nama ?? 'System' }}</small>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @else
                    <div class="text-center text-muted py-4">
                        <i class="fas fa-inbox fa-3x mb-3"></i>
                        <p>Belum ada transaksi untuk barang ini</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <!-- Stock Status -->
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-info">Status Stok</h6>
                </div>
                <div class="card-body text-center">
                    <div class="mb-3">
                        <h2 class="text-{{ $consumableAsset->stock_status_badge == 'danger' ? 'danger' : ($consumableAsset->stock_status_badge == 'warning' ? 'warning' : 'success') }}">
                            {{ number_format($consumableAsset->stok_saat_ini) }}
                        </h2>
                        <p class="text-muted">{{ $consumableAsset->satuan }}</p>
                    </div>
                    
                    @if($consumableAsset->isBelowMinimum())
                        <div class="alert alert-danger">
                            <i class="fas fa-exclamation-triangle"></i>
                            <strong>Stok Kritis!</strong><br>
                            Stok di bawah minimum ({{ $consumableAsset->minimum_stok }} {{ $consumableAsset->satuan }}).<br>
                            Segera lakukan pengadaan ulang.
                        </div>
                        <a href="{{ route('stock-plannings.create') }}?asset_id={{ $consumableAsset->id }}" class="btn btn-danger btn-block">
                            <i class="fas fa-calendar-plus"></i> Buat Rencana Pembelian
                        </a>
                    @elseif($consumableAsset->needsReorder())
                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-circle"></i>
                            <strong>Perhatian!</strong><br>
                            Stok mencapai reorder point ({{ $consumableAsset->reorder_point }} {{ $consumableAsset->satuan }}).<br>
                            Pertimbangkan untuk memesan ulang.
                        </div>
                        <a href="{{ route('stock-plannings.create') }}?asset_id={{ $consumableAsset->id }}" class="btn btn-warning btn-block">
                            <i class="fas fa-calendar-plus"></i> Buat Rencana Pembelian
                        </a>
                    @else
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle"></i>
                            <strong>Stok Aman</strong><br>
                            Stok masih mencukupi.
                        </div>
                    @endif
                </div>
            </div>

            <!-- Stock Planning -->
            @php
                $activePlannings = $consumableAsset->stockPlannings()
                    ->whereIn('status', ['pending', 'approved', 'ordered'])
                    ->orderBy('planned_date', 'desc')
                    ->get();
            @endphp
            @if($activePlannings->count() > 0)
            <div class="card shadow mt-3">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Rencana Pembelian Aktif</h6>
                </div>
                <div class="card-body">
                    @foreach($activePlannings as $planning)
                    <div class="mb-3 pb-3 border-bottom">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <span class="badge badge-{{ $planning->status_badge }}">
                                    {{ $planning->formatted_status }}
                                </span>
                                <div class="mt-2">
                                    <strong>{{ $planning->quantity_planned }} {{ $consumableAsset->satuan }}</strong>
                                </div>
                                <small class="text-muted">
                                    <i class="fas fa-calendar"></i> {{ $planning->planned_date->format('d/m/Y') }}
                                </small>
                            </div>
                            <a href="{{ route('stock-plannings.show', $planning->id) }}" class="btn btn-sm btn-outline-primary">
                                Detail
                            </a>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- Quick Actions -->
            <div class="card shadow mt-3">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-warning">Aksi Cepat</h6>
                </div>
                <div class="card-body">
                    <div class="d-flex flex-column">
                        <a href="{{ route('stock-transactions.stock-in-form') }}?asset={{ $consumableAsset->id }}" class="btn btn-success btn-block mb-2">
                            <i class="fas fa-arrow-down"></i> Tambah Stok
                        </a>
                        @if($consumableAsset->stok_saat_ini > 0)
                        <a href="{{ route('stock-transactions.stock-out-form') }}?asset={{ $consumableAsset->id }}" class="btn btn-warning btn-block mb-2">
                            <i class="fas fa-arrow-up"></i> Kurangi Stok
                        </a>
                        @endif
                        <a href="{{ route('stock-transactions.index') }}?asset_filter={{ $consumableAsset->id }}" class="btn btn-info btn-block mb-2">
                            <i class="fas fa-history"></i> Riwayat Transaksi
                        </a>
                        <a href="{{ route('consumable-assets.edit', $consumableAsset->id) }}" class="btn btn-secondary btn-block">
                            <i class="fas fa-edit"></i> Edit Barang
                        </a>
                    </div>
                </div>
            </div>

            <!-- Statistics -->
            <div class="card shadow mt-3">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-success">Statistik</h6>
                </div>
                <div class="card-body">
                    @php
                        $totalIn = $consumableAsset->stockInTransactions()->sum('quantity');
                        $totalOut = $consumableAsset->stockOutTransactions()->sum('quantity');
                        $totalTransactions = $consumableAsset->stockTransactions()->count();
                    @endphp
                    
                    <div class="row text-center">
                        <div class="col-12 mb-2">
                            <h5 class="text-success">{{ number_format($totalIn) }}</h5>
                            <small class="text-muted">Total Stok Masuk</small>
                        </div>
                        <div class="col-12 mb-2">
                            <h5 class="text-warning">{{ number_format($totalOut) }}</h5>
                            <small class="text-muted">Total Stok Keluar</small>
                        </div>
                        <div class="col-12">
                            <h5 class="text-info">{{ $totalTransactions }}</h5>
                            <small class="text-muted">Total Transaksi</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
