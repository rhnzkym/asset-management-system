@extends('layouts.app')

@push('styles')
    <link href="{{ asset('css/column-filters.css') }}" rel="stylesheet">
@endpush

@section('content')
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Riwayat Transaksi Stok</h1>
        <div class="d-flex" style="gap: 0.5rem;">
            <!-- Export Buttons -->
            <div class="btn-group" role="group">
                <button type="button" class="btn btn-sm btn-secondary dropdown-toggle" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <i class="fas fa-download fa-sm text-white-50"></i> Export
                </button>
                <div class="dropdown-menu">
                    <a class="dropdown-item" href="#" onclick="exportTransactions('pdf')">
                        <i class="fas fa-file-pdf text-danger"></i> Export PDF
                    </a>
                    <a class="dropdown-item" href="#" onclick="exportTransactions('excel')">
                        <i class="fas fa-file-csv text-success"></i> Export CSV
                    </a>
                </div>
            </div>
            <a href="{{ route('stock-transactions.stock-in-form') }}" class="btn btn-sm btn-success shadow-sm">
                <i class="fas fa-arrow-down fa-sm text-white-50"></i> Stok Masuk
            </a>
            <a href="{{ route('stock-transactions.stock-out-form') }}" class="btn btn-sm btn-warning shadow-sm">
                <i class="fas fa-arrow-up fa-sm text-white-50"></i> Stok Keluar
            </a>
            <a href="{{ route('consumable-assets.index') }}" class="btn btn-sm btn-info shadow-sm">
                <i class="fas fa-list fa-sm text-white-50"></i> Daftar Aset
            </a>
        </div>
    </div>

    {{-- Info Section --}}
    <div class="bg-white shadow-sm rounded-lg mb-4">
        <div class="p-3">
            <div class="text-muted small">
                <i class="fas fa-info-circle"></i> Riwayat semua transaksi stok masuk dan keluar untuk aset habis pakai. Gunakan filter untuk pencarian yang lebih spesifik.
            </div>
        </div>
    </div>

    {{-- Table --}}
    <div class="row">
        <div class="col">
            <div class="card shadow">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered text-center">
                            <thead class="table-light">
                                <tr>
                                    <th>No</th>
                                    <th>
                                        Tanggal
                                        <div class="column-filter">
                                            <i class="fas fa-filter filter-icon" title="Filter Tanggal"></i>
                                            <div class="filter-dropdown" data-column="date">
                                                <div class="filter-section">
                                                    <label class="filter-label">Range Tanggal</label>
                                                    <div class="filter-date-range">
                                                        <input type="date" class="filter-date-input" placeholder="Dari" value="{{ request('date_from') }}" data-field="date_from">
                                                        <span>s/d</span>
                                                        <input type="date" class="filter-date-input" placeholder="Sampai" value="{{ request('date_to') }}" data-field="date_to">
                                                    </div>
                                                </div>
                                                <div class="filter-actions">
                                                    <button type="button" class="filter-btn filter-btn-apply">Apply</button>
                                                    <button type="button" class="filter-btn filter-btn-cancel">Cancel</button>
                                                    <button type="button" class="filter-btn filter-btn-clear">Clear</button>
                                                </div>
                                            </div>
                                        </div>
                                    </th>
                                    <th>
                                        Barang
                                        <div class="column-filter">
                                            <i class="fas fa-filter filter-icon" title="Filter Barang"></i>
                                            <div class="filter-dropdown" data-column="asset">
                                                <div class="filter-section">
                                                    <label class="filter-label">Pilih Barang</label>
                                                    <div class="filter-options">
                                                        <div class="filter-option">
                                                            <input type="checkbox" id="asset_all" value="all">
                                                            <label for="asset_all">Pilih Semua</label>
                                                        </div>
                                                        @foreach($assets as $asset)
                                                        <div class="filter-option">
                                                            <input type="checkbox" id="asset_{{ $asset->id }}" value="{{ $asset->id }}" {{ request('asset_filter') == $asset->id ? 'checked' : '' }}>
                                                            <label for="asset_{{ $asset->id }}">{{ $asset->nama_barang }}</label>
                                                        </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                                <div class="filter-actions">
                                                    <button type="button" class="filter-btn filter-btn-apply">Apply</button>
                                                    <button type="button" class="filter-btn filter-btn-cancel">Cancel</button>
                                                    <button type="button" class="filter-btn filter-btn-clear">Clear</button>
                                                </div>
                                            </div>
                                        </div>
                                    </th>
                                    <th>
                                        Jenis Transaksi
                                        <div class="column-filter">
                                            <i class="fas fa-filter filter-icon" title="Filter Jenis"></i>
                                            <div class="filter-dropdown" data-column="type">
                                                <div class="filter-section">
                                                    <label class="filter-label">Pilih Jenis</label>
                                                    <div class="filter-options">
                                                        <div class="filter-option">
                                                            <input type="radio" id="type_all" name="transaction_type_filter" value="" {{ !request('transaction_type') ? 'checked' : '' }}>
                                                            <label for="type_all">Semua</label>
                                                        </div>
                                                        <div class="filter-option">
                                                            <input type="radio" id="type_in" name="transaction_type_filter" value="in" {{ request('transaction_type') == 'in' ? 'checked' : '' }}>
                                                            <label for="type_in">Stok Masuk</label>
                                                        </div>
                                                        <div class="filter-option">
                                                            <input type="radio" id="type_out" name="transaction_type_filter" value="out" {{ request('transaction_type') == 'out' ? 'checked' : '' }}>
                                                            <label for="type_out">Stok Keluar</label>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="filter-actions">
                                                    <button type="button" class="filter-btn filter-btn-apply">Apply</button>
                                                    <button type="button" class="filter-btn filter-btn-cancel">Cancel</button>
                                                    <button type="button" class="filter-btn filter-btn-clear">Clear</button>
                                                </div>
                                            </div>
                                        </div>
                                    </th>
                                    <th>Jumlah</th>
                                    <th>Stok Sebelum</th>
                                    <th>Stok Sesudah</th>
                                    <th>Penerima/Keterangan</th>
                                    <th>User</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($transactions as $index => $transaction)
                                <tr>
                                    <td>{{ $transactions->firstItem() + $index }}</td>
                                    <td>{{ $transaction->transaction_date->format('d/m/Y') }}</td>
                                    <td class="text-start">
                                        @if($transaction->consumableAsset)
                                            <div>
                                                <strong>{{ $transaction->consumableAsset->nama_barang }}</strong>
                                                @if(!$transaction->consumableAsset->is_active)
                                                    <span class="badge badge-secondary ml-1">Dihapus</span>
                                                @endif
                                            </div>
                                            <small class="text-muted">{{ $transaction->consumableAsset->kode_barang }}</small>
                                        @else
                                            <div>
                                                <strong class="text-muted">Aset Dihapus</strong>
                                            </div>
                                            <small class="text-muted">N/A</small>
                                        @endif
                                    </td>
                                    <td>
                                        @if($transaction->transaction_type === 'in')
                                            <span class="badge bg-success text-white">
                                                <i class="fas fa-arrow-down"></i> Stok Masuk
                                            </span>
                                        @else
                                            <span class="badge bg-warning text-dark">
                                                <i class="fas fa-arrow-up"></i> Stok Keluar
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="font-weight-bold {{ $transaction->transaction_type === 'in' ? 'text-success' : 'text-warning' }}">
                                            {{ $transaction->transaction_type === 'in' ? '+' : '-' }}{{ number_format($transaction->quantity) }}
                                        </span>
                                        <small class="text-muted d-block">{{ $transaction->consumableAsset->satuan ?? 'N/A' }}</small>
                                    </td>
                                    <td>{{ number_format($transaction->stock_before) }}</td>
                                    <td>
                                        <span class="font-weight-bold {{ $transaction->stock_after <= 10 ? 'text-danger' : ($transaction->stock_after <= 50 ? 'text-warning' : 'text-success') }}">
                                            {{ number_format($transaction->stock_after) }}
                                        </span>
                                    </td>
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
                                        <div class="text-muted" style="font-size: 0.75rem;">
                                            {{ $transaction->created_at->format('d/m/Y H:i') }}
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="9" class="text-center text-muted">Tidak ada data transaksi</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{-- Pagination --}}
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <div class="text-muted small">
                            Menampilkan {{ $transactions->firstItem() ?? 0 }} - {{ $transactions->lastItem() ?? 0 }} dari {{ $transactions->total() }} transaksi
                        </div>
                        {{ $transactions->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Column filter functionality
    const filterIcons = document.querySelectorAll('.filter-icon');
    
    filterIcons.forEach(icon => {
        icon.addEventListener('click', function(e) {
            e.stopPropagation();
            const dropdown = this.nextElementSibling;
            
            // Close other dropdowns
            document.querySelectorAll('.filter-dropdown').forEach(d => {
                if (d !== dropdown) d.style.display = 'none';
            });
            
            // Toggle current dropdown
            dropdown.style.display = dropdown.style.display === 'block' ? 'none' : 'block';
        });
    });

    // Apply filters
    document.querySelectorAll('.filter-btn-apply').forEach(btn => {
        btn.addEventListener('click', function() {
            const dropdown = this.closest('.filter-dropdown');
            const column = dropdown.dataset.column;
            const url = new URL(window.location);
            
            if (column === 'date') {
                const dateFrom = dropdown.querySelector('[data-field="date_from"]').value;
                const dateTo = dropdown.querySelector('[data-field="date_to"]').value;
                
                if (dateFrom) url.searchParams.set('date_from', dateFrom);
                else url.searchParams.delete('date_from');
                
                if (dateTo) url.searchParams.set('date_to', dateTo);
                else url.searchParams.delete('date_to');
            } else if (column === 'asset') {
                const checkedBoxes = dropdown.querySelectorAll('input[type="checkbox"]:checked:not([value="all"])');
                if (checkedBoxes.length > 0) {
                    url.searchParams.set('asset_filter', checkedBoxes[0].value);
                } else {
                    url.searchParams.delete('asset_filter');
                }
            } else if (column === 'type') {
                const checkedRadio = dropdown.querySelector('input[type="radio"]:checked');
                if (checkedRadio && checkedRadio.value) {
                    url.searchParams.set('transaction_type', checkedRadio.value);
                } else {
                    url.searchParams.delete('transaction_type');
                }
            }
            
            window.location.href = url.toString();
        });
    });

    // Clear filters
    document.querySelectorAll('.filter-btn-clear').forEach(btn => {
        btn.addEventListener('click', function() {
            const dropdown = this.closest('.filter-dropdown');
            dropdown.querySelectorAll('input').forEach(input => {
                if (input.type === 'checkbox') input.checked = false;
                else if (input.type === 'radio') input.checked = input.value === '';
                else input.value = '';
            });
        });
    });

    // Cancel filters
    document.querySelectorAll('.filter-btn-cancel').forEach(btn => {
        btn.addEventListener('click', function() {
            this.closest('.filter-dropdown').style.display = 'none';
        });
    });

    // Close dropdowns when clicking outside
    document.addEventListener('click', function() {
        document.querySelectorAll('.filter-dropdown').forEach(d => {
            d.style.display = 'none';
        });
    });

    // Prevent dropdown close when clicking inside
    document.querySelectorAll('.filter-dropdown').forEach(dropdown => {
        dropdown.addEventListener('click', function(e) {
            e.stopPropagation();
        });
    });

    // Handle "Pilih Semua" checkbox for assets
    const assetAllCheckbox = document.getElementById('asset_all');
    if (assetAllCheckbox) {
        assetAllCheckbox.addEventListener('change', function() {
            const dropdown = this.closest('.filter-dropdown');
            const otherCheckboxes = dropdown.querySelectorAll('input[type="checkbox"]:not([value="all"])');
            
            otherCheckboxes.forEach(checkbox => {
                checkbox.checked = this.checked;
            });
        });
    }
    // Export functionality - defined globally
    window.exportTransactions = function(format) {
        // Get current filter values from URL parameters
        const currentUrl = new URL(window.location.href);
        const searchParams = new URLSearchParams();

        // Add search parameter
        const searchValue = currentUrl.searchParams.get('search');
        if (searchValue) {
            searchParams.append('search', searchValue);
        }

        // Add transaction type filter
        const transactionType = currentUrl.searchParams.get('transaction_type');
        if (transactionType) {
            searchParams.append('transaction_type', transactionType);
        }

        // Add asset filter
        const assetFilter = currentUrl.searchParams.get('asset_filter');
        if (assetFilter) {
            searchParams.append('asset_filter', assetFilter);
        }

        // Add date filters
        const dateFrom = currentUrl.searchParams.get('date_from');
        const dateTo = currentUrl.searchParams.get('date_to');
        if (dateFrom) {
            searchParams.append('date_from', dateFrom);
        }
        if (dateTo) {
            searchParams.append('date_to', dateTo);
        }

        // Add sorting parameters
        const sortBy = currentUrl.searchParams.get('sort_by');
        const sortOrder = currentUrl.searchParams.get('sort_order');
        if (sortBy) {
            searchParams.append('sort_by', sortBy);
        }
        if (sortOrder) {
            searchParams.append('sort_order', sortOrder);
        }

        // Build export URL
        const baseUrl = format === 'pdf'
            ? '{{ route("stock-transactions.export.pdf") }}'
            : '{{ route("stock-transactions.export.excel") }}';

        const exportUrl = baseUrl + (searchParams.toString() ? '?' + searchParams.toString() : '');

        // Open export URL
        window.open(exportUrl, '_blank');
    }
});
</script>
@endpush
