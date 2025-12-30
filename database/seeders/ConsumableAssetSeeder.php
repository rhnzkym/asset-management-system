<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ConsumableAsset;
use App\Models\StockTransaction;
use Illuminate\Support\Facades\Auth;

class ConsumableAssetSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            // Alat Tulis Kantor (ATK)
            ['nama' => 'Pulpen Hitam', 'satuan' => 'pcs'],
            ['nama' => 'Pulpen Biru', 'satuan' => 'pcs'],
            ['nama' => 'Pulpen Merah', 'satuan' => 'pcs'],
            ['nama' => 'Pensil 2B', 'satuan' => 'pcs'],
            ['nama' => 'Pensil HB', 'satuan' => 'pcs'],
            ['nama' => 'Penghapus Kecil', 'satuan' => 'pcs'],
            ['nama' => 'Penghapus Besar', 'satuan' => 'pcs'],
            ['nama' => 'Rautan Pensil', 'satuan' => 'pcs'],
            ['nama' => 'Spidol Hitam', 'satuan' => 'pcs'],
            ['nama' => 'Spidol Biru', 'satuan' => 'pcs'],
            ['nama' => 'Spidol Merah', 'satuan' => 'pcs'],
            ['nama' => 'Spidol Hijau', 'satuan' => 'pcs'],
            ['nama' => 'Highlighter Kuning', 'satuan' => 'pcs'],
            ['nama' => 'Highlighter Pink', 'satuan' => 'pcs'],
            ['nama' => 'Highlighter Hijau', 'satuan' => 'pcs'],
            ['nama' => 'Correction Pen', 'satuan' => 'pcs'],
            ['nama' => 'Correction Tape', 'satuan' => 'pcs'],
            ['nama' => 'Lem Kertas', 'satuan' => 'pcs'],
            ['nama' => 'Lem Stick', 'satuan' => 'pcs'],
            ['nama' => 'Gunting Kecil', 'satuan' => 'pcs'],
            
            // Kertas dan Buku
            ['nama' => 'Kertas HVS A4 70gr', 'satuan' => 'rim'],
            ['nama' => 'Kertas HVS A4 80gr', 'satuan' => 'rim'],
            ['nama' => 'Kertas HVS F4 70gr', 'satuan' => 'rim'],
            ['nama' => 'Kertas HVS F4 80gr', 'satuan' => 'rim'],
            ['nama' => 'Kertas A3', 'satuan' => 'rim'],
            ['nama' => 'Kertas Foto A4', 'satuan' => 'pak'],
            ['nama' => 'Kertas Buffalo Warna', 'satuan' => 'pak'],
            ['nama' => 'Buku Tulis 58 Lembar', 'satuan' => 'pcs'],
            ['nama' => 'Buku Folio Bergaris', 'satuan' => 'pcs'],
            ['nama' => 'Buku Gambar A3', 'satuan' => 'pcs'],
            
            // Perlengkapan Filing
            ['nama' => 'Map Plastik', 'satuan' => 'pcs'],
            ['nama' => 'Map Kertas', 'satuan' => 'pcs'],
            ['nama' => 'Stopmap Folio', 'satuan' => 'pcs'],
            ['nama' => 'Ordner Besar', 'satuan' => 'pcs'],
            ['nama' => 'Ordner Kecil', 'satuan' => 'pcs'],
            ['nama' => 'Box File', 'satuan' => 'pcs'],
            ['nama' => 'Amplop Putih Kecil', 'satuan' => 'pak'],
            ['nama' => 'Amplop Putih Besar', 'satuan' => 'pak'],
            ['nama' => 'Amplop Coklat A4', 'satuan' => 'pak'],
            ['nama' => 'Amplop Coklat F4', 'satuan' => 'pak'],
            
            // Stapler dan Aksesoris
            ['nama' => 'Stapler Kecil', 'satuan' => 'pcs'],
            ['nama' => 'Stapler Besar', 'satuan' => 'pcs'],
            ['nama' => 'Isi Staples No.10', 'satuan' => 'box'],
            ['nama' => 'Isi Staples No.3', 'satuan' => 'box'],
            ['nama' => 'Pembuka Staples', 'satuan' => 'pcs'],
            ['nama' => 'Perforator 2 Lubang', 'satuan' => 'pcs'],
            ['nama' => 'Paper Clip Kecil', 'satuan' => 'box'],
            ['nama' => 'Paper Clip Besar', 'satuan' => 'box'],
            ['nama' => 'Binder Clip Kecil', 'satuan' => 'box'],
            ['nama' => 'Binder Clip Besar', 'satuan' => 'box'],
            
            // Perlengkapan Kebersihan
            ['nama' => 'Sabun Cuci Tangan', 'satuan' => 'liter'],
            ['nama' => 'Hand Sanitizer', 'satuan' => 'liter'],
            ['nama' => 'Tisu Wajah', 'satuan' => 'box'],
            ['nama' => 'Tisu Toilet', 'satuan' => 'roll'],
            ['nama' => 'Tisu Basah', 'satuan' => 'pak'],
            ['nama' => 'Cairan Pembersih Lantai', 'satuan' => 'liter'],
            ['nama' => 'Cairan Pembersih Kaca', 'satuan' => 'botol'],
            ['nama' => 'Karbol', 'satuan' => 'liter'],
            ['nama' => 'Pewangi Ruangan', 'satuan' => 'botol'],
            ['nama' => 'Kantong Sampah Kecil', 'satuan' => 'pak'],
            
            // Perlengkapan Komputer
            ['nama' => 'Tinta Printer Hitam', 'satuan' => 'botol'],
            ['nama' => 'Tinta Printer Warna', 'satuan' => 'set'],
            ['nama' => 'Cartridge HP 680 Black', 'satuan' => 'pcs'],
            ['nama' => 'Cartridge HP 680 Color', 'satuan' => 'pcs'],
            ['nama' => 'Toner Printer Laser', 'satuan' => 'pcs'],
            ['nama' => 'Mouse Pad', 'satuan' => 'pcs'],
            ['nama' => 'Kabel USB Type-C', 'satuan' => 'pcs'],
            ['nama' => 'Kabel USB Micro', 'satuan' => 'pcs'],
            ['nama' => 'Flash Disk 8GB', 'satuan' => 'pcs'],
            ['nama' => 'Flash Disk 16GB', 'satuan' => 'pcs'],
            
            // Perlengkapan Laboratorium
            ['nama' => 'Sarung Tangan Latex', 'satuan' => 'box'],
            ['nama' => 'Masker Medis', 'satuan' => 'box'],
            ['nama' => 'Kapas', 'satuan' => 'pak'],
            ['nama' => 'Alkohol 70%', 'satuan' => 'liter'],
            ['nama' => 'Aquades', 'satuan' => 'liter'],
            ['nama' => 'Tabung Reaksi', 'satuan' => 'box'],
            ['nama' => 'Pipet Tetes', 'satuan' => 'pak'],
            ['nama' => 'Kertas Lakmus', 'satuan' => 'pak'],
            ['nama' => 'Gelas Ukur 100ml', 'satuan' => 'pcs'],
            ['nama' => 'Gelas Ukur 250ml', 'satuan' => 'pcs'],
            
            // Perlengkapan Listrik
            ['nama' => 'Baterai AA', 'satuan' => 'pak'],
            ['nama' => 'Baterai AAA', 'satuan' => 'pak'],
            ['nama' => 'Lampu LED 10W', 'satuan' => 'pcs'],
            ['nama' => 'Lampu LED 15W', 'satuan' => 'pcs'],
            ['nama' => 'Stop Kontak Portable', 'satuan' => 'pcs'],
            ['nama' => 'Kabel Roll 10M', 'satuan' => 'pcs'],
            ['nama' => 'Isolasi Listrik', 'satuan' => 'roll'],
            ['nama' => 'Fuse/Sekring', 'satuan' => 'pak'],
            ['nama' => 'Terminal Kabel', 'satuan' => 'pak'],
            ['nama' => 'Switch Lampu', 'satuan' => 'pcs'],
        ];

        // Get max code number from existing data (including soft deleted)
        $lastItem = ConsumableAsset::withoutGlobalScopes()
                       ->where('kode_barang', 'like', 'HBSP-%')
                       ->orderByRaw('CAST(SUBSTRING(kode_barang, 6) AS UNSIGNED) DESC')
                       ->first();
        
        $startNumber = 1;
        if ($lastItem) {
            $startNumber = (int) substr($lastItem->kode_barang, 5) + 1;
        }

        foreach ($items as $index => $item) {
            $stokAwal = rand(20, 200);
            $minimumStok = rand(5, 20);
            $reorderPoint = $minimumStok + rand(5, 15);
            $codeNumber = $startNumber + $index;
            
            $asset = ConsumableAsset::create([
                'nama_barang' => $item['nama'],
                'kode_barang' => 'HBSP-' . str_pad($codeNumber, 3, '0', STR_PAD_LEFT),
                'satuan' => $item['satuan'],
                'stok_awal' => $stokAwal,
                'stok_saat_ini' => $stokAwal,
                'minimum_stok' => $minimumStok,
                'reorder_point' => $reorderPoint,
                'deskripsi' => 'Barang habis pakai: ' . $item['nama'],
                'is_active' => true,
            ]);

            // Create initial stock transaction
            StockTransaction::create([
                'consumable_asset_id' => $asset->id,
                'transaction_type' => 'in',
                'quantity' => $stokAwal,
                'transaction_date' => now()->toDateString(),
                'notes' => 'Stok awal saat pembuatan item',
                'stock_before' => 0,
                'stock_after' => $stokAwal,
                'user_id' => 1
            ]);
        }
    }
}
