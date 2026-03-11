<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JobListing;
use Illuminate\Http\Request;

class AdminJobController extends Controller
{
    public function index()
    {
        $jobs = JobListing::withCount('applications')->latest()->paginate(20);
        return view('admin.jobs.index', compact('jobs'));
    }

    public function create()
    {
        return view('admin.jobs.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'          => 'required|string|max:255',
            'description'    => 'required|string',
            'location'       => 'required|string|max:255',
            'duration_start' => 'nullable|date',
            'duration_end'   => 'nullable|date',
            'experience'     => 'nullable|string|max:255',
            'working_hours'  => 'nullable|string|max:255',
            'schedule'       => 'nullable|string|max:255',
            'sector'         => 'required|string|max:255',
            'staff_min'      => 'required|integer|min:1',
            'staff_max'      => 'required|integer|min:1',
            'employer_name'  => 'nullable|string|max:255',
            'is_featured'    => 'boolean',
            'is_active'      => 'boolean',
        ]);

        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_active']   = $request->boolean('is_active');

        JobListing::create($data);
        return redirect()->route('admin.jobs.index')->with('success', 'Job listing created successfully.');
    }

    public function edit(JobListing $job)
    {
        return view('admin.jobs.edit', compact('job'));
    }

    public function update(Request $request, JobListing $job)
    {
        $data = $request->validate([
            'title'          => 'required|string|max:255',
            'description'    => 'required|string',
            'location'       => 'required|string|max:255',
            'duration_start' => 'nullable|date',
            'duration_end'   => 'nullable|date',
            'experience'     => 'nullable|string|max:255',
            'working_hours'  => 'nullable|string|max:255',
            'schedule'       => 'nullable|string|max:255',
            'sector'         => 'required|string|max:255',
            'staff_min'      => 'required|integer|min:1',
            'staff_max'      => 'required|integer|min:1',
            'employer_name'  => 'nullable|string|max:255',
            'is_featured'    => 'boolean',
            'is_active'      => 'boolean',
        ]);

        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_active']   = $request->boolean('is_active');

        $job->update($data);
        return redirect()->route('admin.jobs.index')->with('success', 'Job listing updated successfully.');
    }

    public function destroy(JobListing $job)
    {
        $job->delete();
        return redirect()->route('admin.jobs.index')->with('success', 'Job listing deleted.');
    }

    public function toggle(JobListing $job)
    {
        $job->update(['is_active' => !$job->is_active]);
        return back()->with('success', 'Job status updated.');
    }
}
