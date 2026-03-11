<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JobListing;
use App\Models\Application;
use App\Models\StaffBooking;
use App\Models\ContactMessage;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'jobs'         => JobListing::count(),
            'active_jobs'  => JobListing::where('is_active', true)->count(),
            'applications' => Application::count(),
            'pending_apps' => Application::where('status', 'pending')->count(),
            'bookings'     => StaffBooking::count(),
            'pending_bookings' => StaffBooking::where('status', 'pending')->count(),
            'messages'     => ContactMessage::count(),
            'unread_msgs'  => ContactMessage::where('is_read', false)->count(),
        ];

        $recent_applications = Application::with('job')->latest()->take(5)->get();
        $recent_bookings     = StaffBooking::latest()->take(5)->get();
        $recent_messages     = ContactMessage::latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recent_applications', 'recent_bookings', 'recent_messages'));
    }
}
