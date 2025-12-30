@extends('layouts.app')

@section('content')
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Edit Aset Habis Pakai</h1>
        <a href="{{ route('consumable-assets.index') }}" class="btn btn-sm btn-secondary shadow-sm">
            <i class="fas fa-arrow-left fa-sm text-white-50"></i> Kembali
        </a>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Form Edit Aset Habis Pakai</h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('consumable-assets.update', $consumableAsset->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="nama_barang" class="form-label">Nama Barang <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('nama_barang') is-invalid @enderror" 
                                           id="nama_barang" name="nama_barang" value="{{ old('nama_barang', $consumableAsset->nama_barang) }}" 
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
                                           id="kode_barang" name="kode_barang" value="{{ old('kode_barang', $consumableAsset->kode_barang) }}" 
                                           placeholder="Format: HBSP-001" required>
                                    @error('kode_barang')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="satuan" class="form-label">Satuan <span class="text-danger">*</span></label>
                                    <select class="form-control @error('satuan') is-invalid @enderror" id="satuan" name="satuan" required>
                                        <option value="">Pilih Satuan</option>
                                        <option value="pcs" {{ old('satuan', $consumableAsset->satuan) == 'pcs' ? 'selected' : '' }}>pcs</option>
                                        <option value="box" {{ old('satuan', $consumableAsset->satuan) == 'box' ? 'selected' : '' }}>box</option>
                                        <option value="rim" {{ old('satuan', $consumableAsset->satuan) == 'rim' ? 'selected' : '' }}>rim</option>
                                        <option value="pack" {{ old('satuan', $consumableAsset->satuan) == 'pack' ? 'selected' : '' }}>pack</option>
                                        <option value="botol" {{ old('satuan', $consumableAsset->satuan) == 'botol' ? 'selected' : '' }}>botol</option>
                                        <option value="tube" {{ old('satuan', $consumableAsset->satuan) == 'tube' ? 'selected' : '' }}>tube</option>
                                        <option value="roll" {{ old('satuan', $consumableAsset->satuan) == 'roll' ? 'selected' : '' }}>roll</option>
                                        <option value="lembar" {{ old('satuan', $consumableAsset->satuan) == 'lembar' ? 'selected' : '' }}>lembar</option>
                                        <option value="kg" {{ old('satuan', $consumableAsset->satuan) == 'kg' ? 'selected' : '' }}>kg</option>
                                        <option value="liter" {{ old('satuan', $consumableAsset->satuan) == 'liter' ? 'selected' : '' }}>liter</option>
                                    </select>
                                    @error('satuan')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="minimum_stok" class="form-label">Minimum Stok <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control @error('minimum_stok') is-invalid @enderror" 
                                           id="minimum_stok" name="minimum_stok" value="{{ old('minimum_stok', $consumableAsset->minimum_stok) }}" 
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
                                           id="reorder_point" name="reorder_point" value="{{ old('reorder_point', $consumableAsset->reorder_point) }}" 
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
                                      placeholder="Deskripsi tambahan tentang barang (opsional)">{{ old('deskripsi', $consumableAsset->deskripsi) }}</textarea>
                            @error('deskripsi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <div class="d-flex justify-content-between">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save"></i> Update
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
                    <h6 class="m-0 font-weight-bold text-info">Informasi Stok</h6>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-6">
                            <h4 class="text-primary">{{ number_format($consumableAsset->stok_awal) }}</h4>
                            <small class="text-muted">Stok Awal</small>
                        </div>
                        <div class="col-6">
                            <h4 class="text-{{ $consumableAsset->stok_saat_ini <= 10 ? 'danger' : ($consumableAsset->stok_saat_ini <= 50 ? 'warning' : 'success') }}">
                                {{ number_format($consumableAsset->stok_saat_ini) }}
                            </h4>
                            <small class="text-muted">Stok Saat Ini</small>
                        </div>
                    </div>
                    
                    <hr>
                    
                    <div class="mb-3">
                        <h6 class="text-primary">Catatan Penting</h6>
                        <ul class="small text-muted">
                            <li>Stok awal dan stok saat ini tidak dapat diubah melalui form ini</li>
                            <li>Untuk mengubah stok, gunakan fitur Stok Masuk/Keluar</li>
                            <li>Perubahan nama atau kode barang akan mempengaruhi riwayat transaksi</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="card shadow mt-3">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-warning">Aksi Cepat</h6>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('stock-transactions.stock-in-form') }}?asset={{ $consumableAsset->id }}" class="btn btn-success btn-sm">
                            <i class="fas fa-arrow-down"></i> Tambah Stok
                        </a>
                        @if($consumableAsset->stok_saat_ini > 0)
                        <a href="{{ route('stock-transactions.stock-out-form') }}?asset={{ $consumableAsset->id }}" class="btn btn-warning btn-sm">
                            <i class="fas fa-arrow-up"></i> Kurangi Stok
                        </a>
                        @endif
                        <a href="{{ route('consumable-assets.show', $consumableAsset->id) }}" class="btn btn-info btn-sm">
                            <i class="fas fa-eye"></i> Lihat Detail
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
