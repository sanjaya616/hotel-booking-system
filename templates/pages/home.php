<!-- HERO -->
<div class="hero">
    <div class="hero-bg"></div>
    <div class="hero-overlay"></div>
    <div class="hero-content">
        <div class="hero-eyebrow">
            <div class="hero-eyebrow-line"></div>
            <span>WELCOME TO GRANBELL</span>
        </div>
        <h1 class="hero-title">Experience<br><em>Timeless</em> Luxury</h1>
        <p class="hero-tagline">In the heart of Colombo, discover a sanctuary of refined elegance and impeccable service.</p>
        <div class="hero-actions">
            <button class="btn-hero-primary" onclick="showPage('booking');">Reserve Your Stay</button>
            <button class="btn-hero-ghost" onclick="showPage('rooms');">Explore Rooms</button>
        </div>
    </div>
    <div class="hero-rating">
        <span class="hero-rating-stars">★★★★★</span>
        <span class="hero-rating-text">Luxury Hotel of the Year 2023</span>
    </div>
    <div class="hero-scroll">
        <span>SCROLL</span>
        <div class="scroll-line"></div>
    </div>
</div>

<!-- FLOATING SEARCH -->
<div class="search-float">
    <div class="search-bar">
        <div class="search-field">
            <label for="checkin">Check-in</label>
            <input type="text" id="checkin" placeholder="Select date" onfocus="(this.type='date')">
        </div>
        <div class="search-field">
            <label for="checkout">Check-out</label>
            <input type="text" id="checkout" placeholder="Select date" onfocus="(this.type='date')">
        </div>
        <div class="search-field">
            <label>Guests</label>
            <div style="display:flex; align-items:center; gap:10px;">
                <button onclick="updateGuestCount(-1)" style="background:none; border:none; font-size:18px; cursor:pointer;">−</button>
                <span id="gc">1</span>
                <button onclick="updateGuestCount(1)" style="background:none; border:none; font-size:18px; cursor:pointer;">+</button>
            </div>
        </div>
        <button class="search-btn" onclick="checkAvailability()">Check Availability</button>
    </div>
</div>

<!-- ABOUT STRIP -->
<div class="about-strip">
    <div class="about-strip-inner">
        <div class="about-img-stack">
            <div class="about-img-main"></div>
            <div class="about-img-secondary"></div>
            <div class="about-img-badge">EST. 1985</div>
        </div>
        <div class="about-text">
            <div class="sec-label">
                <div class="sec-label-line"></div>
                <span>DISCOVER</span>
            </div>
            <h2 class="sec-title">A <em>Legacy</em> of Excellence</h2>
            <p class="sec-body">For over three decades, Granbell Hotel has been the epitome of luxury hospitality in Colombo. Our commitment to personalized service and attention to detail creates unforgettable experiences for every guest.</p>
            <div class="about-stats">
                <div class="about-stat">
                    <h3>35+</h3>
                    <p>Years of Service</p>
                </div>
                <div class="about-stat">
                    <h3>120</h3>
                    <p>Luxury Rooms</p>
                </div>
                <div class="about-stat">
                    <h3>5★</h3>
                    <p>Diamond Rating</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ROOMS SECTION (preview) -->
<div class="rooms-section">
    <div class="container">
        <div class="rooms-header">
            <div>
                <div class="sec-label">
                    <div class="sec-label-line"></div>
                    <span>ACCOMMODATIONS</span>
                </div>
                <h2 class="sec-title">Rooms & <em>Suites</em></h2>
            </div>
            <button class="btn-hero-primary" onclick="showPage('rooms');">View All Rooms</button>
        </div>
        <div class="rooms-mosaic">
            <div class="room-tile">
                <div class="room-tile-img" style="background-image:url('/assets/images/room-1.jpg')"></div>
                <div class="room-tile-overlay"></div>
                <div class="room-tile-content">
                    <div class="room-tile-tag">Signature</div>
                    <div class="room-tile-name">Presidential Suite</div>
                    <div class="room-tile-price">$550 / night</div>
                </div>
                <button class="room-tile-btn" onclick="showPage('booking');">Book Now</button>
            </div>
            <div class="room-tile">
                <div class="room-tile-img" style="background-image:url('/assets/images/room-2.jpg')"></div>
                <div class="room-tile-overlay"></div>
                <div class="room-tile-content">
                    <div class="room-tile-tag">Executive</div>
                    <div class="room-tile-name">Deluxe Ocean View</div>
                    <div class="room-tile-price">$320 / night</div>
                </div>
                <button class="room-tile-btn" onclick="showPage('booking');">Book Now</button>
            </div>
            <div class="room-tile">
                <div class="room-tile-img" style="background-image:url('/assets/images/room-3.jpg')"></div>
                <div class="room-tile-overlay"></div>
                <div class="room-tile-content">
                    <div class="room-tile-tag">Classic</div>
                    <div class="room-tile-name">Superior Room</div>
                    <div class="room-tile-price">$180 / night</div>
                </div>
                <button class="room-tile-btn" onclick="showPage('booking');">Book Now</button>
            </div>
            <div class="room-tile">
                <div class="room-tile-img" style="background-image:url('/assets/images/room-4.jpg')"></div>
                <div class="room-tile-overlay"></div>
                <div class="room-tile-content">
                    <div class="room-tile-tag">Family</div>
                    <div class="room-tile-name">Family Suite</div>
                    <div class="room-tile-price">$420 / night</div>
                </div>
                <button class="room-tile-btn" onclick="showPage('booking');">Book Now</button>
            </div>
        </div>
    </div>
