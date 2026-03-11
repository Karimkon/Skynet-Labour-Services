@extends('layouts.app')

@section('title', 'Why Choose Us – SkyNet Labour Services')
@section('meta_description', 'Discover why businesses and workers across Uganda choose SkyNet Labour Services for reliable, professional, and compliant workforce solutions.')

@push('styles')
<style>
    /* Hero panel */
    .why-hero-panel {
        background: linear-gradient(135deg, #1a0808, #0d0d0d);
        border: 1px solid var(--border);
        border-radius: 16px;
        padding: 50px 40px;
        margin-bottom: 40px;
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 40px;
        align-items: center;
        overflow: hidden;
        position: relative;
    }
    .why-hero-panel::before {
        content: '';
        position: absolute;
        top: -80px; right: -80px;
        width: 280px; height: 280px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(229,57,53,0.1), transparent 70%);
    }
    .why-hero-content { position: relative; z-index: 1; }
    .why-hero-content h2 { font-size: 34px; font-weight: 900; line-height: 1.2; margin-bottom: 16px; }
    .why-hero-content p { font-size: 15px; color: var(--text-muted); line-height: 1.8; margin-bottom: 24px; }
    .why-hero-visual { position: relative; z-index: 1; display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
    .mini-stat {
        background: var(--dark4);
        border: 1px solid var(--border);
        border-radius: 12px;
        padding: 20px;
        text-align: center;
    }
    .mini-stat .num { font-size: 28px; font-weight: 900; }
    .mini-stat .label { font-size: 11px; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.5px; margin-top: 4px; }

    /* Main reasons */
    .reasons-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 50px; }
    .reason-card {
        background: var(--dark3);
        border: 1px solid var(--border);
        border-radius: 14px;
        padding: 28px 24px;
        transition: all 0.3s;
        position: relative;
        overflow: hidden;
    }
    .reason-card::after {
        content: '';
        position: absolute;
        bottom: 0; left: 0; right: 0;
        height: 3px;
        background: linear-gradient(90deg, var(--red), var(--red-dark));
        transform: scaleX(0);
        transform-origin: left;
        transition: transform 0.3s;
    }
    .reason-card:hover { transform: translateY(-6px); box-shadow: 0 20px 40px rgba(0,0,0,0.4); border-color: rgba(229,57,53,0.3); }
    .reason-card:hover::after { transform: scaleX(1); }
    .reason-icon {
        width: 56px; height: 56px;
        border-radius: 12px;
        background: rgba(229,57,53,0.1);
        border: 1px solid rgba(229,57,53,0.2);
        display: flex; align-items: center; justify-content: center;
        font-size: 22px;
        color: var(--red);
        margin-bottom: 18px;
    }
    .reason-card h3 { font-size: 16px; font-weight: 800; margin-bottom: 10px; }
    .reason-card p { font-size: 13px; color: var(--text-muted); line-height: 1.7; }

    /* Comparison table */
    .compare-section { margin-bottom: 50px; }
    .compare-table {
        width: 100%;
        border-collapse: collapse;
        background: var(--dark3);
        border: 1px solid var(--border);
        border-radius: 12px;
        overflow: hidden;
    }
    .compare-table thead tr { background: linear-gradient(135deg, var(--red-dark), var(--red)); }
    .compare-table th { padding: 16px 20px; text-align: left; font-size: 13px; font-weight: 700; color: #fff; }
    .compare-table th:not(:first-child) { text-align: center; }
    .compare-table td { padding: 14px 20px; font-size: 13px; border-bottom: 1px solid rgba(255,255,255,0.05); }
    .compare-table tr:last-child td { border-bottom: none; }
    .compare-table td:not(:first-child) { text-align: center; }
    .compare-table tr:hover td { background: rgba(255,255,255,0.02); }
    .tick { color: var(--green-bright); font-size: 16px; }
    .cross { color: rgba(255,255,255,0.25); font-size: 16px; }
    .partial { color: #FFC107; font-size: 14px; }
    .col-skynet { background: rgba(229,57,53,0.05); }

    /* Process timeline */
    .process-timeline { position: relative; padding: 0; margin-bottom: 50px; }
    .process-timeline::before {
        content: '';
        position: absolute;
        left: 28px; top: 0; bottom: 0;
        width: 2px;
        background: linear-gradient(to bottom, var(--red), rgba(229,57,53,0.1));
    }
    .timeline-item { display: flex; gap: 24px; margin-bottom: 32px; align-items: flex-start; }
    .timeline-item:last-child { margin-bottom: 0; }
    .timeline-dot {
        width: 56px; height: 56px;
        border-radius: 50%;
        background: var(--red);
        color: #fff;
        font-size: 18px;
        font-weight: 900;
        display: flex; align-items: center; justify-content: center;
        flex-shrink: 0;
        box-shadow: 0 0 0 4px rgba(229,57,53,0.2);
        position: relative; z-index: 1;
    }
    .timeline-content { background: var(--dark3); border: 1px solid var(--border); border-radius: 12px; padding: 20px 24px; flex: 1; }
    .timeline-content h4 { font-size: 15px; font-weight: 700; margin-bottom: 8px; }
    .timeline-content p { font-size: 13px; color: var(--text-muted); line-height: 1.7; margin: 0; }

    /* Testimonials */
    .testimonials-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 50px; }
    .testimonial-card {
        background: var(--dark3);
        border: 1px solid var(--border);
        border-radius: 14px;
        padding: 24px;
    }
    .testimonial-stars { color: #FFC107; font-size: 14px; margin-bottom: 14px; }
    .testimonial-text { font-size: 14px; color: var(--text-muted); line-height: 1.7; font-style: italic; margin-bottom: 18px; }
    .testimonial-author { display: flex; align-items: center; gap: 12px; }
    .testimonial-avatar {
        width: 40px; height: 40px;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--red-dark), var(--red));
        color: #fff;
        display: flex; align-items: center; justify-content: center;
        font-size: 16px;
        font-weight: 700;
        flex-shrink: 0;
    }
    .testimonial-author h5 { font-size: 13px; font-weight: 700; margin-bottom: 2px; }
    .testimonial-author span { font-size: 12px; color: var(--text-dim); }

    /* FAQ */
    .faq-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 40px; }
    .faq-item {
        background: var(--dark3);
        border: 1px solid var(--border);
        border-radius: 12px;
        overflow: hidden;
    }
    .faq-q {
        padding: 16px 20px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        user-select: none;
    }
    .faq-q:hover { color: var(--red); }
    .faq-q i { color: var(--red); transition: transform 0.3s; flex-shrink: 0; }
    .faq-q.open i { transform: rotate(45deg); }
    .faq-a { padding: 0 20px; max-height: 0; overflow: hidden; transition: all 0.3s ease; font-size: 13px; color: var(--text-muted); line-height: 1.7; }
    .faq-a.open { padding: 0 20px 18px; max-height: 300px; }

    @media (max-width: 900px) {
        .why-hero-panel { grid-template-columns: 1fr; }
        .reasons-grid { grid-template-columns: 1fr 1fr; }
        .testimonials-grid { grid-template-columns: 1fr; }
        .faq-grid { grid-template-columns: 1fr; }
    }
    @media (max-width: 600px) {
        .reasons-grid { grid-template-columns: 1fr; }
        .why-hero-visual { grid-template-columns: 1fr 1fr; }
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
            <span>Why Choose Us</span>
        </div>
        <h1 class="page-hero-title">Why SkyNet Labour Services?</h1>
        <p style="color: var(--text-muted); font-size: 15px; margin-top: 8px;">
            The reasons hundreds of Ugandan businesses trust us with their workforce needs
        </p>
    </div>
</div>

<section class="section">
    <div class="container">

        <!-- Hero Panel -->
        <div class="why-hero-panel">
            <div class="why-hero-content">
                <div style="display: inline-flex; align-items: center; gap: 8px; background: rgba(229,57,53,0.12); border: 1px solid rgba(229,57,53,0.25); border-radius: 50px; padding: 6px 14px; font-size: 12px; font-weight: 700; color: var(--red); text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 16px;">
                    <i class="fas fa-trophy"></i> Uganda's Trusted Labour Partner
                </div>
                <h2>We Deliver Workers You Can<br><span style="color: var(--red);">Count On</span></h2>
                <p>Unlike general recruitment agencies, SkyNet Labour Services specialises exclusively in labour hire. We understand the urgency, the quality demands, and the compliance requirements — so you don't have to worry.</p>
                <a href="{{ route('book-staff') }}" class="btn btn-primary">
                    <i class="fas fa-hard-hat"></i> Book Workers Now
                </a>
            </div>
            <div class="why-hero-visual">
                <div class="mini-stat">
                    <div class="num" style="color: var(--red);">500+</div>
                    <div class="label">Active Workers</div>
                </div>
                <div class="mini-stat">
                    <div class="num" style="color: var(--green-bright);">120+</div>
                    <div class="label">Happy Clients</div>
                </div>
                <div class="mini-stat">
                    <div class="num" style="color: var(--red);">24hrs</div>
                    <div class="label">Response Time</div>
                </div>
                <div class="mini-stat">
                    <div class="num" style="color: var(--green-bright);">100%</div>
                    <div class="label">Vetted Staff</div>
                </div>
            </div>
        </div>

        <!-- 9 Key Reasons -->
        <div style="margin-bottom: 50px;">
            <div class="section-header">
                <div class="section-tag">Our Advantages</div>
                <h2 class="section-title">9 Reasons to Choose SkyNet</h2>
            </div>
            <div class="reasons-grid">
                <div class="reason-card">
                    <div class="reason-icon"><i class="fas fa-user-check"></i></div>
                    <h3>Thoroughly Vetted Workers</h3>
                    <p>Every worker undergoes a rigorous background check, reference verification, and skills assessment before joining our roster — giving you peace of mind.</p>
                </div>
                <div class="reason-card">
                    <div class="reason-icon"><i class="fas fa-bolt"></i></div>
                    <h3>Fast Deployment</h3>
                    <p>We maintain a ready pool of workers across all major categories. Most requests are fulfilled within 24–48 hours of booking confirmation.</p>
                </div>
                <div class="reason-card">
                    <div class="reason-icon"><i class="fas fa-gavel"></i></div>
                    <h3>Labour Law Compliance</h3>
                    <p>We operate in full compliance with Uganda's Employment Act and the Workers' Compensation Act, protecting both employers and workers.</p>
                </div>
                <div class="reason-card">
                    <div class="reason-icon"><i class="fas fa-layer-group"></i></div>
                    <h3>Diverse Sector Coverage</h3>
                    <p>From construction sites to private homes, from factories to corporate offices — we have specialist workers for over 12 sectors across Uganda.</p>
                </div>
                <div class="reason-card">
                    <div class="reason-icon"><i class="fas fa-exchange-alt"></i></div>
                    <h3>Free Replacement Guarantee</h3>
                    <p>Not satisfied with a placed worker? We'll replace them at no extra cost. We stand behind every placement we make.</p>
                </div>
                <div class="reason-card">
                    <div class="reason-icon"><i class="fas fa-dollar-sign"></i></div>
                    <h3>Competitive Pricing</h3>
                    <p>Transparent, fair pricing with no hidden charges. Our rates are competitive with the market while reflecting the quality of workers we provide.</p>
                </div>
                <div class="reason-card">
                    <div class="reason-icon"><i class="fas fa-calendar-check"></i></div>
                    <h3>Flexible Hire Terms</h3>
                    <p>Need workers for a day, a month, or a year? We offer flexible contract terms — daily, weekly, monthly, or long-term — to match your project needs.</p>
                </div>
                <div class="reason-card">
                    <div class="reason-icon"><i class="fas fa-headset"></i></div>
                    <h3>Dedicated Account Support</h3>
                    <p>Every client gets a dedicated account manager who handles your requests, addresses issues, and ensures smooth worker deployments.</p>
                </div>
                <div class="reason-card">
                    <div class="reason-icon"><i class="fas fa-map-marker-alt"></i></div>
                    <h3>Nationwide Reach</h3>
                    <p>Based in Ntinda, Kampala — we serve clients across Greater Kampala, Wakiso, Entebbe, Jinja, Mbarara and other major Ugandan cities.</p>
                </div>
            </div>
        </div>

        <!-- Comparison Table -->
        <div class="compare-section">
            <div class="section-header">
                <div class="section-tag">See the Difference</div>
                <h2 class="section-title">SkyNet vs. Other Options</h2>
            </div>
            <div style="overflow-x: auto;">
                <table class="compare-table">
                    <thead>
                        <tr>
                            <th style="min-width: 200px;">Feature</th>
                            <th style="min-width: 140px;" class="col-skynet">SkyNet Labour</th>
                            <th style="min-width: 140px;">Freelance Apps</th>
                            <th style="min-width: 140px;">DIY Hiring</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Background-checked workers</td>
                            <td class="col-skynet"><i class="fas fa-check-circle tick"></i></td>
                            <td><i class="fas fa-times-circle cross"></i></td>
                            <td><i class="fas fa-times-circle cross"></i></td>
                        </tr>
                        <tr>
                            <td>Labour law compliance handled</td>
                            <td class="col-skynet"><i class="fas fa-check-circle tick"></i></td>
                            <td><i class="fas fa-times-circle cross"></i></td>
                            <td><i class="fas fa-times-circle cross"></i></td>
                        </tr>
                        <tr>
                            <td>Fast deployment (24–48 hrs)</td>
                            <td class="col-skynet"><i class="fas fa-check-circle tick"></i></td>
                            <td><i class="fas fa-minus-circle partial"></i></td>
                            <td><i class="fas fa-times-circle cross"></i></td>
                        </tr>
                        <tr>
                            <td>Free replacement guarantee</td>
                            <td class="col-skynet"><i class="fas fa-check-circle tick"></i></td>
                            <td><i class="fas fa-times-circle cross"></i></td>
                            <td><i class="fas fa-times-circle cross"></i></td>
                        </tr>
                        <tr>
                            <td>Flexible hire terms</td>
                            <td class="col-skynet"><i class="fas fa-check-circle tick"></i></td>
                            <td><i class="fas fa-minus-circle partial"></i></td>
                            <td><i class="fas fa-minus-circle partial"></i></td>
                        </tr>
                        <tr>
                            <td>Dedicated account manager</td>
                            <td class="col-skynet"><i class="fas fa-check-circle tick"></i></td>
                            <td><i class="fas fa-times-circle cross"></i></td>
                            <td><i class="fas fa-times-circle cross"></i></td>
                        </tr>
                        <tr>
                            <td>All sectors covered</td>
                            <td class="col-skynet"><i class="fas fa-check-circle tick"></i></td>
                            <td><i class="fas fa-minus-circle partial"></i></td>
                            <td><i class="fas fa-minus-circle partial"></i></td>
                        </tr>
                        <tr>
                            <td>Transparent pricing</td>
                            <td class="col-skynet"><i class="fas fa-check-circle tick"></i></td>
                            <td><i class="fas fa-times-circle cross"></i></td>
                            <td><i class="fas fa-minus-circle partial"></i></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Our Process -->
        <div style="margin-bottom: 50px;">
            <div class="section-header">
                <div class="section-tag">Our Process</div>
                <h2 class="section-title">How We Deliver Excellence</h2>
            </div>
            <div class="process-timeline">
                <div class="timeline-item">
                    <div class="timeline-dot">1</div>
                    <div class="timeline-content">
                        <h4>Consultation &amp; Needs Assessment</h4>
                        <p>We begin by understanding your exact requirements — the type of workers needed, the scope of work, the location, duration, and any specific skills. This ensures we match the right people to your job.</p>
                    </div>
                </div>
                <div class="timeline-item">
                    <div class="timeline-dot">2</div>
                    <div class="timeline-content">
                        <h4>Worker Screening &amp; Selection</h4>
                        <p>From our pre-vetted pool, we select candidates who best match your requirements. Every candidate has been background-checked, reference-verified, and assessed for the relevant skills.</p>
                    </div>
                </div>
                <div class="timeline-item">
                    <div class="timeline-dot">3</div>
                    <div class="timeline-content">
                        <h4>Client Review &amp; Approval</h4>
                        <p>We present selected candidates for your review. You can interview, shortlist, or approve — we make this step as simple as possible, often completing it within one business day.</p>
                    </div>
                </div>
                <div class="timeline-item">
                    <div class="timeline-dot">4</div>
                    <div class="timeline-content">
                        <h4>Briefing &amp; Deployment</h4>
                        <p>Approved workers are fully briefed on your site rules, safety requirements, and job expectations before deployment. They arrive ready to work.</p>
                    </div>
                </div>
                <div class="timeline-item">
                    <div class="timeline-dot">5</div>
                    <div class="timeline-content">
                        <h4>Ongoing Monitoring &amp; Support</h4>
                        <p>Our account managers maintain regular follow-up to ensure performance is satisfactory. Any issues are resolved quickly — including free replacements if needed.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Testimonials -->
        <div style="margin-bottom: 50px;">
            <div class="section-header">
                <div class="section-tag">Client Stories</div>
                <h2 class="section-title">What Our Clients Say</h2>
            </div>
            <div class="testimonials-grid">
                <div class="testimonial-card">
                    <div class="testimonial-stars">
                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                    </div>
                    <p class="testimonial-text">"We needed 15 construction labourers urgently for a government project. SkyNet had them deployed within 36 hours — all vetted, reliable, and ready to work. Absolutely impressed."</p>
                    <div class="testimonial-author">
                        <div class="testimonial-avatar">JM</div>
                        <div>
                            <h5>James Muwanga</h5>
                            <span>Project Manager, Kampala Construction Ltd</span>
                        </div>
                    </div>
                </div>
                <div class="testimonial-card">
                    <div class="testimonial-stars">
                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                    </div>
                    <p class="testimonial-text">"Our housekeeper from SkyNet has been with us for two years. They handled all the paperwork, background checks, and even offered to replace her when we wanted a different person. Top service."</p>
                    <div class="testimonial-author">
                        <div class="testimonial-avatar">SN</div>
                        <div>
                            <h5>Sarah Nakato</h5>
                            <span>Private Client, Kololo Kampala</span>
                        </div>
                    </div>
                </div>
                <div class="testimonial-card">
                    <div class="testimonial-stars">
                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i>
                    </div>
                    <p class="testimonial-text">"We've been using SkyNet for our warehouse operations for over a year. They supply us with reliable operatives on a weekly basis. Their compliance is impeccable — never a labour issue."</p>
                    <div class="testimonial-author">
                        <div class="testimonial-avatar">RO</div>
                        <div>
                            <h5>Robert Okello</h5>
                            <span>Operations Director, Logistix Uganda</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- FAQ -->
        <div style="margin-bottom: 50px;">
            <div class="section-header">
                <div class="section-tag">Common Questions</div>
                <h2 class="section-title">Frequently Asked Questions</h2>
            </div>
            <div class="faq-grid">
                @php
                $faqs = [
                    ['How quickly can you deploy workers?', 'For most common roles (construction labourers, security guards, domestic workers), we can deploy within 24–48 hours of booking confirmation. Specialised roles may take slightly longer.'],
                    ['Are your workers insured?', 'Yes. All workers deployed through SkyNet Labour Services are covered under a workers\' compensation arrangement in compliance with Ugandan law.'],
                    ['Can I hire for just a few days?', 'Absolutely. We offer flexible terms from single-day assignments to long-term contracts lasting months or years. There is no minimum commitment.'],
                    ['What happens if a worker is not suitable?', 'We offer a free replacement guarantee. If you are not satisfied with a placed worker, notify us and we will replace them at no additional cost.'],
                    ['Do you operate outside Kampala?', 'Yes. While our office is in Ntinda, Kampala, we serve clients across Greater Kampala, Wakiso, Entebbe, Jinja, Mbarara, and can arrange deployments to other parts of Uganda.'],
                    ['How do I get a quote?', 'Simply fill out our Book Staff form or call us directly. We will assess your requirements and provide a transparent quote — no hidden charges, no surprises.'],
                ];
                @endphp
                @foreach($faqs as $faq)
                <div class="faq-item">
                    <div class="faq-q" onclick="toggleFaq(this)">
                        <span>{{ $faq[0] }}</span>
                        <i class="fas fa-plus"></i>
                    </div>
                    <div class="faq-a">{{ $faq[1] }}</div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Final CTA -->
        <div style="background: linear-gradient(135deg, var(--red-dark), var(--red)); border-radius: 16px; padding: 50px 40px; text-align: center;">
            <h2 style="font-size: 30px; font-weight: 900; margin-bottom: 12px; color: #fff;">Start Working with SkyNet Today</h2>
            <p style="font-size: 15px; color: rgba(255,255,255,0.85); margin-bottom: 30px; max-width: 520px; margin-left: auto; margin-right: auto;">
                Join 120+ Ugandan businesses that trust SkyNet Labour Services for their workforce needs. Book your first batch of workers and see the difference.
            </p>
            <div style="display: flex; gap: 14px; justify-content: center; flex-wrap: wrap;">
                <a href="{{ route('book-staff') }}" class="btn" style="background: #fff; color: var(--red); font-weight: 700; padding: 14px 28px;">
                    <i class="fas fa-hard-hat"></i> Book Workers Now
                </a>
                <a href="{{ route('contact') }}" class="btn" style="background: rgba(255,255,255,0.15); color: #fff; border: 1px solid rgba(255,255,255,0.4); padding: 14px 28px;">
                    <i class="fas fa-envelope"></i> Contact Us
                </a>
            </div>
        </div>

    </div>
</section>

@push('scripts')
<script>
function toggleFaq(el) {
    const answer = el.nextElementSibling;
    const icon = el.querySelector('i');
    const isOpen = el.classList.contains('open');

    // Close all
    document.querySelectorAll('.faq-q.open').forEach(q => {
        q.classList.remove('open');
        q.nextElementSibling.classList.remove('open');
        q.querySelector('i').style.transform = 'rotate(0deg)';
    });

    if (!isOpen) {
        el.classList.add('open');
        answer.classList.add('open');
        icon.style.transform = 'rotate(45deg)';
    }
}
</script>
@endpush

@endsection
