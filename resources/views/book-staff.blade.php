@extends('layouts.app')

@section('title', 'Book Staff – SkyNet Labour Services')
@section('meta_description', 'Book skilled and unskilled workers for your business in Uganda. Construction, security, domestic, warehouse, drivers and more.')

@push('styles')
<style>
    .booking-layout { display: grid; grid-template-columns: 1fr 340px; gap: 30px; align-items: start; }

    .booking-form-card {
        background: var(--dark3);
        border: 1px solid var(--border);
        border-radius: 12px;
        overflow: hidden;
    }
    .booking-form-header {
        background: linear-gradient(135deg, var(--red-dark), var(--red));
        padding: 28px 32px;
    }
    .booking-form-header h2 { font-size: 22px; font-weight: 800; color: #fff; margin-bottom: 6px; }
    .booking-form-header p { font-size: 14px; color: rgba(255,255,255,0.85); }
    .booking-form-body { padding: 32px; }

    .form-section-title {
        font-size: 13px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: var(--red);
        margin: 24px 0 14px;
        padding-bottom: 8px;
        border-bottom: 1px solid var(--border);
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .form-section-title:first-child { margin-top: 0; }

    .form-row-3 { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 16px; }
    .form-row-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }

    /* Sidebar */
    .info-sidebar-card {
        background: var(--dark3);
        border: 1px solid var(--border);
        border-radius: 12px;
        padding: 24px;
        margin-bottom: 20px;
    }
    .info-sidebar-card h4 {
        font-size: 14px;
        font-weight: 700;
        color: var(--red);
        margin-bottom: 16px;
        padding-bottom: 10px;
        border-bottom: 1px solid var(--border);
    }
    .process-step {
        display: flex;
        gap: 14px;
        margin-bottom: 18px;
        align-items: flex-start;
    }
    .process-step:last-child { margin-bottom: 0; }
    .process-num {
        width: 30px;
        height: 30px;
        border-radius: 50%;
        background: var(--red);
        color: #fff;
        font-size: 13px;
        font-weight: 700;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .process-text h5 { font-size: 13px; font-weight: 700; margin-bottom: 3px; }
    .process-text p { font-size: 12px; color: var(--text-muted); line-height: 1.5; }

    .service-tag-grid { display: flex; flex-wrap: wrap; gap: 8px; }
    .service-tag {
        font-size: 11px;
        padding: 5px 12px;
        border-radius: 50px;
        background: rgba(229,57,53,0.08);
        color: var(--text-muted);
        border: 1px solid rgba(229,57,53,0.2);
        cursor: pointer;
        transition: all 0.2s;
    }
    .service-tag:hover { background: rgba(229,57,53,0.2); color: var(--red); border-color: var(--red); }

    .contact-quick {
        background: linear-gradient(135deg, var(--dark4), var(--dark5));
        border: 1px solid var(--border);
        border-radius: 12px;
        padding: 20px;
        text-align: center;
    }
    .contact-quick i { font-size: 30px; color: var(--green-bright); margin-bottom: 10px; display: block; }
    .contact-quick h4 { font-size: 14px; font-weight: 700; margin-bottom: 6px; }
    .contact-quick p { font-size: 12px; color: var(--text-muted); margin-bottom: 14px; }

    @media (max-width: 900px) {
        .booking-layout { grid-template-columns: 1fr; }
        .form-row-3 { grid-template-columns: 1fr; }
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
            <span>Book Staff</span>
        </div>
        <h1 class="page-hero-title">Book Qualified Workers</h1>
        <p style="color: var(--text-muted); font-size: 15px; margin-top: 8px; max-width: 560px;">
            Tell us your staffing needs and we'll match you with pre-vetted, ready-to-work personnel — fast.
        </p>
    </div>
</div>

<section class="section">
    <div class="container">
        <div class="booking-layout">
            <!-- Main Form -->
            <div>
                <div class="booking-form-card">
                    <div class="booking-form-header">
                        <h2><i class="fas fa-hard-hat" style="margin-right: 10px;"></i>Staff Booking Request</h2>
                        <p>Complete the form below and our team will contact you within 24 hours with suitable candidates.</p>
                    </div>
                    <div class="booking-form-body">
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

                        <form action="{{ route('book-staff.store') }}" method="POST">
                            @csrf

                            <!-- Company Details -->
                            <div class="form-section-title"><i class="fas fa-building"></i> Company / Organisation Details</div>
                            <div class="form-row-2">
                                <div class="form-group">
                                    <label class="form-label">Company Name *</label>
                                    <input type="text" name="company_name" class="form-control" value="{{ old('company_name') }}" placeholder="Your company name" required>
                                    @error('company_name')<p class="form-error">{{ $message }}</p>@enderror
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Contact Person *</label>
                                    <input type="text" name="contact_name" class="form-control" value="{{ old('contact_name') }}" placeholder="Your full name" required>
                                    @error('contact_name')<p class="form-error">{{ $message }}</p>@enderror
                                </div>
                            </div>
                            <div class="form-row-2">
                                <div class="form-group">
                                    <label class="form-label">Email Address *</label>
                                    <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="company@email.com" required>
                                    @error('email')<p class="form-error">{{ $message }}</p>@enderror
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Phone Number *</label>
                                    <input type="tel" name="phone" class="form-control" value="{{ old('phone') }}" placeholder="+256 776774834" required>
                                    @error('phone')<p class="form-error">{{ $message }}</p>@enderror
                                </div>
                            </div>

                            <!-- Staffing Requirements -->
                            <div class="form-section-title"><i class="fas fa-users"></i> Staffing Requirements</div>
                            <div class="form-row-2">
                                <div class="form-group">
                                    <label class="form-label">Type of Service / Workers Needed *</label>
                                    <select name="service_type" class="form-control" required>
                                        <option value="">— Select a service —</option>
                                        <optgroup label="Construction &amp; Industrial">
                                            <option value="Construction Labourers" {{ old('service_type') == 'Construction Labourers' ? 'selected' : '' }}>Construction Labourers</option>
                                            <option value="Factory Operatives" {{ old('service_type') == 'Factory Operatives' ? 'selected' : '' }}>Factory / Manufacturing Operatives</option>
                                            <option value="Warehouse Operatives" {{ old('service_type') == 'Warehouse Operatives' ? 'selected' : '' }}>Warehouse Operatives</option>
                                            <option value="Site Supervisors" {{ old('service_type') == 'Site Supervisors' ? 'selected' : '' }}>Site Supervisors</option>
                                        </optgroup>
                                        <optgroup label="Security &amp; Transport">
                                            <option value="Security Guards" {{ old('service_type') == 'Security Guards' ? 'selected' : '' }}>Security Guards</option>
                                            <option value="Drivers" {{ old('service_type') == 'Drivers' ? 'selected' : '' }}>Drivers / Chauffeurs</option>
                                        </optgroup>
                                        <optgroup label="Domestic &amp; Hospitality">
                                            <option value="Housekeepers" {{ old('service_type') == 'Housekeepers' ? 'selected' : '' }}>Housekeepers</option>
                                            <option value="Nannies" {{ old('service_type') == 'Nannies' ? 'selected' : '' }}>Nannies / Babysitters</option>
                                            <option value="Gardeners" {{ old('service_type') == 'Gardeners' ? 'selected' : '' }}>Gardeners</option>
                                            <option value="Cooks" {{ old('service_type') == 'Cooks' ? 'selected' : '' }}>Cooks / Catering Staff</option>
                                            <option value="Maids" {{ old('service_type') == 'Maids' ? 'selected' : '' }}>Maids / Domestic Workers</option>
                                        </optgroup>
                                        <optgroup label="Labour Solutions">
                                            <option value="Contract Labour" {{ old('service_type') == 'Contract Labour' ? 'selected' : '' }}>Contract Labour</option>
                                            <option value="Temporary Labour Hire" {{ old('service_type') == 'Temporary Labour Hire' ? 'selected' : '' }}>Temporary Labour Hire</option>
                                            <option value="Labour Staffing" {{ old('service_type') == 'Labour Staffing' ? 'selected' : '' }}>Labour Staffing</option>
                                            <option value="Labour On-Hiring" {{ old('service_type') == 'Labour On-Hiring' ? 'selected' : '' }}>Labour On-Hiring</option>
                                            <option value="Other" {{ old('service_type') == 'Other' ? 'selected' : '' }}>Other (specify below)</option>
                                        </optgroup>
                                    </select>
                                    @error('service_type')<p class="form-error">{{ $message }}</p>@enderror
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Number of Workers Needed *</label>
                                    <input type="number" name="workers_needed" class="form-control" value="{{ old('workers_needed') }}" placeholder="e.g. 5" min="1" required>
                                    @error('workers_needed')<p class="form-error">{{ $message }}</p>@enderror
                                </div>
                            </div>
                            <div class="form-row-2">
                                <div class="form-group">
                                    <label class="form-label">Work Location *</label>
                                    <input type="text" name="location" class="form-control" value="{{ old('location') }}" placeholder="e.g. Kampala, Wakiso, Entebbe" required>
                                    @error('location')<p class="form-error">{{ $message }}</p>@enderror
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Preferred Start Date</label>
                                    <input type="date" name="start_date" class="form-control" value="{{ old('start_date') }}" min="{{ date('Y-m-d') }}">
                                    @error('start_date')<p class="form-error">{{ $message }}</p>@enderror
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Additional Requirements / Job Description</label>
                                <textarea name="requirements" class="form-control" rows="5" placeholder="Describe the duties, skills required, working hours, duration, and any other important details...">{{ old('requirements') }}</textarea>
                                @error('requirements')<p class="form-error">{{ $message }}</p>@enderror
                            </div>

                            <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center; padding: 16px; font-size: 15px; margin-top: 8px;">
                                <i class="fas fa-paper-plane"></i> Submit Booking Request
                            </button>
                            <p style="font-size: 12px; color: var(--text-dim); text-align: center; margin-top: 12px;">
                                <i class="fas fa-lock" style="color: var(--green-bright);"></i> Your information is secure. We'll respond within 24 hours.
                            </p>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div>
                <!-- How It Works -->
                <div class="info-sidebar-card">
                    <h4><i class="fas fa-list-ol"></i> How It Works</h4>
                    <div class="process-step">
                        <div class="process-num">1</div>
                        <div class="process-text">
                            <h5>Submit Your Request</h5>
                            <p>Fill in your staffing needs using the form — takes less than 2 minutes.</p>
                        </div>
                    </div>
                    <div class="process-step">
                        <div class="process-num">2</div>
                        <div class="process-text">
                            <h5>We Match Candidates</h5>
                            <p>Our team selects pre-vetted, experienced workers from our database.</p>
                        </div>
                    </div>
                    <div class="process-step">
                        <div class="process-num">3</div>
                        <div class="process-text">
                            <h5>Review &amp; Confirm</h5>
                            <p>We present suitable candidates for your review within 24 hours.</p>
                        </div>
                    </div>
                    <div class="process-step">
                        <div class="process-num">4</div>
                        <div class="process-text">
                            <h5>Staff Deployed</h5>
                            <p>Confirmed workers are deployed to your site ready to begin work.</p>
                        </div>
                    </div>
                </div>

                <!-- Services We Offer -->
                <div class="info-sidebar-card">
                    <h4><i class="fas fa-briefcase"></i> Services We Offer</h4>
                    <div class="service-tag-grid">
                        <span class="service-tag">Construction Labourers</span>
                        <span class="service-tag">Security Guards</span>
                        <span class="service-tag">Housekeepers</span>
                        <span class="service-tag">Nannies</span>
                        <span class="service-tag">Drivers</span>
                        <span class="service-tag">Gardeners</span>
                        <span class="service-tag">Factory Workers</span>
                        <span class="service-tag">Warehouse Staff</span>
                        <span class="service-tag">Cooks</span>
                        <span class="service-tag">Contract Labour</span>
                        <span class="service-tag">Temp Labour Hire</span>
                        <span class="service-tag">Labour On-Hiring</span>
                    </div>
                </div>

                <!-- Why SkyNet -->
                <div class="info-sidebar-card">
                    <h4><i class="fas fa-shield-alt"></i> Why Choose SkyNet?</h4>
                    @foreach(['All workers are background-checked', 'Fast deployment — within 24–48 hrs', 'Competitive & transparent pricing', 'Fully compliant with Uganda labour laws', 'Dedicated account managers', 'Replace guarantee if unsatisfied'] as $point)
                    <div style="display: flex; align-items: flex-start; gap: 10px; padding: 8px 0; border-bottom: 1px solid rgba(255,255,255,0.04); font-size: 13px; color: var(--text-muted);">
                        <i class="fas fa-check-circle" style="color: var(--green-bright); margin-top: 2px; flex-shrink: 0;"></i>
                        <span>{{ $point }}</span>
                    </div>
                    @endforeach
                </div>

                <!-- Quick Contact -->
                <div class="contact-quick">
                    <i class="fas fa-headset"></i>
                    <h4>Need Urgent Staff?</h4>
                    <p>Call us directly for same-day staffing solutions across Kampala and greater Uganda.</p>
                    <a href="tel:+256776774834" class="btn btn-green" style="width: 100%; justify-content: center; margin-bottom: 10px;">
                        <i class="fas fa-phone"></i> Call Now
                    </a>
                    <a href="https://wa.me/256776774834" class="btn" style="width: 100%; justify-content: center; background: #25D366; color: #fff;" target="_blank">
                        <i class="fab fa-whatsapp"></i> WhatsApp Us
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
