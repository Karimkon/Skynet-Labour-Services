<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StaffBooking;
use Illuminate\Http\Request;

class AdminBookingController extends Controller
{
    public function index(Request $request)
    {
        $query = StaffBooking::latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $bookings = $query->paginate(20)->withQueryString();
        return view('admin.bookings.index', compact('bookings'));
    }

    public function show(StaffBooking $booking)
    {
        return view('admin.bookings.show', compact('booking'));
    }

    public function updateStatus(Request $request, StaffBooking $booking)
    {
        $request->validate([
            'status' => 'required|in:pending,in-progress,fulfilled,cancelled',
        ]);

        $booking->update(['status' => $request->status]);
        return back()->with('success', 'Booking status updated.');
    }
}
