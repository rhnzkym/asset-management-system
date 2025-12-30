<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\SoftDeleteTrait;

class Item extends Model
{
    use SoftDeleteTrait;

    protected $table = 'items';

    protected $fillable = ['cat_id', 'room_id', 'item_name', 'conditions', 'qty', 'photo', 'good_qty', 'broken_qty', 'lost_qty', 'is_borrowable', 'is_active'];

    public function category()
    {
        return $this->belongsTo(Category::class, 'cat_id');
    }

    public function room()
    {
        return $this->belongsTo(Room::class, 'room_id');
    }

    public function itemLoans()
    {
        return $this->hasMany(ItemLoan::class, 'item_id');
    }

    /**
     * Override cascading soft delete - items don't cascade to other models
     */
    public function cascadeSoftDelete($reason = null)
    {
        $this->softDelete($reason);
    }

    /**
     * Override cascading force delete - delete related loan records first
     */
    public function cascadeForceDelete($reason = null)
    {
        // Delete all related item loans first to avoid foreign key constraint violations
        $this->itemLoans()->delete();
    }

    /**
     * Override cascading restore - items don't cascade to other models
     */
    public function cascadeRestore($reason = null)
    {
        $this->restore($reason);
    }
}
