<?php

namespace App\Traits;

use App\Models\AuditLog;
use Illuminate\Database\Eloquent\Builder;

trait SoftDeleteTrait
{
    /**
     * Boot the soft delete trait for a model.
     */
    public static function bootSoftDeleteTrait()
    {
        // Add global scope to filter out inactive records
        static::addGlobalScope('active', function (Builder $builder) {
            $table = $builder->getModel()->getTable();
            $builder->where($table . '.is_active', true);
        });
    }

    /**
     * Soft delete the model instance.
     */
    public function softDelete($reason = null)
    {
        $this->is_active = false;
        $this->save();

        // Log the soft delete action
        AuditLog::logAction('soft_delete', $this, $reason);

        return true;
    }

    /**
     * Restore the soft deleted model instance.
     */
    public function restore($reason = null)
    {
        $this->is_active = true;
        $this->save();

        // Log the restore action
        AuditLog::logAction('restore', $this, $reason);

        return true;
    }

    /**
     * Permanently delete the model instance.
     */
    public function forceDelete($reason = null)
    {
        try {
            // Log the permanent delete action before deletion
            AuditLog::logAction('permanent_delete', $this, $reason);

            // Handle cascading deletes for specific models
            $this->cascadeForceDelete($reason);

            // Actually delete the record from database (bypass global scopes)
            $result = $this->newQueryWithoutScopes()->where($this->getKeyName(), $this->getKey())->delete();

            return $result;

        } catch (\Exception $e) {
            \Log::error('Force delete error:', [
                'model' => get_class($this),
                'id' => $this->getKey(),
                'message' => $e->getMessage()
            ]);
            throw $e;
        }
    }

    /**
     * Handle cascading force deletes for related models.
     * This method should be overridden in each model to define specific cascading behavior.
     */
    public function cascadeForceDelete($reason = null)
    {
        // Default implementation - no cascading
        // Override this method in specific models to handle their relationships
    }

    /**
     * Determine if the model instance is soft deleted.
     */
    public function isSoftDeleted()
    {
        return !$this->is_active;
    }

    /**
     * Scope to include soft deleted records.
     */
    public function scopeWithTrashed($query)
    {
        return $query->withoutGlobalScope('active');
    }

    /**
     * Scope to get only soft deleted records.
     */
    public function scopeOnlyTrashed($query)
    {
        $table = $this->getTable();
        return $query->withoutGlobalScope('active')->where($table . '.is_active', false);
    }

    /**
     * Scope to get only active records (explicit).
     */
    public function scopeActive($query)
    {
        $table = $this->getTable();
        return $query->where($table . '.is_active', true);
    }

    /**
     * Cascading soft delete for related models.
     */
    public function cascadeSoftDelete($reason = null)
    {
        // This method should be overridden in each model to define cascading behavior
        $this->softDelete($reason);
    }

    /**
     * Cascading restore for related models.
     */
    public function cascadeRestore($reason = null)
    {
        // This method should be overridden in each model to define cascading behavior
        $this->restore($reason);
    }
}
