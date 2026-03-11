@extends('admin.layouts.admin')
@section('title', 'Staff Bookings')
@section('page_title', 'Staff Bookings')
@section('breadcrumb') / Bookings @endsection
@section('content')
<div class="page-header"><h1>Staff Booking Requests</h1></div>
<div class="card" style="padding:14px 20px;margin-bottom:16px">
    <form method="GET" style="display:flex;gap:10px;align-items:center">
        <select name="status" class="form-control" style="width:180px">
            <option value="">All Statuses</option>
            @foreach(['pending','in-progress','fulfilled','cancelled'] as $s)
                <option value="{{ $s }}" {{ request('status') == $s ? 'selected' : '' }}>{{ ucwords(str_replace('-',' ',$s)) }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-ghost btn-sm"><i class="fas fa-filter"></i> Filter</button>
        @if(request('status'))<a href="{{ route('admin.bookings.index') }}" class="btn btn-ghost btn-sm">Clear</a>@endif
    </form>
</div>
<div class="card">
    <div class="table-wrap">
        <table>
            <thead><tr><th>#</th><th>Company</th><th>Service</th><th>Location</th><th>Workers</th><th>Start Date</th><th>Status</th><th>Action</th></tr></thead>
            <tbody>
                @forelse($bookings as $booking)
                <tr>
                    <td style="color:#555;font-size:12px">{{ $booking->id }}</td>
                    <td><div style="font-weight:600;color:#fff">{{ $booking->company_name }}</div><div style="font-size:11px;color:#666">{{ $booking->contact_name }}</div></td>
                    <td style="font-size:12px;color:#aaa">{{ $booking->service_type }}</td>
                    <td style="font-size:12px;color:#aaa">{{ $booking->location }}</td>
                    <td style="text-align:center"><span style="background:rgba(33,150,243,.15);color:#2196f3;padding:2px 10px;border-radius:20px;font-size:12px;font-weight:600">{{ $booking->workers_needed }}</span></td>
                    <td style="font-size:12px;color:#aaa">{{ $booking->start_date ? $booking->start_date->format('d M Y') : '—' }}</td>
                    <td><span class="badge badge-{{ $booking->status }}">{{ ucwords(str_replace('-',' ',$booking->status)) }}</span></td>
                    <td><a href="{{ route('admin.bookings.show', $booking) }}" class="btn btn-ghost btn-sm">View</a></td>
                </tr>
                @empty
                <tr><td colspan="8"><div class="empty-state"><i class="fas fa-calendar-check"></i>No bookings yet.</div></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($bookings->hasPages())<div class="pagination-wrap">{{ $bookings->links() }}</div>@endif
</div>
@endsection