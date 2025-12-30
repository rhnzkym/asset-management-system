<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\SoftDeleteTrait;

class Category extends Model
{
    use SoftDeleteTrait;

    protected $table = 'categories';

    protected $fillable = ['cat_name', 'cat_code', 'is_active'];

    public function items()
    {
        return $this->hasMany(Item::class, 'cat_id');
    }

    /**
     * Override cascading soft delete - when category is deleted, soft delete all items
     */
    public function cascadeSoftDelete($reason = null)
    {
        // First soft delete the category
        $this->softDelete($reason);

        // Then soft delete all associated items
        $this->items()->withTrashed()->where('items.is_active', true)->each(function ($item) use ($reason) {
            $item->softDelete("Category '{$this->cat_name}' was deleted");
        });
    }

    /**
     * Override cascading force delete - force delete all associated items first
     */
    public function cascadeForceDelete($reason = null)
    {
        // Force delete all associated items (which will handle their own cascading)
        $items = $this->items()->withTrashed()->get();
        foreach ($items as $item) {
            $item->forceDelete("Category '{$this->cat_name}' was permanently deleted");
        }
    }

    /**
     * Override cascading restore - when category is restored, optionally restore items
     */
    public function cascadeRestore($reason = null)
    {
        $this->restore($reason);

        // Note: We don't automatically restore items when restoring category
        // This should be done manually by admin to avoid unintended restores
    }
}
