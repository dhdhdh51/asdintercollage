<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GalleryImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GalleryController extends Controller
{
    public function index()
    {
        $images = GalleryImage::orderBy('sort_order')->latest()->get();
        return view('admin.gallery.index', compact('images'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'      => 'nullable|string|max:150',
            'image'      => 'required|image|mimes:jpg,jpeg,png,webp|max:4096',
            'sort_order' => 'nullable|integer',
        ]);

        $path = $request->file('image')->store('public/uploads/gallery');

        GalleryImage::create([
            'title'      => $request->title,
            'image'      => Storage::url($path),
            'sort_order' => (int) $request->sort_order,
        ]);

        return back()->with('success', 'Image added to the gallery.');
    }

    public function destroy(GalleryImage $gallery)
    {
        $gallery->delete();
        return back()->with('success', 'Image removed from the gallery.');
    }
}
