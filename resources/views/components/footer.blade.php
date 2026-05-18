<footer class="footer">
    <div class="container">
        <div class="footer-grid">
            <div>
                <span class="footer-logo-text">Luxe<span>Estates</span></span>
                <p class="footer-about">Your trusted partner in luxury real estate. We connect discerning buyers, sellers, and renters with exceptional properties worldwide.</p>
                <div class="footer-social">
                    <a href="#" class="social-icon">f</a>
                    <a href="#" class="social-icon">in</a>
                    <a href="#" class="social-icon">X</a>
                    <a href="#" class="social-icon">▶</a>
                </div>
            </div>
            <div>
                <p class="footer-col-title">Company</p>
                <ul class="footer-links">
                    <li><a href="{{ route('about') }}">About Us</a></li>
                    <li><a href="#">Our Team</a></li>
                    <li><a href="#">Careers</a></li>
                    <li><a href="{{ route('contact') }}">Contact</a></li>
                </ul>
            </div>
            <div>
                <p class="footer-col-title">Properties</p>
                <ul class="footer-links">
                    <li><a href="{{ route('listing') }}">All Listings</a></li>
                    <li><a href="{{ route('listing', ['status' => 'For Sale']) }}">For Sale</a></li>
                    <li><a href="{{ route('listing', ['status' => 'For Rent']) }}">For Rent</a></li>
                    <li><a href="{{ route('listing', ['type' => 'Commercial']) }}">Commercial</a></li>
                </ul>
            </div>
            <div>
                <p class="footer-col-title">Contact</p>
                <div class="footer-contact-item">
                    <i>📍</i>
                    <span>245 Park Avenue, Suite 1700<br>New York, NY 10167</span>
                </div>
                <div class="footer-contact-item">
                    <i>📞</i>
                    <span>+1 (800) 555-LUXE</span>
                </div>
                <div class="footer-contact-item">
                    <i>✉️</i>
                    <span>hello@luxeestates.com</span>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <p>© {{ date('Y') }} LuxeEstates. All rights reserved.</p>
            <p>Privacy Policy · Terms of Service · Cookie Policy</p>
        </div>
    </div>
</footer>
