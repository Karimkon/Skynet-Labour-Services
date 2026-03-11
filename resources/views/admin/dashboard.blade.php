@extends('admin.layouts.admin')
@section('title', 'Dashboard')
@section('page_title', 'Dashboard')
@section('breadcrumb') / Dashboard @endsection
@section('content')
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon red"><i class="fas fa-briefcase"></i></div>
        <div><div class="stat-val">{{ $stats['jobs'] }}</div><div class="stat-lbl">Total Jobs</div><div class="stat-sub"><span>{{ $stats['active_jobs'] }}</span> active</div></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon blue"><i class="fas fa-file-alt"></i></div>
        <div><div class="stat-val">{{ $stats['applications'] }}</div><div class="stat-lbl">Applications</div><div class="stat-sub"><span>{{ $stats['pending_apps'] }}</span> pending</div></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon green"><i class="fas fa-calendar-check"></i></div>
        <div><div class="stat-val">{{ $stats['bookings'] }}</div><div class="stat-lbl">Staff Bookings</div><div class="stat-sub"><span>{{ $stats['pending_bookings'] }}</span> pending</div></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon orange"><i class="fas fa-envelope"></i></div>
        <div><div class="stat-val">{{ $stats['messages'] }}</div><div class="stat-lbl">Messages</div><div class="stat-sub"><span>{{ $stats['unread_msgs'] }}</span> unread</div></div>
    </div>
</div>

<div class="section-grid">
    <div class="card">
        <div class="card-header">
            <h3><i class="fas fa-file-alt" style="color:#2196f3;margin-right:8px"></i>Recent Applications</h3>
            <a href="{{ route('admin.applications.index') }}" class="btn btn-ghost btn-sm">View All</a>
        </div>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Applicant</th><th>Job</th><th>Status</th><th>Date</th></tr></thead>
                <tbody>
                    @forelse($recent_applications as $app)
                    <tr>
                        <td><div style="font-weight:600;color:#fff">{{ $app->first_name }} {{ $app->last_name }}</div><div style="font-size:11px;color:#666">{{ $app->email }}</div></td>
                        <td style="font-size:12px;color:#aaa">{{ $app->job?->title ?? 'N/A' }}</td>
                        <td><span class="badge badge-{{ $app->status }}">{{ ucfirst($app->status) }}</span></td>
                        <td style="font-size:12px;color:#666">{{ $app->created_at->format('d M') }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="4" style="text-align:center;color:#555;padding:24px">No applications yet</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="card">
        <div class="card-header">
            <h3><i class="fas fa-calendar-check" style="color:#4caf50;margin-right:8px"></i>Recent Bookings</h3>
            <a href="{{ route('admin.bookings.index') }}" class="btn btn-ghost btn-sm">View All</a>
        </div>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Company</th><th>Service</th><th>Status</th><th>Date</th></tr></thead>
                <tbody>
                    @forelse($recent_bookings as $booking)
                    <tr>
                        <td><div style="font-weight:600;color:#fff">{{ $booking->company_name }}</div><div style="font-size:11px;color:#666">{{ $booking->contact_name }}</div></td>
                        <td style="font-size:12px;color:#aaa">{{ $booking->service_type }}</td>
                        <td><span class="badge badge-{{ $booking->status }}">{{ ucfirst($booking->status) }}</span></td>
                        <td style="font-size:12px;color:#666">{{ $booking->created_at->format('d M') }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="4" style="text-align:center;color:#555;padding:24px">No bookings yet</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="card" style="margin-top:20px">
    <div class="card-header">
        <h3><i class="fas fa-envelope" style="color:#ff9800;margin-right:8px"></i>Recent Messages</h3>
        <a href="{{ route('admin.contacts.index') }}" class="btn btn-ghost btn-sm">View All</a>
    </div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>From</th><th>Subject</th><th>Status</th><th>Date</th><th></th></tr></thead>
            <tbody>
                @forelse($recent_messages as $msg)
                <tr>
                    <td><div style="font-weight:{{ $msg->is_read ? '400' : '600' }};color:{{ $msg->is_read ? '#aaa' : '#fff' }}">{{ $msg->name }}</div><div style="font-size:11px;color:#666">{{ $msg->email }}</div></td>
                    <td style="font-size:13px;color:#aaa">{{ $msg->subject ?: '(No subject)' }}</td>
                    <td><span class="badge badge-{{ $msg->is_read ? 'read' : 'unread' }}">{{ $msg->is_read ? 'Read' : 'Unread' }}</span></td>
                    <td style="font-size:12px;color:#666">{{ $msg->created_at->format('d M') }}</td>
                    <td><a href="{{ route('admin.contacts.show', $msg) }}" class="btn btn-ghost btn-sm">View</a></td>
                </tr>
                @empty
                <tr><td colspan="5" style="text-align:center;color:#555;padding:24px">No messages yet</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection