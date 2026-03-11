@extends('admin.layouts.admin')
@section('title', 'Application')
@section('page_title', 'Application Detail')
@section('breadcrumb') / <a href="{{ route('admin.applications.index') }}">Applications</a> / #{{ $application->id }} @endsection
@section('content')
<div class="page-header">
    <h1>{{ $application->first_name }} {{ $application->last_name }}</h1>
    <a href="{{ route('admin.applications.index') }}" class="btn btn-ghost"><i class="fas fa-arrow-left"></i> Back</a>
</div>
<div class="section-grid">
    <div>
        <div class="card" style="margin-bottom:16px">
            <div class="card-header"><h3>Applicant Info</h3></div>
            <div class="card-body">
                <div class="detail-grid">
                    <div class="detail-item"><div class="detail-lbl">Full Name</div><div class="detail-val">{{ $application->first_name }} {{ $application->last_name }}</div></div>
                    <div class="detail-item"><div class="detail-lbl">Email</div><div class="detail-val">{{ $application->email }}</div></div>
                    <div class="detail-item"><div class="detail-lbl">Phone</div><div class="detail-val">{{ $application->phone }}</div></div>
                    <div class="detail-item"><div class="detail-lbl">Applied On</div><div class="detail-val">{{ $application->created_at->format('d M Y, H:i') }}</div></div>
                </div>
                @if($application->message)
                <div style="margin-top:16px">
                    <div class="detail-lbl">Cover Letter</div>
                    <div style="background:#111;border:1px solid #2a2a2a;border-radius:8px;padding:14px;font-size:13px;color:#ccc;line-height:1.6;margin-top:6px">{{ $application->message }}</div>
                </div>
                @endif
                @if($application->cv_path)
                <div style="margin-top:16px"><a href="{{ Storage::url($application->cv_path) }}" target="_blank" class="btn btn-red"><i class="fas fa-download"></i> Download CV</a></div>
                @endif
            </div>
        </div>
        <div class="card">
            <div class="card-header"><h3>Job Applied For</h3></div>
            <div class="card-body">
                @if($application->job)
                <div class="detail-grid">
                    <div class="detail-item"><div class="detail-lbl">Job Title</div><div class="detail-val">{{ $application->job->title }}</div></div>
                    <div class="detail-item"><div class="detail-lbl">Sector</div><div class="detail-val">{{ $application->job->sector }}</div></div>
                    <div class="detail-item"><div class="detail-lbl">Location</div><div class="detail-val">{{ $application->job->location }}</div></div>
                </div>
                @else<p style="color:#666;font-size:13px">Job listing has been deleted.</p>@endif
            </div>
        </div>
    </div>
    <div class="card" style="align-self:start">
        <div class="card-header"><h3>Update Status</h3></div>
        <div class="card-body">
            <div style="margin-bottom:16px">
                <div class="detail-lbl">Current Status</div>
                <span class="badge badge-{{ $application->status }}" style="font-size:13px;padding:6px 14px;margin-top:6px">{{ ucfirst($application->status) }}</span>
            </div>
            <form method="POST" action="{{ route('admin.applications.status', $application) }}">
                @csrf @method('PATCH')
                <div class="form-group">
                    <label class="form-label">Change Status</label>
                    <select name="status" class="form-control">
                        @foreach(['pending','reviewed','hired','rejected'] as $s)
                            <option value="{{ $s }}" {{ $application->status == $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="btn btn-red" style="width:100%"><i class="fas fa-save"></i> Update Status</button>
            </form>
        </div>
    </div>
</div>
@endsection