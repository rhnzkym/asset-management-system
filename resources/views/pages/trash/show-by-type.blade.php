@extends('layouts.app')

@section('content')
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-ban"></i> Item Nonaktif - {{ $title }}
        </h1>
        <a href="{{ route('trash.index') }}" class="btn btn-sm btn-secondary shadow-sm">
            <i class="fas fa-arrow-left fa-sm text-white-50"></i> Kembali
        </a>
    </div>

    <!-- Info Box -->
    <div class="alert alert-warning">
        <i class="fas fa-exclamation-triangle"></i>
        <strong>Perhatian:</strong> Item yang telah dinonaktifkan tidak dapat dipulihkan.
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Daftar {{ $title }} yang Dinonaktifkan</h6>
        </div>
        <div class="card-body">
            @if($items->count() > 0)
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>Tanggal Dinonaktifkan</th>
                                <th>Alasan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($items as $index => $item)
                                <tr>
                                    <td>{{ $items->firstItem() + $index }}</td>
                                    <td>
                                        @if($type == 'items')
                                            {{ $item->item_name }}
                                        @elseif($type == 'rooms')
                                            {{ $item->name }}
                                        @elseif($type == 'categories')
                                            {{ $item->cat_name }}
                                        @elseif($type == 'locations')
                                            {{ $item->name }}
                                        @elseif($type == 'consumable-assets')
                                            {{ $item->nama_barang }}
                                        @endif
                                    </td>
                                    <td>{{ $item->updated_at->format('d/m/Y H:i') }}</td>
                                    <td>
                                        @php
                                            $log = \App\Models\AuditLog::where('model_type', get_class($item))
                                                ->where('model_id', $item->id)
                                                ->where('action', 'soft_delete')
                                                ->orderBy('created_at', 'desc')
                                                ->first();
                                        @endphp
                                        {{ $log->reason ?? '-' }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-3">
                    {{ $items->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                    <p class="text-muted">Tidak ada {{ strtolower($title) }} yang dinonaktifkan</p>
                </div>
            @endif
        </div>
    </div>
@endsection