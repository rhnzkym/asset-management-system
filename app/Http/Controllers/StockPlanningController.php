<?php

namespace App\Http\Controllers;

use App\Models\StockPlanning;
use App\Models\ConsumableAsset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StockPlanningController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:admin,super_admin']);
    }

    /**
     * Display a listing of stock plannings
     */
    public function index(Request $request)
    {
        $query = StockPlanning::with(['consumableAsset', 'creator', 'approver']);

        // Status filter
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Date range filter
        if ($request->filled('date_from')) {
            $query->where('planned_date', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->where('planned_date', '<=', $request->date_to);
        }

        // Search filter
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('consumableAsset', function($q) use ($search) {
                $q->where('nama_barang', 'like', '%' . $search . '%')
                  ->orWhere('kode_barang', 'like', '%' . $search . '%');
            });
        }

        $plannings = $query->orderBy('planned_date', 'desc')
                          ->paginate(10)
                          ->appends($request->query());

        return view('stock-plannings.index', compact('plannings'));
    }

    /**
     * Show the form for creating a new planning
     */
    public function create()
    {
        // Get assets that need reordering
        $assets = ConsumableAsset::where('is_active', true)
                                ->orderBy('nama_barang')
                                ->get();

        return view('stock-plannings.create', compact('assets'));
    }

    /**
     * Store a newly created planning
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'consumable_asset_id' => 'required|exists:consumable_assets,id',
            'quantity_planned' => 'required|integer|min:1',
            'planned_date' => 'required|date',
            'estimated_price' => 'nullable|numeric|min:0',
            'supplier' => 'nullable|string|max:255',
            'notes' => 'nullable|string|max:1000',
        ]);

        $validatedData['created_by'] = Auth::id();
        $validatedData['status'] = 'approved'; // Langsung approved tanpa perlu persetujuan

        StockPlanning::create($validatedData);

        return redirect()->route('stock-plannings.index')
                        ->with('success', 'Rencana pembelian stok berhasil dibuat');
    }

    /**
     * Display the specified planning
     */
    public function show(string $id)
    {
        $planning = StockPlanning::with(['consumableAsset', 'creator', 'approver'])
                                ->findOrFail($id);

        return view('stock-plannings.show', compact('planning'));
    }

    /**
     * Show the form for editing the planning
     */
    public function edit(string $id)
    {
        $planning = StockPlanning::findOrFail($id);

        // Only allow editing if status is approved or ordered
        if (!in_array($planning->status, ['approved', 'ordered'])) {
            return redirect()->route('stock-plannings.index')
                           ->with('error', 'Hanya rencana dengan status approved atau ordered yang dapat diedit');
        }

        $assets = ConsumableAsset::where('is_active', true)
                                ->orderBy('nama_barang')
                                ->get();

        return view('stock-plannings.edit', compact('planning', 'assets'));
    }

    /**
     * Update the specified planning
     */
    public function update(Request $request, string $id)
    {
        $planning = StockPlanning::findOrFail($id);

        // Only allow updating if status is approved or ordered
        if (!in_array($planning->status, ['approved', 'ordered'])) {
            return redirect()->route('stock-plannings.index')
                           ->with('error', 'Hanya rencana dengan status approved atau ordered yang dapat diupdate');
        }

        $validatedData = $request->validate([
            'consumable_asset_id' => 'required|exists:consumable_assets,id',
            'quantity_planned' => 'required|integer|min:1',
            'planned_date' => 'required|date',
            'estimated_price' => 'nullable|numeric|min:0',
            'supplier' => 'nullable|string|max:255',
            'notes' => 'nullable|string|max:1000',
        ]);

        $planning->update($validatedData);

        return redirect()->route('stock-plannings.index')
                        ->with('success', 'Rencana pembelian stok berhasil diperbarui');
    }



    /**
     * Update status of planning
     */
    public function updateStatus(Request $request, string $id)
    {
        $planning = StockPlanning::findOrFail($id);

        $validatedData = $request->validate([
            'status' => 'required|in:pending,approved,ordered,received,cancelled'
        ]);

        $planning->update($validatedData);

        return redirect()->back()
                        ->with('success', 'Status rencana pembelian berhasil diperbarui');
    }

    /**
     * Delete a planning
     */
    public function destroy(string $id)
    {
        $planning = StockPlanning::findOrFail($id);

        // Only allow deleting if status is cancelled
        if ($planning->status !== 'cancelled') {
            return redirect()->route('stock-plannings.index')
                           ->with('error', 'Hanya rencana dengan status cancelled yang dapat dihapus');
        }

        $planning->delete();

        return redirect()->route('stock-plannings.index')
                        ->with('success', 'Rencana pembelian stok berhasil dihapus');
    }

    /**
     * Show low stock alerts
     */
    public function alerts()
    {
        // Get assets with low stock
        $criticalAssets = ConsumableAsset::where('is_active', true)
                                        ->whereColumn('stok_saat_ini', '<=', 'minimum_stok')
                                        ->with(['stockPlannings' => function($query) {
                                            $query->whereIn('status', ['approved', 'ordered']);
                                        }])
                                        ->get();

        $lowAssets = ConsumableAsset::where('is_active', true)
                                   ->whereColumn('stok_saat_ini', '>', 'minimum_stok')
                                   ->whereColumn('stok_saat_ini', '<=', 'reorder_point')
                                   ->with(['stockPlannings' => function($query) {
                                       $query->whereIn('status', ['approved', 'ordered']);
                                   }])
                                   ->get();

        return view('stock-plannings.alerts', compact('criticalAssets', 'lowAssets'));
    }
}
