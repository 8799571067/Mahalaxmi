<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Inquiry;

class AdminInquiryController extends Controller
{
    public function index()
    {
        $inquiries = Inquiry::orderByDesc('created_at')->paginate(20);
        $newCount  = Inquiry::unread()->count();
        return view('admin.inquiries.index', compact('inquiries', 'newCount'));
    }

    public function show($id)
    {
        $inquiry = Inquiry::findOrFail($id);
        $inquiry->update(['is_read' => true]);
        return view('admin.inquiries.show', compact('inquiry'));
    }

    public function markRead($id)
    {
        Inquiry::findOrFail($id)->update(['is_read' => true]);
        return back()->with('success', 'Marked as read.');
    }

    public function destroy($id)
    {
        Inquiry::findOrFail($id)->delete();
        return redirect()->route('admin.inquiries.index')
            ->with('success', 'Inquiry deleted.');
    }
}
