<?php

namespace App\Http\Controllers;

use App\Models\ConsumableAsset;
use App\Models\StockTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Barryvdh\DomPDF\Facade\Pdf;


class ConsumableAssetController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:admin,super_admin,resepsionis']);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = ConsumableAsset::where('is_active', true);

        // Search filter
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nama_barang', 'like', '%' . $search . '%')
                  ->orWhere('kode_barang', 'like', '%' . $search . '%')
                  ->orWhere('satuan', 'like', '%' . $search . '%');
            });
        }

        // Unit filter
        if ($request->filled('satuan_filter')) {
            $query->where('satuan', $request->satuan_filter);
        }

        // Stock range filter
        if ($request->filled('stok_min')) {
            $query->where('stok_saat_ini', '>=', $request->stok_min);
        }
        if ($request->filled('stok_max')) {
            $query->where('stok_saat_ini', '<=', $request->stok_max);
        }

        // Sorting
        $sortBy = $request->get('sort_by', 'nama_barang');
        $sortOrder = $request->get('sort_order', 'asc');

        $allowedSorts = ['nama_barang', 'kode_barang', 'satuan', 'stok_saat_ini', 'created_at'];
        if (in_array($sortBy, $allowedSorts)) {
            $query->orderBy($sortBy, $sortOrder);
        }

        $consumableAssets = $query->paginate(10)->appends($request->query());

        // Get unique units for filter dropdown
        $units = ConsumableAsset::where('is_active', true)
                               ->distinct()
                               ->pluck('satuan')
                               ->sort();

        return view('consumable-assets.index', compact('consumableAssets', 'units'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $nextCode = ConsumableAsset::generateNextCode();
        return view('consumable-assets.create', compact('nextCode'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nama_barang' => 'required|string|max:255',
            'kode_barang' => 'required|string|max:50|unique:consumable_assets,kode_barang',
            'satuan' => 'required|string|max:50',
            'stok_awal' => 'required|integer|min:0',
            'minimum_stok' => 'required|integer|min:0',
            'reorder_point' => 'required|integer|min:0',
            'deskripsi' => 'nullable|string|max:1000',
        ]);

        $validatedData['stok_saat_ini'] = $validatedData['stok_awal'];

        $consumableAsset = ConsumableAsset::create($validatedData);

        // Create initial stock transaction if stok_awal > 0
        if ($validatedData['stok_awal'] > 0) {
            StockTransaction::create([
                'consumable_asset_id' => $consumableAsset->id,
                'transaction_type' => 'in',
                'quantity' => $validatedData['stok_awal'],
                'transaction_date' => now()->toDateString(),
                'notes' => 'Stok awal saat pembuatan item',
                'stock_before' => 0,
                'stock_after' => $validatedData['stok_awal'],
                'user_id' => Auth::id()
            ]);
        }

        return redirect()->route('consumable-assets.index')
                        ->with('success', 'Aset habis pakai berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $consumableAsset = ConsumableAsset::with(['stockTransactions.user'])
                                         ->findOrFail($id);

        $recentTransactions = $consumableAsset->stockTransactions()
                                            ->with('user')
                                            ->orderBy('created_at', 'desc')
                                            ->take(10)
                                            ->get();

        return view('consumable-assets.show', compact('consumableAsset', 'recentTransactions'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $consumableAsset = ConsumableAsset::findOrFail($id);
        return view('consumable-assets.edit', compact('consumableAsset'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $consumableAsset = ConsumableAsset::findOrFail($id);

        $validatedData = $request->validate([
            'nama_barang' => 'required|string|max:255',
            'kode_barang' => [
                'required',
                'string',
                'max:50',
                Rule::unique('consumable_assets')->ignore($id)
            ],
            'satuan' => 'required|string|max:50',
            'minimum_stok' => 'required|integer|min:0',
            'reorder_point' => 'required|integer|min:0',
            'deskripsi' => 'nullable|string|max:1000',
        ]);

        $consumableAsset->update($validatedData);

        return redirect()->route('consumable-assets.index')
                        ->with('success', 'Aset habis pakai berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, string $id)
    {
        $consumableAsset = ConsumableAsset::findOrFail($id);

        // Validate reason
        $request->validate([
            'reason' => 'required|string|max:500'
        ], [
            'reason.required' => 'Alasan nonaktif harus diisi',
            'reason.max' => 'Alasan nonaktif maksimal 500 karakter'
        ]);

        // Use soft delete with reason
        $reason = 'Dinonaktifkan: ' . $request->reason;
        $consumableAsset->softDelete($reason);

        return redirect()->route('consumable-assets.index')
                        ->with('success', 'Aset habis pakai berhasil dinonaktifkan');
    }

    /**
     * Export consumable assets to PDF
     */
    public function exportPdf(Request $request)
    {
        $query = ConsumableAsset::where('is_active', true);

        // Apply same filters as index method
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nama_barang', 'like', '%' . $search . '%')
                  ->orWhere('kode_barang', 'like', '%' . $search . '%')
                  ->orWhere('satuan', 'like', '%' . $search . '%');
            });
        }

        // Unit filter
        if ($request->filled('satuan_filter')) {
            $query->where('satuan', $request->satuan_filter);
        }

        // Stock range filter
        if ($request->filled('stok_min')) {
            $query->where('stok_saat_ini', '>=', $request->stok_min);
        }
        if ($request->filled('stok_max')) {
            $query->where('stok_saat_ini', '<=', $request->stok_max);
        }

        // Sorting
        $sortBy = $request->get('sort_by', 'nama_barang');
        $sortOrder = $request->get('sort_order', 'asc');
        $allowedSorts = ['nama_barang', 'kode_barang', 'satuan', 'stok_saat_ini', 'created_at'];

        if (in_array($sortBy, $allowedSorts)) {
            $query->orderBy($sortBy, $sortOrder);
        }

        $assets = $query->get();

        $pdf = Pdf::loadView('consumable-assets.exports.pdf', compact('assets', 'request'));
        $pdf->setPaper('A4', 'landscape');

        return $pdf->download('aset-habis-pakai-' . date('Y-m-d-H-i-s') . '.pdf');
    }

    /**
     * Export consumable assets to CSV
     */
    public function exportExcel(Request $request)
    {
        $query = ConsumableAsset::where('is_active', true);

        // Apply same filters as index method
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nama_barang', 'like', '%' . $search . '%')
                  ->orWhere('kode_barang', 'like', '%' . $search . '%')
                  ->orWhere('satuan', 'like', '%' . $search . '%');
            });
        }

        // Unit filter
        if ($request->filled('satuan_filter')) {
            $query->where('satuan', $request->satuan_filter);
        }

        // Stock range filter
        if ($request->filled('stok_min')) {
            $query->where('stok_saat_ini', '>=', $request->stok_min);
        }
        if ($request->filled('stok_max')) {
            $query->where('stok_saat_ini', '<=', $request->stok_max);
        }

        // Sorting
        $sortBy = $request->get('sort_by', 'nama_barang');
        $sortOrder = $request->get('sort_order', 'asc');
        $allowedSorts = ['nama_barang', 'kode_barang', 'satuan', 'stok_saat_ini', 'created_at'];

        if (in_array($sortBy, $allowedSorts)) {
            $query->orderBy($sortBy, $sortOrder);
        }

        $assets = $query->get();

        // Create CSV content
        $csvData = [];
        $csvData[] = [
            'No',
            'Nama Barang',
            'Kode Barang',
            'Satuan',
            'Stok Awal',
            'Stok Saat Ini',
            'Status Stok',
            'Deskripsi',
            'Tanggal Dibuat'
        ];

        foreach ($assets as $index => $asset) {
            $stockStatus = 'Aman';
            if ($asset->stok_saat_ini <= 10) {
                $stockStatus = 'Rendah';
            } elseif ($asset->stok_saat_ini <= 50) {
                $stockStatus = 'Sedang';
            }

            $csvData[] = [
                $index + 1,
                $asset->nama_barang,
                $asset->kode_barang,
                $asset->satuan,
                number_format($asset->stok_awal),
                number_format($asset->stok_saat_ini),
                $stockStatus,
                $asset->deskripsi ?: '-',
                $asset->created_at->format('d/m/Y H:i')
            ];
        }

        // Generate CSV
        $filename = 'aset-habis-pakai-' . date('Y-m-d-H-i-s') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($csvData) {
            $file = fopen('php://output', 'w');

            // Add BOM for UTF-8
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));

            foreach ($csvData as $row) {
                fputcsv($file, $row, ';'); // Use semicolon as delimiter for better Excel compatibility
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
