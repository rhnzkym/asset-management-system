@extends('layouts.app')

@section('content')
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-exclamation-triangle text-warning"></i> Peringatan Stok
        </h1>
        <a href="{{ route('stock-plannings.create') }}" class="btn btn-sm btn-primary shadow-sm">
            <i class="fas fa-plus fa-sm text-white-50"></i> Buat Rencana Pembelian
        </a>
    </div>

    @if($criticalAssets->count() > 0)
    <div class="card shadow mb-4 border-left-danger">
        <div class="card-header py-3 bg-danger text-white">
            <h6 class="m-0 font-weight-bold">
                <i class="fas fa-exclamation-circle"></i> Stok Kritis ({{ $criticalAssets->count() }} Item)
            </h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Nama Barang</th>
                            <th>Stok Saat Ini</th>
                            <th>Minimum Stok</th>
                            <th>Reorder Point</th>
                            <th>Status Planning</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($criticalAssets as $asset)
                        <tr>
                            <td>{{ $asset->kode_barang }}</td>
                            <td>{{ $asset->nama_barang }}</td>
                            <td>
                                <span class="badge badge-danger">{{ $asset->stok_saat_ini }} {{ $asset->satuan }}</span>
                            </td>
                            <td>{{ $asset->minimum_stok }} {{ $asset->satuan }}</td>
                            <td>{{ $asset->reorder_point }} {{ $asset->satuan }}</td>
                            <td>
                                @if($asset->stockPlannings->count() > 0)
                                    <span class="badge badge-info">Ada Planning Aktif</span>
                                @else
                                    <span class="badge badge-secondary">Belum Ada Planning</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('stock-plannings.create') }}?asset_id={{ $asset->id }}" 
                                   class="btn btn-sm btn-primary">
                                    <i class="fas fa-calendar-plus"></i> Buat Planning
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endif

    @if($lowAssets->count() > 0)
    <div class="card shadow mb-4 border-left-warning">
        <div class="card-header py-3 bg-warning text-white">
            <h6 class="m-0 font-weight-bold">
                <i class="fas fa-exclamation-triangle"></i> Stok Rendah ({{ $lowAssets->count() }} Item)
            </h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Nama Barang</th>
                            <th>Stok Saat Ini</th>
                            <th>Minimum Stok</th>
                            <th>Reorder Point</th>
                            <th>Status Planning</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($lowAssets as $asset)
                        <tr>
                            <td>{{ $asset->kode_barang }}</td>
                            <td>{{ $asset->nama_barang }}</td>
                            <td>
                                <span class="badge badge-warning">{{ $asset->stok_saat_ini }} {{ $asset->satuan }}</span>
                            </td>
                            <td>{{ $asset->minimum_stok }} {{ $asset->satuan }}</td>
                            <td>{{ $asset->reorder_point }} {{ $asset->satuan }}</td>
                            <td>
                                @if($asset->stockPlannings->count() > 0)
                                    <span class="badge badge-info">Ada Planning Aktif</span>
                                @else
                                    <span class="badge badge-secondary">Belum Ada Planning</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('stock-plannings.create') }}?asset_id={{ $asset->id }}" 
                                   class="btn btn-sm btn-primary">
                                    <i class="fas fa-calendar-plus"></i> Buat Planning
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endif

    @if($criticalAssets->count() == 0 && $lowAssets->count() == 0)
    <div class="card shadow">
        <div class="card-body text-center py-5">
            <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
            <h5>Semua Stok Aman</h5>
            <p class="text-muted">Tidak ada item dengan stok rendah atau kritis saat ini.</p>
        </div>
    </div>
    @endif
@endsection
