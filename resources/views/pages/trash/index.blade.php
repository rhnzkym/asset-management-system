@extends('layouts.app')

@push('styles')
    <link href="{{ asset('css/column-filters.css') }}" rel="stylesheet">
    <style>
        .trash-section {
            margin-bottom: 2rem;
        }

        .trash-card {
            border: 1px solid #e3e6f0;
            border-radius: 0.35rem;
            background: white;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
        }

        .trash-header {
            background: #f8f9fc;
            border-bottom: 1px solid #e3e6f0;
            padding: 1rem 1.25rem;
            border-radius: 0.35rem 0.35rem 0 0;
        }

        .trash-item {
            padding: 0.75rem 1.25rem;
            border-bottom: 1px solid #e3e6f0;
            transition: background-color 0.15s ease;
        }

        .trash-item:hover {
            background-color: #f8f9fc;
        }

        .trash-item:last-child {
            border-bottom: none;
        }

        .item-info {
            flex: 1;
        }

        .item-name {
            font-weight: 600;
            color: #5a5c69;
            margin-bottom: 0.25rem;
        }

        .item-meta {
            font-size: 0.875rem;
            color: #858796;
        }

        .empty-trash {
            text-align: center;
            padding: 3rem 1.25rem;
            color: #858796;
        }

        .empty-trash i {
            font-size: 3rem;
            margin-bottom: 1rem;
            color: #dddfeb;
        }

        .audit-log {
            font-size: 0.875rem;
            padding: 0.5rem 0.75rem;
            border-left: 3px solid #4e73df;
            background-color: #f8f9fc;
            margin-bottom: 0.5rem;
        }

        .audit-log.soft_delete {
            border-left-color: #f6c23e;
        }

        .section-count {
            background: #4e73df;
            color: white;
            border-radius: 50%;
            padding: 0.25rem 0.5rem;
            font-size: 0.75rem;
            font-weight: bold;
            margin-left: 0.5rem;
        }

        .pagination-controls .btn-group .btn {
            min-width: 40px;
        }

        .pagination-controls .btn-group .btn:disabled {
            opacity: 0.5;
        }

        .info-box {
            background-color: #fff3cd;
            border: 1px solid #ffc107;
            border-radius: 0.35rem;
            padding: 1rem;
            margin-bottom: 1.5rem;
        }
    </style>
@endpush

