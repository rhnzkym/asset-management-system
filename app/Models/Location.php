<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\SoftDeleteTrait;

class Location extends Model
{
    use SoftDeleteTrait;

    protected $table = 'locations';

    protected $fillable = ['name', 'address', 'area', 'photo', 'is_active'];

    public function rooms()
    {
        return $this->hasMany(Room::class, 'location_id');
    }

    /**
     * Get total occupied area by active rooms
     */
    public function getOccupiedAreaAttribute()
    {
        return $this->rooms()->where('is_active', true)->sum('area');
    }

    /**
     * Get available area (total area - occupied area)
     */
    public function getAvailableAreaAttribute()
    {
        return $this->area - $this->occupied_area;
    }

    /**
     * Get percentage of area occupied
     */
    public function getOccupancyPercentageAttribute()
    {
        if ($this->area <= 0) {
            return 0;
        }
        return ($this->occupied_area / $this->area) * 100;
    }

    /**
     * Override cascading soft delete - when location is deleted, soft delete all rooms and their items
     */
    public function cascadeSoftDelete($reason = null)
    {
        // First soft delete the location
        $this->softDelete($reason);

        // Then cascade to all rooms in this location
        $this->rooms()->withTrashed()->where('rooms.is_active', true)->each(function ($room) use ($reason) {
            $room->cascadeSoftDelete("Location '{$this->name}' was deleted");
        });
    }

    /**
     * Override cascading restore - when location is restored, optionally restore rooms
     */
    public function cascadeRestore($reason = null)
    {
        $this->restore($reason);

        // Note: We don't automatically restore rooms when restoring location
        // This should be done manually by admin to avoid unintended restores
    }

    /**
     * Override cascading force delete - force delete all rooms and their items first
     */
    public function cascadeForceDelete($reason = null)
    {
        // Force delete all rooms in this location (which will handle their own cascading)
        $rooms = $this->rooms()->withTrashed()->get();
        foreach ($rooms as $room) {
            $room->forceDelete("Location '{$this->name}' was permanently deleted");
        }
    }
}
