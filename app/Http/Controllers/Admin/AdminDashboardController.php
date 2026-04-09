<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Inquiry;
use App\Models\GalleryImage;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $totalInquiries  = Inquiry::count();
        $newInquiries    = Inquiry::unread()->count();
        $totalPhotos     = GalleryImage::count();
        $recentInquiries = Inquiry::orderByDesc('created_at')->take(10)->get();

        return view('admin.dashboard', compact(
            'totalInquiries', 'newInquiries', 'totalPhotos', 'recentInquiries'
        ));
    }
}
