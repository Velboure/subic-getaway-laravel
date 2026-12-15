<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Feature;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FeatureController extends Controller
{
    public function index()
    {
        $features = Feature::latest()->get();

        return view('admin.features.index', compact('features'));
    }

    public function create()
    {
        return view('admin.features.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')
                ->store('features', 'public');
        }

        Feature::create($validated);

        return redirect()
            ->route('admin.features.index')
            ->with('success', 'Feature added successfully!');
    }

    public function show(string $id)
    {
        $feature = Feature::findOrFail($id);

        return view('admin.features.show', compact('feature'));
    }

    public function edit(string $id)
    {
        $feature = Feature::findOrFail($id);

        return view('admin.features.edit', compact('feature'));
    }

    public function update(Request $request, string $id)
    {
        $feature = Feature::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        if ($request->hasFile('image')) {
            if ($feature->image) {
                Storage::disk('public')->delete($feature->image);
            }

            $validated['image'] = $request->file('image')
                ->store('features', 'public');
        }

        $feature->update($validated);

        return redirect()
            ->route('admin.features.index')
            ->with('success', 'Feature updated successfully!');
    }

    public function destroy(string $id)
    {
        $feature = Feature::findOrFail($id);

        $feature->hotels()->detach();

        if ($feature->image) {
            Storage::disk('public')->delete($feature->image);
        }

        $feature->delete();

        return redirect()
            ->route('admin.features.index')
            ->with('success', 'Feature deleted successfully!');
    }
}
