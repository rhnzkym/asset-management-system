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
        <h1 class="h3 mb-0 text-gray-800">Assets</h1>
        <div class="d-flex" style="gap: 0.5rem;">
            <a href="/item/create" class="btn btn-sm btn-primary shadow-sm">
                <i class="fas fa-plus fa-sm text-white-50"></i> Add Item
            </a>
            <a href="{{ route('items.export.pdf', request()->query()) }}" class="btn btn-sm btn-danger shadow-sm">
                <i class="fas fa-file-pdf fa-sm text-white-50"></i> Export PDF
            </a>
            <a href="{{ route('items.export.excel', request()->query()) }}" class="btn btn-sm btn-success shadow-sm">
                <i class="fas fa-file-excel fa-sm text-white-50"></i> Export Excel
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

    {{-- Info Section --}}
    <div class="bg-white shadow-sm rounded-lg mb-4">
        <div class="p-3">
            <div class="text-muted small">
                <i class="fas fa-info-circle"></i> Use column filters below to search and filter specific data. Click the filter icon next to each column header.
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
                                        Nama Item
                                        <div class="column-filter">
                                            <i class="fas fa-filter filter-icon" title="Filter Nama Item"></i>
                                            <div class="filter-dropdown" data-column="item">
                                                <div class="filter-section">
                                                    <label class="filter-label">Cari Item</label>
                                                    <input type="text" class="filter-search" placeholder="Masukkan nama item..." value="{{ request('item_search') }}">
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
                                        Kategori
                                        <div class="column-filter">
                                            <i class="fas fa-filter filter-icon" title="Filter Kategori"></i>
                                            <div class="filter-dropdown" data-column="category">
                                                <div class="filter-section">
                                                    <label class="filter-label">Pilih Kategori</label>
                                                    <div class="filter-options">
                                                        <div class="filter-option">
                                                            <input type="checkbox" id="category_all" value="all">
                                                            <label for="category_all">Pilih Semua</label>
                                                        </div>
                                                        @foreach($categories as $category)
                                                        <div class="filter-option">
                                                            <input type="checkbox" id="category_{{ $category->id }}" value="{{ $category->id }}" {{ in_array($category->id, explode(',', request('category_filter', ''))) ? 'checked' : '' }}>
                                                            <label for="category_{{ $category->id }}">{{ $category->cat_name }}</label>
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
                                        Lokasi
                                        <div class="column-filter">
                                            <i class="fas fa-filter filter-icon" title="Filter Lokasi"></i>
                                            <div class="filter-dropdown" data-column="location">
                                                <div class="filter-section">
                                                    <label class="filter-label">Pilih Lokasi</label>
                                                    <div class="filter-options">
                                                        <div class="filter-option">
                                                            <input type="checkbox" id="location_all" value="all">
                                                            <label for="location_all">Pilih Semua</label>
                                                        </div>
                                                        @foreach($locations as $location)
                                                        <div class="filter-option">
                                                            <input type="checkbox" id="location_{{ $location->id }}" value="{{ $location->id }}" {{ in_array($location->id, explode(',', request('location_filter', ''))) ? 'checked' : '' }}>
                                                            <label for="location_{{ $location->id }}">{{ $location->name }}</label>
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
                                        Ruangan
                                        <div class="column-filter">
                                            <i class="fas fa-filter filter-icon" title="Filter Ruangan"></i>
                                            <div class="filter-dropdown" data-column="room">
                                                <div class="filter-section">
                                                    <label class="filter-label">Pilih Ruangan</label>
                                                    <div class="filter-options">
                                                        <div class="filter-option">
                                                            <input type="checkbox" id="room_all" value="all">
                                                            <label for="room_all">Pilih Semua</label>
                                                        </div>
                                                        @foreach($rooms as $room)
                                                        <div class="filter-option">
                                                            <input type="checkbox" id="room_{{ $room->id }}" value="{{ $room->id }}" {{ in_array($room->id, explode(',', request('room_filter', ''))) ? 'checked' : '' }}>
                                                            <label for="room_{{ $room->id }}">{{ $room->name }}</label>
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
                                        Total Qty
                                        <div class="column-filter">
                                            <i class="fas fa-filter filter-icon" title="Filter Quantity"></i>
                                            <div class="filter-dropdown" data-column="quantity">
                                                <div class="filter-section">
                                                    <label class="filter-label">Range Quantity</label>
                                                    <div class="date-range-inputs">
                                                        <input type="number" name="qty_min" placeholder="Min" value="{{ request('qty_min') }}" min="0">
                                                        <span class="date-range-separator">-</span>
                                                        <input type="number" name="qty_max" placeholder="Max" value="{{ request('qty_max') }}" min="0">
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
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($items as $index => $item)
                                    <tr>
                                        <td>{{ $items->firstItem() + $index }}</td>
                                        <td>{{ $item->item_name }}</td>
                                        <td>{{ $item->category->cat_name }}</td>
                                        <td>{{ $item->room->location->name }}</td>
                                        <td>{{ $item->room->name }}</td>
                                        <td>{{ $item->qty }}</td>
                                        <td>
                                            <div class="d-flex justify-content-center">
                                                <a href="{{ route('item.show', $item->id) }}"
                                                    class="btn btn-sm btn-info mx-1">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="{{ route('item.edit', $item->id) }}"
                                                    class="btn btn-sm btn-warning mx-1">
                                                    <i class="fas fa-pen"></i>
                                                </a>
                                                <button type="button" class="btn btn-sm btn-danger mx-1"
                                                    onclick="showDeactivateModal({{ $item->id }}, '{{ addslashes($item->item_name) }}')"
                                                    title="Nonaktifkan">
                                                    <i class="fas fa-ban"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7">Data Not Found</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>

                        {{-- Pagination --}}
                        <div class="mt-3 d-flex justify-content-center">
                            {{ $items->appends(request()->query())->links('pagination::bootstrap-5') }}
                        </div>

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
                    <h5 class="modal-title" id="deactivateModalLabel">Nonaktifkan Aset Tetap</h5>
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
                                      placeholder="Contoh: Barang rusak tidak bisa diperbaiki" required></textarea>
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
    <script src="{{ asset('js/column-filters.js') }}"></script>
    <script>
    function showDeactivateModal(itemId, itemName) {
        document.getElementById('assetName').textContent = itemName;
        document.getElementById('deactivateForm').action = `/item/${itemId}`;
        document.getElementById('deactivateReason').value = '';
        
        const modal = new bootstrap.Modal(document.getElementById('deactivateModal'));
        modal.show();
    }

    // Initialize and show all toasts
    document.addEventListener('DOMContentLoaded', function() {
        const alerts = document.querySelectorAll('.alert-dismissible');
        alerts.forEach(function(alert) {
            setTimeout(function() {
                const bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
                bsAlert.close();
            }, 5000);
        });
    });
    </script>
@endpush
