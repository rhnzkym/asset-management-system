<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class AuditLog extends Model
{
    protected $fillable = [
        'action',
        'model_type',
        'model_id',
        'model_name',
        'model_data',
        'user_id',
        'user_name',
        'reason',
        'additional_data'
    ];

    protected $casts = [
        'model_data' => 'array',
        'additional_data' => 'array',
    ];

    // Relationship to user
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Static method to log actions
    public static function logAction($action, $model, $reason = null, $additionalData = null)
    {
        $user = Auth::user();

        return self::create([
            'action' => $action,
            'model_type' => class_basename($model),
            'model_id' => $model->id,
            'model_name' => self::getModelName($model),
            'model_data' => $model->toArray(),
            'user_id' => $user ? $user->id : null,
            'user_name' => $user ? $user->nama : 'System',
            'reason' => $reason,
            'additional_data' => $additionalData
        ]);
    }

    // Helper method to get model name
    private static function getModelName($model)
    {
        switch (class_basename($model)) {
            case 'Item':
                return $model->item_name ?? 'Unknown Item';
            case 'Room':
                return $model->name ?? 'Unknown Room';
            case 'Category':
                return $model->cat_name ?? 'Unknown Category';
            case 'Location':
                return $model->name ?? 'Unknown Location';
            default:
                return 'Unknown';
        }
    }

    // Scope for filtering by action
    public function scopeByAction($query, $action)
    {
        return $query->where('action', $action);
    }

    // Scope for filtering by model type
    public function scopeByModelType($query, $modelType)
    {
        return $query->where('model_type', $modelType);
    }

    // Scope for recent logs
    public function scopeRecent($query, $days = 30)
    {
        return $query->where('created_at', '>=', now()->subDays($days));
    }
}
