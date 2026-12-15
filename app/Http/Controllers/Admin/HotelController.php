<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Hotel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class HotelController extends Controller
{
    // Display all hotels
    public function index()
    {
        $hotels = Hotel::latest()->get();

        return view('admin.hotels.index', compact('hotels'));
    }

    // Show create hotel form
    public function create()
    {
        return view('admin.hotels.create');
    }

    // Save new hotel
    public function store(Request $request)
{
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'location' => 'required|string|max:255',
        'description' => 'required|string',
        'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        'features' => 'nullable|array',
        'features.*' => 'exists:features,id',
    ]);

    $featureIds = $validated['features'] ?? [];

    unset($validated['features']);

    if ($request->hasFile('image')) {
        $validated['image'] = $request->file('image')
            ->store('hotels', 'public');
    }

    $hotel = Hotel::create($validated);

    $hotel->features()->sync($featureIds);

    return redirect()
        ->route('admin.hotels.index')
        ->with('success', 'Hotel added successfully!');
}

    // Display a hotel
    public function show(string $id)
    {
        $hotel = Hotel::findOrFail($id);

        return view('admin.hotels.show', compact('hotel'));
    }

    // Show edit hotel form
    public function edit(string $id)
    {
        $hotel = Hotel::findOrFail($id);

        return view('admin.hotels.edit', compact('hotel'));
    }

    // Update hotel
   public function update(Request $request, string $id)
{
    $hotel = Hotel::findOrFail($id);

    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'location' => 'required|string|max:255',
        'description' => 'required|string',
        'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        'features' => 'nullable|array',
        'features.*' => 'exists:features,id',
    ]);

    $featureIds = $validated['features'] ?? [];

    unset($validated['features']);

    if ($request->hasFile('image')) {
        if ($hotel->image) {
            Storage::disk('public')->delete($hotel->image);
        }

        $validated['image'] = $request->file('image')
            ->store('hotels', 'public');
    }

    $hotel->update($validated);

    $hotel->features()->sync($featureIds);

    return redirect()
        ->route('admin.hotels.index')
        ->with('success', 'Hotel updated successfully!');
}
    // Delete hotel
    public function destroy(string $id)
    {
        $hotel = Hotel::findOrFail($id);

        if ($hotel->bookings()->exists() || $hotel->rooms()->exists()) {
            return redirect()
                ->route('admin.hotels.index')
                ->with('error', 'Cannot delete this hotel because it has existing rooms or bookings.');
        }

        $hotel->features()->detach();

        if ($hotel->image) {
            Storage::disk('public')->delete($hotel->image);
        }

        $hotel->delete();

        return redirect()
            ->route('admin.hotels.index')
            ->with('success', 'Hotel deleted successfully!');
    }
}
