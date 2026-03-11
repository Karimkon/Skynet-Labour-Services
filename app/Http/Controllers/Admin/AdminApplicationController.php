<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use Illuminate\Http\Request;

class AdminApplicationController extends Controller
{
    public function index(Request $request)
    {
        $query = Application::with('job')->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('job_id')) {
            $query->where('job_listing_id', $request->job_id);
        }

        $applications = $query->paginate(20)->withQueryString();
        return view('admin.applications.index', compact('applications'));
    }

    public function show(Application $application)
    {
        $application->load('job');
        return view('admin.applications.show', compact('application'));
    }

    public function updateStatus(Request $request, Application $application)
    {
        $request->validate([
            'status' => 'required|in:pending,reviewed,hired,rejected',
        ]);

        $application->update(['status' => $request->status]);
        return back()->with('success', 'Application status updated.');
    }
}
