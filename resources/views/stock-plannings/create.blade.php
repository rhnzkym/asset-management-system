@extends('layouts.app')

@section('content')
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Buat Rencana Pembelian Stok</h1>
        <a href="{{ route('stock-plannings.index') }}" class="btn btn-sm btn-secondary shadow-sm">
            <i class="fas fa-arrow-left fa-sm text-white-50"></i> Kembali
        </a>
    </div>

    <div class="card shadow">
        <div class="card-body">
            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('stock-plannings.store') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="consumable_asset_id">Barang <span class="text-danger">*</span></label>
                    <select name="consumable_asset_id" id="consumable_asset_id" class="form-control" required>
                        <option value="">Pilih Barang</option>
                        @foreach($assets as $asset)
                            <option value="{{ $asset->id }}" 
                                    data-stock="{{ $asset->stok_saat_ini }}"
                                    data-unit="{{ $asset->satuan }}"
                                    data-min="{{ $asset->minimum_stok }}"
                                    data-reorder="{{ $asset->reorder_point }}"
                                    {{ request('asset_id') == $asset->id ? 'selected' : '' }}>
                                {{ $asset->nama_barang }} ({{ $asset->kode_barang }}) - Stok: {{ $asset->stok_saat_ini }} {{ $asset->satuan }}
                                @if($asset->needsReorder())
                                    <span class="text-danger">⚠ Perlu Reorder</span>
                                @endif
                            </option>
                        @endforeach
                    </select>
                </div>

                <div id="stock-info" class="alert alert-info" style="display: none;">
                    <strong>Info Stok:</strong>
                    <ul class="mb-0">
                        <li>Stok Saat Ini: <span id="current-stock"></span></li>
                        <li>Minimum Stok: <span id="min-stock"></span></li>
                        <li>Reorder Point: <span id="reorder-point"></span></li>
                    </ul>
                </div>

                <div class="form-group">
                    <label for="quantity_planned">Jumlah yang Direncanakan <span class="text-danger">*</span></label>
                    <input type="number" name="quantity_planned" id="quantity_planned" 
                           class="form-control" min="1" required value="{{ old('quantity_planned') }}">
                </div>

                <div class="form-group">
                    <label for="planned_date">Tanggal Rencana Pembelian <span class="text-danger">*</span></label>
                    <input type="date" name="planned_date" id="planned_date" 
                           class="form-control" required value="{{ old('planned_date', date('Y-m-d')) }}">
                </div>

                <div class="form-group">
                    <label for="estimated_price">Estimasi Harga Total</label>
                    <input type="number" name="estimated_price" id="estimated_price" 
                           class="form-control" min="0" step="0.01" value="{{ old('estimated_price') }}">
                    <small class="form-text text-muted">Opsional - Estimasi total harga pembelian</small>
                </div>

                <div class="form-group">
                    <label for="supplier">Supplier</label>
                    <input type="text" name="supplier" id="supplier" 
                           class="form-control" maxlength="255" value="{{ old('supplier') }}">
                    <small class="form-text text-muted">Opsional - Nama supplier yang akan digunakan</small>
                </div>

                <div class="form-group">
                    <label for="notes">Catatan</label>
                    <textarea name="notes" id="notes" class="form-control" rows="3" 
                              maxlength="1000">{{ old('notes') }}</textarea>
                    <small class="form-text text-muted">Opsional - Catatan tambahan untuk rencana pembelian</small>
                </div>

                <div class="form-group">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Simpan Rencana
                    </button>
                    <a href="{{ route('stock-plannings.index') }}" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
document.getElementById('consumable_asset_id').addEventListener('change', function() {
    const selectedOption = this.options[this.selectedIndex];
    const stockInfo = document.getElementById('stock-info');
    
    if (this.value) {
        const currentStock = selectedOption.dataset.stock;
        const unit = selectedOption.dataset.unit;
        const minStock = selectedOption.dataset.min;
        const reorderPoint = selectedOption.dataset.reorder;
        
        document.getElementById('current-stock').textContent = currentStock + ' ' + unit;
        document.getElementById('min-stock').textContent = minStock + ' ' + unit;
        document.getElementById('reorder-point').textContent = reorderPoint + ' ' + unit;
        
        stockInfo.style.display = 'block';
    } else {
        stockInfo.style.display = 'none';
    }
});

// Trigger change event if asset is pre-selected
if (document.getElementById('consumable_asset_id').value) {
    document.getElementById('consumable_asset_id').dispatchEvent(new Event('change'));
}
</script>
@endpush
