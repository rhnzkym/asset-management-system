@extends('layouts.app')

@push('styles')
    <link href="{{ asset('css/column-filters.css') }}" rel="stylesheet">
@endpush

@section('content')
    <!-- Page Heading -->
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between mb-4">
        <h1 class="h3 mb-3 mb-md-0 text-gray-800">Daftar Peminjaman Item</h1>
        <div class="d-flex flex-wrap" style="gap: 0.5rem;">
            {{-- Hidden Daftar Peminjaman Ruangan button
            <a href="/borrow-room" class="btn btn-sm btn-primary shadow-sm">
                <i class="fas fa-house fa-sm text-white-50"></i> Daftar Peminjaman Ruangan
            </a>
            --}}
            <a href="{{ route('borrow.export.pdf', request()->query()) }}" class="btn btn-sm btn-danger shadow-sm w-100 w-md-auto">
                <i class="fas fa-file-pdf fa-sm text-white-50"></i> Ekspor PDF
            </a>
            <a href="{{ route('borrow.export.excel', request()->query()) }}" class="btn btn-sm btn-success shadow-sm w-100 w-md-auto">
                <i class="fas fa-file-excel fa-sm text-white-50"></i> Ekspor Excel
            </a>
        </div>
    </div>



    {{-- Table --}}
    <div class="card shadow">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Daftar Peminjaman Item</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive small">
                <table class="table table-bordered text-center text-dark table-responsive-stack" id="loanTable">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>
                                Pengguna
                                <div class="column-filter">
                                    <i class="fas fa-filter filter-icon" title="Filter Pengguna"></i>
                                    <div class="filter-dropdown" data-column="user">
                                        <div class="filter-section">
                                            <label class="filter-label">Cari Pengguna</label>
                                            <input type="text" class="filter-search" placeholder="Masukkan nama pengguna..." value="{{ request('user_search') }}">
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
                                Item
                                <div class="column-filter">
                                    <i class="fas fa-filter filter-icon" title="Filter Item"></i>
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
                            <th>Jumlah</th>
                            <th>
                                Status
                                <div class="column-filter">
                                    <i class="fas fa-filter filter-icon" title="Filter Status"></i>
                                    <div class="filter-dropdown" data-column="status">
                                        <div class="filter-section">
                                            <label class="filter-label">Pilih Status</label>
                                            <div class="filter-options">
                                                <div class="filter-option">
                                                    <input type="checkbox" id="status_all" value="all">
                                                    <label for="status_all">Pilih Semua</label>
                                                </div>
                                                <div class="filter-option">
                                                    <input type="checkbox" id="status_pending" value="pending" {{ in_array('pending', explode(',', request('status_filter', ''))) ? 'checked' : '' }}>
                                                    <label for="status_pending">Pending <span class="status-badge pending">Pending</span></label>
                                                </div>
                                                <div class="filter-option">
                                                    <input type="checkbox" id="status_pinjam" value="pinjam" {{ in_array('pinjam', explode(',', request('status_filter', ''))) ? 'checked' : '' }}>
                                                    <label for="status_pinjam">Pinjam <span class="status-badge pinjam">Pinjam</span></label>
                                                </div>
                                                <div class="filter-option">
                                                    <input type="checkbox" id="status_kembali" value="kembali" {{ in_array('kembali', explode(',', request('status_filter', ''))) ? 'checked' : '' }}>
                                                    <label for="status_kembali">Kembali <span class="status-badge kembali">Kembali</span></label>
                                                </div>
                                                <div class="filter-option">
                                                    <input type="checkbox" id="status_hilang" value="hilang" {{ in_array('hilang', explode(',', request('status_filter', ''))) ? 'checked' : '' }}>
                                                    <label for="status_hilang">Hilang <span class="status-badge hilang">Hilang</span></label>
                                                </div>
                                                <div class="filter-option">
                                                    <input type="checkbox" id="status_ditolak" value="ditolak" {{ in_array('ditolak', explode(',', request('status_filter', ''))) ? 'checked' : '' }}>
                                                    <label for="status_ditolak">Ditolak <span class="status-badge ditolak">Ditolak</span></label>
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
                            <th>
                                <div class="column-header">
                                    <span>Tanggal Pinjam</span>
                                    <div class="sort-controls">
                                        <i class="sort-icon desc" data-column="borrow_date" data-direction="desc" title="Terbaru"></i>
                                        <i class="sort-icon asc" data-column="borrow_date" data-direction="asc" title="Terlama"></i>
                                    </div>
                                    <div class="column-filter">
                                        <i class="fas fa-filter filter-icon" title="Filter Tanggal Pinjam"></i>
                                        <div class="filter-dropdown" data-column="borrow_date">
                                            <div class="filter-section">
                                                <label class="filter-label">Rentang Tanggal</label>
                                                <div class="date-range-inputs">
                                                    <input type="date" name="start_date" value="{{ request('start_date') }}">
                                                    <span class="date-range-separator">s/d</span>
                                                    <input type="date" name="end_date" value="{{ request('end_date') }}">
                                                </div>
                                            </div>
                                            <div class="filter-section">
                                                <label class="filter-label">Quick Options</label>
                                                <div class="filter-options">
                                                    <div class="filter-option">
                                                        <input type="checkbox" id="date_today" value="today">
                                                        <label for="date_today">Hari Ini</label>
                                                    </div>
                                                    <div class="filter-option">
                                                        <input type="checkbox" id="date_week" value="week">
                                                        <label for="date_week">Minggu Ini</label>
                                                    </div>
                                                    <div class="filter-option">
                                                        <input type="checkbox" id="date_month" value="month">
                                                        <label for="date_month">Bulan Ini</label>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="sort-options">
                                                <label class="filter-label">Urutkan</label>
                                                <div class="sort-option">
                                                    <input type="radio" id="sort_borrow_newest" name="sort_borrow" value="borrow_newest" {{ request('sort') == 'borrow_newest' || request('sort') == 'newest' || request('sort') == '' ? 'checked' : '' }}>
                                                    <label for="sort_borrow_newest">Terbaru</label>
                                                </div>
                                                <div class="sort-option">
                                                    <input type="radio" id="sort_borrow_oldest" name="sort_borrow" value="borrow_oldest" {{ request('sort') == 'borrow_oldest' || request('sort') == 'oldest' ? 'checked' : '' }}>
                                                    <label for="sort_borrow_oldest">Terlama</label>
                                                </div>
                                            </div>
                                            <div class="filter-actions">
                                                <button type="button" class="filter-btn filter-btn-apply">Apply</button>
                                                <button type="button" class="filter-btn filter-btn-cancel">Cancel</button>
                                                <button type="button" class="filter-btn filter-btn-clear">Clear</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </th>
                            <th>
                                <div class="column-header">
                                    <span>Tanggal Kembali</span>
                                    <div class="sort-controls">
                                        <i class="sort-icon desc" data-column="return_date" data-direction="desc" title="Terbaru"></i>
                                        <i class="sort-icon asc" data-column="return_date" data-direction="asc" title="Terlama"></i>
                                    </div>
                                    <div class="column-filter">
                                        <i class="fas fa-filter filter-icon" title="Filter Tanggal Kembali"></i>
                                        <div class="filter-dropdown" data-column="return_date">
                                            <div class="sort-options">
                                                <label class="filter-label">Urutkan</label>
                                                <div class="sort-option">
                                                    <input type="radio" id="sort_return_newest" name="sort_return" value="return_newest" {{ request('sort') == 'return_newest' ? 'checked' : '' }}>
                                                    <label for="sort_return_newest">Terbaru</label>
                                                </div>
                                                <div class="sort-option">
                                                    <input type="radio" id="sort_return_oldest" name="sort_return" value="return_oldest" {{ request('sort') == 'return_oldest' ? 'checked' : '' }}>
                                                    <label for="sort_return_oldest">Terlama</label>
                                                </div>
                                            </div>
                                            <div class="filter-actions">
                                                <button type="button" class="filter-btn filter-btn-apply">Apply</button>
                                                <button type="button" class="filter-btn filter-btn-cancel">Cancel</button>
                                                <button type="button" class="filter-btn filter-btn-clear">Clear</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($loans as $index => $loan)
                            <tr>
                                <td>{{ $loans->firstItem() + $index }}</td>
                                <td>{{ $loan->user->nama ?? '-' }}</td>
                                <td>{{ $loan->item->item_name ?? '-' }}</td>
                                <td>{{ $loan->jumlah }}</td>
                                <td>
                                    @if ($loan->status == 'pending')
                                        <span class="badge bg-warning text-dark">Pending</span>
                                    @elseif ($loan->status == 'pinjam')
                                        <span class="badge bg-danger text-white">Pinjam</span>
                                    @elseif ($loan->status == 'kembali')
                                        <span class="badge bg-success text-white">Kembali</span>
                                    @elseif ($loan->status == 'hilang')
                                        <span class="badge bg-secondary text-white">Hilang</span>
                                    @elseif ($loan->status == 'ditolak')
                                        <span class="badge bg-secondary text-white">Ditolak</span>
                                    @endif
                                </td>
                                <td>{{ $loan->tanggal_pinjam }}</td>
                                <td>{{ $loan->tanggal_kembali ?? '-' }}</td>
                                <td>
                                    <div class="d-flex justify-content-center">
                                        <a href="{{ route('borrow.show', $loan->id) }}" class="btn btn-sm btn-info mx-1">
                                            <i class="fas fa-eye"></i> Detail
                                        </a>
                                        @if ($loan->status == 'pinjam')
                                            <button type="button" class="btn btn-sm btn-info mx-1" data-bs-toggle="modal" data-bs-target="#confReturn-{{ $loan->id }}">
                                                <i class="fas fa-undo"></i> Kembalikan
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @if ($loan->status == 'pinjam')
                                <div class="modal fade" id="confReturn-{{ $loan->id }}" tabindex="-1" aria-labelledby="confReturnLabel-{{ $loan->id }}" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <form action="{{ route('item_loans.return', $loan->id) }}" method="POST" enctype="multipart/form-data" onsubmit="return validateReturnForm(this, {{ $loan->jumlah }});">
                                            @csrf
                                            @method('PATCH')
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="confReturnLabel-{{ $loan->id }}">Kembalikan Item</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="mb-3">
                                                        <label class="form-label">Jumlah Barang yang Dikembalikan dalam Kondisi Baik</label>
                                                        <input type="number" name="good" class="form-control" min="0" max="{{ $loan->jumlah }}" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">Jumlah Barang yang Dikembalikan dalam Kondisi Rusak</label>
                                                        <input type="number" name="broken" class="form-control" min="0" max="{{ $loan->jumlah }}" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">Jumlah Barang yang Hilang</label>
                                                        <input type="number" name="lost" class="form-control" min="0" max="{{ $loan->jumlah }}" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">Foto Bukti Pengembalian</label>
                                                        <input type="file" name="photo" class="form-control" accept="image/*" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">Keterangan Pengembalian</label>
                                                        <textarea name="return_description" class="form-control" rows="3" placeholder="Contoh: Barang dikembalikan dalam keadaan baik."></textarea>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                    <button type="submit" class="btn btn-primary">Konfirmasi Pengembalian</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            @endif
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-3">Tidak ada data peminjaman item</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                <!-- Add pagination links -->
                <div class="d-flex justify-content-center mt-4">
                    {{ $loans->links() }}
                </div>
            </div>
        </div>
    </div>

    <script>
    function validateReturnForm(form, expectedTotal) {
        var good = parseInt(form.good.value) || 0;
        var broken = parseInt(form.broken.value) || 0;
        var lost = parseInt(form.lost.value) || 0;
        var total = good + broken + lost;
        var errorMessage = document.getElementById('error-message');
        if (total !== expectedTotal) {
            errorMessage.textContent = 'Total jumlah kondisi barang harus sama dengan jumlah yang dipinjam (' + expectedTotal + ').';
            errorMessage.style.display = 'block';
            return false;
        }
        errorMessage.style.display = 'none';
        return true;
    }
    </script>
@endsection

@push('scripts')
    <script src="{{ asset('js/column-filters.js') }}"></script>
@endpush



