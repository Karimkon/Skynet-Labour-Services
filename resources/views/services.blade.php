@extends('layouts.app')

@section('title', 'Our Services – SkyNet Labour Services')
@section('meta_description', 'SkyNet Labour Services offers contract labour, labour staffing, labour supply, temporary hire, domestic staff and more across Uganda and East Africa.')

@push('styles')
<style>
    /* ===== SERVICES LIST (matching labourer.agency layout) ===== */
    .services-list-section {
        background: #ffffff;
        padding: 60px 0;
        border-bottom: 3px solid var(--border);
    }
    .services-list-heading {
        font-family: 'Montserrat', sans-serif;
        font-size: 42px;
        font-weight: 400;
        color: var(--text);
        margin-bottom: 8px;
        letter-spacing: -0.5px;
    }
    .services-list-divider {
        height: 2px;
        background: linear-gradient(90deg, var(--red), var(--green-light), transparent);
        margin: 16px 0 40px;
        width: 100%;
    }
    .services-columns {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 8px 30px;
    }
    .services-columns a {
        display: block;
        padding: 12px 0;
        font-size: 17px;
        color: var(--text);
        border-bottom: 1px solid #e8e8e8;
        transition: all 0.2s;
        font-weight: 500;
    }
    .services-columns a:hover { color: #000; padding-left: 8px; font-weight: 600; }

    /* ===== SERVICE DETAIL SECTIONS ===== */
    .service-detail {
        padding: 80px 0;
        border-bottom: 1px solid var(--border);
    }
    .service-detail:nth-child(even) { background: #f7f8fa; }
    .service-detail:nth-child(odd) { background: #ffffff; }
    .service-detail-inner {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 60px;
        align-items: center;
    }
    .service-detail-inner.reverse { direction: rtl; }
    .service-detail-inner.reverse > * { direction: ltr; }
    .service-detail h2 {
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 2px;
        color: #555;
        margin-bottom: 12px;
    }
    .service-detail h3 {
        font-family: 'Montserrat', sans-serif;
        font-size: 32px;
        font-weight: 800;
        margin-bottom: 16px;
        line-height: 1.2;
    }
    .service-detail p {
        font-size: 17px;
        color: #333;
        line-height: 1.9;
        margin-bottom: 16px;
    }
    .service-detail-img {
        border-radius: 14px;
        overflow: hidden;
        border: 2px solid var(--border);
        box-shadow: 0 20px 60px rgba(0,0,0,0.10);
        position: relative;
    }
    .service-detail-img img {
        width: 100%;
        height: 380px;
        object-fit: cover;
        display: block;
        transition: transform 0.5s ease;
    }
    .service-detail-img:hover img { transform: scale(1.04); }
    .service-tag {
        display: inline-block;
        background: rgba(229,57,53,0.12);
        color: var(--red);
        border: 1px solid rgba(229,57,53,0.25);
        border-radius: 50px;
        font-size: 11px;
        font-weight: 700;
        padding: 4px 14px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 16px;
    }
    .service-tag.green { background: rgba(67,160,71,0.12); color: var(--green-bright); border-color: rgba(67,160,71,0.25); }
    .service-checklist { list-style: none; margin: 16px 0; }
    .service-checklist li {
        padding: 8px 0;
        font-size: 16px;
        color: #333;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .service-checklist li::before {
        content: '';
        width: 18px; height: 18px;
        border-radius: 50%;
        background: rgba(67,160,71,0.15);
        border: 1px solid rgba(67,160,71,0.3);
        display: flex; align-items: center; justify-content: center;
        flex-shrink: 0;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 12 12'%3E%3Cpath d='M2 6l3 3 5-5' stroke='%2366BB6A' stroke-width='1.5' fill='none' stroke-linecap='round'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: center;
    }

    @media (max-width: 900px) {
        .services-columns { grid-template-columns: repeat(2, 1fr); }
        .service-detail-inner { grid-template-columns: 1fr; gap: 30px; }
        .service-detail-inner.reverse { direction: ltr; }
    }
    @media (max-width: 480px) {
        .services-columns { grid-template-columns: 1fr; }
    }
</style>
@endpush

@section('content')

<!-- ===== SERVICES LIST (exact labourer.agency style) ===== -->
<section class="services-list-section">
    <div class="container">
        <h2 class="services-list-heading">Services</h2>
        <div class="services-list-divider"></div>

        <div class="services-columns">
            <!-- Column 1 -->
            <div>
                <a href="#contract">Contract Labour</a>
                <a href="#staffing">Labour Staffing</a>
                <a href="#supply">Labour Supply</a>
            </div>
            <!-- Column 2 -->
            <div>
                <a href="#temporary">Temporary Labour Hire</a>
                <a href="#domestic">Maid Supply</a>
                <a href="#domestic">Nannies & Childcare</a>
                <a href="#domestic">Gardeners</a>
            </div>
            <!-- Column 3 -->
            <div>
                <a href="#domestic">Housekeepers</a>
                <a href="#domestic">Cooks & Catering Staff</a>
                <a href="#security">Security Guards</a>
                <a href="#transport">Drivers & Chauffeurs</a>
            </div>
            <!-- Column 4 -->
            <div>
                <a href="#onhiring">Labour On-Hiring</a>
                <a href="#warehouse">Warehouse Operatives</a>
                <a href="#construction">Construction Labourers</a>
                <a href="#manufacturing">Manufacturing Staff</a>
            </div>
        </div>
    </div>
</section>

<!-- ===== SERVICE DETAIL: CONTRACT LABOUR ===== -->
<section class="service-detail" id="contract">
    <div class="container">
        <div class="service-detail-inner">
            <div class="animate-on-scroll">
                <span class="service-tag">Contract Labour</span>
                <h2>CONTRACT LABOUR SERVICES</h2>
                <h3>Flexible Contract Workers, Ready When You Need Them</h3>
                <p>Skynet Labour Services provides skilled and unskilled contract workers across Uganda for short-term and long-term projects. Our extensive database of pre-vetted workers ensures you receive qualified personnel within hours of your request, not days.</p>
                <p>Every worker on our contract labour roster has been thoroughly background-checked, reference-verified, and assessed for their skill level. Whether you need workers for a week, a month, or a full project cycle — we have the right people.</p>
                <ul class="service-checklist">
                    <li>Pre-vetted, background-checked workers</li>
                    <li>Same-day deployment for urgent needs</li>
                    <li>Short-term and long-term contracts available</li>
                    <li>Full compliance documentation provided</li>
                    <li>Free replacement guarantee</li>
                </ul>
                <a href="{{ route('book-staff') }}" class="btn btn-primary">Book Contract Workers</a>
            </div>
            <div class="service-detail-img animate-on-scroll">
                <img src="https://images.unsplash.com/photo-1504307651254-35680f356dfd?w=700&q=80" alt="Contract Labour Uganda">
            </div>
        </div>
    </div>
</section>

<!-- ===== SERVICE DETAIL: LABOUR STAFFING ===== -->
<section class="service-detail" id="staffing">
    <div class="container">
        <div class="service-detail-inner reverse">
            <div class="animate-on-scroll">
                <span class="service-tag green">Labour Staffing</span>
                <h2>LABOUR STAFFING SERVICES</h2>
                <h3>Complete Staffing Solutions for Your Business</h3>
                <p>Our labour staffing service manages the entire recruitment and placement process on your behalf. From writing job descriptions and screening candidates to handling all employment administration — we take the burden off your HR team.</p>
                <p>We work with organisations across every industry in Uganda, providing staffing solutions that are tailored to your specific needs, timelines, and budget. Our temp-to-perm pathway allows you to evaluate workers on-site before making permanent hiring decisions.</p>
                <ul class="service-checklist">
                    <li>End-to-end recruitment management</li>
                    <li>Temp-to-perm pathway available</li>
                    <li>Skills testing and assessment</li>
                    <li>Payroll administration handled by us</li>
                    <li>Dedicated account manager for regular clients</li>
                </ul>
                <a href="{{ route('book-staff') }}" class="btn btn-green">Get Staffing Solutions</a>
            </div>
            <div class="service-detail-img animate-on-scroll">
                <img src="https://images.unsplash.com/photo-1581578731548-c64695cc6952?w=700&q=80" alt="Labour Staffing Uganda">
            </div>
        </div>
    </div>
</section>

<!-- ===== SERVICE DETAIL: LABOUR SUPPLY ===== -->
<section class="service-detail" id="supply">
    <div class="container">
        <div class="service-detail-inner">
            <div class="animate-on-scroll">
                <span class="service-tag">Labour Supply</span>
                <h2>LABOUR SUPPLY SERVICES</h2>
                <h3>Reliable Workforce Supply Across Uganda &amp; East Africa</h3>
                <p>SkyNet Labour Services maintains a large, pre-vetted pool of skilled and unskilled workers ready for immediate supply. Whether you need 5 workers or 500, we can mobilise quickly to meet your requirements — anywhere in Uganda and the wider East African region.</p>
                <p>Our labour supply model is ideal for contractors, manufacturers, and large-scale businesses that require consistent, reliable manpower supply over extended periods. We handle all compliance, payroll administration, and worker welfare on your behalf.</p>
                <ul class="service-checklist">
                    <li>Large pre-vetted workforce database</li>
                    <li>Rapid mobilisation — 24 hours or less</li>
                    <li>Scalable — 5 to 500+ workers</li>
                    <li>Compliance and payroll managed by us</li>
                    <li>Available across Uganda and East Africa</li>
                </ul>
                <a href="{{ route('book-staff') }}" class="btn btn-primary">Request Labour Supply</a>
            </div>
            <div class="service-detail-img animate-on-scroll">
                <img src="https://images.unsplash.com/photo-1581578731548-c64695cc6952?w=700&q=80" alt="Labour Supply Uganda">
            </div>
        </div>
    </div>
</section>

<!-- ===== SERVICE DETAIL: TEMPORARY HIRE ===== -->
<section class="service-detail" id="temporary">
    <div class="container">
        <div class="service-detail-inner">
            <div class="animate-on-scroll">
                <span class="service-tag">Temporary Labour Hire</span>
                <h2>TEMPORARY LABOUR HIRE</h2>
                <h3>On-Demand Temporary Workforce, Available 24/7</h3>
                <p>When your project demands flexible workforce, SkyNet Labour Services delivers. We maintain a large pool of temporary workers across all skill levels — ready to deploy on short notice for any industry, any location in Uganda.</p>
                <p>Managing temporary workers involves complex calculations including payroll processing, holiday pay, and variable shift patterns. Our dedicated team handles all of this accurately, ensuring workers receive their wages promptly while you stay compliant with Uganda labour laws.</p>
                <ul class="service-checklist">
                    <li>24-hour response to urgent requests</li>
                    <li>Workers available across all skill levels</li>
                    <li>Payroll and compliance fully managed</li>
                    <li>Scalable workforce for project demands</li>
                    <li>Available across Uganda and East Africa</li>
                </ul>
                <a href="{{ route('book-staff') }}" class="btn btn-primary">Book Temporary Staff</a>
            </div>
            <div class="service-detail-img animate-on-scroll">
                <img src="https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=700&q=80" alt="Temporary Labour Uganda">
            </div>
        </div>
    </div>
</section>

<!-- ===== SERVICE DETAIL: DOMESTIC & UNSKILLED ===== -->
<section class="service-detail" id="domestic">
    <div class="container">
        <div class="service-detail-inner reverse">
            <div class="animate-on-scroll">
                <span class="service-tag green">Domestic & Household</span>
                <h2>DOMESTIC & UNSKILLED STAFFING</h2>
                <h3>Trusted Domestic Workers for Your Home & Business</h3>
                <p>SkyNet provides reliable, trustworthy domestic workers for homes, residential estates, hotels, and corporate facilities across Kampala and Uganda. Every domestic worker we place has been thoroughly interviewed, reference-checked, and verified.</p>
                <p>Whether you need a live-in maid, a part-time gardener, a professional nanny, or a household cook — our domestic staffing team will find the perfect match for your specific requirements and family situation.</p>
                <ul class="service-checklist">
                    <li>Maid Supply – professional housekeepers</li>
                    <li>Nannies – experienced childcare providers</li>
                    <li>Gardeners – landscaping & grounds maintenance</li>
                    <li>Housekeepers – hotels & guest houses</li>
                    <li>Cooks & Catering Staff</li>
                    <li>Care Givers & Bedside Support Staff</li>
                </ul>
                <a href="{{ route('book-staff') }}" class="btn btn-green">Book Domestic Staff</a>
            </div>
            <div class="service-detail-img animate-on-scroll">
                <img src="https://images.unsplash.com/photo-1527515637462-cff94edd4f04?w=700&q=80" alt="Domestic Staff Uganda">
            </div>
        </div>
    </div>
</section>

<!-- ===== SERVICE DETAIL: SECURITY ===== -->
<section class="service-detail" id="security">
    <div class="container">
        <div class="service-detail-inner">
            <div class="animate-on-scroll">
                <span class="service-tag">Security Personnel</span>
                <h2>SECURITY GUARD SERVICES</h2>
                <h3>Licensed, Trained Security Guards Available 24/7</h3>
                <p>SkyNet Labour Services provides vetted and licensed security guards for commercial premises, residential estates, industrial sites, events, and institutional facilities across Uganda. All our security personnel are physically fit, professionally trained, and hold valid security licences.</p>
                <p>Our security staff undergo regular refresher training on access control, emergency response, conflict resolution, and customer service — ensuring they represent your organisation professionally at all times.</p>
                <ul class="service-checklist">
                    <li>Licensed and background-checked guards</li>
                    <li>Day and night shift coverage</li>
                    <li>Residential estate security</li>
                    <li>Commercial and industrial premises</li>
                    <li>Event security management</li>
                </ul>
                <a href="{{ route('book-staff') }}" class="btn btn-primary">Book Security Staff</a>
            </div>
            <div class="service-detail-img animate-on-scroll">
                <img src="https://images.unsplash.com/photo-1614854262318-831574f15f1f?w=700&q=80" alt="Security Guards Uganda">
            </div>
        </div>
    </div>
</section>

<!-- ===== SERVICE DETAIL: TRANSPORT ===== -->
<section class="service-detail" id="transport">
    <div class="container">
        <div class="service-detail-inner reverse">
            <div class="animate-on-scroll">
                <span class="service-tag green">Transport & Driving</span>
                <h2>DRIVERS & CHAUFFEUR SERVICES</h2>
                <h3>Professional Drivers for Corporate & Private Clients</h3>
                <p>Another essential service we provide is drivers, who can accommodate both your short-term and long-term needs. We have a range of drivers on our database who are fit and ready to serve — from corporate chauffeurs and logistics drivers to personal drivers and delivery riders.</p>
                <p>All drivers on our roster hold valid Uganda driving licences, have a minimum of 3 years clean driving record, and are thoroughly familiar with Kampala and major Ugandan routes. We also place drivers for NGOs, embassies, and international organisations.</p>
                <ul class="service-checklist">
                    <li>Corporate chauffeurs & VIP drivers</li>
                    <li>Logistics & delivery drivers</li>
                    <li>Personal & household drivers</li>
                    <li>NGO, embassy & institutional drivers</li>
                    <li>Valid licences & clean driving records verified</li>
                </ul>
                <a href="{{ route('book-staff') }}" class="btn btn-green">Book a Driver</a>
            </div>
            <div class="service-detail-img animate-on-scroll">
                <img src="https://images.unsplash.com/photo-1449965408869-eaa3f722e40d?w=700&q=80" alt="Drivers Uganda">
            </div>
        </div>
    </div>
</section>

<!-- ===== CTA ===== -->
<section class="cta-section" style="padding: 70px 0;">
    <div class="container">
        <div class="cta-inner animate-on-scroll">
            <h2>Ready to Get Started?</h2>
            <p>Tell us your staffing requirements and we'll find the right workers. Available across Uganda and East Africa.</p>
            <div class="cta-buttons">
                <a href="{{ route('book-staff') }}" class="btn btn-white btn-lg"><i class="fas fa-users"></i> Book Staff Now</a>
                <a href="{{ route('contact') }}" class="btn btn-dark btn-lg"><i class="fas fa-envelope"></i> Contact Us</a>
            </div>
        </div>
    </div>
</section>

@endsection
