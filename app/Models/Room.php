<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\RoomLoan;
use App\Traits\SoftDeleteTrait;

class Room extends Model
{
    use SoftDeleteTrait;

    protected $table = 'rooms';

    protected $fillable = ['name', 'location_id', 'length', 'width', 'area', 'photo', 'status', 'is_active'];

    public function location()
    {
        return $this->belongsTo(Location::class, 'location_id');
    }

    public function items()
    {
        return $this->hasMany(Item::class, 'room_id');
    }

    public function roomLoans()
    {
        return $this->hasMany(RoomLoan::class, 'room_id');
    }

    /**
     * Override cascading soft delete - when room is deleted, soft delete all items in the room
     */
    public function cascadeSoftDelete($reason = null)
    {
        // First soft delete the room
        $this->softDelete($reason);

        // Then soft delete all items in this room
        $this->items()->withTrashed()->where('items.is_active', true)->each(function ($item) use ($reason) {
            $item->softDelete("Room '{$this->name}' was deleted");
        });
    }

    /**
     * Override cascading restore - when room is restored, optionally restore items
     */
    public function cascadeRestore($reason = null)
    {
        $this->restore($reason);

        // Note: We don't automatically restore items when restoring room
        // This should be done manually by admin to avoid unintended restores
    }

    /**
     * Override cascading force delete - force delete all items in the room first
     */
    public function cascadeForceDelete($reason = null)
    {
        // Force delete all items in this room (which will handle their own cascading)
        $items = $this->items()->withTrashed()->get();
        foreach ($items as $item) {
            $item->forceDelete("Room '{$this->name}' was permanently deleted");
        }
    }
}
