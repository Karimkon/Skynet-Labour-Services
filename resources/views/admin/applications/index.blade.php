@extends('admin.layouts.admin')
@section('title', 'Applications')
@section('page_title', 'Applications')
@section('breadcrumb') / Applications @endsection
@section('content')
<div class="page-header"><h1>Job Applications</h1></div>
<div class="card" style="padding:14px 20px;margin-bottom:16px">
    <form method="GET" style="display:flex;gap:10px;align-items:center;flex-wrap:wrap">
        <select name="status" class="form-control" style="width:160px">
            <option value="">All Statuses</option>
            @foreach(['pending','reviewed','hired','rejected'] as $s)
                <option value="{{ $s }}" {{ request('status') == $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-ghost btn-sm"><i class="fas fa-filter"></i> Filter</button>
        @if(request('status'))<a href="{{ route('admin.applications.index') }}" class="btn btn-ghost btn-sm">Clear</a>@endif
    </form>
</div>
<div class="card">
    <div class="table-wrap">
        <table>
            <thead><tr><th>#</th><th>Applicant</th><th>Job</th><th>CV</th><th>Status</th><th>Applied</th><th>Action</th></tr></thead>
            <tbody>
                @forelse($applications as $app)
                <tr>
                    <td style="color:#555;font-size:12px">{{ $app->id }}</td>
                    <td><div style="font-weight:600;color:#fff">{{ $app->first_name }} {{ $app->last_name }}</div><div style="font-size:11px;color:#666">{{ $app->email }} &bull; {{ $app->phone }}</div></td>
                    <td style="font-size:12px;color:#aaa">{{ $app->job?->title ?? 'Deleted job' }}</td>
                    <td>@if($app->cv_path)<a href="{{ Storage::url($app->cv_path) }}" target="_blank" class="btn btn-ghost btn-sm"><i class="fas fa-file-pdf"></i> CV</a>@else<span style="color:#444;font-size:12px">None</span>@endif</td>
                    <td><span class="badge badge-{{ $app->status }}">{{ ucfirst($app->status) }}</span></td>
                    <td style="font-size:12px;color:#666">{{ $app->created_at->format('d M Y') }}</td>
                    <td><a href="{{ route('admin.applications.show', $app) }}" class="btn btn-ghost btn-sm">View</a></td>
                </tr>
                @empty
                <tr><td colspan="7"><div class="empty-state"><i class="fas fa-file-alt"></i>No applications found.</div></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($applications->hasPages())<div class="pagination-wrap">{{ $applications->links() }}</div>@endif
</div>
@endsection