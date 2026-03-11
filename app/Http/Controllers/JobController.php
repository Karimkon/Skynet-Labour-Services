<?php

namespace App\Http\Controllers;

use App\Models\JobListing;
use App\Models\Application;
use Illuminate\Http\Request;

class JobController extends Controller
{
    public function index(Request $request)
    {
        $query = JobListing::where('is_active', true);

        if ($request->filled('title')) {
            $query->where('title', 'like', '%' . $request->title . '%');
        }
        if ($request->filled('location')) {
            $query->where('location', 'like', '%' . $request->location . '%');
        }
        if ($request->filled('sector')) {
            $query->where('sector', $request->sector);
        }

        $jobs = $query->latest()->paginate(10)->withQueryString();
        $featuredJobs = JobListing::where('is_active', true)->where('is_featured', true)->latest()->take(4)->get();
        $sectors = JobListing::where('is_active', true)->distinct()->pluck('sector')->filter()->sort()->values();

        return view('jobs.index', compact('jobs', 'featuredJobs', 'sectors'));
    }

    public function show(JobListing $job)
    {
        abort_if(!$job->is_active, 404);
        $relatedJobs = JobListing::where('is_active', true)
            ->where('id', '!=', $job->id)
            ->where('sector', $job->sector)
            ->take(3)
            ->get();
        return view('jobs.show', compact('job', 'relatedJobs'));
    }

    public function apply(Request $request, JobListing $job)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:100',
            'last_name'  => 'required|string|max:100',
            'email'      => 'required|email',
            'phone'      => 'required|string|max:20',
            'message'    => 'nullable|string|max:1000',
            'cv'         => 'nullable|file|mimes:pdf,doc,docx|max:5120',
        ]);

        $cvPath = null;
        if ($request->hasFile('cv')) {
            $cvPath = $request->file('cv')->store('cvs', 'public');
        }

        Application::create([
            'job_listing_id' => $job->id,
            'first_name'     => $validated['first_name'],
            'last_name'      => $validated['last_name'],
            'email'          => $validated['email'],
            'phone'          => $validated['phone'],
            'message'        => $validated['message'] ?? null,
            'cv_path'        => $cvPath,
        ]);

        return back()->with('success', 'Your application has been submitted successfully! We will contact you soon.');
    }
}
