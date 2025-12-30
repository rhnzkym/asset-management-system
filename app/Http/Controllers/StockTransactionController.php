<?php

namespace App\Http\Controllers;

use App\Models\ConsumableAsset;
use App\Models\StockTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class StockTransactionController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:admin,super_admin,resepsionis']);
    }

    /**
     * Display transaction history
     */
    public function index(Request $request)
    {
        // Include soft-deleted consumable assets in the query
        $query = StockTransaction::with(['consumableAsset' => function($query) {
            $query->withTrashed();
        }, 'user']);

        // Search filter
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->whereHas('consumableAsset', function($subQ) use ($search) {
                    $subQ->where('nama_barang', 'like', '%' . $search . '%')
                         ->orWhere('kode_barang', 'like', '%' . $search . '%');
                })
                ->orWhere('recipient_name', 'like', '%' . $search . '%')
                ->orWhere('purpose', 'like', '%' . $search . '%')
                ->orWhere('notes', 'like', '%' . $search . '%');
            });
        }

        // Transaction type filter
        if ($request->filled('transaction_type')) {
            $query->where('transaction_type', $request->transaction_type);
        }

        // Asset filter
        if ($request->filled('asset_filter')) {
            $query->where('consumable_asset_id', $request->asset_filter);
        }

        // Date range filter
        if ($request->filled('date_from')) {
            $query->where('transaction_date', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->where('transaction_date', '<=', $request->date_to);
        }

        // Sorting
        $sortBy = $request->get('sort_by', 'transaction_date');
        $sortOrder = $request->get('sort_order', 'desc');

        $allowedSorts = ['transaction_date', 'quantity', 'created_at'];
        if (in_array($sortBy, $allowedSorts)) {
            $query->orderBy($sortBy, $sortOrder);
        }

        $transactions = $query->paginate(10)->appends($request->query());

        // Get assets for filter dropdown
        $assets = ConsumableAsset::where('is_active', true)
                                ->orderBy('nama_barang')
                                ->get(['id', 'nama_barang', 'kode_barang']);

        return view('stock-transactions.index', compact('transactions', 'assets'));
    }

    /**
     * Show stock in form
     */
    public function stockInForm()
    {
        $assets = ConsumableAsset::where('is_active', true)
                                ->orderBy('nama_barang')
                                ->get(['id', 'nama_barang', 'kode_barang', 'satuan', 'stok_saat_ini']);

        return view('stock-transactions.stock-in', compact('assets'));
    }

    /**
     * Process stock in
     */
    public function stockIn(Request $request)
    {
        $validatedData = $request->validate([
            'consumable_asset_id' => 'required|exists:consumable_assets,id',
            'quantity' => 'required|integer|min:1',
            'transaction_date' => 'required|date|before_or_equal:today',
            'notes' => 'nullable|string|max:1000',
        ]);

        try {
            DB::beginTransaction();

            $transactionData = [
                'consumable_asset_id' => $validatedData['consumable_asset_id'],
                'transaction_type' => 'in',
                'quantity' => $validatedData['quantity'],
                'transaction_date' => $validatedData['transaction_date'],
                'notes' => $validatedData['notes'],
                'user_id' => Auth::id()
            ];

            StockTransaction::createTransaction($transactionData);

            DB::commit();

            return redirect()->route('stock-transactions.index')
                           ->with('success', 'Stok masuk berhasil dicatat');

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()
                           ->withInput()
                           ->with('error', 'Gagal mencatat stok masuk: ' . $e->getMessage());
        }
    }

    /**
     * Show stock out form
     */
    public function stockOutForm()
    {
        $assets = ConsumableAsset::where('is_active', true)
                                ->where('stok_saat_ini', '>', 0)
                                ->orderBy('nama_barang')
                                ->get(['id', 'nama_barang', 'kode_barang', 'satuan', 'stok_saat_ini']);

        return view('stock-transactions.stock-out', compact('assets'));
    }

    /**
     * Process stock out
     */
    public function stockOut(Request $request)
    {
        $validatedData = $request->validate([
            'consumable_asset_id' => 'required|exists:consumable_assets,id',
            'quantity' => 'required|integer|min:1',
            'transaction_date' => 'required|date|before_or_equal:today',
            'recipient_name' => 'required|string|max:255',
            'purpose' => 'nullable|string|max:1000',
        ]);

        try {
            DB::beginTransaction();

            $transactionData = [
                'consumable_asset_id' => $validatedData['consumable_asset_id'],
                'transaction_type' => 'out',
                'quantity' => $validatedData['quantity'],
                'transaction_date' => $validatedData['transaction_date'],
                'recipient_name' => $validatedData['recipient_name'],
                'purpose' => $validatedData['purpose'],
                'user_id' => Auth::id()
            ];

            StockTransaction::createTransaction($transactionData);

            DB::commit();

            return redirect()->route('stock-transactions.index')
                           ->with('success', 'Stok keluar berhasil dicatat');

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()
                           ->withInput()
                           ->with('error', 'Gagal mencatat stok keluar: ' . $e->getMessage());
        }
    }

    /**
     * Get asset details for AJAX
     */
    public function getAssetDetails($id)
    {
        $asset = ConsumableAsset::findOrFail($id);

        return response()->json([
            'id' => $asset->id,
            'nama_barang' => $asset->nama_barang,
            'kode_barang' => $asset->kode_barang,
            'satuan' => $asset->satuan,
            'stok_saat_ini' => $asset->stok_saat_ini
        ]);
    }

    /**
     * Export stock transactions to PDF
     */
    public function exportPdf(Request $request)
    {
        // Include soft-deleted consumable assets in the query
        $query = StockTransaction::with(['consumableAsset' => function($query) {
            $query->withTrashed();
        }, 'user']);

        // Apply same filters as index method
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->whereHas('consumableAsset', function($subQ) use ($search) {
                    $subQ->where('nama_barang', 'like', '%' . $search . '%')
                         ->orWhere('kode_barang', 'like', '%' . $search . '%');
                })
                ->orWhere('recipient_name', 'like', '%' . $search . '%')
                ->orWhere('purpose', 'like', '%' . $search . '%')
                ->orWhere('notes', 'like', '%' . $search . '%');
            });
        }

        if ($request->filled('transaction_type')) {
            $query->where('transaction_type', $request->transaction_type);
        }

        if ($request->filled('asset_filter')) {
            $query->where('consumable_asset_id', $request->asset_filter);
        }

        if ($request->filled('date_from')) {
            $query->where('transaction_date', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->where('transaction_date', '<=', $request->date_to);
        }

        // Sorting
        $sortBy = $request->get('sort_by', 'transaction_date');
        $sortOrder = $request->get('sort_order', 'desc');
        $allowedSorts = ['transaction_date', 'quantity', 'created_at'];

        if (in_array($sortBy, $allowedSorts)) {
            $query->orderBy($sortBy, $sortOrder);
        }

        $transactions = $query->get();

        $pdf = Pdf::loadView('stock-transactions.exports.pdf', compact('transactions', 'request'));
        $pdf->setPaper('A4', 'landscape');

        return $pdf->download('riwayat-transaksi-stok-' . date('Y-m-d-H-i-s') . '.pdf');
    }

    /**
     * Export stock transactions to CSV
     */
    public function exportExcel(Request $request)
    {
        // Include soft-deleted consumable assets in the query
        $query = StockTransaction::with(['consumableAsset' => function($query) {
            $query->withTrashed();
        }, 'user']);

        // Apply same filters as index method
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->whereHas('consumableAsset', function($subQ) use ($search) {
                    $subQ->where('nama_barang', 'like', '%' . $search . '%')
                         ->orWhere('kode_barang', 'like', '%' . $search . '%');
                })
                ->orWhere('recipient_name', 'like', '%' . $search . '%')
                ->orWhere('purpose', 'like', '%' . $search . '%')
                ->orWhere('notes', 'like', '%' . $search . '%');
            });
        }

        if ($request->filled('transaction_type')) {
            $query->where('transaction_type', $request->transaction_type);
        }

        if ($request->filled('asset_filter')) {
            $query->where('consumable_asset_id', $request->asset_filter);
        }

        if ($request->filled('date_from')) {
            $query->where('transaction_date', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->where('transaction_date', '<=', $request->date_to);
        }

        // Sorting
        $sortBy = $request->get('sort_by', 'transaction_date');
        $sortOrder = $request->get('sort_order', 'desc');
        $allowedSorts = ['transaction_date', 'quantity', 'created_at'];

        if (in_array($sortBy, $allowedSorts)) {
            $query->orderBy($sortBy, $sortOrder);
        }

        $transactions = $query->get();

        // Create CSV content
        $csvData = [];
        $csvData[] = [
            'No',
            'Tanggal',
            'Nama Barang',
            'Kode Barang',
            'Jenis Transaksi',
            'Jumlah',
            'Satuan',
            'Stok Sebelum',
            'Stok Sesudah',
            'Penerima/Keterangan',
            'Tujuan',
            'User',
            'Waktu Input'
        ];

        foreach ($transactions as $index => $transaction) {
            $csvData[] = [
                $index + 1,
                $transaction->transaction_date->format('d/m/Y'),
                $transaction->consumableAsset->nama_barang,
                $transaction->consumableAsset->kode_barang,
                $transaction->transaction_type === 'in' ? 'Stok Masuk' : 'Stok Keluar',
                ($transaction->transaction_type === 'in' ? '+' : '-') . number_format($transaction->quantity),
                $transaction->consumableAsset->satuan,
                number_format($transaction->stock_before),
                number_format($transaction->stock_after),
                $transaction->transaction_type === 'out'
                    ? $transaction->recipient_name
                    : ($transaction->notes ?: 'Penambahan stok'),
                $transaction->purpose ?: '-',
                $transaction->user->nama ?? 'System',
                $transaction->created_at->format('d/m/Y H:i')
            ];
        }

        // Generate CSV
        $filename = 'riwayat-transaksi-stok-' . date('Y-m-d-H-i-s') . '.csv';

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
