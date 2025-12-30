<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Location;
use App\Models\Room;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class RoomController extends Controller
{

    public function index(Request $request)
    {
        $query = Room::with('location');
        
        // Apply search filter if provided
        if ($request->has('search') && $request->search) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }
        
        // Apply location filter if provided
        if ($request->has('location') && $request->location) {
            $query->where('location_id', $request->location);
        }
        
        $rooms = $query->paginate(10)->withQueryString();
        return view('pages.rooms.index', compact('rooms'));
    }

    public function create()
    {
        if (!in_array(Auth::user()->role, ['super_admin', 'resepsionis'])) {
            abort(403, 'Unauthorized');
        }

        $locations = Location::all();
        return view('pages.rooms.create', compact('locations'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'location_id' => 'required|exists:locations,id',
            'area' => 'required|numeric|min:0',
            'status' => 'nullable|string',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        // Get the location to check its total area
        $location = Location::findOrFail($validated['location_id']);

        // Validate that room area doesn't exceed location area
        if ($validated['area'] > $location->area) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['area' => 'Luas ruangan (' . number_format($validated['area'], 2) . ' m²) tidak boleh melebihi luas area lokasi (' . number_format($location->area, 2) . ' m²)']);
        }

        // Calculate total area already occupied by other active rooms in this location
        $occupiedArea = Room::where('location_id', $validated['location_id'])
            ->where('is_active', true)
            ->sum('area');

        // Calculate remaining available area
        $availableArea = $location->area - $occupiedArea;

        // Validate that the new room fits in the remaining space
        if ($validated['area'] > $availableArea) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['area' => 'Luas ruangan (' . number_format($validated['area'], 2) . ' m²) melebihi sisa area yang tersedia (' . number_format($availableArea, 2) . ' m²). Total area lokasi: ' . number_format($location->area, 2) . ' m², sudah terpakai: ' . number_format($occupiedArea, 2) . ' m²']);
        }

        if ($request->hasFile('photo')) {
            $filename = time() . '_' . $request->file('photo')->getClientOriginalName();
            $request->file('photo')->move(public_path('storage/uploads/rooms'), $filename);
            $validated['photo'] = 'uploads/rooms/' . $filename;
        }

        Room::create($validated);
        return redirect('/rooms')->with('success', 'Room added successfully');
    }

    public function show($id)
    {
        $room = Room::with(['location', 'items'])->findOrFail($id);
        return view('pages.rooms.show', compact('room'));
    }

    public function edit($id)
    {
        $room = Room::findOrFail($id);
        $locations = Location::all();
        return view('pages.rooms.edit', compact('room', 'locations'));
    }

    public function update(Request $request, $id)
    {
        $room = Room::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string',
            'location_id' => 'required|exists:locations,id',
            'area' => 'required|numeric|min:0',
            'status' => 'nullable|string',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        // Get the location to check its total area
        $location = Location::findOrFail($validated['location_id']);

        // Validate that room area doesn't exceed location area
        if ($validated['area'] > $location->area) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['area' => 'Luas ruangan (' . number_format($validated['area'], 2) . ' m²) tidak boleh melebihi luas area lokasi (' . number_format($location->area, 2) . ' m²)']);
        }

        // Calculate total area already occupied by other active rooms in this location
        // Exclude the current room being updated from the calculation
        $occupiedArea = Room::where('location_id', $validated['location_id'])
            ->where('is_active', true)
            ->where('id', '!=', $id)
            ->sum('area');

        // Calculate remaining available area
        $availableArea = $location->area - $occupiedArea;

        // Validate that the updated room fits in the remaining space
        if ($validated['area'] > $availableArea) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['area' => 'Luas ruangan (' . number_format($validated['area'], 2) . ' m²) melebihi sisa area yang tersedia (' . number_format($availableArea, 2) . ' m²). Total area lokasi: ' . number_format($location->area, 2) . ' m², sudah terpakai: ' . number_format($occupiedArea, 2) . ' m²']);
        }

        if ($request->hasFile('photo')) {
            $filename = time() . '_' . $request->file('photo')->getClientOriginalName();
            $request->file('photo')->move(public_path('storage/uploads/rooms'), $filename);
            $validated['photo'] = 'uploads/rooms/' . $filename;
        }

        $room->update($validated);
        return redirect('/rooms')->with('success', 'Room updated successfully');
    }

    public function exportPdf(Request $request)
    {
        if (!in_array(Auth::user()->role, ['super_admin', 'resepsionis'])) {
            abort(403, 'Unauthorized');
        }

        // Query data
        $query = Room::with('location');
        
        // Collect filter info for the PDF title
        $filterInfo = [];
        
        // Apply location filter
        if ($request->has('location') && $request->location) {
            $query->where('location_id', $request->location);
            $location = Location::find($request->location);
            if ($location) {
                $filterInfo[] = 'Lokasi: ' . $location->name;
            }
        }

        // Apply search filter if provided
        if ($request->has('search') && $request->search) {
            $query->where('name', 'like', '%' . $request->search . '%');
            $filterInfo[] = 'Pencarian: ' . $request->search;
        }
        
        $rooms = $query->get()->chunk(10);
        
        // Add filter information to the PDF
        $filterText = empty($filterInfo) ? 'Semua Ruangan' : implode(', ', $filterInfo);
        
        $pdf = Pdf::loadView('pages.rooms.pdf_rooms', [
            'rooms' => $rooms,
            'filterText' => $filterText
        ]);
        
        // Generate filename with date
        $filename = 'ruangan_' . date('Y-m-d') . '.pdf';
        
        return $pdf->download($filename);
    }

    public function byLocation($id)
    {
    $location = Location::with('rooms')->findOrFail($id);
    $rooms = $location->rooms;

    return view('pages.rooms.by-location', compact('location', 'rooms'));
}

    public function destroy(Request $request, $id)
    {
        if (!in_array(Auth::user()->role, ['super_admin', 'resepsionis'])) {
            abort(403, 'Unauthorized');
        }

        $room = Room::findOrFail($id);

        // Validate reason
        $request->validate([
            'reason' => 'required|string|max:500'
        ], [
            'reason.required' => 'Alasan nonaktif harus diisi',
            'reason.max' => 'Alasan nonaktif maksimal 500 karakter'
        ]);

        // Check if room has any active room loans
        if($room->roomLoans && $room->roomLoans->where('status', '!=', 'returned')->count() > 0) {
            return redirect('/rooms')->with('error', 'Ruangan tidak dapat dinonaktifkan karena sedang dipinjam.');
        }

        // Count active items in this room
        $activeItems = $room->items()->where('is_active', true)->count();

        $reason = 'Dinonaktifkan: ' . $request->reason;

        if ($activeItems > 0) {
            // Room has active items, use cascading soft delete
            $room->cascadeSoftDelete($reason . ' - cascaded to ' . $activeItems . ' items');
            return redirect('/rooms')->with('success', 'Ruangan dan ' . $activeItems . ' item terkait berhasil dinonaktifkan.');
        } else {
            // No active items, proceed with soft delete
            $room->softDelete($reason);
            return redirect('/rooms')->with('success', 'Ruangan berhasil dinonaktifkan.');
        }
    }
}
