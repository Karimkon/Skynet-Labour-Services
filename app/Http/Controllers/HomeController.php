<?php

namespace App\Http\Controllers;

use App\Models\JobListing;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $featuredJobs = JobListing::where('is_active', true)
            ->where('is_featured', true)
            ->latest()
            ->take(3)
            ->get();

        $recentJobs = JobListing::where('is_active', true)
            ->latest()
            ->take(6)
            ->get();

        $stats = [
            'workers'  => JobListing::where('is_active', true)->sum('staff_max') ?: 500,
            'clients'  => 120,
            'placements' => JobListing::count() * 15 ?: 300,
            'sectors'  => 12,
        ];

        return view('home', compact('featuredJobs', 'recentJobs', 'stats'));
    }
}
