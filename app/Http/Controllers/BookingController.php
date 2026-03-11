<?php

namespace App\Http\Controllers;

use App\Models\StaffBooking;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function create()
    {
        return view('book-staff');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'company_name'   => 'required|string|max:200',
            'contact_name'   => 'required|string|max:100',
            'email'          => 'required|email',
            'phone'          => 'required|string|max:20',
            'service_type'   => 'required|string',
            'location'       => 'required|string|max:200',
            'start_date'     => 'nullable|date',
            'workers_needed' => 'required|integer|min:1',
            'requirements'   => 'nullable|string|max:2000',
        ]);

        StaffBooking::create($validated);

        return back()->with('success', 'Your booking request has been submitted! Our team will contact you within 24 hours.');
    }
}
