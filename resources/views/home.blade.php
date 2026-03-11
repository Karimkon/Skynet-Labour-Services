@extends('layouts.app')

@section('title', 'SkyNet Labour Services – Uganda\'s Premier Labour Hire Agency')

@push('styles')
<style>
    /* ===== HERO ===== */
    .hero {
        position: relative;
        min-height: 90vh;
        display: flex;
        align-items: center;
        overflow: hidden;
        background: var(--dark);
    }
    .hero-slider { position: absolute; inset: 0; }
    .hero-slide {
        position: absolute;
        inset: 0;
        background-size: cover;
        background-position: center;
        opacity: 0;
        transition: opacity 1s ease;
    }
    .hero-slide.active { opacity: 1; }
    .hero-slide::after {
        content: '';
        position: absolute;
        inset: 0;
        background: linear-gradient(135deg, rgba(0,0,0,0.55) 0%, rgba(0,0,0,0.25) 60%, rgba(0,0,0,0.1) 100%);
    }
    .hero-slide-1 { background-image: url('https://images.unsplash.com/photo-1504307651254-35680f356dfd?w=1600&q=80'); }
    .hero-slide-2 { background-image: url('https://images.unsplash.com/photo-1581578731548-c64695cc6952?w=1600&q=80'); }
    .hero-slide-3 { background-image: url('https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=1600&q=80'); }
    .hero-content {
        position: relative;
        z-index: 2;
        max-width: 680px;
    }
    .hero-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: rgba(229,57,53,0.15);
        border: 1px solid rgba(229,57,53,0.4);
        border-radius: 50px;
        padding: 6px 16px;
        font-size: 12px;
        font-weight: 600;
        color: var(--red-light);
        letter-spacing: 0.5px;
        text-transform: uppercase;
        margin-bottom: 24px;
    }
    .hero-badge i { color: var(--red); }
    .hero-title {
        font-family: 'Montserrat', sans-serif;
        font-size: clamp(36px, 5vw, 64px);
        font-weight: 900;
        line-height: 1.1;
        margin-bottom: 20px;
        color: #fff;
    }
    .hero-title .line-red { color: var(--red); display: block; }
    .hero-title .line-green { color: var(--green-bright); display: block; }
    .hero-subtitle {
        font-size: 17px;
        color: rgba(255,255,255,0.75);
        line-height: 1.7;
        margin-bottom: 36px;
        max-width: 520px;
    }
    .hero-actions { display: flex; gap: 14px; flex-wrap: wrap; margin-bottom: 50px; }
    .hero-stats {
        display: flex;
        gap: 30px;
        flex-wrap: wrap;
    }
    .hero-stat { text-align: center; }
    .hero-stat-num {
        font-family: 'Montserrat', sans-serif;
        font-size: 28px;
        font-weight: 900;
        color: #fff;
        line-height: 1;
    }
    .hero-stat-num span { color: var(--red); }
    .hero-stat-label { font-size: 12px; color: rgba(255,255,255,0.5); text-transform: uppercase; letter-spacing: 0.5px; margin-top: 4px; }
    .hero-stat-divider { width: 1px; background: rgba(255,255,255,0.1); }

    /* Slider dots */
    .hero-dots {
        position: absolute;
        right: 30px;
        top: 50%;
        transform: translateY(-50%);
        display: flex;
        flex-direction: column;
        gap: 10px;
        z-index: 10;
    }
    .hero-dot {
        width: 8px; height: 8px;
        border-radius: 50%;
        background: rgba(255,255,255,0.3);
        cursor: pointer;
        transition: all 0.3s;
    }
    .hero-dot.active { background: var(--red); transform: scale(1.3); }

    /* Scroll indicator */
    .scroll-indicator {
        position: absolute;
        bottom: 30px;
        left: 50%;
        transform: translateX(-50%);
        z-index: 10;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 8px;
        color: rgba(255,255,255,0.4);
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    .scroll-indicator span { width: 1px; height: 40px; background: rgba(255,255,255,0.2); animation: scrollDown 1.5s infinite; }
    @keyframes scrollDown { 0%,100% { transform: scaleY(1); opacity: 1; } 50% { transform: scaleY(0.5); opacity: 0.3; } }

    /* ===== QUICK SEARCH BAR ===== */
    .search-bar-section {
        background: var(--dark2);
        border-bottom: 1px solid var(--border);
        padding: 0;
        position: relative;
        z-index: 5;
    }
    .search-bar {
        display: flex;
        align-items: stretch;
        background: #ffffff;
        border: 1px solid #e0e0e0;
        border-radius: 12px;
        overflow: hidden;
        transform: translateY(-30px);
        box-shadow: 0 8px 40px rgba(0,0,0,0.10);
    }
    .search-field {
        flex: 1;
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 18px 20px;
        border-right: 1px solid #e0e0e0;
    }
    .search-field i { color: var(--red); font-size: 16px; flex-shrink: 0; }
    .search-field input {
        background: none;
        border: none;
        color: var(--text);
        font-size: 14px;
        font-family: 'Inter', sans-serif;
        width: 100%;
    }
    .search-field input:focus { outline: none; }
    .search-field input::placeholder { color: var(--text-dim); }
    .search-bar .btn-primary { border-radius: 0; padding: 18px 32px; font-size: 15px; }

    /* ===== STATS COUNTER ===== */
    .stats-section {
        background: #f5f5f5;
        border-bottom: 1px solid var(--border);
        padding: 60px 0;
    }
    .stats-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 30px; }
    .stat-card {
        text-align: center;
        padding: 30px 20px;
        border-radius: 12px;
        background: #ffffff;
        border: 1px solid #e8e8e8;
        position: relative;
        overflow: hidden;
        transition: all 0.3s;
    }
    .stat-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 3px;
        background: linear-gradient(90deg, var(--red), var(--green-light));
    }
    .stat-card:hover { transform: translateY(-4px); border-color: rgba(229,57,53,0.3); }
    .stat-icon { font-size: 28px; margin-bottom: 12px; }
    .stat-num {
        font-family: 'Montserrat', sans-serif;
        font-size: 42px;
        font-weight: 900;
        line-height: 1;
        margin-bottom: 6px;
    }
    .stat-label { font-size: 15px; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.5px; }

    /* ===== SERVICES ===== */
    .services-section { background: var(--dark); }
    .service-card {
        background: #ffffff;
        border: 1px solid #e8e8e8;
        border-radius: 12px;
        padding: 28px;
        transition: all 0.3s;
        position: relative;
        overflow: hidden;
        box-shadow: 0 2px 12px rgba(0,0,0,0.05);
    }
    .service-card::before {
        content: '';
        position: absolute;
        inset: 0;
        background: linear-gradient(135deg, rgba(229,57,53,0.05), transparent);
        opacity: 0;
        transition: opacity 0.3s;
    }
    .service-card:hover { border-color: var(--red); transform: translateY(-6px); box-shadow: 0 20px 60px rgba(229,57,53,0.12); }
    .service-card:hover::before { opacity: 1; }
    .service-icon {
        width: 52px; height: 52px;
        border-radius: 10px;
        display: flex; align-items: center; justify-content: center;
        font-size: 20px;
        margin-bottom: 16px;
    }
    .service-icon.red { background: rgba(229,57,53,0.15); color: var(--red); }
    .service-icon.green { background: rgba(67,160,71,0.15); color: var(--green-bright); }
    .service-card h3 { font-size: 18px; font-weight: 700; margin-bottom: 8px; }
    .service-card p { font-size: 15px; color: var(--text-muted); line-height: 1.7; margin-bottom: 16px; }
    .service-card a { font-size: 15px; color: var(--red); font-weight: 600; display: inline-flex; align-items: center; gap: 5px; }
    .service-card a:hover { gap: 10px; }

    /* ===== WHY US ===== */
    .why-us-section {
        background: #f5f5f5;
        position: relative;
        overflow: hidden;
    }
    .why-us-section::before {
        content: '';
        position: absolute;
        right: -200px;
        top: -200px;
        width: 600px; height: 600px;
        background: radial-gradient(circle, rgba(229,57,53,0.06) 0%, transparent 70%);
        border-radius: 50%;
    }
    .why-us-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 60px; align-items: center; }
    .why-features { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
    .why-feature {
        padding: 20px;
        background: #ffffff;
        border: 1px solid #e8e8e8;
        border-radius: 10px;
        transition: all 0.3s;
    }
    .why-feature:hover { border-color: rgba(229,57,53,0.3); }
    .why-feature-icon {
        width: 40px; height: 40px;
        border-radius: 8px;
        background: rgba(229,57,53,0.1);
        display: flex; align-items: center; justify-content: center;
        color: var(--red);
        font-size: 16px;
        margin-bottom: 12px;
    }
    .why-feature h4 { font-size: 16px; font-weight: 700; margin-bottom: 6px; color: var(--red); }
    .why-feature p { font-size: 14px; color: var(--text-muted); line-height: 1.6; }
    .why-image { position: relative; }
    .why-image-main {
        border-radius: 16px;
        overflow: hidden;
        border: 2px solid #e0e0e0;
    }
    .why-image-main img { width: 100%; height: 420px; object-fit: cover; display: block; }
    .why-badge {
        position: absolute;
        bottom: -20px;
        left: -20px;
        background: linear-gradient(135deg, var(--red), var(--red-dark));
        border-radius: 12px;
        padding: 20px;
        text-align: center;
        box-shadow: 0 10px 40px rgba(229,57,53,0.4);
    }
    .why-badge-num { font-family: 'Montserrat', sans-serif; font-size: 36px; font-weight: 900; color: #fff; line-height: 1; }
    .why-badge-text { font-size: 11px; color: rgba(255,255,255,0.8); text-transform: uppercase; letter-spacing: 0.5px; }

    /* ===== HOW IT WORKS ===== */
    .how-section { background: var(--dark); }
    .steps-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 24px; position: relative; }
    .steps-grid::before {
        content: '';
        position: absolute;
        top: 40px;
        left: 12.5%;
        right: 12.5%;
        height: 2px;
        background: linear-gradient(90deg, var(--red), var(--green-light));
        z-index: 0;
    }
    .step-card {
        text-align: center;
        padding: 30px 20px;
        position: relative;
        z-index: 1;
    }
    .step-num {
        width: 80px; height: 80px;
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        font-family: 'Montserrat', sans-serif;
        font-size: 26px;
        font-weight: 900;
        color: #fff;
        margin: 0 auto 20px;
        position: relative;
        box-shadow: 0 10px 30px rgba(229,57,53,0.3);
    }
    .step-num::after {
        content: '';
        position: absolute;
        inset: -4px;
        border-radius: 50%;
        border: 2px solid rgba(229,57,53,0.3);
    }
    .step-num-1 { background: linear-gradient(135deg, #E53935, #B71C1C); }
    .step-num-2 { background: linear-gradient(135deg, #E57373, #E53935); }
    .step-num-3 { background: linear-gradient(135deg, #43A047, #2E7D32); }
    .step-num-4 { background: linear-gradient(135deg, #66BB6A, #43A047); }
    .step-card h3 { font-size: 17px; font-weight: 700; margin-bottom: 8px; }
    .step-card p { font-size: 15px; color: var(--text-muted); line-height: 1.6; }

    /* ===== SECTORS ===== */
    .sectors-section { background: #f5f5f5; }
    .sectors-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; }
    .sector-card {
        background: #ffffff;
        border: 1px solid #e8e8e8;
        border-radius: 10px;
        padding: 20px;
        display: flex;
        align-items: center;
        gap: 14px;
        transition: all 0.3s;
        cursor: pointer;
    }
    .sector-card:hover { border-color: var(--green-light); transform: translateX(6px); }
    .sector-icon {
        width: 44px; height: 44px; flex-shrink: 0;
        border-radius: 8px;
        background: rgba(67,160,71,0.1);
        display: flex; align-items: center; justify-content: center;
        color: var(--green-bright);
        font-size: 18px;
        transition: all 0.3s;
    }
    .sector-card:hover .sector-icon { background: rgba(67,160,71,0.2); transform: scale(1.1); }
    .sector-info h4 { font-size: 17px; font-weight: 700; margin-bottom: 4px; }
    .sector-info p { font-size: 14px; color: var(--text-muted); line-height: 1.5; }

    /* ===== FEATURED JOBS ===== */
    .jobs-section { background: var(--dark); }
    .job-card {
        background: #ffffff;
        border: 1px solid #e8e8e8;
        border-radius: 12px;
        padding: 22px;
        transition: all 0.3s;
        display: flex;
        flex-direction: column;
        gap: 12px;
    }
    .job-card:hover { border-color: rgba(229,57,53,0.4); transform: translateY(-4px); box-shadow: 0 15px 40px rgba(0,0,0,0.3); }
    .job-card-header { display: flex; justify-content: space-between; align-items: flex-start; gap: 10px; }
    .job-badge { font-size: 11px; font-weight: 600; padding: 3px 10px; border-radius: 50px; background: rgba(229,57,53,0.15); color: var(--red); border: 1px solid rgba(229,57,53,0.3); white-space: nowrap; }
    .job-badge.green { background: rgba(67,160,71,0.15); color: var(--green-bright); border-color: rgba(67,160,71,0.3); }
    .job-card h3 { font-size: 17px; font-weight: 700; line-height: 1.4; color: var(--text); }
    .job-meta { display: flex; flex-wrap: wrap; gap: 12px; }
    .job-meta-item { display: flex; align-items: center; gap: 5px; font-size: 14px; color: var(--text-muted); }
    .job-meta-item i { color: var(--green-bright); font-size: 11px; }
    .job-card-footer { display: flex; justify-content: space-between; align-items: center; border-top: 1px solid #e8e8e8; padding-top: 12px; margin-top: auto; }
    .job-card-footer .btn { padding: 8px 18px; font-size: 14px; }

    /* ===== TESTIMONIALS ===== */
    .testimonials-section { background: #f5f5f5; }
    .testimonials-slider { display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px; }
    .testimonial-card {
        background: #ffffff;
        border: 1px solid #e8e8e8;
        border-radius: 12px;
        padding: 28px;
        position: relative;
        transition: all 0.3s;
    }
    .testimonial-card:hover { border-color: rgba(229,57,53,0.3); }
    .testimonial-card::before {
        content: '"';
        position: absolute;
        top: 16px;
        right: 24px;
        font-size: 80px;
        color: rgba(229,57,53,0.1);
        font-family: Georgia, serif;
        line-height: 1;
    }
    .testimonial-stars { color: #FFC107; font-size: 13px; margin-bottom: 14px; }
    .testimonial-text { font-size: 16px; color: var(--text-muted); line-height: 1.8; margin-bottom: 20px; font-style: italic; }
    .testimonial-author { display: flex; align-items: center; gap: 12px; }
    .testimonial-avatar {
        width: 44px; height: 44px;
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        font-weight: 800;
        font-size: 16px;
        color: #fff;
        flex-shrink: 0;
    }
    .testimonial-author h4 { font-size: 16px; font-weight: 700; }
    .testimonial-author p { font-size: 14px; color: var(--text-muted); }

    /* ===== FAQ ===== */
    .faq-section { background: var(--dark); }
    .faq-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
    .faq-item {
        background: #ffffff;
        border: 1px solid #e8e8e8;
        border-radius: 10px;
        overflow: hidden;
        transition: border-color 0.3s;
    }
    .faq-item.open { border-color: rgba(229,57,53,0.3); }
    .faq-question {
        padding: 18px 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        cursor: pointer;
        font-size: 16px;
        font-weight: 600;
        gap: 12px;
    }
    .faq-question i { color: var(--red); font-size: 16px; transition: transform 0.3s; flex-shrink: 0; }
    .faq-item.open .faq-question i { transform: rotate(45deg); }
    .faq-answer {
        padding: 0 20px;
        max-height: 0;
        overflow: hidden;
        transition: all 0.3s ease;
        font-size: 15px;
        color: var(--text-muted);
        line-height: 1.7;
    }
    .faq-item.open .faq-answer { padding: 0 20px 18px; max-height: 200px; }

    /* ===== CTA BANNER ===== */
    .cta-section {
        background: linear-gradient(135deg, var(--red-dark) 0%, var(--red) 40%, var(--green) 100%);
        padding: 70px 0;
        position: relative;
        overflow: hidden;
    }
    .cta-section::before {
        content: '';
        position: absolute;
        top: -50%;
        left: -10%;
        width: 500px; height: 500px;
        background: rgba(255,255,255,0.05);
        border-radius: 50%;
    }
    .cta-inner { position: relative; z-index: 1; text-align: center; }
    .cta-inner h2 { font-family: 'Montserrat', sans-serif; font-size: 38px; font-weight: 900; color: #fff; margin-bottom: 12px; }
    .cta-inner p { font-size: 17px; color: rgba(255,255,255,0.85); margin-bottom: 32px; }
    .cta-buttons { display: flex; gap: 16px; justify-content: center; flex-wrap: wrap; }
    .btn-white { background: #fff; color: var(--red); box-shadow: 0 4px 20px rgba(0,0,0,0.2); }
    .btn-white:hover { transform: translateY(-3px); box-shadow: 0 8px 30px rgba(0,0,0,0.3); color: var(--red-dark); }
    .btn-dark { background: rgba(0,0,0,0.3); color: #fff; border: 2px solid rgba(255,255,255,0.3); }
    .btn-dark:hover { background: rgba(0,0,0,0.5); border-color: rgba(255,255,255,0.6); color: #fff; }

    @media (max-width: 1024px) {
        .stats-grid { grid-template-columns: repeat(2, 1fr); }
        .steps-grid { grid-template-columns: repeat(2, 1fr); }
        .steps-grid::before { display: none; }
        .why-us-grid { grid-template-columns: 1fr; }
        .testimonials-slider { grid-template-columns: 1fr 1fr; }
        .faq-grid { grid-template-columns: 1fr; }
    }
    @media (max-width: 768px) {
        .hero-content { max-width: 100%; }
        .search-bar { flex-direction: column; }
        .search-field { border-right: none; border-bottom: 1px solid #e0e0e0; }
        .search-bar .btn-primary { border-radius: 0 0 12px 12px; }
        .stats-grid { grid-template-columns: 1fr 1fr; }
        .sectors-grid { grid-template-columns: 1fr 1fr 1fr; }
        .testimonials-slider { grid-template-columns: 1fr; }
        .hero-stats { gap: 20px; }
    }
    @media (max-width: 480px) {
        .sectors-grid { grid-template-columns: 1fr 1fr; }
        .hero-badge span.hide-sm { display: none; }
    }

    /* ===== HOME CONTACT SECTION ===== */
    .home-contact-section {
        background: #1b3557;
        padding: 80px 0;
    }
    .home-contact-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 60px;
        align-items: start;
    }
    .home-contact-left h2 {
        font-size: 32px;
        font-weight: 800;
        color: #fff;
        line-height: 1.3;
        margin-bottom: 36px;
    }
    .home-contact-info-list {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 28px;
    }
    .home-contact-info-item {
        display: flex;
        gap: 16px;
        align-items: flex-start;
    }
    .home-contact-info-icon {
        width: 48px; height: 48px;
        border-radius: 50%;
        background: rgba(255,255,255,0.12);
        display: flex; align-items: center; justify-content: center;
        flex-shrink: 0;
        color: #fff;
        font-size: 18px;
    }
    .home-contact-info-text label {
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 1px;
        text-transform: uppercase;
        color: rgba(255,255,255,0.55);
        display: block;
        margin-bottom: 4px;
    }
    .home-contact-info-text span,
    .home-contact-info-text a {
        color: #fff;
        font-size: 14px;
        font-weight: 600;
        line-height: 1.6;
        display: block;
    }
    .home-contact-info-text a:hover { color: #f87171; }
    /* Form */
    .home-contact-form input,
    .home-contact-form select,
    .home-contact-form textarea {
        width: 100%;
        background: rgba(255,255,255,0.1);
        border: 1px solid rgba(255,255,255,0.2);
        border-radius: 8px;
        padding: 14px 16px;
        color: #fff;
        font-size: 15px;
        margin-bottom: 16px;
        outline: none;
        transition: border-color 0.2s;
    }
    .home-contact-form input::placeholder,
    .home-contact-form textarea::placeholder { color: rgba(255,255,255,0.45); }
    .home-contact-form select { color: rgba(255,255,255,0.7); }
    .home-contact-form select option { background: #1b3557; color: #fff; }
    .home-contact-form input:focus,
    .home-contact-form select:focus,
    .home-contact-form textarea:focus { border-color: rgba(255,255,255,0.55); background: rgba(255,255,255,0.15); }
    .home-contact-form textarea { resize: vertical; min-height: 120px; margin-bottom: 20px; }
    .home-contact-form .btn-submit {
        background: var(--red);
        color: #fff;
        border: none;
        border-radius: 8px;
        padding: 14px 36px;
        font-size: 16px;
        font-weight: 700;
        cursor: pointer;
        transition: background 0.2s, transform 0.2s;
        width: 100%;
    }
    .home-contact-form .btn-submit:hover { background: var(--red-dark); transform: translateY(-2px); }
    @media (max-width: 900px) {
        .home-contact-grid { grid-template-columns: 1fr; gap: 40px; }
        .home-contact-left h2 { font-size: 26px; }
    }
    @media (max-width: 600px) {
        .home-contact-info-list { grid-template-columns: 1fr; gap: 20px; }
    }
</style>
@endpush

@section('content')

<!-- ===== HERO ===== -->
<section class="hero">
    <div class="hero-slider">
        <div class="hero-slide hero-slide-1 active"></div>
        <div class="hero-slide hero-slide-2"></div>
        <div class="hero-slide hero-slide-3"></div>
    </div>

    <div class="container">
        <div class="hero-content animate-fadeInUp">
            <div class="hero-badge">
                <i class="fas fa-star"></i>
                Uganda's #1 Labour Hire Agency
            </div>
            <h1 class="hero-title">
                Your Trusted
                <span class="line-red">Labour Hire</span>
                <span class="line-green">Partner in Uganda</span>
            </h1>
            <p class="hero-subtitle">
                SkyNet Labour Services connects skilled workers with leading employers across East Africa. From construction to domestic staff — we deliver quality, vetted workers fast.
            </p>
            <div class="hero-actions">
                <a href="{{ route('book-staff') }}" class="btn btn-primary btn-lg">
                    <i class="fas fa-users"></i> Book Staff Now
                </a>
                <a href="{{ route('jobs.index') }}" class="btn btn-secondary btn-lg">
                    <i class="fas fa-search"></i> Find Jobs
                </a>
            </div>
            <div class="hero-stats">
                <div class="hero-stat">
                    <div class="hero-stat-num">500<span>+</span></div>
                    <div class="hero-stat-label">Active Workers</div>
                </div>
                <div class="hero-stat-divider"></div>
                <div class="hero-stat">
                    <div class="hero-stat-num">120<span>+</span></div>
                    <div class="hero-stat-label">Happy Clients</div>
                </div>
                <div class="hero-stat-divider"></div>
                <div class="hero-stat">
                    <div class="hero-stat-num">24<span>/7</span></div>
                    <div class="hero-stat-label">Available</div>
                </div>
                <div class="hero-stat-divider"></div>
                <div class="hero-stat">
                    <div class="hero-stat-num">12<span>+</span></div>
                    <div class="hero-stat-label">Sectors Served</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Slider dots -->
    <div class="hero-dots">
        <div class="hero-dot active" data-slide="0"></div>
        <div class="hero-dot" data-slide="1"></div>
        <div class="hero-dot" data-slide="2"></div>
    </div>

    <div class="scroll-indicator">
        <span></span>
        Scroll
    </div>
</section>

<!-- ===== QUICK SEARCH ===== -->
<section class="search-bar-section">
    <div class="container">
        <form action="{{ route('jobs.index') }}" method="GET" class="search-bar">
            <div class="search-field">
                <i class="fas fa-search"></i>
                <input type="text" name="title" placeholder="Job title or keyword..." value="{{ request('title') }}">
            </div>
            <div class="search-field">
                <i class="fas fa-map-marker-alt"></i>
                <input type="text" name="location" placeholder="Location (e.g. Kampala, Ntinda...)" value="{{ request('location') }}">
            </div>
            <div class="search-field" style="border-right: none;">
                <i class="fas fa-briefcase"></i>
                <select name="sector" style="background: none; border: none; color: var(--text); font-family: 'Inter', sans-serif; font-size: 14px; width: 100%; cursor: pointer; appearance: none;">
                    <option value="" style="background: #fff; color: #333;">All Sectors</option>
                    <option value="Construction" style="background: #fff; color: #333;">Construction</option>
                    <option value="Oil &amp; Gas" style="background: #fff; color: #333;">Oil &amp; Gas</option>
                    <option value="Healthcare" style="background: #fff; color: #333;">Healthcare</option>
                    <option value="Hospitality" style="background: #fff; color: #333;">Hospitality</option>
                    <option value="Logistics" style="background: #fff; color: #333;">Logistics &amp; Warehousing</option>
                    <option value="Facility" style="background: #fff; color: #333;">Facility Management</option>
                    <option value="Retail" style="background: #fff; color: #333;">Retail &amp; E-Commerce</option>
                    <option value="Security" style="background: #fff; color: #333;">Security</option>
                    <option value="Domestic" style="background: #fff; color: #333;">Domestic</option>
                    <option value="Transport" style="background: #fff; color: #333;">Transport</option>
                    <option value="Manufacturing" style="background: #fff; color: #333;">Manufacturing</option>
                    <option value="Warehouse" style="background: #fff; color: #333;">Warehouse</option>
                    <option value="Transport" style="background: #fff; color: #333;">Transport</option>
                    <option value="Manufacturing" style="background: #fff; color: #333;">Manufacturing</option>
                    <option value="Catering" style="background: #fff; color: #333;">Catering</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary" style="border-radius: 0 11px 11px 0; padding: 0 36px; font-size: 14px;">
                <i class="fas fa-search"></i> Search Jobs
            </button>
        </form>
    </div>
</section>

<!-- ===== STATS ===== -->
<section class="stats-section">
    <div class="container">
        <div class="stats-grid">
            <div class="stat-card animate-on-scroll">
                <div class="stat-icon" style="color: var(--red);">👷</div>
                <div class="stat-num gradient-text" data-target="500">0</div>
                <div class="stat-label">Workers Deployed</div>
            </div>
            <div class="stat-card animate-on-scroll">
                <div class="stat-icon" style="color: var(--green-bright);">🏢</div>
                <div class="stat-num gradient-text" data-target="120">0</div>
                <div class="stat-label">Corporate Clients</div>
            </div>
            <div class="stat-card animate-on-scroll">
                <div class="stat-icon" style="color: var(--red);">✅</div>
                <div class="stat-num gradient-text" data-target="1500">0</div>
                <div class="stat-label">Successful Placements</div>
            </div>
            <div class="stat-card animate-on-scroll">
                <div class="stat-icon" style="color: var(--green-bright);">⭐</div>
                <div class="stat-num gradient-text" data-target="12">0</div>
                <div class="stat-label">Industry Sectors</div>
            </div>
        </div>
    </div>
</section>

<!-- ===== WHO WE ARE ===== -->
<section class="section" style="background:#ffffff; padding: 80px 0;">
    <div class="container">
        <div style="display:grid; grid-template-columns:1fr 1fr; gap:60px; align-items:center;">
            <div>
                <span class="badge badge-red" style="margin-bottom:16px; display:inline-block;">Who We Are</span>
                <h2 style="font-size:38px; font-weight:900; color:#111; line-height:1.2; margin-bottom:20px;">Uganda's Trusted<br>Labour Hire Partner</h2>
                <p style="font-size:17px; color:#333; line-height:1.9; margin-bottom:16px;">SkyNet Labour Services is a professional manpower supply company based in Kitintale, Kampala, Uganda. We connect businesses with skilled, vetted, and reliable workers across every industry in East &amp; Central Africa.</p>
                <p style="font-size:17px; color:#333; line-height:1.9; margin-bottom:28px;">From construction sites to corporate offices, domestic homes to industrial facilities — we deliver the right people, at the right time, every time. All our workers are background-checked, reference-verified, and ready to perform from day one.</p>
                <div style="display:flex; gap:14px; flex-wrap:wrap;">
                    <a href="{{ route('about') }}" class="btn btn-primary"><i class="fas fa-info-circle"></i> Learn About Us</a>
                    <a href="{{ route('book-staff') }}" class="btn btn-outline"><i class="fas fa-users"></i> Book Staff</a>
                </div>
            </div>
            <div style="border-radius:16px; overflow:hidden; box-shadow:0 20px 60px rgba(0,0,0,0.12);">
                <img src="https://images.unsplash.com/photo-1504307651254-35680f356dfd?w=700&q=80" alt="SkyNet Labour Services Uganda" style="width:100%; height:420px; object-fit:cover; display:block;">
            </div>
        </div>
    </div>
</section>
<!-- ===== SERVICES ===== -->
<section class="section services-section">
    <div class="container">
        <div class="section-header center animate-on-scroll">
            <span class="badge badge-red">Our Services</span>
            <h2 class="section-title">Our Labour Hire Services</h2>
            <div class="divider center"></div>
            <p class="section-subtitle">From skilled tradespeople to domestic staff — we provide comprehensive labour hire solutions tailored to your needs.</p>
        </div>
        <div class="grid-3">
            <div class="service-card animate-on-scroll">
                <div class="service-icon red"><i class="fas fa-file-contract"></i></div>
                <h3>Contract Labour</h3>
                <p>Flexible contract labour for short-term projects and long-term engagements. All workers are vetted and ready to deploy.</p>
                <a href="{{ route('services') }}#contract">Learn More <i class="fas fa-arrow-right"></i></a>
            </div>
            <div class="service-card animate-on-scroll">
                <div class="service-icon green"><i class="fas fa-users"></i></div>
                <h3>Labour Staffing</h3>
                <p>Comprehensive staffing solutions for businesses of all sizes. We handle the recruitment so you focus on your core business.</p>
                <a href="{{ route('services') }}#staffing">Learn More <i class="fas fa-arrow-right"></i></a>
            </div>
            <div class="service-card animate-on-scroll">
                <div class="service-icon red"><i class="fas fa-truck"></i></div>
                <h3>Labour Supply</h3>
                <p>Reliable supply of skilled and unskilled workers on demand. Available for immediate deployment across Uganda.</p>
                <a href="{{ route('services') }}#supply">Learn More <i class="fas fa-arrow-right"></i></a>
            </div>
            <div class="service-card animate-on-scroll">
                <div class="service-icon green"><i class="fas fa-clock"></i></div>
                <h3>Temporary Hire</h3>
                <p>Temporary workforce solutions for seasonal demands, project spikes, and urgent staffing needs. Same-day placements available.</p>
                <a href="{{ route('services') }}#temporary">Learn More <i class="fas fa-arrow-right"></i></a>
            </div>
            <div class="service-card animate-on-scroll">
                <div class="service-icon red"><i class="fas fa-home"></i></div>
                <h3>Domestic & Household</h3>
                <p>Trusted maids, nannies, gardeners, cooks, and housekeepers for homes and residential estates across Kampala.</p>
                <a href="{{ route('services') }}#domestic">Learn More <i class="fas fa-arrow-right"></i></a>
            </div>
            <div class="service-card animate-on-scroll">
                <div class="service-icon green"><i class="fas fa-shield-alt"></i></div>
                <h3>Security Personnel</h3>
                <p>Licensed, trained security guards for commercial premises, residential estates, and events. Available 24/7.</p>
                <a href="{{ route('services') }}">Learn More <i class="fas fa-arrow-right"></i></a>
            </div>
        </div>
    </div>
</section>

<!-- ===== WHY US ===== -->
<section class="section why-us-section">
    <div class="container">
        <div class="why-us-grid">
            <div class="animate-on-scroll">
                <span class="badge badge-green">Why SkyNet?</span>
                <h2 class="section-title">Uganda's Most Trusted <span class="gradient-text">Labour Partner</span></h2>
                <div class="divider"></div>
                <p style="color: var(--text-muted); font-size: 17px; line-height: 1.8; margin-bottom: 28px;">
                    Skynet Labour Hire Ltd is a client-focused and result-driven labour hire firm providing broad-based experience at affordable rates. Our client's best interest always comes first.
                </p>
                <div class="why-features">
                    <div class="why-feature">
                        <div class="why-feature-icon"><i class="fas fa-bolt"></i></div>
                        <h4>24-Hour Response</h4>
                        <p>Fast response to urgent staffing needs, often with same-day placement.</p>
                    </div>
                    <div class="why-feature">
                        <div class="why-feature-icon"><i class="fas fa-check-circle"></i></div>
                        <h4>Fully Vetted</h4>
                        <p>Every worker undergoes thorough background checks and reference verification.</p>
                    </div>
                    <div class="why-feature">
                        <div class="why-feature-icon"><i class="fas fa-tag"></i></div>
                        <h4>Transparent Pricing</h4>
                        <p>No hidden fees. Clear pricing structures that fit your budget.</p>
                    </div>
                    <div class="why-feature">
                        <div class="why-feature-icon"><i class="fas fa-sync-alt"></i></div>
                        <h4>Free Replacement</h4>
                        <p>Not satisfied? We'll replace your worker at no additional cost.</p>
                    </div>
                </div>
                <div style="margin-top: 28px;">
                    <a href="{{ route('why-us') }}" class="btn btn-primary">
                        <i class="fas fa-info-circle"></i> Learn More About Us
                    </a>
                </div>
            </div>
            <div class="why-image animate-on-scroll">
                <div class="why-image-main">
                    <img src="https://images.unsplash.com/photo-1504307651254-35680f356dfd?w=600&q=80" alt="SkyNet Labour Team">
                </div>
                <div class="why-badge">
                    <div class="why-badge-num">5+</div>
                    <div class="why-badge-text">Years of<br>Experience</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===== HOW IT WORKS ===== -->
<section class="section how-section">
    <div class="container">
        <div class="section-header center animate-on-scroll">
            <span class="badge badge-red">Process</span>
            <h2 class="section-title">How It Works</h2>
            <div class="divider center"></div>
            <p class="section-subtitle">From your initial request to workers on the job — our streamlined process gets you staffed fast.</p>
        </div>
        <div class="steps-grid">
            <div class="step-card animate-on-scroll">
                <div class="step-num step-num-1">1</div>
                <h3>Submit Requirements</h3>
                <p>Tell us what roles you need — skills, numbers, location, and start date. Call us or use our online booking form.</p>
            </div>
            <div class="step-card animate-on-scroll">
                <div class="step-num step-num-2">2</div>
                <h3>Candidate Matching</h3>
                <p>Our recruitment team searches our database for workers matching your exact criteria — skills, experience, and availability.</p>
            </div>
            <div class="step-card animate-on-scroll">
                <div class="step-num step-num-3">3</div>
                <h3>Confirmation & Briefing</h3>
                <p>We confirm placements and brief workers on your site location, reporting time, and any specific requirements.</p>
            </div>
            <div class="step-card animate-on-scroll">
                <div class="step-num step-num-4">4</div>
                <h3>Workers On Site</h3>
                <p>Your workers arrive with valid ID, certifications, and PPE. We follow up to ensure everything meets your expectations.</p>
            </div>
        </div>
        <div style="text-align: center; margin-top: 40px;">
            <a href="{{ route('book-staff') }}" class="btn btn-primary btn-lg">
                <i class="fas fa-rocket"></i> Get Started Today
            </a>
        </div>
    </div>
</section>

<!-- ===== SECTORS ===== -->
<section class="section sectors-section">
    <div class="container">
        <div class="section-header center animate-on-scroll">
            <span class="badge badge-green">Industries</span>
            <h2 class="section-title">Sectors We Serve</h2>
            <div class="divider center"></div>
            <p class="section-subtitle">We place workers across a wide range of industries throughout Uganda and East Africa.</p>
        </div>
        <div class="sectors-grid">
            <a href="{{ route('jobs.index') }}?sector=Construction" class="sector-card animate-on-scroll">
                <div class="sector-icon"><i class="fas fa-hard-hat"></i></div>
                <div class="sector-info"><h4>Construction</h4><p>Masons, welders, engineers, site staff</p></div>
            </a>
            <a href="{{ route('jobs.index') }}?sector=Oil+%26+Gas" class="sector-card animate-on-scroll">
                <div class="sector-icon"><i class="fas fa-oil-can"></i></div>
                <div class="sector-info"><h4>Oil &amp; Gas</h4><p>Rig operators, welders, pipe fitters</p></div>
            </a>
            <a href="{{ route('jobs.index') }}?sector=Healthcare" class="sector-card animate-on-scroll">
                <div class="sector-icon"><i class="fas fa-heartbeat"></i></div>
                <div class="sector-info"><h4>Healthcare</h4><p>Nurses, caregivers, clinical support</p></div>
            </a>
            <a href="{{ route('jobs.index') }}?sector=Hospitality" class="sector-card animate-on-scroll">
                <div class="sector-icon"><i class="fas fa-utensils"></i></div>
                <div class="sector-info"><h4>Hospitality</h4><p>Chefs, waiters, housekeeping, events</p></div>
            </a>
            <a href="{{ route('jobs.index') }}?sector=Logistics" class="sector-card animate-on-scroll">
                <div class="sector-icon"><i class="fas fa-warehouse"></i></div>
                <div class="sector-info"><h4>Logistics &amp; Warehousing</h4><p>Forklift, dispatch, inventory, loaders</p></div>
            </a>
            <a href="{{ route('jobs.index') }}?sector=Facility" class="sector-card animate-on-scroll">
                <div class="sector-icon"><i class="fas fa-building"></i></div>
                <div class="sector-info"><h4>Facility Management</h4><p>Cleaners, technicians, security, receptionists</p></div>
            </a>
            <a href="{{ route('jobs.index') }}?sector=Retail" class="sector-card animate-on-scroll">
                <div class="sector-icon"><i class="fas fa-shopping-cart"></i></div>
                <div class="sector-info"><h4>Retail &amp; E-Commerce</h4><p>Cashiers, pickers, packers, store staff</p></div>
            </a>
            <a href="{{ route('jobs.index') }}?sector=Security" class="sector-card animate-on-scroll">
                <div class="sector-icon"><i class="fas fa-shield-alt"></i></div>
                <div class="sector-info"><h4>Security</h4><p>Licensed guards, escorts, patrol staff</p></div>
            </a>
            <a href="{{ route('jobs.index') }}?sector=Domestic" class="sector-card animate-on-scroll">
                <div class="sector-icon"><i class="fas fa-home"></i></div>
                <div class="sector-info"><h4>Domestic &amp; Household</h4><p>Maids, nannies, gardeners, cooks</p></div>
            </a>
            <a href="{{ route('jobs.index') }}?sector=Transport" class="sector-card animate-on-scroll">
                <div class="sector-icon"><i class="fas fa-car"></i></div>
                <div class="sector-info"><h4>Transport &amp; Drivers</h4><p>Corporate drivers, chauffeurs, riders</p></div>
            </a>
            <a href="{{ route('jobs.index') }}?sector=Manufacturing" class="sector-card animate-on-scroll">
                <div class="sector-icon"><i class="fas fa-industry"></i></div>
                <div class="sector-info"><h4>Manufacturing</h4><p>Factory workers, production, quality</p></div>
            </a>
            <a href="{{ route('jobs.index') }}?sector=Agriculture" class="sector-card animate-on-scroll">
                <div class="sector-icon"><i class="fas fa-seedling"></i></div>
                <div class="sector-info"><h4>Agriculture</h4><p>Casual Labourers, Livestock, Crop Farmworkers, Plantation, Equipment Operators, Nursery Workers</p></div>
            </a>
        </div>
    </div>
</section>

<!-- ===== FEATURED JOBS ===== -->
@if($recentJobs->count() > 0)
<section class="section jobs-section">
    <div class="container">
        <div class="section-header" style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 40px;">
            <div>
                <span class="badge badge-red">Opportunities</span>
                <h2 class="section-title">Latest Job Openings</h2>
                <div class="divider"></div>
            </div>
            <a href="{{ route('jobs.index') }}" class="btn btn-green">View All Jobs <i class="fas fa-arrow-right"></i></a>
        </div>
        <div class="grid-3">
            @foreach($recentJobs as $job)
            <div class="job-card animate-on-scroll">
                <div class="job-card-header">
                    <span class="job-badge {{ $job->sector === 'Construction' || $job->sector === 'Security' ? '' : 'green' }}">{{ $job->sector ?? 'General' }}</span>
                    @if($job->is_featured)
                    <span class="job-badge">⭐ Featured</span>
                    @endif
                </div>
                <h3>{{ $job->title }}</h3>
                <div class="job-meta">
                    <div class="job-meta-item"><i class="fas fa-map-marker-alt"></i> {{ $job->location }}</div>
                    @if($job->duration_start)
                    <div class="job-meta-item"><i class="fas fa-calendar"></i> From {{ $job->duration_start->format('M d, Y') }}</div>
                    @endif
                    <div class="job-meta-item"><i class="fas fa-users"></i> {{ $job->staff_range }} workers</div>
                    @if($job->experience)
                    <div class="job-meta-item"><i class="fas fa-briefcase"></i> {{ $job->experience }}</div>
                    @endif
                </div>
                <div class="job-card-footer">
                    <span style="font-size: 12px; color: var(--text-dim);">Posted {{ $job->created_at->diffForHumans() }}</span>
                    <a href="{{ route('jobs.show', $job) }}" class="btn btn-primary btn-sm">View Details</a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- ===== TESTIMONIALS ===== -->
<section class="section testimonials-section">
    <div class="container">
        <div class="section-header center animate-on-scroll">
            <span class="badge badge-green">Testimonials</span>
            <h2 class="section-title">What Our Clients Say</h2>
            <div class="divider center"></div>
        </div>
        <div class="testimonials-slider">
            <div class="testimonial-card animate-on-scroll">
                <div class="testimonial-stars">★★★★★</div>
                <p class="testimonial-text">"SkyNet Labour Services delivered 15 construction workers to our site within 24 hours. Professional, reliable, and the quality of workers exceeded our expectations. Highly recommended!"</p>
                <div class="testimonial-author">
                    <div class="testimonial-avatar" style="background: linear-gradient(135deg, var(--red), var(--red-dark));">JK</div>
                    <div>
                        <h4>James Kizito</h4>
                        <p>Site Manager, Kampala Builders Ltd</p>
                    </div>
                </div>
            </div>
            <div class="testimonial-card animate-on-scroll">
                <div class="testimonial-stars">★★★★★</div>
                <p class="testimonial-text">"We use SkyNet for all our domestic staffing needs. The maids and nannies they provide are thoroughly vetted, professional, and trustworthy. Best agency in Kampala."</p>
                <div class="testimonial-author">
                    <div class="testimonial-avatar" style="background: linear-gradient(135deg, var(--green-light), var(--green));">SM</div>
                    <div>
                        <h4>Sarah Mukasa</h4>
                        <p>Homeowner, Kololo</p>
                    </div>
                </div>
            </div>
            <div class="testimonial-card animate-on-scroll">
                <div class="testimonial-stars">★★★★☆</div>
                <p class="testimonial-text">"As a manufacturing company, we depend on SkyNet for flexible workforce solutions. Their pricing is transparent, workers are well-trained, and they always deliver on time."</p>
                <div class="testimonial-author">
                    <div class="testimonial-avatar" style="background: linear-gradient(135deg, #E53935, #43A047);">RO</div>
                    <div>
                        <h4>Robert Oryem</h4>
                        <p>Operations Director, Namanve Industries</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===== FAQ ===== -->
<section class="section faq-section">
    <div class="container">
        <div class="section-header center animate-on-scroll">
            <span class="badge badge-red">FAQ</span>
            <h2 class="section-title">Frequently Asked Questions</h2>
            <div class="divider center"></div>
            <p class="section-subtitle">Common questions from employers and job seekers about our labour hire services.</p>
        </div>
        <div class="faq-grid">
            <div class="faq-item animate-on-scroll">
                <div class="faq-question">How quickly can you supply workers? <i class="fas fa-plus"></i></div>
                <div class="faq-answer">For standard general labourers in Kampala, we can often provide same-day placements if you contact us before 2pm. Specialist roles or larger teams may require 24-48 hours notice. Emergency requests can be accommodated for established clients.</div>
            </div>
            <div class="faq-item animate-on-scroll">
                <div class="faq-question">How are workers vetted and selected? <i class="fas fa-plus"></i></div>
                <div class="faq-answer">Every worker undergoes thorough background checks, reference verification, skills assessment, and identity verification. We also verify relevant certifications and check criminal records before adding candidates to our database.</div>
            </div>
            <div class="faq-item animate-on-scroll">
                <div class="faq-question">What sectors do you cover? <i class="fas fa-plus"></i></div>
                <div class="faq-answer">We cover construction, security, domestic & household, warehouse & logistics, manufacturing, transport & driving, catering & hospitality, agriculture, healthcare support, and office administration — among others.</div>
            </div>
            <div class="faq-item animate-on-scroll">
                <div class="faq-question">Do you offer a replacement guarantee? <i class="fas fa-plus"></i></div>
                <div class="faq-answer">Yes. If a worker doesn't meet your expectations within the first period of engagement, we'll provide a free replacement. Your satisfaction with our placements is guaranteed, and we stand behind every worker we supply.</div>
            </div>
            <div class="faq-item animate-on-scroll">
                <div class="faq-question">How do I register as a job seeker? <i class="fas fa-plus"></i></div>
                <div class="faq-answer">Visit our Find Jobs page to browse current openings and apply online. You can also contact our office directly with your CV. Our team reviews all applications and contacts suitable candidates about available opportunities.</div>
            </div>
            <div class="faq-item animate-on-scroll">
                <div class="faq-question">What are your pricing arrangements? <i class="fas fa-plus"></i></div>
                <div class="faq-answer">We charge approximately UGX 30,000 per day shift per employee. For large teams or long-term contracts, we offer negotiated flat rates. For recruitment services, we use a percentage/commission model. Contact us for a custom quote.</div>
            </div>
        </div>
    </div>
</section>

<!-- ===== CONTACT ===== -->
<section class="home-contact-section">
    <div class="container">
        <div class="home-contact-grid">
            <!-- Left: heading + info -->
            <div class="home-contact-left animate-on-scroll">
                <h2>Let's Discuss Your Manpower Needs – Contact Us Now</h2>
                <div class="home-contact-info-list">
                    <div class="home-contact-info-item">
                        <div class="home-contact-info-icon"><i class="fas fa-phone-alt"></i></div>
                        <div class="home-contact-info-text">
                            <label>Phone</label>
                            <a href="tel:+256776774834">+256 776 774 834</a>
                            <a href="tel:+256200905033">+256 200 905 033</a>
                        </div>
                    </div>
                    <div class="home-contact-info-item">
                        <div class="home-contact-info-icon"><i class="fas fa-envelope"></i></div>
                        <div class="home-contact-info-text">
                            <label>E-Mail</label>
                            <a href="mailto:info@skynetlabour.com">info@skynetlabour.com</a>
                        </div>
                    </div>
                    <div class="home-contact-info-item">
                        <div class="home-contact-info-icon"><i class="fas fa-map-marker-alt"></i></div>
                        <div class="home-contact-info-text">
                            <label>Location</label>
                            <span>Plot 1336 Portbell Road, Kitintale,</span>
                            <span>P.O.Box 189743, Kampala, Uganda</span>
                        </div>
                    </div>
                    <div class="home-contact-info-item">
                        <div class="home-contact-info-icon"><i class="fas fa-globe"></i></div>
                        <div class="home-contact-info-text">
                            <label>Website</label>
                            <a href="https://skynetlabour.com" target="_blank">skynetlabour.com</a>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Right: form -->
            <div class="home-contact-right animate-on-scroll">
                <form class="home-contact-form" action="{{ route('contact.send') }}" method="POST">
                    @csrf
                    <input type="text" name="name" placeholder="Your Name" required>
                    <input type="tel" name="phone" placeholder="Phone Number">
                    <input type="email" name="email" placeholder="Email Address" required>
                    <select name="service">
                        <option value="" disabled selected>Select Service</option>
                        <option>Construction &amp; Engineering</option>
                        <option>Domestic &amp; Household</option>
                        <option>Security Personnel</option>
                        <option>Healthcare Support</option>
                        <option>Hospitality &amp; Catering</option>
                        <option>Logistics &amp; Warehousing</option>
                        <option>Transport &amp; Drivers</option>
                        <option>Other</option>
                    </select>
                    <textarea name="message" placeholder="Your Message"></textarea>
                    <button type="submit" class="btn-submit">Send Message &nbsp;<i class="fas fa-paper-plane"></i></button>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- ===== CTA ===== -->
<section class="cta-section">
    <div class="container">
        <div class="cta-inner animate-on-scroll">
            <h2>Ready to Find Your Workforce?</h2>
            <p>Get in touch today and let SkyNet Labour Services find the right workers for your project. Fast, reliable, and affordable staffing across Uganda.</p>
            <div class="cta-buttons">
                <a href="{{ route('book-staff') }}" class="btn btn-white btn-lg">
                    <i class="fas fa-phone"></i> Book Staff Now
                </a>
                <a href="{{ route('jobs.index') }}" class="btn btn-dark btn-lg">
                    <i class="fas fa-search"></i> Browse All Jobs
                </a>
            </div>
        </div>
    </div>
</section>

@endsection

@push('scripts')
<script>
    // Hero slider
    const slides = document.querySelectorAll('.hero-slide');
    const dots = document.querySelectorAll('.hero-dot');
    let current = 0;
    function goToSlide(n) {
        slides[current].classList.remove('active');
        dots[current].classList.remove('active');
        current = n;
        slides[current].classList.add('active');
        dots[current].classList.add('active');
    }
    dots.forEach((dot, i) => dot.addEventListener('click', () => goToSlide(i)));
    setInterval(() => goToSlide((current + 1) % slides.length), 5000);

    // Counter animation
    function animateCounter(el) {
        const target = parseInt(el.dataset.target);
        const duration = 1500;
        const step = target / (duration / 16);
        let current = 0;
        const timer = setInterval(() => {
            current += step;
            if (current >= target) {
                el.textContent = target.toLocaleString() + '+';
                clearInterval(timer);
            } else {
                el.textContent = Math.floor(current).toLocaleString();
            }
        }, 16);
    }
    const statsObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.querySelectorAll('[data-target]').forEach(animateCounter);
                statsObserver.unobserve(entry.target);
            }
        });
    }, { threshold: 0.3 });
    document.querySelectorAll('.stats-grid').forEach(el => statsObserver.observe(el));

    // FAQ accordion
    document.querySelectorAll('.faq-question').forEach(q => {
        q.addEventListener('click', () => {
            const item = q.parentElement;
            const wasOpen = item.classList.contains('open');
            document.querySelectorAll('.faq-item').forEach(i => i.classList.remove('open'));
            if (!wasOpen) item.classList.add('open');
        });
    });
</script>
@endpush
