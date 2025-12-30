<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Item;
use Barryvdh\DomPDF\Facade\Pdf as FacadePdf;
use Barryvdh\DomPDF\PDF as DomPDFPDF;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Barryvdh\DomPDF\Facade\Pdf;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::paginate(10);
        return view('pages.categories.index', compact('categories'));
    }

    public function create()
    {
        return view('pages.categories.create');
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'cat_name' => 'required|string|max:255',
            'cat_code' => 'required|string|unique:categories,cat_code|max:50',
        ], [
            'cat_name.required' => 'The Category Name field is required.',
            'cat_code.required' => 'The Category Code field is required.',
            'cat_code.unique' => 'The Category Code must be unique.',
        ]);

        Category::create($validatedData);

        return redirect('/category')->with('success', 'Category has been added');
    }

    public function edit($id)
    {
        $category = Category::findOrFail($id);
        return view('pages.categories.edit', compact('category'));
    }

    public function update(Request $request, $id)
    {
        $validatedData = $request->validate([
            'cat_name' => 'required|string|max:255',
            'cat_code' => 'required|string|unique:categories,cat_code,' . $id . '|max:50',
        ]);

        Category::findOrFail($id)->update($validatedData);
        return redirect('/category')->with('success', 'Category has been updated');
    }

    public function destroy(Request $request, $id)
    {
        $category = Category::findOrFail($id);

        // Validate reason
        $request->validate([
            'reason' => 'required|string|max:500'
        ], [
            'reason.required' => 'Alasan nonaktif harus diisi',
            'reason.max' => 'Alasan nonaktif maksimal 500 karakter'
        ]);

        // Check if category is associated with any active items
        $itemCount = Item::where('cat_id', $id)->where('is_active', true)->count();

        $reason = 'Dinonaktifkan: ' . $request->reason;

        if ($itemCount > 0) {
            // Category has active items, use cascading soft delete
            $category->cascadeSoftDelete($reason . ' - cascaded to ' . $itemCount . ' items');
            return redirect('/category')->with('success', 'Kategori dan ' . $itemCount . ' item terkait berhasil dinonaktifkan.');
        } else {
            // No active items using this category, proceed with soft delete
            $category->softDelete($reason);
            return redirect('/category')->with('success', 'Kategori berhasil dinonaktifkan.');
        }
    }

    public function exportPdf()
    {
        $categories = Category::get()->chunk(10);

        $pdf = PDF::loadView('pages.categories.pdf', compact('categories'));

        return $pdf->download('categories.pdf');
    }
}