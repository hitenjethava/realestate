<section class="section testimonials-bg">
    <div class="container">
        <div class="section-header centered">
            <p class="section-label" style="color: rgba(201,168,76,0.8);">✦ Client Stories</p>
            <h2 class="section-title" style="color: var(--white);">What Our Clients Say</h2>
        </div>
        <div class="testimonials-track-wrap">
            <div class="testimonials-track">
                @forelse ($testimonials as $testimonial)
                    <div class="testimonial-card">
                        <div class="testimonial-stars">{{ str_repeat('★', max(1, min(5, (int) $testimonial->rating))) }}</div>
                        <p class="testimonial-text">"{{ $testimonial->content }}"</p>
                        <div class="testimonial-author">
                            <img class="testimonial-avatar" src="{{ $testimonial->display_avatar }}" alt="{{ $testimonial->display_name }}">
                            <div>
                                <div class="testimonial-name">{{ $testimonial->display_name }}</div>
                                <div class="testimonial-role">{{ $testimonial->display_role }}</div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="testimonial-card">
                        <div class="testimonial-stars">★★★★★</div>
                        <p class="testimonial-text">"We are collecting fresh client stories right now. Check back soon for verified experiences from our latest buyers, sellers, and renters."</p>
                        <div class="testimonial-author">
                            <img class="testimonial-avatar" src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=100&q=80" alt="Luxe Estates">
                            <div>
                                <div class="testimonial-name">Luxe Estates</div>
                                <div class="testimonial-role">Client Experience Team</div>
                            </div>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
        <div class="testimonials-nav">
            <button class="t-nav-btn prev">◀</button>
            <div class="t-dots"></div>
            <button class="t-nav-btn next">▶</button>
        </div>
    </div>
</section>
