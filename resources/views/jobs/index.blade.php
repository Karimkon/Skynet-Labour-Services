@extends('layouts.app')

@section('title', 'Find Jobs – SkyNet Labour Services')
@section('meta_description', 'Browse all available job opportunities with SkyNet Labour Services in Uganda. Construction, security, domestic, warehouse and more.')

@push('styles')
<style>
    .jobs-layout { display: grid; grid-template-columns: 1fr 320px; gap: 30px; align-items: start; }
    .jobs-main {}
    .jobs-sidebar {}

    /* Job list */
    .job-list-card {
        background: var(--dark3);
        border: 1px solid var(--border);
        border-radius: 12px;
        padding: 24px;
        margin-bottom: 16px;
        transition: all 0.3s;
        display: flex;
        flex-direction: column;
        gap: 10px;
    }
    .job-list-card:hover { border-color: rgba(229,57,53,0.4); transform: translateX(4px); box-shadow: 0 10px 30px rgba(0,0,0,0.3); }
    .job-list-header { display: flex; justify-content: space-between; align-items: flex-start; gap: 12px; }
    .job-list-title { font-size: 17px; font-weight: 700; color: var(--text); margin-bottom: 4px; }
    .job-list-title:hover { color: var(--red); }
    .job-list-meta { display: flex; flex-wrap: wrap; gap: 16px; }
    .job-list-meta-item { display: flex; align-items: center; gap: 6px; font-size: 13px; color: var(--text-muted); }
    .job-list-meta-item i { color: var(--green-bright); font-size: 12px; }
    .job-list-footer { display: flex; justify-content: space-between; align-items: center; padding-top: 12px; border-top: 1px solid var(--border); }
    .job-sector-tag { font-size: 11px; font-weight: 700; padding: 4px 12px; border-radius: 50px; text-transform: uppercase; letter-spacing: 0.5px; }
    .tag-red { background: rgba(229,57,53,0.12); color: var(--red); border: 1px solid rgba(229,57,53,0.25); }
    .tag-green { background: rgba(67,160,71,0.12); color: var(--green-bright); border: 1px solid rgba(67,160,71,0.25); }

    /* Sidebar */
    .sidebar-card {
        background: var(--dark3);
        border: 1px solid var(--border);
        border-radius: 12px;
        overflow: hidden;
        margin-bottom: 20px;
    }
    .sidebar-card-header {
        padding: 16px 20px;
        border-bottom: 1px solid var(--border);
        font-size: 14px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .sidebar-card-header i { color: var(--red); }
    .sidebar-card-body { padding: 20px; }
    .featured-job-item {
        padding: 14px 0;
        border-bottom: 1px solid var(--border);
    }
    .featured-job-item:last-child { border-bottom: none; padding-bottom: 0; }
    .featured-job-item h4 { font-size: 13px; font-weight: 600; margin-bottom: 4px; }
    .featured-job-item h4 a:hover { color: var(--red); }
    .featured-job-item p { font-size: 12px; color: var(--text-muted); display: flex; align-items: center; gap: 4px; }
    .featured-job-item p i { color: var(--green-bright); font-size: 10px; }

    /* Results info */
    .results-bar {
        background: var(--dark3);
        border: 1px solid var(--border);
        border-radius: 10px;
        padding: 14px 20px;
        margin-bottom: 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 13px;
    }
    .results-bar strong { color: var(--red); }

    /* Pagination */
    .pagination { display: flex; gap: 6px; justify-content: center; margin-top: 30px; }
    .pagination a, .pagination span {
        width: 36px; height: 36px;
        border-radius: 8px;
        display: flex; align-items: center; justify-content: center;
        font-size: 13px;
        font-weight: 600;
        border: 1px solid var(--border);
        background: var(--dark3);
        color: var(--text-muted);
        transition: all 0.3s;
    }
    .pagination a:hover { border-color: var(--red); color: var(--red); }
    .pagination .active-page { background: var(--red); border-color: var(--red); color: #fff; }

    @media (max-width: 900px) {
        .jobs-layout { grid-template-columns: 1fr; }
        .jobs-sidebar { order: -1; }
    }
</style>
@endpush

@section('content')

<!-- Page Hero -->
<div class="page-hero">
    <div class="container">
        <div class="breadcrumb" style="margin-bottom: 10px;">
            <a href="{{ route('home') }}">Home</a>
            <i class="fas fa-chevron-right"></i>
            <span>All Jobs</span>
        </div>
        <h1 class="page-hero-title">All Jobs</h1>
        <p style="color: var(--text-muted); font-size: 15px; margin-top: 6px;">
            <strong style="color: var(--red);">{{ $jobs->total() }}</strong> job{{ $jobs->total() != 1 ? 's' : '' }} match your search criteria
        </p>
    </div>
</div>

<section class="section">
    <div class="container">
        <div class="jobs-layout">
            <!-- Main Jobs List -->
            <div class="jobs-main">
                <!-- Results bar -->
                <div class="results-bar">
                    <span>Showing <strong>{{ $jobs->firstItem() }}–{{ $jobs->lastItem() }}</strong> of <strong>{{ $jobs->total() }}</strong> jobs</span>
                    @if(request()->hasAny(['title', 'location', 'sector']))
                    <a href="{{ route('jobs.index') }}" style="color: var(--red); font-size: 12px; font-weight: 600;">
                        <i class="fas fa-times"></i> Clear Filters
                    </a>
                    @endif
                </div>

                @forelse($jobs as $job)
                <div class="job-list-card">
                    <div class="job-list-header">
                        <div style="flex: 1;">
                            <a href="{{ route('jobs.show', $job) }}" class="job-list-title">{{ $job->title }}</a>
                            @if($job->description)
                            <p style="font-size: 13px; color: var(--text-muted); margin-top: 4px; line-height: 1.5;">
                                {{ Str::limit($job->description, 120) }}
                            </p>
                            @endif
                        </div>
                        <div style="display: flex; flex-direction: column; gap: 6px; align-items: flex-end; flex-shrink: 0;">
                            @if($job->sector)
                            <span class="job-sector-tag {{ in_array($job->sector, ['Construction','Security','Manufacturing']) ? 'tag-red' : 'tag-green' }}">
                                {{ $job->sector }}
                            </span>
                            @endif
                            @if($job->is_featured)
                            <span style="font-size: 11px; color: #FFC107;">⭐ Featured</span>
                            @endif
                        </div>
                    </div>
                    <div class="job-list-meta">
                        <div class="job-list-meta-item">
                            <i class="fas fa-map-marker-alt"></i>
                            <span><strong>Location:</strong> {{ $job->location }}</span>
                        </div>
                        @if($job->duration_start && $job->duration_end)
                        <div class="job-list-meta-item">
                            <i class="fas fa-calendar-alt"></i>
                            <span><strong>Duration:</strong> from {{ $job->duration_start->format('M d, Y') }} to {{ $job->duration_end->format('M d, Y') }}</span>
                        </div>
                        @endif
                        @if($job->experience)
                        <div class="job-list-meta-item">
                            <i class="fas fa-briefcase"></i>
                            <span><strong>Experience:</strong> {{ $job->experience }}</span>
                        </div>
                        @endif
                        @if($job->working_hours)
                        <div class="job-list-meta-item">
                            <i class="fas fa-clock"></i>
                            <span>{{ $job->working_hours }}</span>
                        </div>
                        @endif
                    </div>
                    <div class="job-list-footer">
                        <div style="font-size: 12px; color: var(--text-dim);">
                            <i class="fas fa-calendar" style="color: var(--text-dim);"></i>
                            <strong>Posted on:</strong> {{ $job->created_at->format('M d, Y') }}
                            &nbsp;&nbsp;
                            <strong>Posted by:</strong> {{ $job->employer_name ?? 'SkyNet Labour Services' }}
                        </div>
                        <a href="{{ route('jobs.show', $job) }}" class="btn btn-primary btn-sm">
                            Job Details
                        </a>
                    </div>
                </div>
                @empty
                <div style="text-align: center; padding: 60px 20px; background: var(--dark3); border: 1px solid var(--border); border-radius: 12px;">
                    <i class="fas fa-search" style="font-size: 48px; color: var(--text-dim); margin-bottom: 16px; display: block;"></i>
                    <h3 style="margin-bottom: 8px;">No jobs found</h3>
                    <p style="color: var(--text-muted); font-size: 14px;">Try adjusting your search criteria or <a href="{{ route('jobs.index') }}" style="color: var(--red);">clear all filters</a>.</p>
                </div>
                @endforelse

                <!-- Pagination -->
                @if($jobs->hasPages())
                <div class="pagination">
                    @if($jobs->onFirstPage())
                        <span><i class="fas fa-chevron-left"></i></span>
                    @else
                        <a href="{{ $jobs->previousPageUrl() }}"><i class="fas fa-chevron-left"></i></a>
                    @endif

                    @foreach($jobs->getUrlRange(max(1, $jobs->currentPage()-2), min($jobs->lastPage(), $jobs->currentPage()+2)) as $page => $url)
                        @if($page == $jobs->currentPage())
                            <span class="active-page">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}">{{ $page }}</a>
                        @endif
                    @endforeach

                    @if($jobs->hasMorePages())
                        <a href="{{ $jobs->nextPageUrl() }}"><i class="fas fa-chevron-right"></i></a>
                    @else
                        <span><i class="fas fa-chevron-right"></i></span>
                    @endif
                </div>
                @endif
            </div>

            <!-- Sidebar -->
            <div class="jobs-sidebar">
                <!-- Quick Search -->
                <div class="sidebar-card">
                    <div class="sidebar-card-header"><i class="fas fa-search"></i> Quick Search</div>
                    <div class="sidebar-card-body">
                        <form action="{{ route('jobs.index') }}" method="GET">
                            <div class="form-group">
                                <input type="text" name="title" class="form-control" placeholder="Job Title" value="{{ request('title') }}">
                            </div>
                            <div class="form-group">
                                <input type="text" name="location" class="form-control" placeholder="Job Location" value="{{ request('location') }}">
                            </div>
                            <div class="form-group">
                                <select name="sector" class="form-control">
                                    <option value="">All Sectors</option>
                                    @foreach($sectors as $sector)
                                    <option value="{{ $sector }}" {{ request('sector') == $sector ? 'selected' : '' }}>{{ $sector }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center;">
                                <i class="fas fa-search"></i> Search
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Featured Jobs -->
                @if($featuredJobs->count() > 0)
                <div class="sidebar-card">
                    <div class="sidebar-card-header" style="background: rgba(229,57,53,0.08);"><i class="fas fa-star"></i> Featured Jobs</div>
                    <div class="sidebar-card-body" style="padding: 10px 20px;">
                        @foreach($featuredJobs as $fJob)
                        <div class="featured-job-item">
                            <h4><a href="{{ route('jobs.show', $fJob) }}">{{ $fJob->title }}</a></h4>
                            <p><i class="fas fa-map-marker-alt"></i> {{ $fJob->location }}</p>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

                <!-- Book Staff CTA -->
                <div style="background: linear-gradient(135deg, var(--red-dark), var(--red)); border-radius: 12px; padding: 24px; text-align: center;">
                    <i class="fas fa-hard-hat" style="font-size: 32px; color: rgba(255,255,255,0.8); margin-bottom: 12px; display: block;"></i>
                    <h4 style="font-size: 16px; font-weight: 700; margin-bottom: 8px;">Need Staff?</h4>
                    <p style="font-size: 13px; color: rgba(255,255,255,0.8); margin-bottom: 16px; line-height: 1.6;">Post your requirements and we'll find the right workers for you.</p>
                    <a href="{{ route('book-staff') }}" class="btn" style="background: #fff; color: var(--red); width: 100%; justify-content: center; font-weight: 700;">Book Staff Now</a>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
