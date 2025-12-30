@extends('layouts.app')

@section('content')
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Rooms</h1>
        <div class="d-flex" style="gap: 0.5rem;">
            <a href="{{ route('rooms.create') }}" class="btn btn-sm btn-primary shadow-sm">
                <i class="fas fa-plus fa-sm text-white-50"></i> Add Room
            </a>
            <a href="{{ route('rooms.export.pdf', request()->query()) }}" class="btn btn-sm btn-danger shadow-sm">
                <i class="fas fa-file-pdf fa-sm text-white-50"></i> Export PDF
            </a>
        </div>
    </div>

    {{-- Search Filter --}}
    <div class="bg-white shadow-sm rounded-lg mb-4">
        <div class="p-4">
            <form action="{{ route('rooms.index') }}" method="GET">
                <div class="row g-3">
                    {{-- Search Input --}}
                    <div class="col-md-4">
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0">
                                <i class="fas fa-search text-muted"></i>
                            </span>
                            <input type="text" 
                                class="form-control border-start-0" 
                                id="search" 
                                name="search" 
                                value="{{ request('search') }}" 
                                placeholder="Cari ruangan...">
                        </div>
                    </div>

                    {{-- Location Filter --}}
                    <div class="col-md-3">
                        <select class="form-select" id="location" name="location">
                            <option value="">Semua Lokasi</option>
                            @foreach (App\Models\Location::all() as $location)
                                <option value="{{ $location->id }}" {{ request('location') == $location->id ? 'selected' : '' }}>
                                    {{ $location->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Submit Button --}}
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-filter me-1"></i> Filter
                        </button>
                    </div>

                    {{-- Reset Button --}}
                    <div class="col-md-2">
                        <a href="{{ route('rooms.index') }}" class="btn btn-secondary w-100">
                            <i class="fas fa-sync-alt me-1"></i> Reset
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- Table --}}
    <div class="row">
        <div class="col">
            <div class="card shadow">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered text-center">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Room Name</th>
                                    <th>Location</th>
                                    <th>Area (m²)</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($rooms as $index => $room)
                                    <tr>
                                        <td>{{ $rooms->firstItem() + $index }}</td>
                                        <td>{{ $room->name }}</td>
                                        <td>{{ $room->location->name ?? '-' }}</td>
                                        <td>{{ $room->area }}</td>
                                        <td>
                                            @if ($room->status == 0)
                                                <span>Tidak Tersedia</span>
                                            @elseif ($room->status == 1)
                                                <span>Tersedia</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="d-flex justify-content-center">
                                                <a href="{{ route('rooms.show', $room->id) }}"
                                                    class="btn btn-sm btn-info mx-1">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="{{ route('rooms.edit', $room->id) }}"
                                                    class="btn btn-sm btn-warning mx-1">
                                                    <i class="fas fa-pen"></i>
                                                </a>
                                                <button type="button" class="btn btn-sm btn-danger mx-1"
                                                    onclick="showDeactivateModal({{ $room->id }}, '{{ addslashes($room->name) }}')"
                                                    title="Nonaktifkan">
                                                    <i class="fas fa-ban"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6">Data Not Found</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>

                        {{-- Pagination --}}
                        <div class="mt-3 d-flex justify-content-center">
                            {{ $rooms->links('pagination::bootstrap-5') }}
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
                    <h5 class="modal-title" id="deactivateModalLabel">Nonaktifkan Ruangan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="deactivateForm" method="POST">
                    @csrf
                    @method('DELETE')
                    <div class="modal-body">
                        <p>Anda akan menonaktifkan: <strong id="itemName"></strong></p>
                        <div class="mb-3">
                            <label for="deactivateReason" class="form-label">Alasan Nonaktif <span class="text-danger">*</span></label>
                            <textarea class="form-control" id="deactivateReason" name="reason" rows="3" 
                                      placeholder="Contoh: Ruangan sedang direnovasi" required></textarea>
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
function showDeactivateModal(id, name) {
    document.getElementById('itemName').textContent = name;
    document.getElementById('deactivateForm').action = `/rooms/${id}`;
    document.getElementById('deactivateReason').value = '';
    
    const modal = new bootstrap.Modal(document.getElementById('deactivateModal'));
    modal.show();
}
</script>
@endpush
