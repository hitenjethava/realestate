@extends('layouts.app')

@section('title', 'About Us - Luxe Estates')
@section('meta_description', 'Browse available properties and refine your search by location, type, and price.')

@section('content')
    <!-- ABOUT HERO -->
    <div class="about-hero">
    <div class="container">
        <p class="section-label" style="text-align:center; color:rgba(201,168,76,0.8); margin-bottom:12px;">✦ Our Story</p>
        <h1>Redefining Luxury<br>Real Estate Since 2009</h1>
        <p>We built Luxe Estates on a simple belief: that every person deserves a home that truly reflects who they are. For over 15 years, we've made that possible for thousands of clients worldwide.</p>
    </div>
    </div>

    <!-- MISSION SECTION -->
    <section class="section" style="background: var(--off-white);">
    <div class="container">
        <div class="why-grid">
        <div class="fade-in-left">
            <p class="section-label">✦ Our Mission</p>
            <h2 class="section-title">More Than Just Selling Properties</h2>
            <p style="color: var(--text-secondary); font-size: 1rem; line-height: 1.9; margin-bottom: 24px;">
            At Luxe Estates, we believe that a home is the most personal purchase you'll ever make. That's why we go beyond simple transactions - we build lasting relationships grounded in trust, transparency, and a deep understanding of what you truly need.
            </p>
            <p style="color: var(--text-secondary); font-size: 1rem; line-height: 1.9; margin-bottom: 32px;">
            Our team of 80+ dedicated agents brings local expertise and a global network together to serve buyers, sellers, and investors at every level of the market.
            </p>
            <a href="{{ route('contact') }}" class="btn btn-primary btn-lg">Get in Touch</a>
        </div>
        <div class="fade-in-right">
            <div style="border-radius: var(--radius-xl); overflow: hidden; height: 480px;">
            <img src="https://images.unsplash.com/photo-1497366216548-37526070297c?w=800&q=80" alt="Our Office" style="width:100%; height:100%; object-fit:cover;">
            </div>
        </div>
        </div>
    </div>
    </section>

    <!-- STATS -->
    <section class="section-sm" style="background: var(--off-white);">
    <div class="container">
        <div class="stats-row">
        <div class="stat-box">
            <div class="num">$4.2B+</div>
            <div class="label">In Sales Volume</div>
        </div>
        <div class="stat-box">
            <div class="num">12,000+</div>
            <div class="label">Properties Sold</div>
        </div>
        <div class="stat-box">
            <div class="num">24</div>
            <div class="label">Cities Served</div>
        </div>
        <div class="stat-box">
            <div class="num">98%</div>
            <div class="label">Client Satisfaction</div>
        </div>
        </div>
    </div>
    </section>

    <!-- TEAM -->
    <section class="section" style="background: var(--off-white);">
    <div class="container">
        <div class="section-header centered">
        <p class="section-label">✦ Our People</p>
        <h2 class="section-title">Meet Our Expert Team</h2>
        <p class="section-subtitle">Our agents are among the top 1% in their markets. They live and breathe real estate so you don't have to.</p>
        </div>
        <div class="team-grid">
        @forelse ($teamMembers as $index => $member)
            <div class="team-card fade-in{{ $index > 0 ? ' delay-' . min($index, 3) : '' }}">
                <img src="{{ $member->avatar }}" alt="{{ $member->display_name }}">
                <div class="team-info">
                <h4>{{ $member->display_name }}</h4>
                <p>{{ $member->display_role }}</p>
                <div style="margin-top: 8px; color: var(--accent); font-size: 0.82rem;">&#11088; {{ $member->display_stats }}</div>
                </div>
            </div>
        @empty
            <div class="team-card fade-in">
                <img src="https://images.unsplash.com/photo-1573497019940-1c28c88b4f3e?w=400&q=80" alt="Luxe Estates Team">
                <div class="team-info">
                <h4>Luxe Estates Team</h4>
                <p>Profile updates are coming soon</p>
                <div style="margin-top: 8px; color: var(--accent); font-size: 0.82rem;">&#11088; Meet our advisors shortly</div>
                </div>
            </div>
        @endforelse
        </div>
    </div>
    </section>

    <!-- VALUES -->
    <section class="section categories-bg">
    <div class="container">
        <div class="section-header centered">
        <p class="section-label" style="color: rgba(201,168,76,0.8);">✦ What We Stand For</p>
        <h2 class="section-title" style="color: var(--white);">Our Core Values</h2>
        </div>
        <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px;">
        <div style="background: rgba(255,255,255,0.06); border: 1px solid rgba(255,255,255,0.1); border-radius: var(--radius-lg); padding: 32px; text-align: center;" class="fade-in">
            <div style="font-size: 2.5rem; margin-bottom: 16px;">🤝</div>
            <h3 style="font-family: var(--font-display); color: white; margin-bottom: 12px;">Integrity</h3>
            <p style="color: rgba(255,255,255,0.55); font-size: 0.9rem; line-height: 1.7;">We operate with complete transparency. No hidden fees, no pressure tactics - just honest guidance that puts your interests first.</p>
        </div>
        <div style="background: rgba(255,255,255,0.06); border: 1px solid rgba(255,255,255,0.1); border-radius: var(--radius-lg); padding: 32px; text-align: center;" class="fade-in delay-2">
            <div style="font-size: 2.5rem; margin-bottom: 16px;">💡</div>
            <h3 style="font-family: var(--font-display); color: white; margin-bottom: 12px;">Innovation</h3>
            <p style="color: rgba(255,255,255,0.55); font-size: 0.9rem; line-height: 1.7;">We continuously invest in technology and data to give our clients an unmatched advantage in an ever-evolving market.</p>
        </div>
        <div style="background: rgba(255,255,255,0.06); border: 1px solid rgba(255,255,255,0.1); border-radius: var(--radius-lg); padding: 32px; text-align: center;" class="fade-in delay-3">
            <div style="font-size: 2.5rem; margin-bottom: 16px;">🌟</div>
            <h3 style="font-family: var(--font-display); color: white; margin-bottom: 12px;">Excellence</h3>
            <p style="color: rgba(255,255,255,0.55); font-size: 0.9rem; line-height: 1.7;">From the first call to the closing signature, we hold ourselves to the highest standards of service and professionalism.</p>
        </div>
        </div>
    </div>
    </section>

    <!-- CTA -->
    <x-page-cta title="Join Thousands of Happy Homeowners" primary-label="Browse Properties" primary-route="listing" secondary-label="Contact Our Team" secondary-route="contact" />
@endsection
