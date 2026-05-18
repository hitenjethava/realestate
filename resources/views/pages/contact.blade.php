@extends('layouts.app')

@section('title', 'Contact Us - Luxe Estates')
@section('meta_description', 'Browse available properties and refine your search by location, type, and price.')

@section('content')
    <!-- PAGE HEADER -->
    <x-page-header title="Get in Touch" current="Contact" subtitle="Our team of experts is ready to assist you." :breadcrumb-first="true"
    />

    <!-- CONTACT SECTION -->
    <section class="section" style="background: var(--off-white);">
    <div class="container">
        <div class="contact-layout">

        <!-- LEFT: INFO -->
        <div class="fade-in-left">
            <div class="contact-info-card">
            <h3>Let's Start a Conversation</h3>
            <p>Whether you're buying your first home, selling a property, or growing your investment portfolio, our advisors are here to guide you every step of the way.</p>

            <div class="contact-item">
                <div class="contact-item-icon">📍</div>
                <div class="contact-item-text">
                <h5>Office Address</h5>
                <p>245 Park Avenue, Suite 1700<br>New York, NY 10167</p>
                </div>
            </div>

            <div class="contact-item">
                <div class="contact-item-icon">📞</div>
                <div class="contact-item-text">
                <h5>Phone</h5>
                <p>+1 (800) 555-LUXE<br>Mon–Fri, 9am–7pm EST</p>
                </div>
            </div>

            <div class="contact-item">
                <div class="contact-item-icon">✉️</div>
                <div class="contact-item-text">
                <h5>Email</h5>
                <p>hello@luxeestates.com<br>support@luxeestates.com</p>
                </div>
            </div>

            <div class="contact-item">
                <div class="contact-item-icon">🕐</div>
                <div class="contact-item-text">
                <h5>Business Hours</h5>
                <p>Monday – Friday: 9:00 AM – 7:00 PM<br>Saturday: 10:00 AM – 4:00 PM</p>
                </div>
            </div>

            <div style="margin-top: 32px;">
                <p style="color: rgba(255,255,255,0.4); font-size: 0.82rem; margin-bottom: 12px; font-weight: 600; letter-spacing: 1px; text-transform: uppercase;">Follow Us</p>
                <div class="footer-social">
                <a href="#" class="social-icon">f</a>
                <a href="#" class="social-icon">in</a>
                <a href="#" class="social-icon">X</a>
                <a href="#" class="social-icon">▶</a>
                </div>
            </div>
            </div>
        </div>

        <!-- RIGHT: FORM -->
        <div class="fade-in-right">
            <div class="contact-form-card">
            <h3>Send Us a Message</h3>
            <p>Fill in the form below and one of our specialists will get back to you within 24 hours.</p>

            @if (session('success'))
                <div id="contact-success-message" style="margin: 20px 0; padding: 14px 16px; border-radius: var(--radius-sm); background: rgba(46, 160, 67, 0.12); border: 1px solid rgba(46, 160, 67, 0.28); color: #1f6f3a;">
                    {{ session('success') }}
                </div>
            @else
                <div id="contact-success-message" style="display: none; margin: 20px 0; padding: 14px 16px; border-radius: var(--radius-sm); background: rgba(46, 160, 67, 0.12); border: 1px solid rgba(46, 160, 67, 0.28); color: #1f6f3a;"></div>
            @endif

            <form id="contact-form" action="{{ route('contact.submit') }}" method="POST">
                @csrf
                <div class="form-row">
                <div class="form-group">
                    <label class="form-label">First Name *</label>
                    <input type="text" name="first_name" class="form-input" placeholder="John" value="{{ old('first_name') }}">
                    <span class="form-error @error('first_name') show @enderror" data-field-error="first_name" @error('first_name') style="display: block;" @enderror>{{ $errors->first('first_name') }}</span>
                </div>
                <div class="form-group">
                    <label class="form-label">Last Name *</label>
                    <input type="text" name="last_name" class="form-input" placeholder="Doe" value="{{ old('last_name') }}">
                    <span class="form-error @error('last_name') show @enderror" data-field-error="last_name" @error('last_name') style="display: block;" @enderror>{{ $errors->first('last_name') }}</span>
                </div>
                </div>

                <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Email Address *</label>
                    <input name="email" class="form-input" placeholder="you@example.com" value="{{ old('email') }}" required>
                    <span class="form-error @error('email') show @enderror" data-field-error="email" @error('email') style="display: block;" @enderror>{{ $errors->first('email') }}</span>
                </div>
                <div class="form-group">
                    <label class="form-label">Phone Number</label>
                    <input type="tel" name="phone" class="form-input" placeholder="+1 (555) 000-0000" value="{{ old('phone') }}">
                    <span class="form-error @error('phone') show @enderror" data-field-error="phone" @error('phone') style="display: block;" @enderror>{{ $errors->first('phone') }}</span>
                </div>
                </div>

                <div class="form-group">
                <label class="form-label">I'm interested in</label>
                <select name="inquiry_type" class="form-select" required>
                    <option value="buying" @selected(old('inquiry_type') === 'buying')>Buying a property</option>
                    <option value="renting" @selected(old('inquiry_type') === 'renting')>Renting a property</option>
                    <option value="selling" @selected(old('inquiry_type') === 'selling')>Selling my property</option>
                    <option value="investment" @selected(old('inquiry_type') === 'investment')>Investment advice</option>
                    <option value="general" @selected(old('inquiry_type', 'general') === 'general')>General inquiry</option>
                </select>
                <span class="form-error @error('inquiry_type') show @enderror" data-field-error="inquiry_type" @error('inquiry_type') style="display: block;" @enderror>{{ $errors->first('inquiry_type') }}</span>
                </div>

                <div class="form-group">
                <label class="form-label">Subject *</label>
                <input type="text" name="subject" class="form-input" placeholder="How can we help you?" value="{{ old('subject') }}" required>
                <span class="form-error @error('subject') show @enderror" data-field-error="subject" @error('subject') style="display: block;" @enderror>{{ $errors->first('subject') }}</span>
                </div>

                <div class="form-group">
                <label class="form-label">Message *</label>
                <textarea name="message" class="form-textarea" placeholder="Tell us more about what you're looking for..." required>{{ old('message') }}</textarea>
                <span class="form-error @error('message') show @enderror" data-field-error="message" @error('message') style="display: block;" @enderror>{{ $errors->first('message') }}</span>
                </div>

                <button type="submit" class="btn btn-primary btn-lg" style="width: 100%; justify-content: center;">
                Submit Inquiry
                </button>
            </form>
            </div>
        </div>
        </div>

        <!-- MAP SECTION -->
        <div class="map-section fade-in">
        <div class="section-header centered" style="margin-bottom: 32px;">
            <p class="section-label">✦ Find Us</p>
            <h2 class="section-title">Our Location</h2>
        </div>
        <div class="map-image">
            <img src="https://images.unsplash.com/photo-1477959858617-67f85cf4f1df?w=1200&q=70" alt="New York City" style="width:100%; height:100%; object-fit:cover; opacity: 0.7;">
            <div style="position: absolute; inset: 0; display: flex; align-items: center; justify-content: center; flex-direction: column; background: rgba(15,12,22,0.4);">
            <div style="background: var(--accent); width: 48px; height: 48px; border-radius: 50% 50% 50% 0; transform: rotate(-45deg); margin-bottom: 16px; box-shadow: 0 4px 20px rgba(201,168,76,0.5);"></div>
            <div style="color: white; font-family: var(--font-display); font-size: 1.2rem; font-weight: 600;">245 Park Avenue</div>
            <div style="color: rgba(255,255,255,0.6); font-size: 0.88rem; margin-top: 4px;">New York, NY 10167</div>
            </div>
        </div>
        </div>
    </div>
    </section>

    <!-- FAQ -->
    <section class="section categories-bg">
    <div class="container">
        <div class="section-header centered">
        <p class="section-label" style="color: rgba(201,168,76,0.8);">✦ Common Questions</p>
        <h2 class="section-title" style="color: white;">Frequently Asked Questions</h2>
        </div>
        <div style="max-width: 760px; margin: 0 auto; display: flex; flex-direction: column; gap: 16px;">
        <details style="background: rgba(255,255,255,0.06); border: 1px solid rgba(255,255,255,0.1); border-radius: var(--radius-md); padding: 20px 24px; cursor: pointer;">
            <summary style="color: white; font-weight: 600; font-size: 0.95rem; list-style: none; display: flex; justify-content: space-between; align-items: center;">How long does the buying process typically take? <span style="color: var(--accent);">+</span></summary>
            <p style="color: rgba(255,255,255,0.55); font-size: 0.9rem; margin-top: 12px; line-height: 1.7;">The timeline varies depending on market conditions, financing, and inspection outcomes. On average, a residential purchase takes 30–60 days from offer to close. Our agents will walk you through each step to keep things moving smoothly.</p>
        </details>
        <details style="background: rgba(255,255,255,0.06); border: 1px solid rgba(255,255,255,0.1); border-radius: var(--radius-md); padding: 20px 24px; cursor: pointer;">
            <summary style="color: white; font-weight: 600; font-size: 0.95rem; list-style: none; display: flex; justify-content: space-between; align-items: center;">What are your agent fees? <span style="color: var(--accent);">+</span></summary>
            <p style="color: rgba(255,255,255,0.55); font-size: 0.9rem; margin-top: 12px; line-height: 1.7;">Our fees are fully transparent and competitive. For buyers, we work on commission paid by the seller. For sellers, our listing fee is typically 2.5–3%. We'll always discuss fees upfront before any commitment.</p>
        </details>
        <details style="background: rgba(255,255,255,0.06); border: 1px solid rgba(255,255,255,0.1); border-radius: var(--radius-md); padding: 20px 24px; cursor: pointer;">
            <summary style="color: white; font-weight: 600; font-size: 0.95rem; list-style: none; display: flex; justify-content: space-between; align-items: center;">Can you help with property management for investments? <span style="color: var(--accent);">+</span></summary>
            <p style="color: rgba(255,255,255,0.55); font-size: 0.9rem; margin-top: 12px; line-height: 1.7;">Absolutely. Our dedicated property management division handles everything from tenant screening to maintenance coordination. We offer comprehensive packages for individual units and full portfolios alike.</p>
        </details>
        </div>
    </div>
    </section>
@endsection

@push('scripts')
    <script src="{{ asset('js/storage.js') }}"></script>
@endpush
