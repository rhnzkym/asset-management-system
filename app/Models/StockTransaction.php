<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class StockTransaction extends Model
{
    use HasFactory;

    protected $table = 'stock_transactions';

    protected $fillable = [
        'consumable_asset_id',
        'transaction_type',
        'quantity',
        'transaction_date',
        'recipient_name',
        'purpose',
        'notes',
        'stock_before',
        'stock_after',
        'user_id'
    ];

    protected $casts = [
        'quantity' => 'integer',
        'stock_before' => 'integer',
        'stock_after' => 'integer',
        'transaction_date' => 'date',
    ];

    /**
     * Relationship with consumable asset
     */
    public function consumableAsset()
    {
        return $this->belongsTo(ConsumableAsset::class);
    }

    /**
     * Relationship with user who made the transaction
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Scope for stock in transactions
     */
    public function scopeStockIn($query)
    {
        return $query->where('transaction_type', 'in');
    }

    /**
     * Scope for stock out transactions
     */
    public function scopeStockOut($query)
    {
        return $query->where('transaction_type', 'out');
    }

    /**
     * Scope for transactions by date range
     */
    public function scopeByDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('transaction_date', [$startDate, $endDate]);
    }

    /**
     * Get formatted transaction type
     */
    public function getFormattedTransactionTypeAttribute()
    {
        return $this->transaction_type === 'in' ? 'Stok Masuk' : 'Stok Keluar';
    }

    /**
     * Get transaction description
     */
    public function getTransactionDescriptionAttribute()
    {
        if ($this->transaction_type === 'in') {
            return $this->notes ?: 'Penambahan stok';
        } else {
            $description = 'Penggunaan';
            if ($this->recipient_name) {
                $description .= ' oleh ' . $this->recipient_name;
            }
            if ($this->purpose) {
                $description .= ' untuk ' . $this->purpose;
            }
            return $description;
        }
    }

    /**
     * Create stock transaction and update asset stock
     */
    public static function createTransaction($data)
    {
        $asset = ConsumableAsset::findOrFail($data['consumable_asset_id']);

        // Validate stock for out transactions
        if ($data['transaction_type'] === 'out' && !$asset->hasSufficientStock($data['quantity'])) {
            throw new \Exception('Stok tidak mencukupi. Stok saat ini: ' . $asset->stok_saat_ini);
        }

        $stockBefore = $asset->stok_saat_ini;

        // Calculate stock after transaction
        if ($data['transaction_type'] === 'in') {
            $stockAfter = $stockBefore + $data['quantity'];
        } else {
            $stockAfter = $stockBefore - $data['quantity'];
        }

        // Create transaction record
        $transaction = self::create([
            'consumable_asset_id' => $data['consumable_asset_id'],
            'transaction_type' => $data['transaction_type'],
            'quantity' => $data['quantity'],
            'transaction_date' => $data['transaction_date'],
            'recipient_name' => $data['recipient_name'] ?? null,
            'purpose' => $data['purpose'] ?? null,
            'notes' => $data['notes'] ?? null,
            'stock_before' => $stockBefore,
            'stock_after' => $stockAfter,
            'user_id' => $data['user_id']
        ]);

        // Update asset current stock
        $asset->stok_saat_ini = $stockAfter;
        $asset->save();

        return $transaction;
    }
}
