@extends('layouts.app')

@section('content')
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Stok Masuk</h1>
        <div class="d-flex" style="gap: 0.5rem;">
            <a href="{{ route('stock-transactions.index') }}" class="btn btn-sm btn-secondary shadow-sm">
                <i class="fas fa-list fa-sm text-white-50"></i> Riwayat Transaksi
            </a>
            <a href="{{ route('consumable-assets.index') }}" class="btn btn-sm btn-info shadow-sm">
                <i class="fas fa-arrow-left fa-sm text-white-50"></i> Kembali
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow">
                <div class="card-header py-3 bg-success">
                    <h6 class="m-0 font-weight-bold text-white">
                        <i class="fas fa-arrow-down"></i> Form Stok Masuk
                    </h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('stock-transactions.stock-in') }}" method="POST" id="stockInForm">
                        @csrf
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="consumable_asset_id" class="form-label">Pilih Barang <span class="text-danger">*</span></label>
                                    <select class="form-control @error('consumable_asset_id') is-invalid @enderror" 
                                            id="consumable_asset_id" name="consumable_asset_id" required>
                                        <option value="">-- Pilih Barang --</option>
                                        @foreach($assets as $asset)
                                        <option value="{{ $asset->id }}" 
                                                data-stok="{{ $asset->stok_saat_ini }}" 
                                                data-satuan="{{ $asset->satuan }}"
                                                {{ old('consumable_asset_id') == $asset->id ? 'selected' : '' }}>
                                            {{ $asset->nama_barang }} ({{ $asset->kode_barang }}) - Stok: {{ number_format($asset->stok_saat_ini) }} {{ $asset->satuan }}
                                        </option>
                                        @endforeach
                                    </select>
                                    @error('consumable_asset_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="transaction_date" class="form-label">Tanggal Masuk <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control @error('transaction_date') is-invalid @enderror" 
                                           id="transaction_date" name="transaction_date" 
                                           value="{{ old('transaction_date', date('Y-m-d')) }}" 
                                           max="{{ date('Y-m-d') }}" required>
                                    @error('transaction_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="quantity" class="form-label">Jumlah Masuk <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <input type="number" class="form-control @error('quantity') is-invalid @enderror" 
                                               id="quantity" name="quantity" value="{{ old('quantity') }}" 
                                               min="1" placeholder="Masukkan jumlah" required>
                                        <div class="input-group-append">
                                            <span class="input-group-text" id="satuan-display">-</span>
                                        </div>
                                    </div>
                                    @error('quantity')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="notes" class="form-label">Catatan</label>
                            <textarea class="form-control @error('notes') is-invalid @enderror" 
                                      id="notes" name="notes" rows="3" 
                                      placeholder="Catatan tambahan tentang stok masuk (opsional)">{{ old('notes') }}</textarea>
                            @error('notes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <div class="d-flex justify-content-between">
                                <button type="submit" class="btn btn-success">
                                    <i class="fas fa-arrow-down"></i> Catat Stok Masuk
                                </button>
                                <a href="{{ route('consumable-assets.index') }}" class="btn btn-secondary">
                                    <i class="fas fa-times"></i> Batal
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-success">Informasi Stok Masuk</h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <h6 class="text-primary">Apa itu Stok Masuk?</h6>
                        <p class="small text-muted">Stok masuk adalah pencatatan penambahan barang habis pakai ke dalam gudang/storage dari pembelian, donasi, atau sumber lainnya.</p>
                    </div>
                    
                    <div class="mb-3">
                        <h6 class="text-primary">Informasi yang Diperlukan</h6>
                        <ul class="small text-muted">
                            <li>Barang yang akan ditambahkan</li>
                            <li>Jumlah yang masuk</li>
                            <li>Tanggal masuk</li>
                            <li>Catatan (opsional)</li>
                        </ul>
                    </div>
                    
                    <div class="mb-3">
                        <h6 class="text-primary">Catatan Penting</h6>
                        <ul class="small text-muted">
                            <li>Pastikan jumlah yang dimasukkan benar</li>
                            <li>Tanggal tidak boleh melebihi hari ini</li>
                            <li>Stok akan otomatis bertambah setelah transaksi</li>
                            <li>Transaksi ini akan tercatat dalam riwayat</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Quick Stock Info -->
            <div class="card shadow mt-3" id="selected-item-info" style="display: none;">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-info">Info Barang Terpilih</h6>
                </div>
                <div class="card-body">
                    <div class="text-center">
                        <h5 id="item-name" class="text-primary">-</h5>
                        <p id="item-code" class="text-muted">-</p>
                        <div class="row">
                            <div class="col-6">
                                <div class="text-center">
                                    <h4 id="current-stock" class="text-info">-</h4>
                                    <small class="text-muted">Stok Saat Ini</small>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="text-center">
                                    <h4 id="stock-after" class="text-success">-</h4>
                                    <small class="text-muted">Stok Setelah</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const assetSelect = document.getElementById('consumable_asset_id');
    const quantityInput = document.getElementById('quantity');
    const satuanDisplay = document.getElementById('satuan-display');
    const selectedItemInfo = document.getElementById('selected-item-info');
    
    let currentStock = 0;

    // Handle asset selection
    assetSelect.addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        
        if (this.value) {
            currentStock = parseInt(selectedOption.dataset.stok);
            const satuan = selectedOption.dataset.satuan;
            
            satuanDisplay.textContent = satuan;
            
            // Update selected item info
            document.getElementById('item-name').textContent = selectedOption.textContent.split(' (')[0];
            document.getElementById('item-code').textContent = selectedOption.textContent.match(/\((.*?)\)/)[1];
            document.getElementById('current-stock').textContent = currentStock.toLocaleString();
            selectedItemInfo.style.display = 'block';
            
            updateStockAfter();
        } else {
            currentStock = 0;
            satuanDisplay.textContent = '-';
            selectedItemInfo.style.display = 'none';
        }
    });

    // Handle quantity input
    quantityInput.addEventListener('input', function() {
        updateStockAfter();
    });

    function updateStockAfter() {
        const quantity = parseInt(quantityInput.value) || 0;
        const stockAfter = currentStock + quantity;
        
        if (selectedItemInfo.style.display !== 'none') {
            document.getElementById('stock-after').textContent = stockAfter.toLocaleString();
        }
    }

    // Form validation
    document.getElementById('stockInForm').addEventListener('submit', function(e) {
        const quantity = parseInt(quantityInput.value) || 0;
        
        if (quantity <= 0) {
            e.preventDefault();
            alert('Jumlah harus lebih dari 0!');
            return false;
        }
        
        // Confirm before submit
        const assetName = assetSelect.options[assetSelect.selectedIndex].textContent.split(' (')[0];
        
        if (!confirm(`Konfirmasi stok masuk:\n\nBarang: ${assetName}\nJumlah: ${quantity.toLocaleString()}\n\nLanjutkan?`)) {
            e.preventDefault();
            return false;
        }
    });
});
</script>
@endpush