</div>

<!-- EXPERIENCE STRIP -->
<div class="experience-strip">
    <div class="exp-img">
        <div class="exp-img-overlay"></div>
    </div>
    <div class="exp-content">
        <div class="sec-label">
            <div class="sec-label-line"></div>
            <span>EXPERIENCE</span>
        </div>
        <h2 class="sec-title">Beyond <em>Accommodation</em></h2>
        <p class="sec-body">Indulge in world-class amenities and curated experiences designed to make your stay truly memorable.</p>
        <div class="exp-list">
            <div class="exp-item">
                <div class="exp-item-icon">🍽️</div>
                <div class="exp-item-text">
                    <h4>Fine Dining</h4>
                    <p>Three signature restaurants featuring international cuisine.</p>
                </div>
            </div>
            <div class="exp-item">
                <div class="exp-item-icon">🏊</div>
                <div class="exp-item-text">
                    <h4>Infinity Pool</h4>
                    <p>Rooftop pool with panoramic ocean views.</p>
                </div>
            </div>
            <div class="exp-item">
                <div class="exp-item-icon">💆</div>
                <div class="exp-item-text">
                    <h4>Spa & Wellness</h4>
                    <p>Traditional treatments and modern therapies.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- PHOTO MOSAIC -->
<div class="photo-mosaic">
    <h3 class="photo-mosaic-title">Moments at Granbell</h3>
    <div class="mosaic-grid">
        <div class="mosaic-cell"><img src="/assets/images/gallery-1.jpg" alt="Gallery"></div>
        <div class="mosaic-cell"><img src="/assets/images/gallery-2.jpg" alt="Gallery"></div>
        <div class="mosaic-cell"><img src="/assets/images/gallery-3.jpg" alt="Gallery"></div>
        <div class="mosaic-cell"><img src="/assets/images/gallery-4.jpg" alt="Gallery"></div>
        <div class="mosaic-cell"><img src="/assets/images/gallery-5.jpg" alt="Gallery"></div>
    </div>
</div>

<!-- TESTIMONIALS -->
<div class="testimonials">
    <div class="testimonials-inner">
        <div class="sec-label" style="justify-content:center;">
            <div class="sec-label-line"></div>
            <span>GUEST REVIEWS</span>
        </div>
        <h2 class="sec-title" style="text-align:center;">What Our <em>Guests Say</em></h2>
        <div class="testimonials-grid">
            <div class="testi-card">
                <div class="testi-stars">★★★★★</div>
                <p class="testi-text">"Exceptional service and attention to detail. The staff anticipated our every need. Truly a five‑star experience."</p>
                <div class="testi-author">
                    <div class="testi-avatar">JD</div>
                    <div>
                        <div class="testi-name">James Donaldson</div>
                        <div class="testi-loc">London, UK</div>
                    </div>
                </div>
            </div>
            <div class="testi-card">
                <div class="testi-stars">★★★★★</div>
                <p class="testi-text">"The ocean view suite was breathtaking. Perfect location, luxurious rooms, and impeccable service. Will definitely return."</p>
                <div class="testi-author">
                    <div class="testi-avatar">SL</div>
                    <div>
                        <div class="testi-name">Sarah Lim</div>
                        <div class="testi-loc">Singapore</div>
                    </div>
                </div>
            </div>
            <div class="testi-card">
                <div class="testi-stars">★★★★★</div>
                <p class="testi-text">"A hidden gem in Colombo. The rooftop restaurant offers incredible sunset views and delicious cuisine."</p>
                <div class="testi-author">
                    <div class="testi-avatar">MR</div>
                    <div>
                        <div class="testi-name">Michael Rivera</div>
                        <div class="testi-loc">New York, USA</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- CTA SECTION -->
<div class="cta-section">
    <div class="cta-bg"></div>
    <div class="cta-content">
        <h2>Begin Your Journey</h2>
        <p>Book directly for the best rates and exclusive benefits.</p>
        <button class="cta-button" onclick="showPage('booking');">Reserve Now</button>
    </div>
</div>