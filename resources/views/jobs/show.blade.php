@extends('layouts.app')

@section('title', $job->title . ' – SkyNet Labour Services')

@push('styles')
<style>
    .job-detail-layout { display: grid; grid-template-columns: 1fr 340px; gap: 30px; align-items: start; }
    .job-detail-card {
        background: var(--dark3);
        border: 1px solid var(--border);
        border-radius: 12px;
        overflow: hidden;
        margin-bottom: 24px;
    }
    .job-detail-header {
        background: linear-gradient(135deg, #1a0808, var(--dark3));
        border-bottom: 1px solid var(--border);
        padding: 28px 30px;
    }
    .job-detail-header h1 { font-size: 26px; font-weight: 800; margin-bottom: 12px; }
    .job-meta-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 14px; }
    .job-meta-row {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 13px;
    }
    .job-meta-icon {
        width: 32px; height: 32px;
        border-radius: 6px;
        background: rgba(229,57,53,0.1);
        display: flex; align-items: center; justify-content: center;
        color: var(--red);
        font-size: 12px;
        flex-shrink: 0;
    }
    .job-meta-label { font-size: 11px; color: var(--text-dim); text-transform: uppercase; letter-spacing: 0.5px; }
    .job-meta-value { font-size: 13px; color: var(--text); font-weight: 600; }
    .job-detail-body { padding: 28px 30px; }
    .job-detail-body h2 { font-size: 17px; font-weight: 700; margin-bottom: 14px; padding-bottom: 10px; border-bottom: 1px solid var(--border); }
    .job-detail-body p { font-size: 14px; color: var(--text-muted); line-height: 1.8; margin-bottom: 14px; }
    .detail-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
    .detail-item { padding: 14px; background: var(--dark4); border-radius: 8px; }
    .detail-item label { font-size: 11px; color: var(--text-dim); text-transform: uppercase; letter-spacing: 0.5px; display: block; margin-bottom: 4px; }
    .detail-item span { font-size: 14px; color: var(--text); font-weight: 600; }

    /* Apply form */
    .apply-card { background: var(--dark3); border: 1px solid var(--border); border-radius: 12px; overflow: hidden; }
    .apply-header { background: linear-gradient(135deg, var(--red-dark), var(--red)); padding: 20px 24px; }
    .apply-header h3 { font-size: 18px; font-weight: 700; color: #fff; margin-bottom: 4px; }
    .apply-header p { font-size: 13px; color: rgba(255,255,255,0.8); }
    .apply-body { padding: 24px; }
    .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }

    /* Sidebar card */
    .sidebar-info-card { background: var(--dark3); border: 1px solid var(--border); border-radius: 12px; padding: 20px; margin-bottom: 20px; }
    .sidebar-info-card h4 { font-size: 14px; font-weight: 700; margin-bottom: 14px; padding-bottom: 8px; border-bottom: 1px solid var(--border); color: var(--red); }
    .info-row { display: flex; justify-content: space-between; align-items: center; padding: 8px 0; border-bottom: 1px solid rgba(255,255,255,0.04); font-size: 13px; }
    .info-row:last-child { border-bottom: none; }
    .info-row .label { color: var(--text-muted); }
    .info-row .value { font-weight: 600; color: var(--text); }

    @media (max-width: 900px) {
        .job-detail-layout { grid-template-columns: 1fr; }
        .job-meta-grid { grid-template-columns: 1fr; }
        .form-row { grid-template-columns: 1fr; }
        .detail-grid { grid-template-columns: 1fr; }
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
            <a href="{{ route('jobs.index') }}">All Jobs</a>
            <i class="fas fa-chevron-right"></i>
            <span>{{ Str::limit($job->title, 40) }}</span>
        </div>
        <h1 class="page-hero-title">{{ $job->title }}</h1>
        <div style="display: flex; gap: 16px; flex-wrap: wrap; margin-top: 10px; font-size: 13px; color: var(--text-muted);">
            <span><i class="fas fa-map-marker-alt" style="color: var(--green-bright);"></i> {{ $job->location }}</span>
            @if($job->sector)
            <span><i class="fas fa-tag" style="color: var(--red);"></i> {{ $job->sector }}</span>
            @endif
            <span><i class="fas fa-calendar" style="color: var(--green-bright);"></i> Posted {{ $job->created_at->format('M d, Y') }}</span>
        </div>
    </div>
</div>

<section class="section">
    <div class="container">
        <div class="job-detail-layout">
            <!-- Main -->
            <div>
                <!-- Job Header -->
                <div class="job-detail-card">
                    <div class="job-detail-header">
                        <h1>{{ $job->title }}</h1>
                        <div class="job-meta-grid">
                            <div class="job-meta-row">
                                <div class="job-meta-icon"><i class="fas fa-map-marker-alt"></i></div>
                                <div>
                                    <div class="job-meta-label">Location</div>
                                    <div class="job-meta-value">{{ $job->location }}</div>
                                </div>
                            </div>
                            @if($job->duration_start && $job->duration_end)
                            <div class="job-meta-row">
                                <div class="job-meta-icon"><i class="fas fa-calendar-alt"></i></div>
                                <div>
                                    <div class="job-meta-label">Duration</div>
                                    <div class="job-meta-value">{{ $job->duration_start->format('M d, Y') }} – {{ $job->duration_end->format('M d, Y') }}</div>
                                </div>
                            </div>
                            @endif
                            <div class="job-meta-row">
                                <div class="job-meta-icon"><i class="fas fa-calendar"></i></div>
                                <div>
                                    <div class="job-meta-label">Posted on</div>
                                    <div class="job-meta-value">{{ $job->created_at->format('Y-m-d H:i:s') }}</div>
                                </div>
                            </div>
                            @if($job->experience)
                            <div class="job-meta-row">
                                <div class="job-meta-icon"><i class="fas fa-briefcase"></i></div>
                                <div>
                                    <div class="job-meta-label">Experience</div>
                                    <div class="job-meta-value">{{ $job->experience }}</div>
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>

                    <!-- Job Description -->
                    <div class="job-detail-body">
                        <h2>Job Description</h2>
                        <p>{{ $job->description ?? 'No description provided.' }}</p>

                        <!-- Additional Details -->
                        <h2 style="margin-top: 24px;">Additional Details</h2>
                        <div class="detail-grid">
                            @if($job->working_hours)
                            <div class="detail-item">
                                <label>Working Hours</label>
                                <span>{{ $job->working_hours }}</span>
                            </div>
                            @endif
                            <div class="detail-item">
                                <label>Staff Required</label>
                                <span>{{ $job->staff_range }}</span>
                            </div>
                            @if($job->schedule)
                            <div class="detail-item">
                                <label>Schedule</label>
                                <span>{{ $job->schedule }}</span>
                            </div>
                            @endif
                            @if($job->sector)
                            <div class="detail-item">
                                <label>Sector</label>
                                <span>{{ $job->sector }}</span>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Apply Form -->
                <div class="apply-card">
                    <div class="apply-header">
                        <h3>Apply for this Position</h3>
                        <p>Fill in the form below and our team will contact you soon</p>
                    </div>
                    <div class="apply-body">
                        @if(session('success'))
                        <div class="alert alert-success"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>
                        @endif
                        @if($errors->any())
                        <div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> Please fix the errors below.</div>
                        @endif

                        <form action="{{ route('jobs.apply', $job) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="form-row">
                                <div class="form-group">
                                    <label class="form-label">First Name *</label>
                                    <input type="text" name="first_name" class="form-control" value="{{ old('first_name') }}" placeholder="Your first name" required>
                                    @error('first_name')<p class="form-error">{{ $message }}</p>@enderror
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Last Name *</label>
                                    <input type="text" name="last_name" class="form-control" value="{{ old('last_name') }}" placeholder="Your last name" required>
                                    @error('last_name')<p class="form-error">{{ $message }}</p>@enderror
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="form-group">
                                    <label class="form-label">Email Address *</label>
                                    <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="you@example.com" required>
                                    @error('email')<p class="form-error">{{ $message }}</p>@enderror
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Phone Number *</label>
                                    <input type="tel" name="phone" class="form-control" value="{{ old('phone') }}" placeholder="+256 776774834" required>
                                    @error('phone')<p class="form-error">{{ $message }}</p>@enderror
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Upload CV (PDF, DOC, DOCX — Max 5MB)</label>
                                <input type="file" name="cv" class="form-control" accept=".pdf,.doc,.docx">
                                @error('cv')<p class="form-error">{{ $message }}</p>@enderror
                            </div>
                            <div class="form-group">
                                <label class="form-label">Cover Letter / Message</label>
                                <textarea name="message" class="form-control" placeholder="Tell us about yourself and why you're suitable for this role...">{{ old('message') }}</textarea>
                                @error('message')<p class="form-error">{{ $message }}</p>@enderror
                            </div>
                            <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center; padding: 14px;">
                                <i class="fas fa-paper-plane"></i> Submit Application
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div>
                <!-- Job Summary -->
                <div class="sidebar-info-card">
                    <h4><i class="fas fa-clipboard-list"></i> Job Summary</h4>
                    @if($job->duration_start)
                    <div class="info-row"><span class="label">Start Date</span><span class="value">{{ $job->duration_start->format('M d, Y') }}</span></div>
                    @endif
                    @if($job->duration_end)
                    <div class="info-row"><span class="label">End Date</span><span class="value">{{ $job->duration_end->format('M d, Y') }}</span></div>
                    @endif
                    @if($job->working_hours)
                    <div class="info-row"><span class="label">Working Hours</span><span class="value">{{ $job->working_hours }}</span></div>
                    @endif
                    @if($job->schedule)
                    <div class="info-row"><span class="label">Schedule</span><span class="value">{{ $job->schedule }}</span></div>
                    @endif
                    <div class="info-row"><span class="label">Staff Required</span><span class="value">{{ $job->staff_range }}</span></div>
                    @if($job->sector)
                    <div class="info-row"><span class="label">Sector</span><span class="value">{{ $job->sector }}</span></div>
                    @endif
                    <div class="info-row"><span class="label">Posted by</span><span class="value">{{ $job->employer_name ?? 'SkyNet Labour Services' }}</span></div>
                </div>

                <!-- Contact CTA -->
                <div style="background: linear-gradient(135deg, var(--dark4), var(--dark5)); border: 1px solid var(--border); border-radius: 12px; padding: 20px; margin-bottom: 20px; text-align: center;">
                    <i class="fas fa-phone-alt" style="font-size: 28px; color: var(--green-bright); margin-bottom: 10px; display: block;"></i>
                    <h4 style="font-size: 14px; margin-bottom: 6px;">Need Help?</h4>
                    <p style="font-size: 12px; color: var(--text-muted); margin-bottom: 14px;">Call us for immediate assistance</p>
                    <a href="tel:+256776774834" class="btn btn-green" style="width: 100%; justify-content: center;">
                        <i class="fas fa-phone"></i> Call Us Now
                    </a>
                </div>

                <!-- Related Jobs -->
                @if($relatedJobs->count() > 0)
                <div class="sidebar-info-card">
                    <h4><i class="fas fa-briefcase"></i> Related Jobs</h4>
                    @foreach($relatedJobs as $rJob)
                    <div style="padding: 10px 0; border-bottom: 1px solid var(--border);">
                        <a href="{{ route('jobs.show', $rJob) }}" style="font-size: 13px; font-weight: 600; color: var(--text);">{{ $rJob->title }}</a>
                        <p style="font-size: 12px; color: var(--text-muted); margin-top: 3px;"><i class="fas fa-map-marker-alt" style="color: var(--green-bright); font-size: 10px;"></i> {{ $rJob->location }}</p>
                    </div>
                    @endforeach
                </div>
                @endif
            </div>
        </div>
    </div>
</section>

@endsection