@section('content')
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-ban"></i> Item Nonaktif
        </h1>
        <div class="text-muted small">
            <i class="fas fa-info-circle"></i> Hanya super administrator yang dapat mengakses halaman ini
        </div>
    </div>

    <!-- Info Box -->
    <div class="info-box">
        <i class="fas fa-exclamation-triangle text-warning"></i>
        <strong>Perhatian:</strong> Item yang telah dinonaktifkan tidak dapat dipulihkan. Pastikan untuk mempertimbangkan
        dengan
        baik sebelum menonaktifkan item.
    </div>

    <!-- Assets Section -->
    <div class="trash-section">
        <div class="trash-card">
            <div class="trash-header d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-box"></i> Aset Tetap
                    <span class="section-count">{{ $trashedItems->count() }}</span>
                </h6>
                @if($itemsCount > 5)
                    <a href="{{ route('trash.show-by-type', 'items') }}" class="btn btn-sm btn-outline-primary">
                        Lihat Semua ({{ $itemsCount }})
                    </a>
                @endif
            </div>
            <div class="trash-body">
                @if($trashedItems->count() > 0)
                    @foreach($trashedItems as $item)
                        <div class="trash-item d-flex align-items-center" data-type="item" data-id="{{ $item->id }}">
                            <div class="item-info">
                                <div class="item-name">{{ $item->item_name }}</div>
                                <div class="item-meta">
                                    Kategori: {{ $item->category->cat_name ?? 'N/A' }} |
                                    Ruangan: {{ $item->room->name ?? 'N/A' }} |
                                    Lokasi: {{ $item->room->location->name ?? 'N/A' }} |
                                    Jumlah: {{ $item->qty }}
                                </div>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="empty-trash">
                        <i class="fas fa-box"></i>
                        <div>Tidak ada aset tetap yang dinonaktifkan</div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Consumable Assets Section -->
    <div class="trash-section">
        <div class="trash-card">
            <div class="trash-header d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-cubes"></i> Aset Habis Pakai
                    <span class="section-count">{{ $trashedConsumableAssets->count() }}</span>
                </h6>
                @if($consumableAssetsCount > 5)
                    <a href="{{ route('trash.show-by-type', 'consumable-assets') }}" class="btn btn-sm btn-outline-primary">
                        Lihat Semua ({{ $consumableAssetsCount }})
                    </a>
                @endif
            </div>
            <div class="trash-body">
                @if($trashedConsumableAssets->count() > 0)
                    @foreach($trashedConsumableAssets as $asset)
                        <div class="trash-item d-flex align-items-center" data-type="consumable_asset" data-id="{{ $asset->id }}">
                            <div class="item-info">
                                <div class="item-name">{{ $asset->nama_barang }}</div>
                                <div class="item-meta">
                                    <span class="badge badge-secondary">{{ $asset->kode_barang }}</span>
                                    <span class="text-muted">• Stok: {{ number_format($asset->stok_saat_ini) }}
                                        {{ $asset->satuan }}</span>
                                    <span class="text-muted">• Dinonaktifkan: {{ $asset->updated_at->format('d/m/Y H:i') }}</span>
                                </div>
                                @if($asset->deskripsi)
                                    <div class="item-description">{{ Str::limit($asset->deskripsi, 100) }}</div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="text-center py-4 text-muted">
                        <i class="fas fa-cubes fa-3x mb-3"></i>
                        <div>Tidak ada aset habis pakai yang dinonaktifkan</div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Rooms Section -->
    <div class="trash-section">
        <div class="trash-card">
            <div class="trash-header d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-door-open"></i> Ruangan
                    <span class="section-count">{{ $trashedRooms->count() }}</span>
                </h6>
                @if($roomsCount > 5)
                    <a href="{{ route('trash.show-by-type', 'rooms') }}" class="btn btn-sm btn-outline-primary">
                        Lihat Semua ({{ $roomsCount }})
                    </a>
                @endif
            </div>
            <div class="trash-body">
                @if($trashedRooms->count() > 0)
                    @foreach($trashedRooms as $room)
                        <div class="trash-item d-flex align-items-center" data-type="room" data-id="{{ $room->id }}">
                            <div class="item-info">
                                <div class="item-name">{{ $room->name }}</div>
                                <div class="item-meta">
                                    Lokasi: {{ $room->location->name ?? 'N/A' }} |
                                    Luas: {{ $room->area ?? 'N/A' }} m² |
                                    Item dalam ruangan: {{ $room->items->count() }}
                                </div>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="empty-trash">
                        <i class="fas fa-door-open"></i>
                        <div>Tidak ada ruangan yang dinonaktifkan</div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Categories Section -->
    <div class="trash-section">
        <div class="trash-card">
            <div class="trash-header d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-tags"></i> Kategori
                    <span class="section-count">{{ $trashedCategories->count() }}</span>
                </h6>
                @if($categoriesCount > 5)
                    <a href="{{ route('trash.show-by-type', 'categories') }}" class="btn btn-sm btn-outline-primary">
                        Lihat Semua ({{ $categoriesCount }})
                    </a>
                @endif
            </div>
            <div class="trash-body">
                @if($trashedCategories->count() > 0)
                    @foreach($trashedCategories as $category)
                        <div class="trash-item d-flex align-items-center" data-type="category" data-id="{{ $category->id }}">
                            <div class="item-info">
                                <div class="item-name">{{ $category->cat_name }}</div>
                                <div class="item-meta">
                                    Kode: {{ $category->cat_code }} |
                                    Item dalam kategori: {{ $category->items->count() }}
                                </div>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="empty-trash">
                        <i class="fas fa-tags"></i>
                        <div>Tidak ada kategori yang dinonaktifkan</div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Locations Section -->
    <div class="trash-section">
        <div class="trash-card">
            <div class="trash-header d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-map-marker-alt"></i> Lokasi
                    <span class="section-count">{{ $trashedLocations->count() }}</span>
                </h6>
                @if($locationsCount > 5)
                    <a href="{{ route('trash.show-by-type', 'locations') }}" class="btn btn-sm btn-outline-primary">
                        Lihat Semua ({{ $locationsCount }})
                    </a>
                @endif
            </div>
            <div class="trash-body">
                @if($trashedLocations->count() > 0)
                    @foreach($trashedLocations as $location)
                        <div class="trash-item d-flex align-items-center" data-type="location" data-id="{{ $location->id }}">
                            <div class="item-info">
                                <div class="item-name">{{ $location->name }}</div>
                                <div class="item-meta">
                                    Alamat: {{ $location->address ?? 'N/A' }} |
                                    Luas: {{ $location->area ?? 'N/A' }} m² |
                                    Ruangan dalam lokasi: {{ $location->rooms->count() }}
                                </div>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="empty-trash">
                        <i class="fas fa-map-marker-alt"></i>
                        <div>Tidak ada lokasi yang dinonaktifkan</div>
                    </div>
                @endif
            </div>
        </div>
    </div>



    <!-- Recent Activity Section -->
    <div class="trash-section">
        <div class="trash-card">
            <div class="trash-header">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-history"></i> Aktivitas Terbaru
                </h6>
            </div>
            <div class="trash-body">
                @if($recentLogs->count() > 0)
                    @foreach($recentLogs as $log)
                        <div class="audit-log {{ $log->action }}">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <strong>
                                        @if($log->action == 'soft_delete')
                                            Dinonaktifkan
                                        @else
                                            {{ ucfirst(str_replace('_', ' ', $log->action)) }}
                                        @endif
                                    </strong>:
                                    {{ $log->model_type }} "{{ $log->model_name }}"
                                    @if($log->reason)
                                        <br><small class="text-muted">Alasan: {{ $log->reason }}</small>
                                    @endif
                                </div>
                                <div class="text-right">
                                    <small class="text-muted">
                                        {{ $log->user_name }}<br>
                                        {{ $log->created_at->diffForHumans() }}
                                    </small>
                                </div>
                            </div>
                        </div>
                    @endforeach

                    <!-- Pagination -->
                    @if($recentLogs->hasPages())
                        <div class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top">
                            <div class="text-muted small">
                                Menampilkan {{ $recentLogs->firstItem() }} - {{ $recentLogs->lastItem() }}
                                dari {{ $recentLogs->total() }} aktivitas
                            </div>
                            <div class="pagination-controls">
                                <div class="btn-group btn-group-sm" role="group">
                                    @if($recentLogs->onFirstPage())
                                        <button type="button" class="btn btn-outline-secondary" disabled>
                                            <i class="fas fa-chevron-left"></i>
                                        </button>
                                    @else
                                        <a href="{{ $recentLogs->previousPageUrl() }}" class="btn btn-outline-primary">
                                            <i class="fas fa-chevron-left"></i>
                                        </a>
                                    @endif

                                    <span class="btn btn-outline-secondary">
                                        {{ $recentLogs->currentPage() }} / {{ $recentLogs->lastPage() }}
                                    </span>

                                    @if($recentLogs->hasMorePages())
                                        <a href="{{ $recentLogs->nextPageUrl() }}" class="btn btn-outline-primary">
                                            <i class="fas fa-chevron-right"></i>
                                        </a>
                                    @else
                                        <button type="button" class="btn btn-outline-secondary" disabled>
                                            <i class="fas fa-chevron-right"></i>
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endif
                @else
                    <div class="empty-trash">
                        <i class="fas fa-history"></i>
                        <div>Tidak ada aktivitas terbaru</div>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection