@extends('admin.layouts.admin')
@section('title', 'Job Listings')
@section('page_title', 'Job Listings')
@section('breadcrumb') / Jobs @endsection
@section('content')
<div class="page-header">
    <h1>Job Listings</h1>
    <a href="{{ route('admin.jobs.create') }}" class="btn btn-red"><i class="fas fa-plus"></i> Add Job</a>
</div>
<div class="card">
    <div class="table-wrap">
        <table>
            <thead><tr><th>#</th><th>Title</th><th>Sector</th><th>Location</th><th>Apps</th><th>Featured</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody>
                @forelse($jobs as $job)
                <tr>
                    <td style="color:#555;font-size:12px">{{ $job->id }}</td>
                    <td><div style="font-weight:600;color:#fff">{{ $job->title }}</div>@if($job->employer_name)<div style="font-size:11px;color:#666">{{ $job->employer_name }}</div>@endif</td>
                    <td style="font-size:12px;color:#aaa">{{ $job->sector }}</td>
                    <td style="font-size:12px;color:#aaa">{{ $job->location }}</td>
                    <td><span style="background:rgba(33,150,243,.15);color:#2196f3;padding:2px 10px;border-radius:20px;font-size:12px;font-weight:600">{{ $job->applications_count }}</span></td>
                    <td>@if($job->is_featured)<span class="badge badge-hired"><i class="fas fa-star"></i> Yes</span>@else<span style="color:#444;font-size:12px">—</span>@endif</td>
                    <td><span class="badge badge-{{ $job->is_active ? 'active' : 'inactive' }}">{{ $job->is_active ? 'Active' : 'Inactive' }}</span></td>
                    <td>
                        <div style="display:flex;gap:6px">
                            <a href="{{ route('admin.jobs.edit', $job) }}" class="btn btn-ghost btn-sm"><i class="fas fa-edit"></i></a>
                            <form method="POST" action="{{ route('admin.jobs.toggle', $job) }}">@csrf @method('PATCH')
                                <button class="btn btn-sm {{ $job->is_active ? 'btn-danger' : 'btn-green' }}"><i class="fas fa-{{ $job->is_active ? 'eye-slash' : 'eye' }}"></i></button>
                            </form>
                            <form method="POST" action="{{ route('admin.jobs.destroy', $job) }}" onsubmit="return confirm('Delete this job?')">@csrf @method('DELETE')
                                <button class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8"><div class="empty-state"><i class="fas fa-briefcase"></i>No jobs yet. <a href="{{ route('admin.jobs.create') }}" style="color:#E53935">Create one</a></div></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($jobs->hasPages())<div class="pagination-wrap">{{ $jobs->links() }}</div>@endif
</div>
@endsection