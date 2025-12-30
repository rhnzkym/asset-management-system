@extends('layouts.app')

@section('content')
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Rencana Pembelian Stok</h1>
        <div class="d-flex" style="gap: 0.5rem;">
            <a href="{{ route('stock-plannings.alerts') }}" class="btn btn-sm btn-warning shadow-sm">
                <i class="fas fa-exclamation-triangle fa-sm text-white-50"></i> Peringatan Stok
            </a>
            <a href="{{ route('stock-plannings.create') }}" class="btn btn-sm btn-primary shadow-sm">
                <i class="fas fa-plus fa-sm text-white-50"></i> Buat Rencana
            </a>
        </div>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Filter</h6>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('stock-plannings.index') }}">
                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>Status</label>
                            <select name="status" class="form-control">
                                <option value="">Semua Status</option>
                                <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Direncanakan</option>
                                <option value="ordered" {{ request('status') == 'ordered' ? 'selected' : '' }}>Sudah Dipesan</option>
                                <option value="received" {{ request('status') == 'received' ? 'selected' : '' }}>Sudah Diterima</option>
                                <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>Tanggal Dari</label>
                            <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>Tanggal Sampai</label>
                            <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>Cari</label>
                            <input type="text" name="search" class="form-control" placeholder="Nama/Kode barang" value="{{ request('search') }}">
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-search"></i> Filter
                        </button>
                        <a href="{{ route('stock-plannings.index') }}" class="btn btn-secondary">
                            <i class="fas fa-redo"></i> Reset
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow">
        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Tanggal Rencana</th>
                            <th>Barang</th>
                            <th>Jumlah</th>
                            <th>Estimasi Harga</th>
                            <th>Supplier</th>
                            <th>Status</th>
                            <th>Dibuat Oleh</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($plannings as $planning)
                        <tr>
                            <td>{{ $planning->planned_date->format('d/m/Y') }}</td>
                            <td>
                                <strong>{{ $planning->consumableAsset->nama_barang }}</strong><br>
                                <small class="text-muted">{{ $planning->consumableAsset->kode_barang }}</small>
                            </td>
                            <td>{{ $planning->quantity_planned }} {{ $planning->consumableAsset->satuan }}</td>
                            <td>
                                @if($planning->estimated_price)
                                    Rp {{ number_format($planning->estimated_price, 0, ',', '.') }}
                                @else
                                    -
                                @endif
                            </td>
                            <td>{{ $planning->supplier ?? '-' }}</td>
                            <td>
                                <span class="badge badge-{{ $planning->status_badge }}">
                                    {{ $planning->formatted_status }}
                                </span>
                            </td>
                            <td>{{ $planning->creator->nama ?? $planning->creator->name }}</td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('stock-plannings.show', $planning->id) }}" 
                                       class="btn btn-sm btn-info" title="Detail">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    @if(in_array($planning->status, ['approved', 'ordered']))
                                        <a href="{{ route('stock-plannings.edit', $planning->id) }}" 
                                           class="btn btn-sm btn-warning" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                    @endif
                                    
                                    @if($planning->status == 'approved')
                                        <button type="button" class="btn btn-sm btn-primary" 
                                                onclick="updateStatus({{ $planning->id }}, 'ordered')" 
                                                title="Tandai Sudah Dipesan">
                                            <i class="fas fa-check"></i>
                                        </button>
                                    @elseif($planning->status == 'ordered')
                                        <button type="button" class="btn btn-sm btn-success" 
                                                onclick="updateStatus({{ $planning->id }}, 'received')" 
                                                title="Tandai Sudah Diterima">
                                            <i class="fas fa-check-double"></i>
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center">Tidak ada data rencana pembelian</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $plannings->links() }}
            </div>
        </div>
    </div>

    <!-- Hidden form for status update -->
    <form id="statusUpdateForm" method="POST" style="display: none;">
        @csrf
        <input type="hidden" name="status" id="statusInput">
    </form>
@endsection

@push('scripts')
<script>
function updateStatus(planningId, newStatus) {
    let confirmMessage = '';
    
    switch(newStatus) {
        case 'ordered':
            confirmMessage = 'Tandai rencana ini sebagai sudah dipesan?';
            break;
        case 'received':
            confirmMessage = 'Tandai rencana ini sebagai sudah diterima?';
            break;
        case 'cancelled':
            confirmMessage = 'Batalkan rencana pembelian ini?';
            break;
    }
    
    if (confirm(confirmMessage)) {
        const form = document.getElementById('statusUpdateForm');
        form.action = `/stock-plannings/${planningId}/update-status`;
        document.getElementById('statusInput').value = newStatus;
        form.submit();
    }
}
</script>
@endpush
