<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\GalleryImage;

class GalleryController extends Controller
{
    public function index(Request $request)
    {
        $category = $request->get('category', 'all');

        $query = GalleryImage::active();

        if ($category && $category !== 'all') {
            $query->where('category', $category);
        }

        $images     = $query->get();
        $categories = GalleryImage::categories();

        return view('gallery.index', compact('images', 'categories', 'category'));
    }
}
