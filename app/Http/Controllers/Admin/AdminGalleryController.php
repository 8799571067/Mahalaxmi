<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\GalleryImage;
use Illuminate\Support\Facades\Storage;

class AdminGalleryController extends Controller
{
    public function index()
    {
        $images = GalleryImage::orderBy('sort_order')->orderByDesc('created_at')->get();
        return view('admin.gallery.index', compact('images'));
    }

    public function create()
    {
        $categories = GalleryImage::categories();
        return view('admin.gallery.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'       => 'required|string|max:150',
            'description' => 'nullable|string|max:1000',
            'location'    => 'nullable|string|max:100',
            'category'    => 'required|string|in:' . implode(',', array_keys(GalleryImage::categories())),
            'image'       => 'required|image|mimes:jpg,jpeg,png,webp|max:5120',
            'sort_order'  => 'nullable|integer|min:0',
            'is_active'   => 'nullable|boolean',
        ]);

        // Store image in storage/app/public/gallery
        $path = $request->file('image')->store('gallery', 'public');

        GalleryImage::create([
            'title'       => $validated['title'],
            'description' => $validated['description'] ?? null,
            'location'    => $validated['location'] ?? null,
            'category'    => $validated['category'],
            'image_path'  => $path,
            'sort_order'  => $validated['sort_order'] ?? 0,
            'is_active'   => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.gallery.index')
            ->with('success', 'Photo added to gallery successfully!');
    }

    public function edit($id)
    {
        $image      = GalleryImage::findOrFail($id);
        $categories = GalleryImage::categories();
        return view('admin.gallery.edit', compact('image', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $image = GalleryImage::findOrFail($id);

        $validated = $request->validate([
            'title'       => 'required|string|max:150',
            'description' => 'nullable|string|max:1000',
            'location'    => 'nullable|string|max:100',
            'category'    => 'required|string|in:' . implode(',', array_keys(GalleryImage::categories())),
            'image'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'sort_order'  => 'nullable|integer|min:0',
            'is_active'   => 'nullable|boolean',
        ]);

        if ($request->hasFile('image')) {
            // Delete old image
            Storage::disk('public')->delete($image->image_path);
            $validated['image_path'] = $request->file('image')->store('gallery', 'public');
        }

        $image->update([
            'title'       => $validated['title'],
            'description' => $validated['description'] ?? null,
            'location'    => $validated['location'] ?? null,
            'category'    => $validated['category'],
            'image_path'  => $validated['image_path'] ?? $image->image_path,
            'sort_order'  => $validated['sort_order'] ?? 0,
            'is_active'   => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.gallery.index')
            ->with('success', 'Photo updated successfully!');
    }

    public function destroy($id)
    {
        $image = GalleryImage::findOrFail($id);
        Storage::disk('public')->delete($image->image_path);
        $image->delete();

        return redirect()->route('admin.gallery.index')
            ->with('success', 'Photo deleted.');
    }
}
