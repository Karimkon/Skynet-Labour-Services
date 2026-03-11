@extends('layouts.app')

@section('title', 'Contact Us – SkyNet Labour Services')
@section('meta_description', 'Get in touch with SkyNet Labour Services. We are located in Plot 1336 Portbell Road, Kitintale,
Kampala, Uganda. Call, email, or visit us today.')

@push('styles')
<style>
    .contact-layout { display: grid; grid-template-columns: 1fr 380px; gap: 30px; align-items: start; }

    .contact-form-card {
        background: var(--dark3);
        border: 1px solid var(--border);
        border-radius: 12px;
        overflow: hidden;
    }
    .contact-form-header {
        padding: 26px 30px;
        border-bottom: 1px solid var(--border);
        background: linear-gradient(135deg, #1a0808, var(--dark3));
    }
    .contact-form-header h2 { font-size: 20px; font-weight: 800; margin-bottom: 4px; }
    .contact-form-header p { font-size: 13px; color: var(--text-muted); }
    .contact-form-body { padding: 30px; }

    /* Info cards */
    .contact-info-card {
        background: var(--dark3);
        border: 1px solid var(--border);
        border-radius: 12px;
        padding: 24px;
        margin-bottom: 20px;
    }
    .contact-info-card h4 {
        font-size: 14px;
        font-weight: 700;
        color: #111;
        margin-bottom: 18px;
        padding-bottom: 10px;
        border-bottom: 1px solid var(--border);
    }
    .contact-info-item {
        display: flex;
        align-items: flex-start;
        gap: 14px;
        padding: 12px 0;
        border-bottom: 1px solid rgba(255,255,255,0.04);
    }
    .contact-info-item:last-child { border-bottom: none; padding-bottom: 0; }
    .contact-info-icon {
        width: 38px;
        height: 38px;
        border-radius: 8px;
        background: #f0f0f0;
        border: 1px solid #ddd;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #333;
        font-size: 14px;
        flex-shrink: 0;
    }
    .contact-info-text label { font-size: 11px; color: var(--text-dim); text-transform: uppercase; letter-spacing: 0.5px; display: block; margin-bottom: 3px; }
    .contact-info-text span, .contact-info-text a { font-size: 14px; color: var(--text); font-weight: 600; }
    .contact-info-text a:hover { color: #000; text-decoration: underline; }

    /* Hours table */
    .hours-row { display: flex; justify-content: space-between; padding: 8px 0; border-bottom: 1px solid rgba(255,255,255,0.04); font-size: 13px; }
    .hours-row:last-child { border-bottom: none; }
    .hours-row .day { color: var(--text-muted); }
    .hours-row .time { font-weight: 600; color: var(--text); }
    .hours-row.today { background: rgba(229,57,53,0.05); margin: 0 -8px; padding: 8px; border-radius: 6px; }
    .hours-row.today .day { color: var(--red); font-weight: 700; }

    /* Social */
    .social-links { display: flex; gap: 10px; margin-top: 4px; }
    .social-btn {
        width: 38px; height: 38px;
        border-radius: 8px;
        border: 1px solid var(--border);
        background: var(--dark4);
        color: var(--text-muted);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        transition: all 0.2s;
    }
    .social-btn:hover { border-color: var(--red); color: var(--red); background: rgba(229,57,53,0.08); }

    /* Map placeholder */
    .map-placeholder {
        background: var(--dark4);
        border: 1px solid var(--border);
        border-radius: 12px;
        height: 220px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        color: var(--text-dim);
        margin-top: 20px;
        text-align: center;
        padding: 20px;
    }
    .map-placeholder i { font-size: 36px; color: #555; margin-bottom: 10px; }
    .map-placeholder p { font-size: 13px; color: var(--text-muted); }

    .form-row-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }

    @media (max-width: 900px) {
        .contact-layout { grid-template-columns: 1fr; }
        .form-row-2 { grid-template-columns: 1fr; }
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
            <span>Contact Us</span>
        </div>
        <h1 class="page-hero-title">Get In Touch</h1>
        <p style="color: var(--text-muted); font-size: 15px; margin-top: 8px; max-width: 540px;">
            Have a question or need workers? Our team is ready to help. Reach out and we'll respond promptly.
        </p>
    </div>
</div>

<section class="section">
    <div class="container">
        <div class="contact-layout">
            <!-- Contact Form -->
            <div class="contact-form-card">
                <div class="contact-form-header">
                    <h2><i class="fas fa-envelope" style="color: var(--red); margin-right: 10px;"></i>Send Us a Message</h2>
                    <p>Fill in the form and we'll get back to you within one business day.</p>
                </div>
                <div class="contact-form-body">
                    @if(session('success'))
                    <div class="alert alert-success" style="margin-bottom: 24px;">
                        <i class="fas fa-check-circle"></i> {{ session('success') }}
                    </div>
                    @endif
                    @if($errors->any())
                    <div class="alert alert-error" style="margin-bottom: 24px;">
                        <i class="fas fa-exclamation-circle"></i> Please fix the errors below.
                    </div>
                    @endif

                    <form action="{{ route('contact.send') }}" method="POST">
                        @csrf
                        <div class="form-row-2">
                            <div class="form-group">
                                <label class="form-label">Full Name *</label>
                                <input type="text" name="name" class="form-control" value="{{ old('name') }}" placeholder="Your full name" required>
                                @error('name')<p class="form-error">{{ $message }}</p>@enderror
                            </div>
                            <div class="form-group">
                                <label class="form-label">Phone Number</label>
                                <input type="tel" name="phone" class="form-control" value="{{ old('phone') }}" placeholder="+256 776774834">
                                @error('phone')<p class="form-error">{{ $message }}</p>@enderror
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Email Address *</label>
                            <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="you@example.com" required>
                            @error('email')<p class="form-error">{{ $message }}</p>@enderror
                        </div>
                        <div class="form-group">
                            <label class="form-label">Subject *</label>
                            <select name="subject" class="form-control" required>
                                <option value="">— Select a subject —</option>
                                <option value="General Enquiry" {{ old('subject') == 'General Enquiry' ? 'selected' : '' }}>General Enquiry</option>
                                <option value="Book Staff / Hire Workers" {{ old('subject') == 'Book Staff / Hire Workers' ? 'selected' : '' }}>Book Staff / Hire Workers</option>
                                <option value="Job Application" {{ old('subject') == 'Job Application' ? 'selected' : '' }}>Job Application</option>
                                <option value="Partnership" {{ old('subject') == 'Partnership' ? 'selected' : '' }}>Partnership / Corporate</option>
                                <option value="Complaint" {{ old('subject') == 'Complaint' ? 'selected' : '' }}>Complaint / Feedback</option>
                                <option value="Other" {{ old('subject') == 'Other' ? 'selected' : '' }}>Other</option>
                            </select>
                            @error('subject')<p class="form-error">{{ $message }}</p>@enderror
                        </div>
                        <div class="form-group">
                            <label class="form-label">Message *</label>
                            <textarea name="message" class="form-control" rows="6" placeholder="Write your message here..." required>{{ old('message') }}</textarea>
                            @error('message')<p class="form-error">{{ $message }}</p>@enderror
                        </div>
                        <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center; padding: 15px; font-size: 15px;">
                            <i class="fas fa-paper-plane"></i> Send Message
                        </button>
                    </form>
                </div>
            </div>

            <!-- Sidebar Info -->
            <div>
                <!-- Contact Details -->
                <div class="contact-info-card">
                    <h4><i class="fas fa-info-circle"></i> Contact Information</h4>
                    <div class="contact-info-item">
                        <div class="contact-info-icon"><i class="fas fa-map-marker-alt"></i></div>
                        <div class="contact-info-text">
                            <label>Office Address</label>
                            <span>Plot 1336 Portbell Road, Kitintale<br>P.O.Box 189743, Kampala, Uganda</span>
                        </div>
                    </div>
                    <div class="contact-info-item">
                        <div class="contact-info-icon"><i class="fas fa-phone-alt"></i></div>
                        <div class="contact-info-text">
                            <label>Phone / WhatsApp</label>
                            <a href="tel:+256776774834">+256 776774834</a>
                        </div>
                    </div>
                    <div class="contact-info-item">
                        <div class="contact-info-icon"><i class="fas fa-envelope"></i></div>
                        <div class="contact-info-text">
                            <label>Email Address</label>
                            <a href="mailto:info@skynetlabour.com">info@skynetlabour.com</a>
                        </div>
                    </div>
                    <div class="contact-info-item">
                        <div class="contact-info-icon"><i class="fas fa-share-alt"></i></div>
                        <div class="contact-info-text">
                            <label>Follow Us</label>
                            <div class="social-links">
                                <a href="#" class="social-btn" title="Facebook"><i class="fab fa-facebook-f"></i></a>
                                <a href="#" class="social-btn" title="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                                <a href="#" class="social-btn" title="WhatsApp"><i class="fab fa-whatsapp"></i></a>
                                <a href="#" class="social-btn" title="Twitter/X"><i class="fab fa-twitter"></i></a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Business Hours -->
                <div class="contact-info-card">
                    <h4><i class="fas fa-clock"></i> Business Hours</h4>
                    <div class="hours-row"><span class="day">Monday</span><span class="time">8:00 AM – 6:00 PM</span></div>
                    <div class="hours-row"><span class="day">Tuesday</span><span class="time">8:00 AM – 6:00 PM</span></div>
                    <div class="hours-row"><span class="day">Wednesday</span><span class="time">8:00 AM – 6:00 PM</span></div>
                    <div class="hours-row"><span class="day">Thursday</span><span class="time">8:00 AM – 6:00 PM</span></div>
                    <div class="hours-row"><span class="day">Friday</span><span class="time">8:00 AM – 5:00 PM</span></div>
                    <div class="hours-row"><span class="day">Saturday</span><span class="time">9:00 AM – 1:00 PM</span></div>
                    <div class="hours-row"><span class="day">Sunday</span><span class="time" style="color: var(--text-dim);">Closed</span></div>
                    <div style="margin-top: 14px; padding: 10px 12px; background: rgba(67,160,71,0.08); border: 1px solid rgba(67,160,71,0.2); border-radius: 8px; font-size: 12px; color: var(--green-bright);">
                        <i class="fas fa-circle" style="font-size: 8px; margin-right: 6px;"></i>
                        For urgent staffing, call anytime — we have an on-call team.
                    </div>
                </div>

                <!-- Map -->
                <div class="map-placeholder">
                    <i class="fas fa-map-marked-alt"></i>
                    <p><strong style="color: var(--text);">Plot 1336 Portbell Road, Kitintale</strong><br>Kampala, Uganda</p>
                    <a href="https://maps.google.com/?q=Plot+1336+Portbell+Road+Kitintale+Kampala+Uganda" target="_blank" class="btn btn-primary btn-sm" style="margin-top: 14px;">
                        <i class="fas fa-directions"></i> Get Directions
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
