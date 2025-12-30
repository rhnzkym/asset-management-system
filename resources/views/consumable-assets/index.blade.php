@extends('layouts.app')

@push('styles')
    <link href="{{ asset('css/column-filters.css') }}" rel="stylesheet">
    <style>
        .btn-close-custom {
            position: absolute;
            right: 1rem;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            font-size: 1.5rem;
            font-weight: 300;
            line-height: 1;
            color: inherit;
            opacity: 0.7;
            cursor: pointer;
            padding: 0;
            transition: opacity 0.2s ease, transform 0.2s ease;
        }
        .btn-close-custom:hover {
            opacity: 1;
            transform: translateY(-50%) scale(1.1);
        }
        .alert-dismissible {
            padding-right: 3rem;
        }
    </style>
@endpush

@section('content')
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Aset Habis Pakai</h1>
        <div class="d-flex" style="gap: 0.5rem;">
            <!-- Export Buttons -->
            <div class="btn-group" role="group">
                <button type="button" class="btn btn-sm btn-info dropdown-toggle" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <i class="fas fa-download fa-sm text-white-50"></i> Export
                </button>
                <div class="dropdown-menu">
                    <a class="dropdown-item" href="#" onclick="exportData('pdf')">
                        <i class="fas fa-file-pdf text-danger"></i> Export PDF
                    </a>
                    <a class="dropdown-item" href="#" onclick="exportData('excel')">
                        <i class="fas fa-file-csv text-success"></i> Export CSV
                    </a>
                </div>
            </div>
            <a href="{{ route('consumable-assets.create') }}" class="btn btn-sm btn-primary shadow-sm">
                <i class="fas fa-plus fa-sm text-white-50"></i> Tambah Item
            </a>
            <a href="{{ route('stock-transactions.stock-in-form') }}" class="btn btn-sm btn-success shadow-sm">
                <i class="fas fa-arrow-down fa-sm text-white-50"></i> Stok Masuk
            </a>
            <a href="{{ route('stock-transactions.stock-out-form') }}" class="btn btn-sm btn-warning shadow-sm">
                <i class="fas fa-arrow-up fa-sm text-white-50"></i> Stok Keluar
            </a>
            <a href="{{ route('stock-plannings.alerts') }}" class="btn btn-sm btn-danger shadow-sm">
                <i class="fas fa-exclamation-triangle fa-sm text-white-50"></i> Peringatan Stok
            </a>
            <a href="{{ route('stock-plannings.index') }}" class="btn btn-sm btn-info shadow-sm">
                <i class="fas fa-calendar-alt fa-sm text-white-50"></i> Planning Stok
            </a>
        </div>
    </div>

    {{-- Flash Messages --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close-custom" data-bs-dismiss="alert" aria-label="Close">&times;</button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close-custom" data-bs-dismiss="alert" aria-label="Close">&times;</button>
        </div>
    @endif

    @php
        $criticalCount = \App\Models\ConsumableAsset::where('is_active', true)
                            ->whereColumn('stok_saat_ini', '<=', 'minimum_stok')
                            ->count();
        $lowCount = \App\Models\ConsumableAsset::where('is_active', true)
                        ->whereColumn('stok_saat_ini', '>', 'minimum_stok')
                        ->whereColumn('stok_saat_ini', '<=', 'reorder_point')
                        ->count();
    @endphp

    @if($criticalCount > 0 || $lowCount > 0)
    <div class="alert alert-warning alert-dismissible fade show mb-4" role="alert">
        <strong><i class="fas fa-exclamation-triangle"></i> Peringatan Stok!</strong>
        @if($criticalCount > 0)
            <span class="badge badge-danger">{{ $criticalCount }}</span> item dengan stok kritis.
        @endif
        @if($lowCount > 0)
            <span class="badge badge-warning">{{ $lowCount }}</span> item dengan stok rendah.
        @endif
        <a href="{{ route('stock-plannings.alerts') }}" class="alert-link">Lihat detail</a>
        <button type="button" class="btn-close-custom" data-bs-dismiss="alert" aria-label="Close">&times;</button>
    </div>
    @endif

    {{-- Info Section --}}
    <div class="bg-white shadow-sm rounded-lg mb-4">
        <div class="p-3">
            <div class="text-muted small">
                <i class="fas fa-info-circle"></i> Kelola aset habis pakai seperti alat tulis, kertas, dan supplies lainnya. Gunakan filter kolom untuk pencarian yang lebih spesifik.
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
                                        Nama Barang
                                        <div class="column-filter">
                                            <i class="fas fa-filter filter-icon" title="Filter Nama Barang"></i>
                                            <div class="filter-dropdown" data-column="search">
                                                <div class="filter-section">
                                                    <label class="filter-label">Cari Barang</label>
                                                    <input type="text" class="filter-search" placeholder="Masukkan nama/kode barang..." value="{{ request('search') }}">
                                                </div>
                                                <div class="filter-actions">
                                                    <button type="button" class="filter-btn filter-btn-apply">Apply</button>
                                                    <button type="button" class="filter-btn filter-btn-cancel">Cancel</button>
                                                    <button type="button" class="filter-btn filter-btn-clear">Clear</button>
                                                </div>
                                            </div>
                                        </div>
                                    </th>
                                    <th>Kode Barang</th>
                                    <th>
                                        Satuan
                                        <div class="column-filter">
                                            <i class="fas fa-filter filter-icon" title="Filter Satuan"></i>
                                            <div class="filter-dropdown" data-column="satuan">
                                                <div class="filter-section">
                                                    <label class="filter-label">Pilih Satuan</label>
                                                    <div class="filter-options">
                                                        <div class="filter-option">
                                                            <input type="checkbox" id="satuan_all" value="all">
                                                            <label for="satuan_all">Pilih Semua</label>
                                                        </div>
                                                        @foreach($units as $unit)
                                                        <div class="filter-option">
                                                            <input type="checkbox" id="satuan_{{ $loop->index }}" value="{{ $unit }}" {{ request('satuan_filter') == $unit ? 'checked' : '' }}>
                                                            <label for="satuan_{{ $loop->index }}">{{ $unit }}</label>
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
                                    <th>Stok Awal</th>
                                    <th>
                                        Stok Saat Ini
                                        <div class="column-filter">
                                            <i class="fas fa-filter filter-icon" title="Filter Stok"></i>
                                            <div class="filter-dropdown" data-column="stok">
                                                <div class="filter-section">
                                                    <label class="filter-label">Range Stok</label>
                                                    <div class="filter-range">
                                                        <input type="number" class="filter-range-input" placeholder="Min" value="{{ request('stok_min') }}" data-field="stok_min">
                                                        <span>-</span>
                                                        <input type="number" class="filter-range-input" placeholder="Max" value="{{ request('stok_max') }}" data-field="stok_max">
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
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($consumableAssets as $index => $asset)
                                <tr>
                                    <td>{{ $consumableAssets->firstItem() + $index }}</td>
                                    <td class="text-start">{{ $asset->nama_barang }}</td>
                                    <td>{{ $asset->kode_barang }}</td>
                                    <td>{{ $asset->satuan }}</td>
                                    <td><strong>{{ number_format($asset->stok_awal) }}</strong></td>
                                    <td>
                                        <span class="badge badge-{{ $asset->stock_status_badge }}">
                                            {{ number_format($asset->stok_saat_ini) }} {{ $asset->satuan }}
                                        </span>
                                        @if($asset->isBelowMinimum())
                                            <br><small class="text-danger"><i class="fas fa-exclamation-circle"></i> Kritis</small>
                                        @elseif($asset->needsReorder())
                                            <br><small class="text-warning"><i class="fas fa-exclamation-triangle"></i> Rendah</small>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="d-flex justify-content-center" style="gap: 0.25rem;">
                                            <a href="{{ route('consumable-assets.show', $asset->id) }}" class="btn btn-sm btn-info" title="Detail">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('consumable-assets.edit', $asset->id) }}" class="btn btn-sm btn-warning" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <button type="button" class="btn btn-sm btn-danger" 
                                                    onclick="showDeactivateModal({{ $asset->id }}, '{{ $asset->nama_barang }}')" 
                                                    title="Nonaktifkan">
                                                <i class="fas fa-ban"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted">Tidak ada data aset habis pakai</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{-- Pagination --}}
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <div class="text-muted small">
                            Menampilkan {{ $consumableAssets->firstItem() ?? 0 }} - {{ $consumableAssets->lastItem() ?? 0 }} dari {{ $consumableAssets->total() }} data
                        </div>
                        {{ $consumableAssets->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Nonaktifkan -->
    <div class="modal fade" id="deactivateModal" tabindex="-1" aria-labelledby="deactivateModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="deactivateModalLabel">Nonaktifkan Aset Habis Pakai</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="deactivateForm" method="POST">
                    @csrf
                    @method('DELETE')
                    <div class="modal-body">
                        <p>Anda akan menonaktifkan: <strong id="assetName"></strong></p>
                        <div class="mb-3">
                            <label for="deactivateReason" class="form-label">Alasan Nonaktif <span class="text-danger">*</span></label>
                            <textarea class="form-control" id="deactivateReason" name="reason" rows="3" 
                                      placeholder="Contoh: Barang sudah tidak diproduksi lagi" required></textarea>
                            <small class="text-muted">Alasan ini akan dicatat dalam sistem</small>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-ban"></i> Nonaktifkan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
function showDeactivateModal(assetId, assetName) {
    document.getElementById('assetName').textContent = assetName;
    document.getElementById('deactivateForm').action = `/consumable-assets/${assetId}`;
    document.getElementById('deactivateReason').value = '';
    
    const modal = new bootstrap.Modal(document.getElementById('deactivateModal'));
    modal.show();
}
</script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Auto-dismiss alerts after 5 seconds
    const alerts = document.querySelectorAll('.alert-dismissible');
    alerts.forEach(function(alert) {
        setTimeout(function() {
            const bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
            bsAlert.close();
        }, 5000);
    });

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
            
            if (column === 'search') {
                const searchValue = dropdown.querySelector('.filter-search').value;
                if (searchValue) {
                    url.searchParams.set('search', searchValue);
                } else {
                    url.searchParams.delete('search');
                }
            } else if (column === 'satuan') {
                const checkedBoxes = dropdown.querySelectorAll('input[type="checkbox"]:checked:not([value="all"])');
                if (checkedBoxes.length > 0) {
                    url.searchParams.set('satuan_filter', checkedBoxes[0].value);
                } else {
                    url.searchParams.delete('satuan_filter');
                }
            } else if (column === 'stok') {
                const minValue = dropdown.querySelector('[data-field="stok_min"]').value;
                const maxValue = dropdown.querySelector('[data-field="stok_max"]').value;
                
                if (minValue) url.searchParams.set('stok_min', minValue);
                else url.searchParams.delete('stok_min');
                
                if (maxValue) url.searchParams.set('stok_max', maxValue);
                else url.searchParams.delete('stok_max');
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

    // Handle "Pilih Semua" checkbox for satuan
    const satuanAllCheckbox = document.getElementById('satuan_all');
    if (satuanAllCheckbox) {
        satuanAllCheckbox.addEventListener('change', function() {
            const dropdown = this.closest('.filter-dropdown');
            const otherCheckboxes = dropdown.querySelectorAll('input[type="checkbox"]:not([value="all"])');
            
            otherCheckboxes.forEach(checkbox => {
                checkbox.checked = this.checked;
            });
        });
    }

    // Export functionality
    window.exportData = function(format) {
        // Get current filter values from URL parameters
        const currentUrl = new URL(window.location.href);
        const searchParams = new URLSearchParams();

        // Add search parameter
        const searchValue = currentUrl.searchParams.get('search');
        if (searchValue) {
            searchParams.append('search', searchValue);
        }

        // Add satuan filter
        const satuanFilter = currentUrl.searchParams.get('satuan_filter');
        if (satuanFilter) {
            searchParams.append('satuan_filter', satuanFilter);
        }

        // Add stock range filters
        const stokMin = currentUrl.searchParams.get('stok_min');
        const stokMax = currentUrl.searchParams.get('stok_max');
        if (stokMin) {
            searchParams.append('stok_min', stokMin);
        }
        if (stokMax) {
            searchParams.append('stok_max', stokMax);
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
            ? '{{ route("consumable-assets.export.pdf") }}'
            : '{{ route("consumable-assets.export.excel") }}';

        const exportUrl = baseUrl + (searchParams.toString() ? '?' + searchParams.toString() : '');

        // Open export URL
        window.open(exportUrl, '_blank');
    }
});
</script>
@endpush
