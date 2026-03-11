@extends('admin.layouts.admin')
@section('title', 'Message')
@section('page_title', 'Contact Message')
@section('breadcrumb') / <a href="{{ route('admin.contacts.index') }}">Messages</a> / #{{ $message->id }} @endsection
@section('content')
<div class="page-header">
    <h1>Message from {{ $message->name }}</h1>
    <div style="display:flex;gap:10px">
        <a href="{{ route('admin.contacts.index') }}" class="btn btn-ghost"><i class="fas fa-arrow-left"></i> Back</a>
        <form method="POST" action="{{ route('admin.contacts.destroy', $message) }}" onsubmit="return confirm('Delete?')">@csrf @method('DELETE')
            <button class="btn btn-danger"><i class="fas fa-trash"></i> Delete</button>
        </form>
    </div>
</div>
<div class="section-grid">
    <div class="card">
        <div class="card-header"><h3>Message Content</h3><span class="badge badge-{{ $message->is_read ? 'read' : 'unread' }}">{{ $message->is_read ? 'Read' : 'Unread' }}</span></div>
        <div class="card-body">
            @if($message->subject)
            <div style="margin-bottom:16px"><div class="detail-lbl">Subject</div><div style="font-size:16px;font-weight:600;color:#fff;margin-top:4px">{{ $message->subject }}</div></div>
            @endif
            <div style="background:#111;border:1px solid #2a2a2a;border-radius:8px;padding:20px;font-size:14px;color:#ccc;line-height:1.8;white-space:pre-wrap">{{ $message->message }}</div>
        </div>
    </div>
    <div class="card" style="align-self:start">
        <div class="card-header"><h3>Sender Info</h3></div>
        <div class="card-body">
            <div style="display:flex;flex-direction:column;gap:14px">
                <div class="detail-item"><div class="detail-lbl">Name</div><div class="detail-val" style="font-size:16px;font-weight:600;color:#fff">{{ $message->name }}</div></div>
                <div class="detail-item"><div class="detail-lbl">Email</div><a href="mailto:{{ $message->email }}" style="color:#2196f3;text-decoration:none;font-size:14px">{{ $message->email }}</a></div>
                @if($message->phone)
                <div class="detail-item"><div class="detail-lbl">Phone</div><a href="tel:{{ $message->phone }}" style="color:#2196f3;text-decoration:none;font-size:14px">{{ $message->phone }}</a></div>
                @endif
                <div class="detail-item"><div class="detail-lbl">Received</div><div class="detail-val">{{ $message->created_at->format('d M Y \a\t H:i') }}</div></div>
            </div>
            <div style="margin-top:20px;padding-top:16px;border-top:1px solid #2a2a2a">
                <a href="mailto:{{ $message->email }}" class="btn btn-red" style="width:100%;justify-content:center"><i class="fas fa-reply"></i> Reply via Email</a>
            </div>
        </div>
    </div>
</div>
@endsection