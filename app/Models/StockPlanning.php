<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class StockPlanning extends Model
{
    use HasFactory;

    protected $table = 'stock_plannings';

    protected $fillable = [
        'consumable_asset_id',
        'quantity_planned',
        'planned_date',
        'status',
        'estimated_price',
        'supplier',
        'notes',
        'created_by',
        'approved_by',
        'approved_at'
    ];

    protected $casts = [
        'quantity_planned' => 'integer',
        'planned_date' => 'date',
        'estimated_price' => 'decimal:2',
        'approved_at' => 'datetime',
    ];

    /**
     * Relationship with consumable asset
     */
    public function consumableAsset()
    {
        return $this->belongsTo(ConsumableAsset::class);
    }

    /**
     * Relationship with user who created the planning
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Relationship with user who approved the planning
     */
    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }



    /**
     * Scope for approved plannings
     */
    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    /**
     * Get status badge color
     */
    public function getStatusBadgeAttribute()
    {
        return match($this->status) {
            'approved' => 'info',
            'ordered' => 'primary',
            'received' => 'success',
            'cancelled' => 'danger',
            default => 'secondary'
        };
    }

    /**
     * Get formatted status
     */
    public function getFormattedStatusAttribute()
    {
        return match($this->status) {
            'approved' => 'Direncanakan',
            'ordered' => 'Sudah Dipesan',
            'received' => 'Sudah Diterima',
            'cancelled' => 'Dibatalkan',
            default => $this->status
        };
    }
}
