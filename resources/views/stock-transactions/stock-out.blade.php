@extends('layouts.app')

@section('content')
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Stok Keluar / Pemakaian</h1>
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
                <div class="card-header py-3 bg-warning">
                    <h6 class="m-0 font-weight-bold text-white">
                        <i class="fas fa-arrow-up"></i> Form Stok Keluar / Pemakaian
                    </h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('stock-transactions.stock-out') }}" method="POST" id="stockOutForm">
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
                                    <label for="transaction_date" class="form-label">Tanggal Penggunaan <span class="text-danger">*</span></label>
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
                                    <label for="quantity" class="form-label">Jumlah Keluar <span class="text-danger">*</span></label>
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
                                    <small class="form-text text-muted">
                                        Stok tersedia: <span id="stok-tersedia" class="font-weight-bold text-success">-</span>
                                    </small>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="recipient_name" class="form-label">Nama Penerima <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('recipient_name') is-invalid @enderror" 
                                           id="recipient_name" name="recipient_name" value="{{ old('recipient_name') }}" 
                                           placeholder="Nama orang yang menggunakan barang" required>
                                    @error('recipient_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="purpose" class="form-label">Tujuan Penggunaan</label>
                            <input type="text" class="form-control @error('purpose') is-invalid @enderror" 
                                   id="purpose" name="purpose" value="{{ old('purpose') }}" 
                                   placeholder="Contoh: Untuk rapat, Keperluan administrasi, dll">
                            @error('purpose')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="alert alert-warning" id="stock-warning" style="display: none;">
                            <i class="fas fa-exclamation-triangle"></i>
                            <strong>Peringatan:</strong> Jumlah yang diminta melebihi stok yang tersedia!
                        </div>

                        <div class="form-group">
                            <div class="d-flex justify-content-between">
                                <button type="submit" class="btn btn-warning" id="submitBtn">
                                    <i class="fas fa-arrow-up"></i> Catat Stok Keluar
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
                    <h6 class="m-0 font-weight-bold text-warning">Informasi Stok Keluar</h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <h6 class="text-primary">Apa itu Stok Keluar?</h6>
                        <p class="small text-muted">Stok keluar adalah pencatatan penggunaan atau pemakaian barang habis pakai dari gudang/storage untuk keperluan operasional.</p>
                    </div>
                    
                    <div class="mb-3">
                        <h6 class="text-primary">Informasi yang Diperlukan</h6>
                        <ul class="small text-muted">
                            <li>Barang yang akan digunakan</li>
                            <li>Jumlah yang digunakan</li>
                            <li>Tanggal penggunaan</li>
                            <li>Nama penerima/pengguna</li>
                            <li>Tujuan penggunaan (opsional)</li>
                        </ul>
                    </div>
                    
                    <div class="mb-3">
                        <h6 class="text-primary">Catatan Penting</h6>
                        <ul class="small text-muted">
                            <li>Pastikan stok mencukupi sebelum melakukan transaksi</li>
                            <li>Tanggal tidak boleh melebihi hari ini</li>
                            <li>Nama penerima harus diisi dengan jelas</li>
                            <li>Stok akan otomatis berkurang setelah transaksi</li>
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
                                    <h4 id="current-stock" class="text-success">-</h4>
                                    <small class="text-muted">Stok Saat Ini</small>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="text-center">
                                    <h4 id="stock-after" class="text-warning">-</h4>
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
    const stokTersedia = document.getElementById('stok-tersedia');
    const stockWarning = document.getElementById('stock-warning');
    const submitBtn = document.getElementById('submitBtn');
    const selectedItemInfo = document.getElementById('selected-item-info');
    
    let currentStock = 0;

    // Handle asset selection
    assetSelect.addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        
        if (this.value) {
            currentStock = parseInt(selectedOption.dataset.stok);
            const satuan = selectedOption.dataset.satuan;
            
            satuanDisplay.textContent = satuan;
            stokTersedia.textContent = currentStock.toLocaleString() + ' ' + satuan;
            quantityInput.max = currentStock;
            
            // Update selected item info
            document.getElementById('item-name').textContent = selectedOption.textContent.split(' (')[0];
            document.getElementById('item-code').textContent = selectedOption.textContent.match(/\((.*?)\)/)[1];
            document.getElementById('current-stock').textContent = currentStock.toLocaleString();
            selectedItemInfo.style.display = 'block';
            
            validateQuantity();
        } else {
            currentStock = 0;
            satuanDisplay.textContent = '-';
            stokTersedia.textContent = '-';
            quantityInput.max = '';
            selectedItemInfo.style.display = 'none';
            hideWarning();
        }
    });

    // Handle quantity input
    quantityInput.addEventListener('input', function() {
        validateQuantity();
        updateStockAfter();
    });

    function validateQuantity() {
        const quantity = parseInt(quantityInput.value) || 0;
        
        if (quantity > currentStock) {
            showWarning();
            submitBtn.disabled = true;
        } else {
            hideWarning();
            submitBtn.disabled = false;
        }
    }

    function updateStockAfter() {
        const quantity = parseInt(quantityInput.value) || 0;
        const stockAfter = Math.max(0, currentStock - quantity);
        
        if (selectedItemInfo.style.display !== 'none') {
            document.getElementById('stock-after').textContent = stockAfter.toLocaleString();
            
            // Change color based on remaining stock
            const stockAfterElement = document.getElementById('stock-after');
            if (stockAfter <= 10) {
                stockAfterElement.className = 'text-danger';
            } else if (stockAfter <= 50) {
                stockAfterElement.className = 'text-warning';
            } else {
                stockAfterElement.className = 'text-success';
            }
        }
    }

    function showWarning() {
        stockWarning.style.display = 'block';
        quantityInput.classList.add('is-invalid');
    }

    function hideWarning() {
        stockWarning.style.display = 'none';
        quantityInput.classList.remove('is-invalid');
    }

    // Form validation
    document.getElementById('stockOutForm').addEventListener('submit', function(e) {
        const quantity = parseInt(quantityInput.value) || 0;
        
        if (quantity > currentStock) {
            e.preventDefault();
            alert('Jumlah yang diminta melebihi stok yang tersedia!');
            return false;
        }
        
        if (quantity <= 0) {
            e.preventDefault();
            alert('Jumlah harus lebih dari 0!');
            return false;
        }
        
        // Confirm before submit
        const assetName = assetSelect.options[assetSelect.selectedIndex].textContent.split(' (')[0];
        const recipientName = document.getElementById('recipient_name').value;
        
        if (!confirm(`Konfirmasi stok keluar:\n\nBarang: ${assetName}\nJumlah: ${quantity.toLocaleString()}\nPenerima: ${recipientName}\n\nLanjutkan?`)) {
            e.preventDefault();
            return false;
        }
    });
});
</script>
@endpush
