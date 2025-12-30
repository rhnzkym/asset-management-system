<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Item;
use App\Models\Room;
use App\Models\Category;
use App\Models\Location;
use App\Models\ConsumableAsset;
use App\Models\AuditLog;

class TrashController extends Controller
{
    public function __construct()
    {
        // Apply authentication and role-based middleware for super_admin
        $this->middleware(['auth', 'role:super_admin']);
    }

    /**
     * Display the trash page with all soft-deleted items
     */
    public function index()
    {
        // Get only 5 most recent soft-deleted items by category
        $trashedItems = Item::onlyTrashed()->with(['category', 'room.location'])
            ->orderBy('updated_at', 'desc')
            ->take(5)
            ->get();
        $trashedRooms = Room::onlyTrashed()->with(['location', 'items'])
            ->orderBy('updated_at', 'desc')
            ->take(5)
            ->get();
        $trashedCategories = Category::onlyTrashed()->with(['items'])
            ->orderBy('updated_at', 'desc')
            ->take(5)
            ->get();
        $trashedLocations = Location::onlyTrashed()->with(['rooms'])
            ->orderBy('updated_at', 'desc')
            ->take(5)
            ->get();
        $trashedConsumableAssets = ConsumableAsset::onlyTrashed()
            ->orderBy('updated_at', 'desc')
            ->take(5)
            ->get();

        // Get counts for "Lihat Semua" links
        $itemsCount = Item::onlyTrashed()->count();
        $roomsCount = Room::onlyTrashed()->count();
        $categoriesCount = Category::onlyTrashed()->count();
        $locationsCount = Location::onlyTrashed()->count();
        $consumableAssetsCount = ConsumableAsset::onlyTrashed()->count();

        // Get recent audit logs with pagination (5 items per page)
        $recentLogs = AuditLog::with('user')
            ->whereIn('action', ['soft_delete', 'restore'])
            ->orderBy('created_at', 'desc')
            ->paginate(5, ['*'], 'logs_page');

        return view('pages.trash.index', compact(
            'trashedItems',
            'trashedRooms',
            'trashedCategories',
            'trashedLocations',
            'trashedConsumableAssets',
            'itemsCount',
            'roomsCount',
            'categoriesCount',
            'locationsCount',
            'consumableAssetsCount',
            'recentLogs'
        ));
    }

    /**
     * Restore an item from trash
     */
    public function restore(Request $request)
    {
        $request->validate([
            'type' => 'required|in:item,room,category,location,consumable_asset',
            'id' => 'required|integer',
            'reason' => 'nullable|string|max:500'
        ]);

        $model = $this->getModel($request->type, $request->id);

        if (!$model) {
            return response()->json(['error' => 'Item not found'], 404);
        }

        $model->restore($request->reason);

        return response()->json([
            'success' => true,
            'message' => ucfirst($request->type) . ' restored successfully'
        ]);
    }

    /**
     * Show all trashed items by type
     */
    public function showByType(Request $request, $type)
    {
        $validTypes = ['items', 'rooms', 'categories', 'locations', 'consumable-assets'];
        
        if (!in_array($type, $validTypes)) {
            abort(404);
        }

        $data = [];
        
        switch($type) {
            case 'items':
                $data['items'] = Item::onlyTrashed()->with(['category', 'room.location'])
                    ->orderBy('updated_at', 'desc')
                    ->paginate(20);
                $data['title'] = 'Aset Tetap';
                break;
            case 'rooms':
                $data['items'] = Room::onlyTrashed()->with(['location', 'items'])
                    ->orderBy('updated_at', 'desc')
                    ->paginate(20);
                $data['title'] = 'Ruangan';
                break;
            case 'categories':
                $data['items'] = Category::onlyTrashed()->with(['items'])
                    ->orderBy('updated_at', 'desc')
                    ->paginate(20);
                $data['title'] = 'Kategori';
                break;
            case 'locations':
                $data['items'] = Location::onlyTrashed()->with(['rooms'])
                    ->orderBy('updated_at', 'desc')
                    ->paginate(20);
                $data['title'] = 'Lokasi';
                break;
            case 'consumable-assets':
                $data['items'] = ConsumableAsset::onlyTrashed()
                    ->orderBy('updated_at', 'desc')
                    ->paginate(20);
                $data['title'] = 'Aset Habis Pakai';
                break;
        }

        $data['type'] = $type;
        
        return view('pages.trash.show-by-type', $data);
    }

    /**
     * Bulk restore multiple items
     */
    public function bulkRestore(Request $request)
    {
        $request->validate([
            'items' => 'required|array',
            'items.*.type' => 'required|in:item,room,category,location',
            'items.*.id' => 'required|integer',
            'reason' => 'nullable|string|max:500'
        ]);

        $restored = 0;
        $errors = [];

        foreach ($request->items as $item) {
            try {
                $model = $this->getModel($item['type'], $item['id']);
                if ($model) {
                    $model->restore($request->reason);
                    $restored++;
                } else {
                    $errors[] = "Item {$item['type']}:{$item['id']} not found";
                }
            } catch (\Exception $e) {
                $errors[] = "Error restoring {$item['type']}:{$item['id']} - " . $e->getMessage();
            }
        }

        return response()->json([
            'success' => true,
            'message' => "$restored items restored successfully",
            'errors' => $errors
        ]);
    }

    /**
     * Get audit logs for the trash page
     */
    public function auditLogs(Request $request)
    {
        $query = AuditLog::with('user')
            ->whereIn('action', ['soft_delete', 'restore', 'permanent_delete'])
            ->orderBy('created_at', 'desc');

        if ($request->filled('type')) {
            $query->where('model_type', ucfirst($request->type));
        }

        if ($request->filled('action')) {
            $query->where('action', $request->action);
        }

        $logs = $query->paginate(20);

        return response()->json($logs);
    }

    /**
     * Helper method to get model instance
     */
    private function getModel($type, $id)
    {
        switch ($type) {
            case 'item':
                return Item::onlyTrashed()->find($id);
            case 'room':
                return Room::onlyTrashed()->find($id);
            case 'category':
                return Category::onlyTrashed()->find($id);
            case 'location':
                return Location::onlyTrashed()->find($id);
            case 'consumable_asset':
                return ConsumableAsset::onlyTrashed()->find($id);
            default:
                return null;
        }
    }

    /**
     * Helper method to get model name
     */
    private function getModelName($model)
    {
        switch (class_basename($model)) {
            case 'Item':
                return $model->item_name;
            case 'Room':
                return $model->name;
            case 'Category':
                return $model->cat_name;
            case 'Location':
                return $model->name;
            case 'ConsumableAsset':
                return $model->nama_barang;
            default:
                return 'Unknown';
        }
    }


}
