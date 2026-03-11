<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') | SkyNet Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root { --red: #E53935; --green: #2E7D32; --sidebar-bg: #111; --sidebar-w: 260px; --topbar-h: 60px; --card-bg: #1e1e1e; --border: #2a2a2a; --text: #e0e0e0; --muted: #888; }
        body { font-family: 'Inter', sans-serif; background: #161616; color: var(--text); min-height: 100vh; display: flex; }
        .sidebar { width: var(--sidebar-w); background: var(--sidebar-bg); height: 100vh; position: fixed; top: 0; left: 0; display: flex; flex-direction: column; border-right: 1px solid var(--border); z-index: 100; overflow-y: auto; }
        .sidebar-logo { padding: 14px 18px; border-bottom: 1px solid var(--border); display: flex; align-items: center; gap: 8px; flex-shrink: 0; }
        .sidebar-logo img { height: 44px; width: auto; border-radius: 6px; background: #fff; padding: 3px; }
        .sidebar-logo .admin-badge { font-size: 10px; background: var(--red); color: #fff; padding: 2px 7px; border-radius: 20px; font-weight: 600; letter-spacing: 0.5px; margin-left: auto; }
        .sidebar-nav { padding: 12px 0; flex: 1; }
        .nav-section { padding: 6px 16px 4px; font-size: 10px; text-transform: uppercase; color: var(--muted); letter-spacing: 1px; font-weight: 600; }
        .nav-item { display: flex; align-items: center; gap: 12px; padding: 10px 20px; color: #aaa; text-decoration: none; font-size: 14px; font-weight: 500; transition: all .2s; }
        .nav-item:hover { background: #1a1a1a; color: #fff; }
        .nav-item.active { background: rgba(229,57,53,.15); color: var(--red); border-right: 3px solid var(--red); }
        .nav-item i { width: 18px; text-align: center; font-size: 15px; }
        .nav-badge { margin-left: auto; background: var(--red); color: #fff; font-size: 11px; font-weight: 700; padding: 1px 7px; border-radius: 20px; min-width: 20px; text-align: center; }
        .sidebar-footer { padding: 14px 20px; border-top: 1px solid var(--border); font-size: 12px; color: var(--muted); }
        .main-wrap { margin-left: var(--sidebar-w); flex: 1; display: flex; flex-direction: column; min-height: 100vh; }
        .topbar { height: var(--topbar-h); background: #1a1a1a; border-bottom: 1px solid var(--border); display: flex; align-items: center; justify-content: space-between; padding: 0 24px; position: sticky; top: 0; z-index: 50; }
        .topbar-left .page-title { font-size: 16px; font-weight: 600; color: #fff; }
        .topbar-left .breadcrumb { font-size: 12px; color: var(--muted); }
        .topbar-left .breadcrumb a { color: var(--muted); text-decoration: none; }
        .topbar-left .breadcrumb a:hover { color: var(--red); }
        .topbar-right { display: flex; align-items: center; gap: 16px; }
        .admin-info { font-size: 13px; color: #ccc; }
        .admin-info strong { color: #fff; }
        .btn-logout { background: transparent; border: 1px solid #444; color: #ccc; padding: 6px 14px; border-radius: 6px; font-size: 13px; cursor: pointer; transition: all .2s; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; }
        .btn-logout:hover { border-color: var(--red); color: var(--red); }
        .content { flex: 1; padding: 24px; }
        .card { background: var(--card-bg); border: 1px solid var(--border); border-radius: 10px; }
        .card-header { padding: 16px 20px; border-bottom: 1px solid var(--border); display: flex; align-items: center; justify-content: space-between; }
        .card-header h3 { font-size: 15px; font-weight: 600; color: #fff; }
        .card-body { padding: 20px; }
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin-bottom: 24px; }
        .stat-card { background: var(--card-bg); border: 1px solid var(--border); border-radius: 10px; padding: 20px; display: flex; align-items: center; gap: 16px; }
        .stat-icon { width: 48px; height: 48px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 20px; flex-shrink: 0; }
        .stat-icon.red { background: rgba(229,57,53,.15); color: var(--red); }
        .stat-icon.green { background: rgba(46,125,50,.15); color: #4caf50; }
        .stat-icon.blue { background: rgba(33,150,243,.15); color: #2196f3; }
        .stat-icon.orange { background: rgba(255,152,0,.15); color: #ff9800; }
        .stat-val { font-size: 28px; font-weight: 700; color: #fff; line-height: 1; }
        .stat-lbl { font-size: 13px; color: var(--muted); margin-top: 2px; }
        .stat-sub { font-size: 12px; color: var(--muted); margin-top: 4px; }
        .stat-sub span { color: var(--red); font-weight: 600; }
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; font-size: 13px; }
        th { background: #1a1a1a; color: var(--muted); font-weight: 600; font-size: 11px; text-transform: uppercase; letter-spacing: .5px; padding: 10px 14px; text-align: left; border-bottom: 1px solid var(--border); }
        td { padding: 12px 14px; border-bottom: 1px solid #1f1f1f; color: var(--text); vertical-align: middle; }
        tr:last-child td { border-bottom: none; }
        tr:hover td { background: #1f1f1f; }
        .badge { display: inline-flex; align-items: center; padding: 3px 10px; border-radius: 20px; font-size: 11px; font-weight: 600; }
        .badge-pending { background: rgba(255,152,0,.15); color: #ff9800; }
        .badge-reviewed { background: rgba(33,150,243,.15); color: #2196f3; }
        .badge-hired { background: rgba(76,175,80,.15); color: #4caf50; }
        .badge-rejected { background: rgba(229,57,53,.15); color: #ef5350; }
        .badge-fulfilled { background: rgba(76,175,80,.15); color: #4caf50; }
        .badge-in-progress { background: rgba(33,150,243,.15); color: #2196f3; }
        .badge-cancelled { background: rgba(229,57,53,.15); color: #ef5350; }
        .badge-active { background: rgba(76,175,80,.15); color: #4caf50; }
        .badge-inactive { background: rgba(136,136,136,.15); color: #888; }
        .badge-unread { background: rgba(229,57,53,.15); color: var(--red); }
        .badge-read { background: rgba(136,136,136,.15); color: #888; }
        .btn { display: inline-flex; align-items: center; gap: 6px; padding: 8px 16px; border-radius: 6px; font-size: 13px; font-weight: 500; cursor: pointer; border: none; text-decoration: none; transition: all .2s; }
        .btn-red { background: var(--red); color: #fff; }
        .btn-red:hover { background: #c62828; }
        .btn-green { background: var(--green); color: #fff; }
        .btn-sm { padding: 5px 11px; font-size: 12px; }
        .btn-ghost { background: transparent; border: 1px solid var(--border); color: #ccc; }
        .btn-ghost:hover { border-color: #555; color: #fff; }
        .btn-danger { background: rgba(229,57,53,.15); border: 1px solid rgba(229,57,53,.3); color: var(--red); }
        .btn-danger:hover { background: var(--red); color: #fff; }
        .form-group { margin-bottom: 16px; }
        .form-label { display: block; font-size: 13px; font-weight: 500; color: #bbb; margin-bottom: 6px; }
        .form-control { width: 100%; background: #111; border: 1px solid var(--border); color: #e0e0e0; padding: 9px 13px; border-radius: 6px; font-size: 14px; transition: border .2s; outline: none; }
        .form-control:focus { border-color: var(--red); }
        select.form-control option { background: #1a1a1a; }
        textarea.form-control { resize: vertical; min-height: 100px; }
        .form-check { display: flex; align-items: center; gap: 8px; }
        .form-check input { width: 16px; height: 16px; accent-color: var(--red); }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
        .alert { padding: 12px 16px; border-radius: 6px; font-size: 13px; margin-bottom: 16px; display: flex; align-items: center; gap: 8px; }
        .alert-success { background: rgba(76,175,80,.15); border: 1px solid rgba(76,175,80,.3); color: #4caf50; }
        .alert-error { background: rgba(229,57,53,.15); border: 1px solid rgba(229,57,53,.3); color: var(--red); }
        .pagination-wrap { padding: 16px 20px; border-top: 1px solid var(--border); }
        .detail-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
        .detail-item .detail-lbl { font-size: 11px; text-transform: uppercase; letter-spacing: .5px; color: var(--muted); font-weight: 600; margin-bottom: 4px; }
        .detail-item .detail-val { font-size: 14px; color: #e0e0e0; }
        .page-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 20px; }
        .page-header h1 { font-size: 20px; font-weight: 700; color: #fff; }
        .section-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .empty-state { text-align: center; padding: 48px 20px; color: var(--muted); }
        .empty-state i { font-size: 40px; margin-bottom: 12px; opacity: .4; display: block; }
        .filter-bar { display: flex; gap: 10px; align-items: center; flex-wrap: wrap; margin-bottom: 16px; }
        .filter-bar .form-control { width: auto; }
    </style>
</head>
<body>
<aside class="sidebar">
    <div class="sidebar-logo">
        <img src="{{ asset('images/skynetlogo.jpg') }}" alt="SkyNet Labour Services">
        <span class="admin-badge">ADMIN</span>
    </div>
    <nav class="sidebar-nav">
        <div class="nav-section">Main</div>
        <a href="{{ route('admin.dashboard') }}" class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="fas fa-chart-pie"></i> Dashboard
        </a>
        <div class="nav-section" style="margin-top:8px">Manage</div>
        <a href="{{ route('admin.jobs.index') }}" class="nav-item {{ request()->routeIs('admin.jobs.*') ? 'active' : '' }}">
            <i class="fas fa-briefcase"></i> Job Listings
        </a>
        <a href="{{ route('admin.applications.index') }}" class="nav-item {{ request()->routeIs('admin.applications.*') ? 'active' : '' }}">
            <i class="fas fa-file-alt"></i> Applications
            @php $pendingApps = \App\Models\Application::where('status','pending')->count(); @endphp
            @if($pendingApps > 0)<span class="nav-badge">{{ $pendingApps }}</span>@endif
        </a>
        <a href="{{ route('admin.bookings.index') }}" class="nav-item {{ request()->routeIs('admin.bookings.*') ? 'active' : '' }}">
            <i class="fas fa-calendar-check"></i> Staff Bookings
            @php $pendingBookings = \App\Models\StaffBooking::where('status','pending')->count(); @endphp
            @if($pendingBookings > 0)<span class="nav-badge">{{ $pendingBookings }}</span>@endif
        </a>
        <a href="{{ route('admin.contacts.index') }}" class="nav-item {{ request()->routeIs('admin.contacts.*') ? 'active' : '' }}">
            <i class="fas fa-envelope"></i> Messages
            @php $unreadMsgs = \App\Models\ContactMessage::where('is_read',false)->count(); @endphp
            @if($unreadMsgs > 0)<span class="nav-badge">{{ $unreadMsgs }}</span>@endif
        </a>
        <div class="nav-section" style="margin-top:8px">Site</div>
        <a href="{{ route('home') }}" target="_blank" class="nav-item">
            <i class="fas fa-external-link-alt"></i> View Website
        </a>
    </nav>
    <div class="sidebar-footer">
        <div style="color:#666;font-size:11px;">Logged in as</div>
        <div style="color:#ccc;font-weight:600;margin-top:2px;">{{ auth()->user()->name }}</div>
    </div>
</aside>
<div class="main-wrap">
    <header class="topbar">
        <div class="topbar-left">
            <div>
                <div class="page-title">@yield('page_title', 'Dashboard')</div>
                <div class="breadcrumb">
                    <a href="{{ route('admin.dashboard') }}">Admin</a>
                    @yield('breadcrumb')
                </div>
            </div>
        </div>
        <div class="topbar-right">
            <span class="admin-info">Welcome, <strong>{{ auth()->user()->name }}</strong></span>
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit" class="btn-logout"><i class="fas fa-sign-out-alt"></i> Logout</button>
            </form>
        </div>
    </header>
    <div class="content">
        @if(session('success'))
            <div class="alert alert-success"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> {{ session('error') }}</div>
        @endif
        @yield('content')
    </div>
</div>
@stack('scripts')
</body>
</html>