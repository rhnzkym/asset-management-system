<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Location;
use App\Models\Room;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class LocationController extends Controller
{
    public function index(Request $request)
    {
        $query = Location::with('rooms.items');
        
        // Apply search filter if provided
        if ($request->has('search') && $request->search) {
            $query->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('address', 'like', '%' . $request->search . '%');
        }
        
        $locations = $query->paginate(10)->withQueryString();
        return view('pages.locations.index', compact('locations'));
    }

    public function show($id)
    {
        $location = Location::with('rooms.items')->findOrFail($id);
        return view('pages.locations.show', compact('location'));
    }

    public function create()
    {
        if (!in_array(Auth::user()->role, ['super_admin', 'resepsionis'])) {
        abort(403, 'Unauthorized');
        }
        return view('pages.locations.create');
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required',
            'address' => 'required',
            'area' => 'required|numeric',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        if ($request->hasFile('photo')) {
        $filename = time() . '_' . $request->file('photo')->getClientOriginalName();
        $request->file('photo')->move(public_path('storage/uploads/locations'), $filename);
        $path = 'uploads/locations/' . $filename;
    }

        Location::create([
            'name' => $request->name,
            'address' => $request->address,
            'area' => $request->area,
            'photo' => $path ?? null, 
        ]);

        return redirect('/locations')->with('success', 'Location has been added');
    }

    public function edit($id)
    {
        $location = Location::findOrFail($id);
        return view('pages.locations.edit', compact('location'));
    }
    
    public function update(Request $request, $id)
    {
        $validatedData = $request->validate([
            'name' => 'required',
            'address' => 'required',
            'area' => 'required|numeric',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $location = Location::findOrFail($id);
        $updateData = [
            'name' => $request->name,
            'address' => $request->address,
            'area' => $request->area,
        ];

        if ($request->hasFile('photo')) {
            // Hapus foto lama jika ada
            if ($location->photo) {
                $oldPhotoPath = public_path('storage/' . $location->photo);
                if (file_exists($oldPhotoPath)) {
                    unlink($oldPhotoPath);
                }
            }
            
            // Upload foto baru
            $filename = time() . '_' . $request->file('photo')->getClientOriginalName();
            $request->file('photo')->move(public_path('storage/uploads/locations'), $filename);
            $updateData['photo'] = 'uploads/locations/' . $filename;
        }

        $location->update($updateData);

        return redirect()->route('locations.index')->with('success', 'Lokasi berhasil diperbarui!');
    }
    
    public function exportPdf(Request $request)
    {
        if (!in_array(Auth::user()->role, ['super_admin', 'resepsionis'])) {
            abort(403, 'Unauthorized');
        }

        // Query data
        $query = Location::withCount('rooms');
        
        // Collect filter info for the PDF title
        $filterInfo = [];
        
        // Apply search filter if provided
        if ($request->has('search') && $request->search) {
            $query->where('name', 'like', '%' . $request->search . '%');
            $filterInfo[] = 'Pencarian: ' . $request->search;
        }
        
        $locations = $query->get()->chunk(10);
        
        // Add filter information to the PDF
        $filterText = empty($filterInfo) ? 'Semua Lokasi' : implode(', ', $filterInfo);
        
        // Load the PDF view with the locations data
        $pdf = PDF::loadView('pages.locations.pdf', [
            'locations' => $locations,
            'filterText' => $filterText
        ]);

        // Generate filename with date
        $filename = 'lokasi_' . date('Y-m-d') . '.pdf';
        
        // Download the PDF
        return $pdf->download($filename);
    }

    public function destroy(Request $request, $id)
    {
        $location = Location::findOrFail($id);

        // Validate reason
        $request->validate([
            'reason' => 'required|string|max:500'
        ], [
            'reason.required' => 'Alasan nonaktif harus diisi',
            'reason.max' => 'Alasan nonaktif maksimal 500 karakter'
        ]);

        // Count active rooms and items in this location
        $activeRooms = $location->rooms()->where('is_active', true)->count();
        $activeItems = 0;

        foreach ($location->rooms()->where('is_active', true)->get() as $room) {
            $activeItems += $room->items()->where('is_active', true)->count();
        }

        $reason = 'Dinonaktifkan: ' . $request->reason;

        if ($activeRooms > 0 || $activeItems > 0) {
            // Location has active rooms/items, use cascading soft delete
            $message = "Lokasi";
            if ($activeRooms > 0) {
                $message .= ", {$activeRooms} ruangan";
            }
            if ($activeItems > 0) {
                $message .= ", dan {$activeItems} item";
            }
            $message .= " berhasil dinonaktifkan.";

            $location->cascadeSoftDelete($reason . ' - cascaded to rooms and items');
            return redirect()->route('locations.index')->with('success', $message);
        } else {
            // No active rooms/items, proceed with soft delete
            $location->softDelete($reason);
            return redirect()->route('locations.index')->with('success', 'Lokasi berhasil dinonaktifkan.');
        }
    }
}
