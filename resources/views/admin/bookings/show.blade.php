@extends('admin.layouts.admin')
@section('title', 'Booking')
@section('page_title', 'Booking Detail')
@section('breadcrumb') / <a href="{{ route('admin.bookings.index') }}">Bookings</a> / #{{ $booking->id }} @endsection
@section('content')
<div class="page-header">
    <h1>{{ $booking->company_name }}</h1>
    <a href="{{ route('admin.bookings.index') }}" class="btn btn-ghost"><i class="fas fa-arrow-left"></i> Back</a>
</div>
<div class="section-grid">
    <div>
        <div class="card" style="margin-bottom:16px">
            <div class="card-header"><h3>Company Details</h3></div>
            <div class="card-body">
                <div class="detail-grid">
                    <div class="detail-item"><div class="detail-lbl">Company</div><div class="detail-val">{{ $booking->company_name }}</div></div>
                    <div class="detail-item"><div class="detail-lbl">Contact Person</div><div class="detail-val">{{ $booking->contact_name }}</div></div>
                    <div class="detail-item"><div class="detail-lbl">Email</div><div class="detail-val">{{ $booking->email }}</div></div>
                    <div class="detail-item"><div class="detail-lbl">Phone</div><div class="detail-val">{{ $booking->phone }}</div></div>
                    <div class="detail-item"><div class="detail-lbl">Location</div><div class="detail-val">{{ $booking->location }}</div></div>
                    <div class="detail-item"><div class="detail-lbl">Submitted</div><div class="detail-val">{{ $booking->created_at->format('d M Y, H:i') }}</div></div>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-header"><h3>Booking Info</h3></div>
            <div class="card-body">
                <div class="detail-grid">
                    <div class="detail-item"><div class="detail-lbl">Service Type</div><div class="detail-val">{{ $booking->service_type }}</div></div>
                    <div class="detail-item"><div class="detail-lbl">Workers Needed</div><div class="detail-val">{{ $booking->workers_needed }}</div></div>
                    <div class="detail-item"><div class="detail-lbl">Start Date</div><div class="detail-val">{{ $booking->start_date ? $booking->start_date->format('d M Y') : 'Not specified' }}</div></div>
                </div>
                @if($booking->requirements)
                <div style="margin-top:16px">
                    <div class="detail-lbl">Requirements</div>
                    <div style="background:#111;border:1px solid #2a2a2a;border-radius:8px;padding:14px;font-size:13px;color:#ccc;line-height:1.6;margin-top:6px">{{ $booking->requirements }}</div>
                </div>
                @endif
            </div>
        </div>
    </div>
    <div class="card" style="align-self:start">
        <div class="card-header"><h3>Update Status</h3></div>
        <div class="card-body">
            <div style="margin-bottom:16px">
                <div class="detail-lbl">Current Status</div>
                <span class="badge badge-{{ $booking->status }}" style="font-size:13px;padding:6px 14px;margin-top:6px">{{ ucwords(str_replace('-',' ',$booking->status)) }}</span>
            </div>
            <form method="POST" action="{{ route('admin.bookings.status', $booking) }}">
                @csrf @method('PATCH')
                <div class="form-group">
                    <label class="form-label">Change Status</label>
                    <select name="status" class="form-control">
                        @foreach(['pending','in-progress','fulfilled','cancelled'] as $s)
                            <option value="{{ $s }}" {{ $booking->status == $s ? 'selected' : '' }}>{{ ucwords(str_replace('-',' ',$s)) }}</option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="btn btn-red" style="width:100%"><i class="fas fa-save"></i> Update Status</button>
            </form>
        </div>
    </div>
</div>
@endsection