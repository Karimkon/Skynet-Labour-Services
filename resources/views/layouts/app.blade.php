<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="@yield('meta_description', 'SkyNet Labour Services – Uganda\'s trusted labour hire and staffing agency. Contract labour, temporary hire, domestic staff, security guards and more.')">
    <title>@yield('title', 'SkyNet Labour Services') | Premium Labour Hire Uganda</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/skynetlogo.jpg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,300;0,14..32,400;0,14..32,500;0,14..32,600;0,14..32,700;0,14..32,800;0,14..32,900;1,14..32,400&family=Montserrat:wght@700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.5.2/css/all.min.css">
    <style>
        /* ============================================================
           CSS VARIABLES
        ============================================================ */
        :root {
            --red:         #e83646;
            --red-dark:    #c0232f;
            --red-light:   #f87171;
            --navy:        #1b3557;
            --navy-dark:   #122540;
            --green:       #2E7D32;
            --green-light: #43A047;
            --green-bright:#66BB6A;
            --white:       #ffffff;
            --light:       #f7f8fa;
            --dark:        #ffffff;   /* kept for page compat */
            --dark2:       #f5f5f5;
            --dark3:       #f8f8f8;
            --dark4:       #f0f0f0;
            --dark5:       #e8e8e8;
            --border:      #e5e7eb;
            --text:        #1a1a1a;
            --text-muted:  #333333;
            --text-dim:    #555555;
        }

        /* ============================================================
           RESET & BASE
        ============================================================ */
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        html { scroll-behavior: smooth; overflow-x: hidden; }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            font-size: 17px;
            background: #ffffff;
            color: var(--text);
            line-height: 1.75;
            overflow-x: hidden;
        }

        /* Force Inter everywhere — target only real elements, NOT pseudo-elements (which Font Awesome needs) */
        h1, h2, h3, h4, h5, h6,
        p, span, a, li, td, th,
        label, input, textarea, select, button,
        div, section, article, header, footer, nav, main,
        .section-title, .page-hero-title,
        .hero-title, .cta-inner h2, .why-badge-num {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif !important;
        }

        a { color: inherit; text-decoration: none; transition: all 0.25s ease; }
        img { max-width: 100%; height: auto; }

        .container      { max-width: 1200px; margin: 0 auto; padding: 0 24px; }
        .container-wide { max-width: 1400px; margin: 0 auto; padding: 0 24px; }

        /* Scrollbar */
        ::-webkit-scrollbar { width: 5px; }
        ::-webkit-scrollbar-track { background: #f0f0f0; }
        ::-webkit-scrollbar-thumb { background: var(--red); border-radius: 3px; }

        /* ============================================================
           TOP BAR  — red left / navy right diagonal split
        ============================================================ */
        .topbar {
            height: 44px;
            background: var(--navy);
            position: relative;
            overflow: hidden;
            z-index: 200;
        }
        /* Red diagonal section covering left ~55% */
        .topbar::before {
            content: '';
            position: absolute;
            left: 0; top: 0; bottom: 0;
            width: 58%;
            background: var(--red);
            clip-path: polygon(0 0, 100% 0, calc(100% - 34px) 100%, 0 100%);
            z-index: 0;
        }
        .topbar-inner {
            position: relative;
            z-index: 1;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 24px;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .topbar-left {
            display: flex;
            align-items: center;
            gap: 22px;
        }
        .topbar-left a {
            color: #fff;
            font-size: 13px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 7px;
            opacity: 0.96;
            letter-spacing: -0.01em;
        }
        .topbar-left a:hover { opacity: 1; }
        .topbar-left a i { font-size: 11px; }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 14px;
        }
        .topbar-right .follow-label {
            color: rgba(255,255,255,0.82);
            font-size: 13px;
            font-weight: 500;
            letter-spacing: -0.01em;
        }
        .topbar-social {
            display: flex;
            gap: 14px;
            align-items: center;
        }
        .topbar-social a {
            color: rgba(255,255,255,0.75);
            font-size: 13px;
            transition: color 0.2s;
        }
        .topbar-social a:hover { color: #fff; }

        /* ============================================================
           NAVBAR
        ============================================================ */
        .navbar {
            background: #ffffff;
            position: sticky;
            top: 0;
            z-index: 999;
            border-bottom: 1px solid #f0f2f4;
            transition: box-shadow 0.3s ease, border-color 0.3s;
        }
        .navbar.scrolled {
            box-shadow: 0 2px 24px rgba(0,0,0,0.09);
            border-bottom-color: transparent;
        }
        .navbar-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 120px;
        }

        /* Logo — large like workforce.ae */
        .logo { display: flex; align-items: center; flex-shrink: 0; }
        .logo img { height: 110px; width: auto; display: block; }

        /* Nav Links */
        .nav-links {
            display: flex;
            align-items: center;
            list-style: none;
            gap: 0;
        }
        .nav-links > li { position: relative; }
        .nav-links > li > a {
            display: flex;
            align-items: center;
            gap: 6px;
            padding: 42px 18px;
            font-size: 16px;
            font-weight: 500;
            color: #1a2332;
            white-space: nowrap;
            transition: color 0.2s;
            letter-spacing: 0;
        }
        .nav-links > li > a:hover,
        .nav-links > li > a.active { color: #000000; font-weight: 700; }
        .nav-links > li > a .chevron {
            font-size: 9px;
            color: #9ca3af;
            transition: transform 0.25s ease;
        }
        .nav-links > li:hover > a .chevron { transform: rotate(180deg); }

        /* Dropdown */
        .dropdown {
            position: absolute;
            top: 100%;
            left: 0;
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-top: 2.5px solid var(--red);
            min-width: 215px;
            opacity: 0;
            visibility: hidden;
            transform: translateY(-8px);
            transition: opacity 0.22s ease, transform 0.22s ease, visibility 0.22s;
            box-shadow: 0 12px 40px rgba(0,0,0,0.10);
            z-index: 100;
            list-style: none;
            padding: 8px 0;
        }
        .nav-links > li:hover .dropdown {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }
        .dropdown li a {
            display: block;
            padding: 11px 20px;
            font-size: 15.5px;
            font-weight: 400;
            color: #374151;
            letter-spacing: -0.01em;
            transition: color 0.15s, background 0.15s, padding-left 0.15s;
        }
        .dropdown li a:hover {
            background: #fff5f5;
            color: var(--red);
            padding-left: 26px;
        }

        /* Nav Actions */
        .nav-actions {
            display: flex;
            align-items: center;
            gap: 14px;
            flex-shrink: 0;
        }
        .nav-search-btn {
            width: 38px; height: 38px;
            display: flex; align-items: center; justify-content: center;
            color: #4b5563;
            font-size: 16px;
            border-radius: 50%;
            transition: all 0.2s;
            cursor: pointer;
        }
        .nav-search-btn:hover { background: #f3f4f6; color: var(--navy); }

        .btn-book {
            background: var(--red);
            color: #fff !important;
            padding: 13px 28px;
            font-size: 16px;
            font-weight: 600;
            border-radius: 5px;
            border: none;
            cursor: pointer;
            transition: background 0.2s, transform 0.15s;
            white-space: nowrap;
            letter-spacing: -0.01em;
            display: inline-block;
        }
        .btn-book:hover { background: var(--red-dark); transform: translateY(-1px); color: #fff; }

        /* Old nav btn classes kept for page compat */
        .btn-outline-red {
            padding: 10px 22px;
            border: 2px solid var(--red);
            color: var(--red);
            border-radius: 5px;
            font-size: 14px;
            font-weight: 600;
            transition: all 0.25s;
        }
        .btn-outline-red:hover { background: var(--red); color: #fff; }
        .btn-red {
            padding: 10px 22px;
            background: var(--red);
            color: #fff;
            border-radius: 5px;
            font-size: 14px;
            font-weight: 600;
            border: none;
            transition: all 0.25s;
        }
        .btn-red:hover { background: var(--red-dark); color: #fff; transform: translateY(-1px); }

        /* Hamburger */
        .hamburger {
            display: none;
            flex-direction: column;
            gap: 5px;
            cursor: pointer;
            padding: 6px;
            border-radius: 4px;
        }
        .hamburger span {
            width: 24px; height: 2px;
            background: var(--navy);
            border-radius: 2px;
            transition: all 0.28s ease;
            display: block;
        }
        .hamburger.open span:nth-child(1) { transform: rotate(45deg) translate(5px, 5px); }
        .hamburger.open span:nth-child(2) { opacity: 0; transform: scaleX(0); }
        .hamburger.open span:nth-child(3) { transform: rotate(-45deg) translate(5px, -5px); }

        /* Mobile Nav */
        .mobile-nav {
            background: #fff;
            border-top: 1px solid #f0f2f4;
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.36s cubic-bezier(0.4,0,0.2,1);
        }
        .mobile-nav.open { max-height: 640px; }
        .mobile-nav-inner { padding: 6px 0 18px; }
        .mobile-nav a {
            display: block;
            padding: 13px 24px;
            font-size: 15px;
            font-weight: 500;
            color: #374151;
            border-bottom: 1px solid #f5f5f5;
            letter-spacing: -0.01em;
            transition: color 0.15s, background 0.15s;
        }
        .mobile-nav a:hover { color: var(--red); background: #fff5f5; }
        .mobile-nav .mobile-book {
            margin: 16px 24px 2px;
            display: block;
            background: var(--red);
            color: #fff !important;
            text-align: center;
            padding: 13px 20px;
            border-radius: 5px;
            font-weight: 600;
            font-size: 15px;
            border-bottom: none;
        }
        .mobile-nav .mobile-book:hover { background: var(--red-dark); }

        /* ============================================================
           UTILITIES
        ============================================================ */
        .section    { padding: 80px 0; }
        .section-sm { padding: 50px 0; }

        .section-title {
            font-family: 'Inter', sans-serif;
            font-size: 44px;
            font-weight: 700;
            color: var(--navy);
            line-height: 1.2;
            letter-spacing: -0.03em;
            margin-bottom: 16px;
        }
        .section-subtitle {
            font-size: 18px;
            color: var(--text-muted);
            line-height: 1.8;
            max-width: 640px;
        }
        .section-header { margin-bottom: 50px; }
        .section-header.center { text-align: center; }
        .section-header.center .section-subtitle { margin: 0 auto; }

        .divider {
            width: 36px; height: 3px;
            background: var(--red);
            margin: 10px 0 18px;
            border-radius: 2px;
        }
        .divider.center { margin: 10px auto 18px; }

        .badge {
            display: inline-block;
            padding: 5px 14px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            margin-bottom: 12px;
        }
        .badge-red   { background: rgba(232,54,70,0.10); color: var(--red); border: 1px solid rgba(232,54,70,0.25); }
        .badge-green { background: rgba(67,160,71,0.12); color: var(--green-bright); border: 1px solid rgba(67,160,71,0.25); }

        /* Buttons */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 13px 30px;
            border-radius: 5px;
            font-weight: 600;
            font-size: 15px;
            cursor: pointer;
            transition: all 0.25s ease;
            border: none;
            letter-spacing: -0.01em;
        }
        .btn-primary  { background: var(--red); color: #fff; }
        .btn-primary:hover  { background: var(--red-dark); color: #fff; transform: translateY(-1px); }
        .btn-secondary { background: transparent; color: #fff; border: 2px solid rgba(255,255,255,0.45); }
        .btn-secondary:hover { border-color: #fff; background: rgba(255,255,255,0.12); color: #fff; }
        .btn-green  { background: var(--green-light); color: #fff; }
        .btn-green:hover { background: var(--green); color: #fff; transform: translateY(-1px); }
        .btn-outline { background: transparent; color: var(--red); border: 2px solid var(--red); }
        .btn-outline:hover { background: var(--red); color: #fff; }
        .btn-lg { padding: 16px 38px; font-size: 16px; }
        .btn-sm { padding: 9px 20px; font-size: 13px; }

        /* Cards */
        .card {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 10px;
            overflow: hidden;
            transition: all 0.3s ease;
        }
        .card:hover {
            border-color: var(--red);
            transform: translateY(-4px);
            box-shadow: 0 16px 48px rgba(232,54,70,0.12);
        }

        /* Grids */
        .grid-2 { display: grid; grid-template-columns: repeat(2,1fr); gap: 24px; }
        .grid-3 { display: grid; grid-template-columns: repeat(3,1fr); gap: 24px; }
        .grid-4 { display: grid; grid-template-columns: repeat(4,1fr); gap: 24px; }

        /* Alerts */
        .alert { padding: 14px 18px; border-radius: 7px; margin-bottom: 20px; font-size: 14px; display: flex; align-items: center; gap: 10px; }
        .alert-success { background: #f0fdf4; border: 1px solid #bbf7d0; color: #15803d; }
        .alert-error   { background: #fff1f2; border: 1px solid #fecdd3; color: #be123c; }

        /* Forms */
        .form-group { margin-bottom: 20px; }
        .form-label {
            display: block; font-size: 13px; font-weight: 600;
            color: var(--text-muted); margin-bottom: 6px;
            text-transform: uppercase; letter-spacing: 0.04em;
        }
        .form-control {
            width: 100%;
            padding: 12px 16px;
            background: #fff;
            border: 1.5px solid #d1d5db;
            border-radius: 6px;
            color: var(--text);
            font-size: 15px;
            font-family: 'Inter', sans-serif;
            transition: border-color 0.2s, box-shadow 0.2s;
        }
        .form-control:focus { outline: none; border-color: var(--red); box-shadow: 0 0 0 3px rgba(232,54,70,0.08); }
        .form-control::placeholder { color: var(--text-dim); }
        select.form-control { cursor: pointer; }
        textarea.form-control { resize: vertical; min-height: 120px; }
        .form-error { color: var(--red); font-size: 12px; margin-top: 4px; }

        /* Page Hero */
        .page-hero {
            background: linear-gradient(135deg, var(--navy) 0%, var(--navy-dark) 100%);
            padding: 60px 0;
            position: relative;
            overflow: hidden;
        }
        .page-hero::after {
            content: '';
            position: absolute;
            right: -80px; top: -80px;
            width: 320px; height: 320px;
            background: rgba(232,54,70,0.07);
            border-radius: 50%;
        }
        .page-hero-title {
            font-size: 38px;
            font-weight: 700;
            color: #fff;
            letter-spacing: -0.03em;
            margin-bottom: 10px;
        }
        .breadcrumb { display: flex; align-items: center; gap: 8px; font-size: 13px; color: rgba(255,255,255,0.6); }
        .breadcrumb a { color: rgba(255,255,255,0.6); }
        .breadcrumb a:hover { color: #fff; }
        .breadcrumb i { font-size: 9px; }

        /* Gradient text */
        .gradient-text {
            background: linear-gradient(135deg, var(--red), var(--green-bright));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* ============================================================
           FOOTER — white background, like workforce.ae
        ============================================================ */
        .footer {
            background: #ffffff;
            border-top: 1px solid #e5e7eb;
            padding: 68px 0 0;
        }
        .footer-grid {
            display: grid;
            grid-template-columns: 1.9fr 1fr 1.35fr 1.15fr;
            gap: 48px;
            padding-bottom: 52px;
            border-bottom: 1px solid #e5e7eb;
            margin-bottom: 0;
        }

        /* Brand column */
        .footer-brand .footer-logo { display: block; margin-bottom: 18px; }
        .footer-brand .footer-logo img { height: 90px; width: auto; }
        .footer-brand p {
            color: #6b7280;
            font-size: 16px;
            line-height: 1.82;
            margin-bottom: 22px;
        }
        .footer-socials { display: flex; gap: 9px; }
        .footer-socials a {
            width: 38px; height: 38px;
            border: 1.5px solid #d1d5db;
            border-radius: 4px;
            display: flex; align-items: center; justify-content: center;
            color: #6b7280;
            font-size: 14px;
            transition: all 0.2s;
        }
        .footer-socials a:hover { border-color: var(--red); color: var(--red); }

        /* Column headings */
        .footer-col h4 {
            font-size: 13px;
            font-weight: 700;
            letter-spacing: 0.07em;
            text-transform: uppercase;
            color: var(--navy);
            margin-bottom: 16px;
            padding-bottom: 12px;
            position: relative;
        }
        .footer-col h4::after {
            content: '';
            position: absolute;
            bottom: 0; left: 0;
            width: 28px; height: 2.5px;
            background: var(--red);
            border-radius: 2px;
        }

        /* Column links */
        .footer-col ul { list-style: none; }
        .footer-col ul li { margin-bottom: 9px; }
        .footer-col ul li a {
            display: flex;
            align-items: center;
            gap: 7px;
            color: #6b7280;
            font-size: 16px;
            transition: color 0.15s, padding-left 0.15s;
        }
        .footer-col ul li a::before {
            content: '›';
            color: var(--red);
            font-size: 17px;
            line-height: 1;
            flex-shrink: 0;
        }
        .footer-col ul li a:hover { color: var(--navy); padding-left: 4px; }

        /* Contact column */
        .footer-contact-list { list-style: none !important; }
        .footer-contact-list li {
            display: flex !important;
            align-items: flex-start;
            gap: 12px;
            margin-bottom: 14px !important;
            color: #6b7280;
            font-size: 16px;
        }
        .footer-contact-list li::before { display: none !important; }
        .fc-icon {
            width: 32px; height: 32px;
            border: 1.5px solid #e5e7eb;
            border-radius: 4px;
            display: flex; align-items: center; justify-content: center;
            color: var(--red);
            font-size: 13px;
            flex-shrink: 0;
            margin-top: 1px;
        }
        .footer-contact-list a { color: #6b7280; }
        .footer-contact-list a:hover { color: var(--red); }

        /* Bottom bar */
        .footer-bottom {
            padding: 20px 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 13.5px;
            color: #9ca3af;
        }
        .footer-bottom-links { display: flex; gap: 22px; }
        .footer-bottom-links a { color: #9ca3af; }
        .footer-bottom-links a:hover { color: var(--red); }

        /* ============================================================
           ANIMATIONS
        ============================================================ */
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(28px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        @keyframes fadeIn {
            from { opacity: 0; } to { opacity: 1; }
        }
        @keyframes float {
            0%,100% { transform: translateY(0); }
            50%      { transform: translateY(-10px); }
        }
        @keyframes pulse {
            0%,100% { opacity: 1; } 50% { opacity: 0.6; }
        }
        @keyframes waPulse {
            0%,100% { box-shadow: 0 4px 20px rgba(37,211,102,0.45); }
            50%      { box-shadow: 0 6px 28px rgba(37,211,102,0.7); }
        }

        .animate-fadeInUp { animation: fadeInUp 0.6s ease forwards; }
        .animate-fadeIn   { animation: fadeIn 0.6s ease forwards; }

        .animate-on-scroll {
            opacity: 0;
            transform: translateY(26px);
            transition: opacity 0.65s ease, transform 0.65s ease;
        }
        .animate-on-scroll.visible {
            opacity: 1;
            transform: translateY(0);
        }

        /* ============================================================
           RESPONSIVE
        ============================================================ */
        @media (max-width: 1100px) {
            .nav-links > li > a { padding: 34px 12px; font-size: 15px; }
            .footer-grid { grid-template-columns: 1fr 1fr; gap: 36px; }
            .grid-4 { grid-template-columns: repeat(2,1fr); }
        }
        @media (max-width: 768px) {
            /* Hide desktop topbar on mobile */
            .topbar { display: none; }
            .nav-links, .nav-actions { display: none; }
            .hamburger { display: flex; }
            .section { padding: 50px 0; }
            .section-title { font-size: 32px; }
            .footer-grid { grid-template-columns: 1fr; gap: 28px; }
            .grid-3, .grid-2 { grid-template-columns: 1fr; }
            .grid-4 { grid-template-columns: repeat(2,1fr); }
            .footer-bottom { flex-direction: column; gap: 10px; text-align: center; }
            /* Extra bottom padding so fixed bar doesn't cover content */
            body { padding-bottom: 68px; }
            /* Smaller logo on mobile */
            .logo img { height: 90px; }
            .navbar-inner { height: 100px; }
        }
        @media (max-width: 480px) {
            .grid-4 { grid-template-columns: 1fr 1fr; }
        }

        /* ============================================================
           MOBILE FIXED BOTTOM CONTACT BAR — like workforce.ae
        ============================================================ */
        .mobile-contact-bar {
            display: none;
        }
        @media (max-width: 768px) {
            .mobile-contact-bar {
                display: flex;
                position: fixed;
                bottom: 0; left: 0; right: 0;
                z-index: 9998;
                background: var(--red);
                height: 64px;
            }
            .mobile-contact-bar a {
                flex: 1;
                display: flex;
                align-items: center;
                justify-content: center;
                color: #fff;
                font-size: 24px;
                position: relative;
                transition: background 0.2s;
            }
            .mobile-contact-bar a:hover,
            .mobile-contact-bar a:active { background: var(--red-dark); }
            /* Dividers between icons */
            .mobile-contact-bar a + a::before {
                content: '';
                position: absolute;
                left: 0; top: 16px; bottom: 16px;
                width: 1px;
                background: rgba(255,255,255,0.35);
            }
        }
    </style>
    @stack('styles')
</head>
<body>

    <!-- ===================== TOP BAR ===================== -->
    <div class="topbar">
        <div class="topbar-inner">
            <div class="topbar-left">
                <a href="tel:+256776774834">
                    <i class="fas fa-phone-alt"></i>
                    <span>+256 776 774 834</span>
                </a>
                <a href="tel:+256709352900">
                    <i class="fas fa-phone-alt"></i>
                    <span>+256 709 352 900</span>
                </a>
                <a href="mailto:info@skynetlabour.com">
                    <i class="fas fa-envelope"></i>
                    <span>info@skynetlabour.com</span>
                </a>
            </div>
            <div class="topbar-right">
                <span class="follow-label">Follow Us:</span>
                <div class="topbar-social">
                    <a href="#" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                    <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
                    <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                </div>
            </div>
        </div>
    </div>

    <!-- ===================== NAVBAR ===================== -->
    <nav class="navbar" id="navbar">
        <div class="container">
            <div class="navbar-inner">

                <!-- Logo -->
                <a href="{{ route('home') }}" class="logo">
                    <img src="{{ asset('images/skynetlogo.jpg') }}" alt="SkyNet Labour Services">
                </a>

                <!-- Desktop Nav Links -->
                <ul class="nav-links">
                    <li>
                        <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Home</a>
                    </li>
                    <li>
                        <a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'active' : '' }}">About</a>
                    </li>
                    <li>
                        <a href="{{ route('services') }}" class="{{ request()->routeIs('services') ? 'active' : '' }}">
                            Services <i class="fas fa-chevron-down chevron"></i>
                        </a>
                        <ul class="dropdown">
                            <li><a href="{{ route('services') }}#contract">Contract Labour</a></li>
                            <li><a href="{{ route('services') }}#staffing">Labour Staffing</a></li>
                            <li><a href="{{ route('services') }}#supply">Labour Supply</a></li>
                            <li><a href="{{ route('services') }}#temporary">Temporary Hire</a></li>
                            <li><a href="{{ route('services') }}#domestic">Domestic &amp; Unskilled</a></li>
                        </ul>
                    </li>
                    <li>
                        <a href="#">Industries <i class="fas fa-chevron-down chevron"></i></a>
                        <ul class="dropdown">
                            <li><a href="{{ route('jobs.index') }}?sector=Construction">Construction</a></li>
                            <li><a href="{{ route('jobs.index') }}?sector=Oil+%26+Gas">Oil &amp; Gas</a></li>
                            <li><a href="{{ route('jobs.index') }}?sector=Healthcare">Healthcare</a></li>
                            <li><a href="{{ route('jobs.index') }}?sector=Hospitality">Hospitality</a></li>
                            <li><a href="{{ route('jobs.index') }}?sector=Logistics">Logistics &amp; Warehousing</a></li>
                            <li><a href="{{ route('jobs.index') }}?sector=Facility">Facility Management</a></li>
                            <li><a href="{{ route('jobs.index') }}?sector=Retail">Retail &amp; E-Commerce</a></li>
                            <li><a href="{{ route('jobs.index') }}?sector=Security">Security</a></li>
                            <li><a href="{{ route('jobs.index') }}?sector=Domestic">Domestic &amp; Household</a></li>
                            <li><a href="{{ route('jobs.index') }}?sector=Agriculture">Agriculture</a></li>
                            <li><a href="{{ route('jobs.index') }}?sector=Transport">Transport &amp; Drivers</a></li>
                            <li><a href="{{ route('jobs.index') }}?sector=Manufacturing">Manufacturing</a></li>
                        </ul>
                    </li>
                    <li>
                        <a href="{{ route('why-us') }}" class="{{ request()->routeIs('why-us') ? 'active' : '' }}">Why Us</a>
                    </li>
                    <li>
                        <a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'active' : '' }}">Contact Us</a>
                    </li>
                </ul>

                <!-- Desktop Actions -->
                <div class="nav-actions">
                    <a href="{{ route('jobs.index') }}" class="nav-search-btn" title="Browse Jobs">
                        <i class="fas fa-search"></i>
                    </a>
                    <a href="{{ route('book-staff') }}" class="btn-book">Book Manpower</a>
                </div>

                <!-- Hamburger -->
                <div class="hamburger" id="hamburger" aria-label="Open menu">
                    <span></span><span></span><span></span>
                </div>

            </div>
        </div>

        <!-- Mobile Nav Drawer -->
        <div class="mobile-nav" id="mobileNav">
            <div class="mobile-nav-inner">
                <a href="{{ route('home') }}">Home</a>
                <a href="{{ route('about') }}">About Us</a>
                <a href="{{ route('why-us') }}">Why Us</a>
                <a href="{{ route('services') }}">Services</a>
                <a href="{{ route('jobs.index') }}">Industries &amp; Jobs</a>
                <a href="{{ route('contact') }}">Contact Us</a>
                <a href="{{ route('book-staff') }}" class="mobile-book">Book Manpower</a>
            </div>
        </div>
    </nav>

    <!-- ===================== CONTENT ===================== -->
    <main>
        @yield('content')
    </main>

    <!-- ===================== FOOTER ===================== -->
    <footer class="footer">
        <div class="container">
            <div class="footer-grid">

                <!-- Brand -->
                <div class="footer-brand">
                    <a href="{{ route('home') }}" class="footer-logo">
                        <img src="{{ asset('images/skynetlogo.jpg') }}" alt="SkyNet Labour Services">
                    </a>
                    <p>SkyNet Labour Services is Uganda's trusted manpower supply company, connecting businesses with skilled and reliable professionals across various industries in East &amp; Central Africa.</p>
                    <div class="footer-socials">
                        <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                        <a href="#" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>

                <!-- Quick Links -->
                <div class="footer-col">
                    <h4>Quick Links</h4>
                    <ul>
                        <li><a href="{{ route('about') }}">About Us</a></li>
                        <li><a href="{{ route('why-us') }}">Why Choose Us</a></li>
                        <li><a href="{{ route('services') }}">Our Services</a></li>
                        <li><a href="{{ route('jobs.index') }}">Find Jobs</a></li>
                        <li><a href="{{ route('contact') }}">Contact Us</a></li>
                    </ul>
                </div>

                <!-- Contact Us -->
                <div class="footer-col">
                    <h4>Contact Us</h4>
                    <ul class="footer-contact-list">
                        <li>
                            <div class="fc-icon"><i class="fas fa-phone-alt"></i></div>
                            <div><a href="tel:+256776774834">+256 776 774 834</a></div>
                        </li>
                        <li>
                            <div class="fc-icon"><i class="fab fa-whatsapp"></i></div>
                            <div><a href="https://wa.me/256776774834" target="_blank">+256 776 774 834</a></div>
                        </li>
                        <li>
                            <div class="fc-icon"><i class="fas fa-envelope"></i></div>
                            <div><a href="mailto:info@skynetlabour.com">info@skynetlabour.com</a></div>
                        </li>
                        <li>
                            <div class="fc-icon"><i class="fas fa-globe"></i></div>
                            <div><a href="http://www.skynetlabour.com" target="_blank">www.skynetlabour.com</a></div>
                        </li>
                    </ul>
                </div>

                <!-- Services -->
                <div class="footer-col">
                    <h4>Our Services</h4>
                    <ul>
                        <li><a href="{{ route('services') }}#contract">Contract Labour</a></li>
                        <li><a href="{{ route('services') }}#staffing">Labour Staffing</a></li>
                        <li><a href="{{ route('services') }}#supply">Labour Supply</a></li>
                        <li><a href="{{ route('services') }}#temporary">Temporary Hire</a></li>
                        <li><a href="{{ route('services') }}#domestic">Domestic Staff</a></li>
                        <li><a href="{{ route('book-staff') }}">Book Manpower</a></li>
                    </ul>
                </div>

            </div><!-- /.footer-grid -->

            <!-- Bottom Bar -->
            <div class="footer-bottom">
                <p>&copy; {{ date('Y') }} SkyNet Labour Services Ltd. Plot 1336 Portbell Road, Kitintale, Kampala, Uganda.</p>
                <div class="footer-bottom-links">
                    <a href="#">Privacy Policy</a>
                    <a href="#">Terms of Service</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- ===================== MOBILE BOTTOM CONTACT BAR ===================== -->
    <div class="mobile-contact-bar">
        <a href="tel:+256776774834" aria-label="Call us">
            <i class="fas fa-phone-alt"></i>
        </a>
        <a href="mailto:info@skynetlabour.com" aria-label="Email us">
            <i class="fas fa-envelope"></i>
        </a>
        <a href="https://wa.me/256776774834" target="_blank" aria-label="WhatsApp">
            <i class="fab fa-whatsapp"></i>
        </a>
    </div>


    <script>
        // ── Sticky navbar shadow on scroll
        const navbar = document.getElementById('navbar');
        window.addEventListener('scroll', () => {
            navbar.classList.toggle('scrolled', window.scrollY > 10);
        }, { passive: true });

        // ── Hamburger / mobile nav
        const hamburger = document.getElementById('hamburger');
        const mobileNav  = document.getElementById('mobileNav');
        hamburger.addEventListener('click', () => {
            hamburger.classList.toggle('open');
            mobileNav.classList.toggle('open');
        });

        // ── Animate elements on scroll
        const aosObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                    aosObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12 });

        document.querySelectorAll('.animate-on-scroll').forEach(el => aosObserver.observe(el));
    </script>

    @stack('scripts')
</body>
</html>
