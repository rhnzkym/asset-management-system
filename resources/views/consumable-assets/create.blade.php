@extends('layouts.app')

@section('content')
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Tambah Aset Habis Pakai</h1>
        <a href="{{ route('consumable-assets.index') }}" class="btn btn-sm btn-secondary shadow-sm">
            <i class="fas fa-arrow-left fa-sm text-white-50"></i> Kembali
        </a>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Form Tambah Aset Habis Pakai</h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('consumable-assets.store') }}" method="POST">
                        @csrf
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="nama_barang" class="form-label">Nama Barang <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('nama_barang') is-invalid @enderror" 
                                           id="nama_barang" name="nama_barang" value="{{ old('nama_barang') }}" 
                                           placeholder="Contoh: Spidol, Kertas A4, Tinta Printer" required>
                                    @error('nama_barang')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="kode_barang" class="form-label">Kode Barang <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('kode_barang') is-invalid @enderror" 
                                           id="kode_barang" name="kode_barang" value="{{ old('kode_barang', $nextCode) }}" 
                                           placeholder="Format: HBSP-001" required>
                                    @error('kode_barang')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">Kode otomatis: {{ $nextCode }}</small>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="satuan" class="form-label">Satuan <span class="text-danger">*</span></label>
                                    <select class="form-control @error('satuan') is-invalid @enderror" id="satuan" name="satuan" required>
                                        <option value="">Pilih Satuan</option>
                                        <option value="pcs" {{ old('satuan') == 'pcs' ? 'selected' : '' }}>pcs</option>
                                        <option value="box" {{ old('satuan') == 'box' ? 'selected' : '' }}>box</option>
                                        <option value="rim" {{ old('satuan') == 'rim' ? 'selected' : '' }}>rim</option>
                                        <option value="pack" {{ old('satuan') == 'pack' ? 'selected' : '' }}>pack</option>
                                        <option value="botol" {{ old('satuan') == 'botol' ? 'selected' : '' }}>botol</option>
                                        <option value="tube" {{ old('satuan') == 'tube' ? 'selected' : '' }}>tube</option>
                                        <option value="roll" {{ old('satuan') == 'roll' ? 'selected' : '' }}>roll</option>
                                        <option value="lembar" {{ old('satuan') == 'lembar' ? 'selected' : '' }}>lembar</option>
                                        <option value="kg" {{ old('satuan') == 'kg' ? 'selected' : '' }}>kg</option>
                                        <option value="liter" {{ old('satuan') == 'liter' ? 'selected' : '' }}>liter</option>
                                    </select>
                                    @error('satuan')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="stok_awal" class="form-label">Stok Awal <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control @error('stok_awal') is-invalid @enderror" 
                                           id="stok_awal" name="stok_awal" value="{{ old('stok_awal', 0) }}" 
                                           min="0" placeholder="Contoh: 100" required>
                                    @error('stok_awal')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">Jumlah stok saat pertama kali ditambahkan</small>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="minimum_stok" class="form-label">Minimum Stok <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control @error('minimum_stok') is-invalid @enderror" 
                                           id="minimum_stok" name="minimum_stok" value="{{ old('minimum_stok', 0) }}" 
                                           min="0" placeholder="Contoh: 10" required>
                                    @error('minimum_stok')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">Batas minimum stok (peringatan kritis)</small>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="reorder_point" class="form-label">Reorder Point <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control @error('reorder_point') is-invalid @enderror" 
                                           id="reorder_point" name="reorder_point" value="{{ old('reorder_point', 0) }}" 
                                           min="0" placeholder="Contoh: 20" required>
                                    @error('reorder_point')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">Titik pemesanan ulang (peringatan rendah)</small>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="deskripsi" class="form-label">Deskripsi</label>
                            <textarea class="form-control @error('deskripsi') is-invalid @enderror" 
                                      id="deskripsi" name="deskripsi" rows="3" 
                                      placeholder="Deskripsi tambahan tentang barang (opsional)">{{ old('deskripsi') }}</textarea>
                            @error('deskripsi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <div class="d-flex justify-content-between">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save"></i> Simpan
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
                    <h6 class="m-0 font-weight-bold text-info">Panduan Pengisian</h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <h6 class="text-primary">Nama Barang</h6>
                        <p class="small text-muted">Masukkan nama barang yang jelas dan mudah diidentifikasi. Contoh: Spidol Hitam, Kertas A4 80gsm, Tinta Printer Canon.</p>
                    </div>
                    
                    <div class="mb-3">
                        <h6 class="text-primary">Kode Barang</h6>
                        <p class="small text-muted">Kode unik untuk setiap barang dengan format HBSP-XXX. Sistem akan memberikan kode otomatis, tapi Anda bisa mengubahnya.</p>
                    </div>
                    
                    <div class="mb-3">
                        <h6 class="text-primary">Satuan</h6>
                        <p class="small text-muted">Pilih satuan yang sesuai dengan cara barang tersebut dihitung atau digunakan.</p>
                    </div>
                    
                    <div class="mb-3">
                        <h6 class="text-primary">Stok Awal</h6>
                        <p class="small text-muted">Jumlah barang yang tersedia saat pertama kali ditambahkan ke sistem. Stok ini akan menjadi dasar perhitungan stok saat ini.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Auto-generate kode barang based on nama barang
    const namaBarangInput = document.getElementById('nama_barang');
    const kodeBarangInput = document.getElementById('kode_barang');
    
    namaBarangInput.addEventListener('input', function() {
        if (!kodeBarangInput.value || kodeBarangInput.value === '{{ $nextCode }}') {
            // Only auto-generate if field is empty or has the default value
            const nama = this.value.trim();
            if (nama) {
                // Keep the default format but user can modify
                kodeBarangInput.placeholder = 'Akan diisi otomatis: {{ $nextCode }}';
            }
        }
    });

    // Validate stok_awal
    const stokAwalInput = document.getElementById('stok_awal');
    stokAwalInput.addEventListener('input', function() {
        if (this.value < 0) {
            this.value = 0;
        }
    });
});
</script>
@endpush
