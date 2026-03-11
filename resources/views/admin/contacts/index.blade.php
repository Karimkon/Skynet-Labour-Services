@extends('admin.layouts.admin')
@section('title', 'Messages')
@section('page_title', 'Contact Messages')
@section('breadcrumb') / Messages @endsection
@section('content')
<div class="page-header"><h1>Contact Messages</h1></div>
<div class="card" style="padding:14px 20px;margin-bottom:16px">
    <form method="GET" style="display:flex;gap:10px;align-items:center">
        <select name="is_read" class="form-control" style="width:160px">
            <option value="">All Messages</option>
            <option value="0" {{ request('is_read') === '0' ? 'selected' : '' }}>Unread</option>
            <option value="1" {{ request('is_read') === '1' ? 'selected' : '' }}>Read</option>
        </select>
        <button type="submit" class="btn btn-ghost btn-sm"><i class="fas fa-filter"></i> Filter</button>
        @if(request()->has('is_read'))<a href="{{ route('admin.contacts.index') }}" class="btn btn-ghost btn-sm">Clear</a>@endif
    </form>
</div>
<div class="card">
    <div class="table-wrap">
        <table>
            <thead><tr><th>#</th><th>From</th><th>Subject</th><th>Status</th><th>Date</th><th>Actions</th></tr></thead>
            <tbody>
                @forelse($messages as $msg)
                <tr style="{{ !$msg->is_read ? 'background:rgba(229,57,53,.04)' : '' }}">
                    <td style="color:#555;font-size:12px">{{ $msg->id }}</td>
                    <td><div style="font-weight:{{ $msg->is_read ? '400' : '700' }};color:{{ $msg->is_read ? '#aaa' : '#fff' }}">{{ $msg->name }}</div><div style="font-size:11px;color:#666">{{ $msg->email }}</div></td>
                    <td style="font-size:13px;color:#aaa">{{ $msg->subject ?: '(No subject)' }}</td>
                    <td><span class="badge badge-{{ $msg->is_read ? 'read' : 'unread' }}">{{ $msg->is_read ? 'Read' : 'Unread' }}</span></td>
                    <td style="font-size:12px;color:#666">{{ $msg->created_at->format('d M Y') }}</td>
                    <td>
                        <div style="display:flex;gap:6px">
                            <a href="{{ route('admin.contacts.show', $msg) }}" class="btn btn-ghost btn-sm">View</a>
                            <form method="POST" action="{{ route('admin.contacts.destroy', $msg) }}" onsubmit="return confirm('Delete this message?')">@csrf @method('DELETE')
                                <button class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6"><div class="empty-state"><i class="fas fa-envelope"></i>No messages yet.</div></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($messages->hasPages())<div class="pagination-wrap">{{ $messages->links() }}</div>@endif
</div>
@endsection