@extends('layouts.app')

@section('title', 'About Us – SkyNet Labour Services')
@section('meta_description', 'Learn about SkyNet Labour Services — Uganda\'s trusted labour hire company providing skilled and unskilled workforce solutions across Kampala and beyond.')

@push('styles')
<style>
    /* About Hero Banner */
    .about-banner {
        background: linear-gradient(135deg, #1a0a0a 0%, #0d0d0d 50%, #0a1a0a 100%);
        border: 1px solid var(--border);
        border-radius: 16px;
        padding: 50px 40px;
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 40px;
        align-items: center;
        margin-bottom: 40px;
        position: relative;
        overflow: hidden;
    }
    .about-banner::before {
        content: '';
        position: absolute;
        top: -60px; right: -60px;
        width: 200px; height: 200px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(229,57,53,0.12), transparent);
    }
    .about-banner::after {
        content: '';
        position: absolute;
        bottom: -40px; left: -40px;
        width: 150px; height: 150px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(67,160,71,0.1), transparent);
    }
    .about-banner h2 { font-size: 32px; font-weight: 900; line-height: 1.2; margin-bottom: 16px; }
    .about-banner p { font-size: 15px; color: var(--text-muted); line-height: 1.8; margin-bottom: 20px; }
    .about-banner-img {
        border-radius: 12px;
        overflow: hidden;
        height: 300px;
    }
    .about-banner-img img { width: 100%; height: 100%; object-fit: cover; }

    /* Section styles */
    .about-section { margin-bottom: 50px; }
    .about-section-title {
        font-size: 22px;
        font-weight: 800;
        margin-bottom: 6px;
    }
    .about-section-sub {
        font-size: 14px;
        color: var(--text-muted);
        margin-bottom: 28px;
    }

    /* Mission / Vision / Values cards */
    .mvv-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 40px; }
    .mvv-card {
        background: var(--dark3);
        border: 1px solid var(--border);
        border-radius: 14px;
        padding: 28px 24px;
        text-align: center;
        transition: all 0.3s;
        position: relative;
        overflow: hidden;
    }
    .mvv-card::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0;
        height: 3px;
    }
    .mvv-card.mission::before { background: var(--red); }
    .mvv-card.vision::before { background: var(--green-bright); }
    .mvv-card.values::before { background: linear-gradient(90deg, var(--red), var(--green-bright)); }
    .mvv-card:hover { transform: translateY(-4px); box-shadow: 0 20px 40px rgba(0,0,0,0.3); }
    .mvv-icon {
        width: 60px; height: 60px;
        border-radius: 50%;
        margin: 0 auto 16px;
        display: flex; align-items: center; justify-content: center;
        font-size: 22px;
    }
    .mvv-card.mission .mvv-icon { background: rgba(229,57,53,0.1); color: var(--red); }
    .mvv-card.vision .mvv-icon { background: rgba(67,160,71,0.1); color: var(--green-bright); }
    .mvv-card.values .mvv-icon { background: rgba(255,193,7,0.1); color: #FFC107; }
    .mvv-card h3 { font-size: 16px; font-weight: 800; margin-bottom: 12px; }
    .mvv-card p { font-size: 13px; color: var(--text-muted); line-height: 1.7; }

    /* Story split */
    .story-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 40px; align-items: center; }
    .story-content h3 { font-size: 20px; font-weight: 800; margin-bottom: 14px; }
    .story-content p { font-size: 14px; color: var(--text-muted); line-height: 1.8; margin-bottom: 14px; }
    .story-img { border-radius: 14px; overflow: hidden; height: 360px; }
    .story-img img { width: 100%; height: 100%; object-fit: cover; }

    /* Stats row */
    .about-stats { display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; margin: 40px 0; }
    .about-stat-card {
        background: var(--dark3);
        border: 1px solid var(--border);
        border-radius: 12px;
        padding: 24px 20px;
        text-align: center;
    }
    .about-stat-card .num { font-size: 36px; font-weight: 900; color: var(--red); }
    .about-stat-card .label { font-size: 12px; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.5px; margin-top: 4px; }

    /* Team */
    .team-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; }
    .team-card {
        background: var(--dark3);
        border: 1px solid var(--border);
        border-radius: 14px;
        overflow: hidden;
        text-align: center;
    }
    .team-card-img { height: 220px; background: var(--dark4); display: flex; align-items: center; justify-content: center; }
    .team-card-img i { font-size: 64px; color: rgba(229,57,53,0.3); }
    .team-card-body { padding: 20px; }
    .team-card h4 { font-size: 15px; font-weight: 700; margin-bottom: 4px; }
    .team-card .role { font-size: 12px; color: var(--red); font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 10px; }
    .team-card p { font-size: 13px; color: var(--text-muted); line-height: 1.6; }

    /* Values list */
    .values-list { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
    .value-item {
        background: var(--dark3);
        border: 1px solid var(--border);
        border-radius: 10px;
        padding: 18px 20px;
        display: flex;
        gap: 14px;
        align-items: flex-start;
    }
    .value-icon {
        width: 36px; height: 36px;
        border-radius: 8px;
        background: rgba(229,57,53,0.1);
        color: var(--red);
        display: flex; align-items: center; justify-content: center;
        font-size: 14px;
        flex-shrink: 0;
    }
    .value-text h5 { font-size: 14px; font-weight: 700; margin-bottom: 4px; }
    .value-text p { font-size: 13px; color: var(--text-muted); line-height: 1.5; }

    @media (max-width: 900px) {
        .about-banner { grid-template-columns: 1fr; }
        .mvv-grid { grid-template-columns: 1fr; }
        .story-grid { grid-template-columns: 1fr; }
        .about-stats { grid-template-columns: repeat(2, 1fr); }
        .team-grid { grid-template-columns: 1fr 1fr; }
        .values-list { grid-template-columns: 1fr; }
    }
    @media (max-width: 600px) {
        .team-grid { grid-template-columns: 1fr; }
        .about-stats { grid-template-columns: 1fr 1fr; }
    }
</style>
@endpush

@section('content')

<!-- Page Hero -->
<div class="page-hero">
    <div class="container">
        <div class="breadcrumb" style="margin-bottom: 10px;">
            <a href="{{ route('home') }}">Home</a>
            <i class="fas fa-chevron-right"></i>
            <span>About Us</span>
        </div>
        <h1 class="page-hero-title">About SkyNet Labour Services</h1>
        <p style="color: var(--text-muted); font-size: 15px; margin-top: 8px;">
            Uganda's trusted partner for skilled &amp; unskilled workforce solutions
        </p>
    </div>
</div>

<section class="section">
    <div class="container">

        <!-- About Banner -->
        <div class="about-banner">
            <div style="position: relative; z-index: 1;">
                <div style="display: inline-flex; align-items: center; gap: 8px; background: rgba(229,57,53,0.12); border: 1px solid rgba(229,57,53,0.25); border-radius: 50px; padding: 6px 14px; font-size: 12px; font-weight: 700; color: var(--red); text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 16px;">
                    <i class="fas fa-star"></i> Established in Kampala
                </div>
                <h2>Connecting Workers with<br><span style="color: var(--red);">Opportunities</span> Since Day One</h2>
                <p>SkyNet Labour Services is a professional labour hire company based in Ntinda, Kampala, Uganda. We specialise in recruiting, vetting, and deploying skilled and unskilled workers to businesses, homes, and organisations across Uganda and the East African region.</p>
                <div style="display: flex; gap: 12px; flex-wrap: wrap;">
                    <a href="{{ route('book-staff') }}" class="btn btn-primary">
                        <i class="fas fa-hard-hat"></i> Book Staff
                    </a>
                    <a href="{{ route('jobs.index') }}" class="btn btn-outline">
                        <i class="fas fa-briefcase"></i> Find a Job
                    </a>
                </div>
            </div>
            <div class="about-banner-img" style="position: relative; z-index: 1;">
                <img src="https://images.unsplash.com/photo-1504307651254-35680f356dfd?w=700&q=80" alt="Construction workers at work" loading="lazy">
            </div>
        </div>

        <!-- Mission / Vision / Values -->
        <div class="about-section">
            <div class="section-header">
                <div class="section-tag">Who We Are</div>
                <h2 class="section-title">Our Mission, Vision &amp; Values</h2>
            </div>
            <div class="mvv-grid">
                <div class="mvv-card mission">
                    <div class="mvv-icon"><i class="fas fa-bullseye"></i></div>
                    <h3>Our Mission</h3>
                    <p>To provide reliable, professional, and compliant workforce solutions that empower businesses across Uganda — connecting hardworking individuals with meaningful employment opportunities, while maintaining the highest standards of service delivery.</p>
                </div>
                <div class="mvv-card vision">
                    <div class="mvv-icon"><i class="fas fa-eye"></i></div>
                    <h3>Our Vision</h3>
                    <p>To be East Africa's most trusted labour solutions provider — building a future where every employer finds the right worker and every worker finds dignified employment, fostering economic growth across the region.</p>
                </div>
                <div class="mvv-card values">
                    <div class="mvv-icon"><i class="fas fa-gem"></i></div>
                    <h3>Core Values</h3>
                    <p>Integrity, Reliability, Professionalism, and Excellence. We treat every placement as a long-term relationship — not just a transaction — for the benefit of employers, workers, and the communities we serve.</p>
                </div>
            </div>
        </div>

        <!-- Stats -->
        <div class="about-stats">
            <div class="about-stat-card">
                <div class="num" data-count="500">0</div>
                <div class="label">Active Workers</div>
            </div>
            <div class="about-stat-card">
                <div class="num" data-count="120">0</div>
                <div class="label">Client Companies</div>
            </div>
            <div class="about-stat-card">
                <div class="num" data-count="1500">0</div>
                <div class="label">Successful Placements</div>
            </div>
            <div class="about-stat-card">
                <div class="num" data-count="12">0</div>
                <div class="label">Sectors Served</div>
            </div>
        </div>

        <!-- Our Story -->
        <div class="about-section">
            <div class="story-grid">
                <div class="story-img">
                    <img src="https://images.unsplash.com/photo-1600880292203-757bb62b4baf?w=700&q=80" alt="Team at work" loading="lazy">
                </div>
                <div class="story-content">
                    <div class="section-tag" style="display: inline-block; margin-bottom: 14px;">Our Story</div>
                    <h3>Built on a Foundation of Trust and Hard Work</h3>
                    <p>SkyNet Labour Services was founded with a clear purpose: to bridge the gap between hardworking Ugandans seeking employment and the businesses that need them. Based in Ntinda, Kampala, we started with a small pool of workers and a big commitment to quality.</p>
                    <p>Today, we serve clients across the construction, manufacturing, hospitality, domestic, security, and transport sectors. From a single security guard placement to supplying an entire workforce for a construction project — we handle it all with professionalism.</p>
                    <p>Our workers are thoroughly screened, background-checked, and often trained before deployment. We are fully registered and operate in compliance with Uganda's labour laws and the Employment Act.</p>
                    <div style="display: flex; gap: 20px; margin-top: 20px;">
                        <div style="text-align: center; padding: 14px 20px; background: var(--dark3); border: 1px solid var(--border); border-radius: 10px;">
                            <div style="font-size: 22px; font-weight: 900; color: var(--red);">24hrs</div>
                            <div style="font-size: 11px; color: var(--text-dim); text-transform: uppercase; margin-top: 2px;">Response Time</div>
                        </div>
                        <div style="text-align: center; padding: 14px 20px; background: var(--dark3); border: 1px solid var(--border); border-radius: 10px;">
                            <div style="font-size: 22px; font-weight: 900; color: var(--green-bright);">100%</div>
                            <div style="font-size: 11px; color: var(--text-dim); text-transform: uppercase; margin-top: 2px;">Vetted Workers</div>
                        </div>
                        <div style="text-align: center; padding: 14px 20px; background: var(--dark3); border: 1px solid var(--border); border-radius: 10px;">
                            <div style="font-size: 22px; font-weight: 900; color: var(--red);">12+</div>
                            <div style="font-size: 11px; color: var(--text-dim); text-transform: uppercase; margin-top: 2px;">Sectors</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Core Values Detail -->
        <div class="about-section">
            <div class="section-header">
                <div class="section-tag">What Drives Us</div>
                <h2 class="section-title">Our Core Values in Practice</h2>
            </div>
            <div class="values-list">
                <div class="value-item">
                    <div class="value-icon"><i class="fas fa-handshake"></i></div>
                    <div class="value-text">
                        <h5>Integrity</h5>
                        <p>We are transparent in our dealings with clients and workers. No hidden fees, no false promises — just honest service.</p>
                    </div>
                </div>
                <div class="value-item">
                    <div class="value-icon"><i class="fas fa-clock"></i></div>
                    <div class="value-text">
                        <h5>Reliability</h5>
                        <p>We deliver on our commitments. When you need workers, they show up — on time, prepared, and ready to perform.</p>
                    </div>
                </div>
                <div class="value-item">
                    <div class="value-icon"><i class="fas fa-award"></i></div>
                    <div class="value-text">
                        <h5>Excellence</h5>
                        <p>We set and maintain high standards in worker screening, deployment, and follow-up to ensure the best outcomes.</p>
                    </div>
                </div>
                <div class="value-item">
                    <div class="value-icon"><i class="fas fa-shield-alt"></i></div>
                    <div class="value-text">
                        <h5>Compliance</h5>
                        <p>All our operations adhere to Uganda's Employment Act and labour regulations, protecting both employers and workers.</p>
                    </div>
                </div>
                <div class="value-item">
                    <div class="value-icon"><i class="fas fa-users"></i></div>
                    <div class="value-text">
                        <h5>People First</h5>
                        <p>We value every worker and client relationship. Our workers are not just placements — they are professionals we are proud to represent.</p>
                    </div>
                </div>
                <div class="value-item">
                    <div class="value-icon"><i class="fas fa-sync-alt"></i></div>
                    <div class="value-text">
                        <h5>Flexibility</h5>
                        <p>Short-term, long-term, urgent deployments — we adapt to your timeline and requirements without compromising quality.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Team Section -->
        <div class="about-section">
            <div class="section-header">
                <div class="section-tag">Our People</div>
                <h2 class="section-title">Meet the SkyNet Team</h2>
            </div>
            <div class="team-grid">
                <div class="team-card">
                    <div class="team-card-img"><i class="fas fa-user-tie"></i></div>
                    <div class="team-card-body">
                        <h4>Managing Director</h4>
                        <div class="role">Leadership &amp; Strategy</div>
                        <p>Leads SkyNet's operations, partnerships, and growth strategy across Uganda and the East African market.</p>
                    </div>
                </div>
                <div class="team-card">
                    <div class="team-card-img"><i class="fas fa-users-cog"></i></div>
                    <div class="team-card-body">
                        <h4>HR &amp; Recruitment Manager</h4>
                        <div class="role">Talent Acquisition</div>
                        <p>Oversees worker screening, background checks, onboarding, and compliance with Uganda labour laws.</p>
                    </div>
                </div>
                <div class="team-card">
                    <div class="team-card-img"><i class="fas fa-briefcase"></i></div>
                    <div class="team-card-body">
                        <h4>Client Relations Manager</h4>
                        <div class="role">Business Development</div>
                        <p>Manages employer accounts, coordinates bookings, and ensures client satisfaction throughout every engagement.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- CTA -->
        <div style="background: linear-gradient(135deg, #1a0808, var(--dark3)); border: 1px solid rgba(229,57,53,0.2); border-radius: 16px; padding: 48px 40px; text-align: center;">
            <h2 style="font-size: 28px; font-weight: 900; margin-bottom: 12px;">Ready to Work With Us?</h2>
            <p style="font-size: 15px; color: var(--text-muted); margin-bottom: 28px; max-width: 520px; margin-left: auto; margin-right: auto;">Whether you need workers or you're looking for work — SkyNet Labour Services is here to help. Get started today.</p>
            <div style="display: flex; gap: 14px; justify-content: center; flex-wrap: wrap;">
                <a href="{{ route('book-staff') }}" class="btn btn-primary">
                    <i class="fas fa-hard-hat"></i> Book Workers Now
                </a>
                <a href="{{ route('jobs.index') }}" class="btn btn-green">
                    <i class="fas fa-search"></i> Browse Jobs
                </a>
                <a href="{{ route('contact') }}" class="btn btn-outline">
                    <i class="fas fa-envelope"></i> Contact Us
                </a>
            </div>
        </div>

    </div>
</section>

@push('scripts')
<script>
// Counter animation for about stats
const aboutCounters = document.querySelectorAll('.about-stat-card .num[data-count]');
const aboutObserver = new IntersectionObserver((entries) => {
    entries.forEach(el => {
        if (el.isIntersecting) {
            const target = +el.target.dataset.count;
            let current = 0;
            const step = Math.ceil(target / 60);
            const interval = setInterval(() => {
                current = Math.min(current + step, target);
                el.target.textContent = current.toLocaleString() + (target >= 500 ? '+' : (target === 100 ? '%' : ''));
                if (current >= target) clearInterval(interval);
            }, 20);
            aboutObserver.unobserve(el.target);
        }
    });
}, { threshold: 0.5 });
aboutCounters.forEach(c => aboutObserver.observe(c));
</script>
@endpush

@endsection
