@extends('layouts.app')

@section('content')
    <div class="container py-5">
        <h3 class="mb-4">Detail Aset</h3>

        <div class="row align-items-start">
            <!-- Bagian Gambar -->
            <div class="col-md-4 mb-4 d-flex justify-content-center align-items-center"
                style="height: 300px; background-color: #f8f9fa; border: 1px solid #dee2e6; border-radius: 0.25rem;">
                @if ($item->photo != null)
                    <img src="{{ asset('storage/' . $item->photo) }}" alt="{{ $item->item_name }}"
                        class="img-fluid rounded shadow-sm" style="max-height: 100%; object-fit: contain;">
                @else
                    <span class="text-muted">No Image Available</span>
                @endif
            </div>

            <!-- Bagian Informasi -->
            <div class="col-md-8">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title mb-4">Informasi Aset</h5>
                        <div class="row">
                            <div class="col-md-6">
                                <p><strong>Nama Aset:</strong> {{ $item->item_name }}</p>
                                <p><strong>Kategori:</strong> {{ $item->category->cat_name }}</p>
                                <p><strong>Ruangan:</strong> {{ $item->room->name }}</p>
                                <p><strong>Total Quantity:</strong> {{ $item->qty }}</p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>Jumlah Barang Baik:</strong> {{ $item->good_qty }}</p>
                                <p><strong>Jumlah Barang Rusak:</strong> {{ $item->broken_qty }}</p>
                                <p><strong>Jumlah Barang Hilang:</strong> {{ $item->lost_qty }}</p>
                                <p><strong>Stok Tersedia untuk Dipinjam:</strong>
                                    <span class="badge {{ $item->available > 0 ? 'bg-success' : 'bg-warning' }} text-white">
                                        {{ max(0, $item->available) }}
                                    </span>
                                </p>
                                <p><strong>Sedang Dipinjam:</strong>
                                    <span class="badge bg-primary text-white">{{ $currentlyBorrowed }}</span>
                                </p>
                                <p><strong>Status Peminjaman:</strong>
                                    @if($item->is_borrowable)
                                        <span class="badge bg-success text-white">Dapat Dipinjam</span>
                                    @else
                                        <span class="badge bg-danger text-white">Tidak Dapat Dipinjam</span>
                                    @endif
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <a href="{{ url('/item') }}" class="btn btn-secondary mt-3">Kembali</a>
            </div>
        </div>

        <!-- Borrowing History Section -->
        <div class="row mt-5">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Riwayat Peminjaman</h5>
                    </div>
                    <div class="card-body">
                        @if($borrowingHistory->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>Peminjam</th>
                                            <th>Jumlah</th>
                                            <th>Tanggal Pinjam</th>
                                            <th>Tanggal Kembali</th>
                                            <th>Status</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($borrowingHistory as $loan)
                                            <tr>
                                                <td>{{ $loan->user->nama ?? 'N/A' }}</td>
                                                <td>{{ $loan->jumlah }}</td>
                                                <td>{{ $loan->tanggal_pinjam ? \Carbon\Carbon::parse($loan->tanggal_pinjam)->format('d/m/Y H:i') : '-' }}</td>
                                                <td>{{ $loan->tanggal_kembali ? \Carbon\Carbon::parse($loan->tanggal_kembali)->format('d/m/Y H:i') : '-' }}</td>
                                                <td>
                                                    @switch($loan->status)
                                                        @case('pending')
                                                            <span class="badge bg-warning text-white">Menunggu</span>
                                                            @break
                                                        @case('pinjam')
                                                            <span class="badge bg-info text-white">Dipinjam</span>
                                                            @break
                                                        @case('kembali')
                                                            <span class="badge bg-success text-white">Dikembalikan</span>
                                                            @break
                                                        @case('ditolak')
                                                            <span class="badge bg-danger text-white">Ditolak</span>
                                                            @break
                                                        @case('hilang')
                                                            <span class="badge bg-dark text-white">Hilang</span>
                                                            @break
                                                        @default
                                                            <span class="badge bg-secondary text-white">{{ ucfirst($loan->status) }}</span>
                                                    @endswitch
                                                </td>
                                                <td>
                                                    @if(Auth::check() && Auth::user()->role === 'user')
                                                        <a href="{{ route('assets.borrow.show', $loan->id) }}" class="btn btn-sm btn-info">
                                                            <i class="fas fa-eye"></i> Detail
                                                        </a>
                                                    @else
                                                        <a href="{{ route('borrow.show', $loan->id) }}" class="btn btn-sm btn-info">
                                                            <i class="fas fa-eye"></i> Detail
                                                        </a>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <!-- Pagination -->
                            <div class="d-flex justify-content-center mt-3">
                                {{ $borrowingHistory->links() }}
                            </div>
                        @else
                            <div class="text-center py-4">
                                <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                <p class="text-muted">Belum ada riwayat peminjaman untuk aset ini.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
