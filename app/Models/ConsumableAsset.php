<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\SoftDeleteTrait;

class ConsumableAsset extends Model
{
    use SoftDeleteTrait;

    protected $table = 'consumable_assets';

    protected $fillable = [
        'nama_barang',
        'kode_barang',
        'satuan',
        'stok_awal',
        'stok_saat_ini',
        'minimum_stok',
        'reorder_point',
        'deskripsi',
        'is_active'
    ];

    protected $casts = [
        'stok_awal' => 'integer',
        'stok_saat_ini' => 'integer',
        'minimum_stok' => 'integer',
        'reorder_point' => 'integer',
        'is_active' => 'boolean',
    ];

    /**
     * Relationship with stock transactions
     */
    public function stockTransactions()
    {
        return $this->hasMany(StockTransaction::class);
    }

    /**
     * Relationship with stock plannings
     */
    public function stockPlannings()
    {
        return $this->hasMany(StockPlanning::class);
    }

    /**
     * Get stock in transactions
     */
    public function stockInTransactions()
    {
        return $this->hasMany(StockTransaction::class)->where('transaction_type', 'in');
    }

    /**
     * Get stock out transactions
     */
    public function stockOutTransactions()
    {
        return $this->hasMany(StockTransaction::class)->where('transaction_type', 'out');
    }

    /**
     * Calculate current stock based on transactions
     */
    public function calculateCurrentStock()
    {
        $stockIn = $this->stockInTransactions()->sum('quantity');
        $stockOut = $this->stockOutTransactions()->sum('quantity');

        return $this->stok_awal + $stockIn - $stockOut;
    }

    /**
     * Update current stock
     */
    public function updateCurrentStock()
    {
        $this->stok_saat_ini = $this->calculateCurrentStock();
        $this->save();
    }

    /**
     * Check if stock is sufficient for withdrawal
     */
    public function hasSufficientStock($quantity)
    {
        return $this->stok_saat_ini >= $quantity;
    }

    /**
     * Check if stock is below minimum threshold
     */
    public function isBelowMinimum()
    {
        return $this->stok_saat_ini <= $this->minimum_stok;
    }

    /**
     * Check if stock needs reordering
     */
    public function needsReorder()
    {
        return $this->stok_saat_ini <= $this->reorder_point;
    }

    /**
     * Get stock status
     */
    public function getStockStatusAttribute()
    {
        if ($this->stok_saat_ini <= $this->minimum_stok) {
            return 'critical';
        } elseif ($this->stok_saat_ini <= $this->reorder_point) {
            return 'low';
        }
        return 'normal';
    }

    /**
     * Get stock status badge color
     */
    public function getStockStatusBadgeAttribute()
    {
        return match($this->stock_status) {
            'critical' => 'danger',
            'low' => 'warning',
            'normal' => 'success',
            default => 'secondary'
        };
    }

    /**
     * Generate next item code
     */
    public static function generateNextCode()
    {
        $lastItem = self::where('kode_barang', 'like', 'HBSP-%')
                       ->orderBy('kode_barang', 'desc')
                       ->first();

        if (!$lastItem) {
            return 'HBSP-001';
        }

        $lastNumber = (int) substr($lastItem->kode_barang, 5);
        $nextNumber = $lastNumber + 1;

        return 'HBSP-' . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);
    }

    /**
     * Override cascading soft delete - consumable assets don't cascade to other models
     */
    public function cascadeSoftDelete($reason = null)
    {
        $this->softDelete($reason);
    }

    /**
     * Override cascading force delete - delete related stock transactions first
     */
    public function cascadeForceDelete($reason = null)
    {
        // Delete all related stock transactions first to avoid foreign key constraint violations
        $this->stockTransactions()->delete();
    }
}
