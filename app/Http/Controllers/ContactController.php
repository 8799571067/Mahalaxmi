<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Inquiry;

class ContactController extends Controller
{
    public function index()
    {
        return view('contact.index');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:100',
            'phone'    => 'required|string|max:20',
            'email'    => 'nullable|email|max:150',
            'service'  => 'nullable|string|max:100',
            'location' => 'nullable|string|max:100',
            'budget'   => 'nullable|string|max:50',
            'message'  => 'nullable|string|max:2000',
        ]);

        $validated['is_read'] = false;

        Inquiry::create($validated);

        return redirect()->route('contact')
            ->with('success', 'Thank you! Your enquiry has been submitted. We will contact you within 24 hours.');
    }
}
