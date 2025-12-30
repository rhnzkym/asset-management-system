@extends('layouts.app')

@section('content')
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Detail Rencana Pembelian</h1>
        <a href="{{ route('stock-plannings.index') }}" class="btn btn-sm btn-secondary shadow-sm">
            <i class="fas fa-arrow-left fa-sm text-white-50"></i> Kembali
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="row">
        <div class="col-md-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Informasi Rencana</h6>
                </div>
                <div class="card-body">
                    <table class="table table-borderless">
                        <tr>
                            <th width="200">Barang</th>
                            <td>
                                <strong>{{ $planning->consumableAsset->nama_barang }}</strong><br>
                                <small class="text-muted">{{ $planning->consumableAsset->kode_barang }}</small>
                            </td>
                        </tr>
                        <tr>
                            <th>Jumlah Rencana</th>
                            <td>{{ $planning->quantity_planned }} {{ $planning->consumableAsset->satuan }}</td>
                        </tr>
                        <tr>
                            <th>Tanggal Rencana</th>
                            <td>{{ $planning->planned_date->format('d F Y') }}</td>
                        </tr>
                        <tr>
                            <th>Estimasi Harga</th>
                            <td>
                                @if($planning->estimated_price)
                                    Rp {{ number_format($planning->estimated_price, 0, ',', '.') }}
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Supplier</th>
                            <td>{{ $planning->supplier ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Status</th>
                            <td>
                                <span class="badge badge-{{ $planning->status_badge }}">
                                    {{ $planning->formatted_status }}
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <th>Catatan</th>
                            <td>{{ $planning->notes ?? '-' }}</td>
                        </tr>
                    </table>
                </div>
            </div>

            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Informasi Stok Barang</h6>
                </div>
                <div class="card-body">
                    <table class="table table-borderless">
                        <tr>
                            <th width="200">Stok Saat Ini</th>
                            <td>
                                <span class="badge badge-{{ $planning->consumableAsset->stock_status_badge }}">
                                    {{ $planning->consumableAsset->stok_saat_ini }} {{ $planning->consumableAsset->satuan }}
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <th>Minimum Stok</th>
                            <td>{{ $planning->consumableAsset->minimum_stok }} {{ $planning->consumableAsset->satuan }}</td>
                        </tr>
                        <tr>
                            <th>Reorder Point</th>
                            <td>{{ $planning->consumableAsset->reorder_point }} {{ $planning->consumableAsset->satuan }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Aksi</h6>
                </div>
                <div class="card-body">
                    @if(in_array($planning->status, ['approved', 'ordered']))
                        <a href="{{ route('stock-plannings.edit', $planning->id) }}" class="btn btn-warning btn-block mb-2">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                    @endif

                    @if(in_array($planning->status, ['approved', 'ordered']))
                        <form action="{{ route('stock-plannings.update-status', $planning->id) }}" method="POST" class="mb-2">
                            @csrf
                            @if($planning->status == 'approved')
                                <input type="hidden" name="status" value="ordered">
                                <button type="submit" class="btn btn-primary btn-block">
                                    <i class="fas fa-shopping-cart"></i> Tandai Sudah Dipesan
                                </button>
                            @elseif($planning->status == 'ordered')
                                <input type="hidden" name="status" value="received">
                                <button type="submit" class="btn btn-success btn-block">
                                    <i class="fas fa-check-circle"></i> Tandai Sudah Diterima
                                </button>
                            @endif
                        </form>
                    @endif

                    @if($planning->status == 'approved')
                        <form action="{{ route('stock-plannings.update-status', $planning->id) }}" method="POST">
                            @csrf
                            <input type="hidden" name="status" value="cancelled">
                            <button type="submit" class="btn btn-danger btn-block" 
                                    onclick="return confirm('Batalkan rencana pembelian ini?')">
                                <i class="fas fa-times"></i> Batalkan
                            </button>
                        </form>
                    @endif
                </div>
            </div>

            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Informasi Tambahan</h6>
                </div>
                <div class="card-body">
                    <table class="table table-borderless table-sm">
                        <tr>
                            <th>Dibuat Oleh</th>
                            <td>{{ $planning->creator->nama ?? $planning->creator->name }}</td>
                        </tr>
                        <tr>
                            <th>Tanggal Dibuat</th>
                            <td>{{ $planning->created_at->format('d/m/Y H:i') }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
