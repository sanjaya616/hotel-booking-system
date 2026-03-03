<?php require __DIR__ . '/layout/header.php'; ?>

<!-- HERO -->
<section class="hero">
    <div class="hero-bg" style="background-image: url('assets/images/hero-bg.jpeg');"></div>
    <div class="hero-overlay"></div>
    <div class="hero-content">
        <div class="hero-eyebrow">
            <div class="hero-eyebrow-line"></div>
            <span>WELCOME TO PARADISE</span>
        </div>
        <h1 class="hero-title">Experience<br>the soul of <em>Colombo</em></h1>
        <p class="hero-tagline">Ocean‑front luxury in the heart of Sri Lanka’s vibrant capital.</p>
        <div class="hero-actions">
            <button class="btn-hero-primary">Explore Rooms</button>
            <button class="btn-hero-ghost">Watch Film</button>
        </div>
    </div>
    <div class="hero-rating">
        <span class="hero-rating-stars">★★★★★</span>
        <span class="hero-rating-text">13,272 reviews</span>
    </div>
    <div class="hero-scroll">
        <span>SCROLL</span>
        <div class="scroll-line"></div>
    </div>
    <?php $formAction = '/rooms'; ?>
    <?php include __DIR__ . '/partials/search-form.php'; ?>
</section>

<!-- FLOATING SEARCH BAR -->
<div class="search-float">
    <div class="search-bar">
        <div class="search-field">
            <label for="checkin">CHECK IN</label>
            <input type="text" id="checkin" placeholder="Add date">
        </div>
        <div class="search-field">
            <label for="checkout">CHECK OUT</label>
            <input type="text" id="checkout" placeholder="Add date">
        </div>
        <div class="search-field">
            <label for="guests">GUESTS</label>
            <select id="guests">
                <option>2 Adults</option>
                <option>1 Adult</option>
                <option>3 Adults</option>
            </select>
        </div>
        <button class="search-btn">Check Availability</button>
    </div>
</div>

<!-- ABOUT STRIP -->
<section class="about-strip">
    <div class="about-strip-inner">
        <div class="about-img-stack">
            <div class="about-img-main" style="background-image: url('assets/images/about-main.jpg');"></div>
            <div class="about-img-secondary" style="background-image: url('assets/images/about-secondary.jpg');"></div>
            <div class="about-img-badge">Since 1987</div>
        </div>
        <div class="about-text">
            <div class="sec-label">
                <div class="sec-label-line"></div>
                <span>THE RESORT</span>
            </div>
            <h2 class="sec-title">A <em>timeless</em> escape by the ocean</h2>
            <p class="sec-body">Nestled along Marine Drive, Granbell Hotel Colombo blends colonial heritage with contemporary design. Each room tells a story of the city’s rich past while offering every modern comfort.</p>
            <div class="about-stats">
                <div class="about-stat">
                    <h3>85+</h3>
                    <p>Rooms</p>
                </div>
                <div class="about-stat">
                    <h3>3</h3>
                    <p>Restaurants</p>
                </div>
                <div class="about-stat">
                    <h3>4.3</h3>
                    <p>Guest Rating</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ROOMS SECTION -->
<section class="rooms-section">
    <div class="container">
        <div class="rooms-header">
            <div>
                <div class="sec-label">
                    <div class="sec-label-line"></div>
                    <span>THE RESIDENCE</span>
                </div>
                <h2 class="sec-title">Rooms & <em>Suites</em></h2>
            </div>
            <a href="#" class="view-all">View all →</a>
        </div>
        <div class="rooms-mosaic">
            <!-- Room Tile 1 (Deluxe Sea View) -->
            <div class="room-tile">
                <div class="room-tile-img" style="background-image: url('assets/images/room-deluxe.jpg');"></div>
                <div class="room-tile-overlay"></div>
                <div class="room-tile-content">
                    <div class="room-tile-tag">Deluxe Sea View</div>
                    <div class="room-tile-name">Ocean Terrace</div>
                    <div class="room-tile-price">$ 280 / night</div>
                </div>
                <a href="<?= BASE_URL ?>/rooms/1" class="room-tile-btn">View Room</a>
            </div>
            <!-- Room Tile 2 -->
            <div class="room-tile">
                <div class="room-tile-img" style="background-image: url('assets/images/room-superior.jpg');"></div>
                <div class="room-tile-overlay"></div>
                <div class="room-tile-content">
                    <div class="room-tile-tag">Superior Terrace</div>
                    <div class="room-tile-name">City View</div>
                    <div class="room-tile-price">$ 155 / night</div>
                </div>
                <a href="<?= BASE_URL ?>/rooms/1" class="room-tile-btn">View Room</a>
            </div>
            <!-- Room Tile 3 -->
            <div class="room-tile">
                <div class="room-tile-img" style="background-image: url('assets/images/room-junior.jpg');"></div>
                <div class="room-tile-overlay"></div>
                <div class="room-tile-content">
                    <div class="room-tile-tag">Junior Suite Ocean</div>
                    <div class="room-tile-name">Ocean Front</div>
                    <div class="room-tile-price">$ 260 / night</div>
                </div>
                <a href="<?= BASE_URL ?>/rooms/1" class="room-tile-btn">View Room</a>
            </div>
            <!-- Room Tile 4 -->
            <div class="room-tile">
                <div class="room-tile-img" style="background-image: url('assets/images/room-presidential.jpg');"></div>
                <div class="room-tile-overlay"></div>
                <div class="room-tile-content">
                    <div class="room-tile-tag">Presidential Suite</div>
                    <div class="room-tile-name">Ultimate Luxury</div>
                    <div class="room-tile-price">$ 850 / night</div>
                </div>
                <a href="<?= BASE_URL ?>/rooms/1" class="room-tile-btn">View Room</a>
            </div>
        </div>
    </div>
</section>

<!-- EXPERIENCE STRIP -->
<section class="experience-strip">
    <div class="exp-img" style="background-image: url('assets/images/exp-bg.jpg');">
        <div class="exp-img-overlay"></div>
    </div>
    <div class="exp-content">
        <div class="sec-label">
            <div class="sec-label-line"></div>
            <span>BEYOND STAY</span>
        </div>
        <h2 class="sec-title">Curated <em>experiences</em></h2>
        <p class="sec-body">From private dining on the beach to curated city tours, let us craft unforgettable moments.</p>
        <div class="exp-list">
            <div class="exp-item">
                <div class="exp-item-icon">🍽️</div>
                <div class="exp-item-text">
                    <h4>Private Dining</h4>
                    <p>Sunset dinners on the terrace</p>
                </div>
            </div>
            <div class="exp-item">
                <div class="exp-item-icon">🧘</div>
                <div class="exp-item-text">
                    <h4>Spa Rituals</h4>
                    <p>Traditional Ayurvedic treatments</p>
                </div>
            </div>
            <div class="exp-item">
                <div class="exp-item-icon">🌆</div>
                <div class="exp-item-text">
                    <h4>City Tours</h4>
                    <p>Explore Colombo with a local guide</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- PHOTO MOSAIC -->
<section class="photo-mosaic">
    <h2 class="photo-mosaic-title">Moments <em>captured</em></h2>
    <div class="mosaic-grid">
        <div class="mosaic-cell"><img src="assets/images/mosaic-1.jpg" alt="Mosaic 1"></div>
        <div class="mosaic-cell"><img src="assets/images/mosaic-2.jpg" alt="Mosaic 2"></div>
        <div class="mosaic-cell"><img src="assets/images/mosaic-3.jpg" alt="Mosaic 3"></div>
        <div class="mosaic-cell"><img src="assets/images/mosaic-4.jpg" alt="Mosaic 4"></div>
        <div class="mosaic-cell"><img src="assets/images/mosaic-5.jpg" alt="Mosaic 5"></div>
        <div class="mosaic-cell"><img src="assets/images/mosaic-6.jpg" alt="Mosaic 6"></div>
    </div>
</section>

<!-- TESTIMONIALS -->
<section class="testimonials">
    <div class="testimonials-inner">
        <div class="sec-label">
            <div class="sec-label-line"></div>
            <span>GUEST LOVE</span>
        </div>
        <h2 class="sec-title">What our <em>guests</em> say</h2>
        <div class="testimonials-grid">
            <div class="testi-card">
                <div class="testi-stars">★★★★★</div>
                <p class="testi-text">“Absolutely stunning property. The staff went above and beyond.”</p>
                <div class="testi-author">
                    <div class="testi-avatar">E</div>
                    <div>
                        <div class="testi-name">Emma Watson</div>
                        <div class="testi-loc">London, UK</div>
                    </div>
                </div>
            </div>
            <div class="testi-card">
                <div class="testi-stars">★★★★★</div>
                <p class="testi-text">“The ocean view from our room was unforgettable. Perfect honeymoon spot.”</p>
                <div class="testi-author">
                    <div class="testi-avatar">J</div>
                    <div>
                        <div class="testi-name">James Rodriguez</div>
                        <div class="testi-loc">Barcelona, Spain</div>
                    </div>
                </div>
            </div>
            <div class="testi-card">
                <div class="testi-stars">★★★★★</div>
                <p class="testi-text">“Impeccable service and attention to detail. We'll definitely return.”</p>
                <div class="testi-author">
                    <div class="testi-avatar">L</div>
                    <div>
                        <div class="testi-name">Li Wei</div>
                        <div class="testi-loc">Singapore</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="cta-section">
    <div class="cta-bg" style="background-image: url('assets/images/cta-bg.jpg');"></div>
    <div class="cta-overlay"></div>
    <div class="cta-content">
        <h2>Begin your Colombo story</h2>
        <p>Exclusive offer for direct bookings – complimentary breakfast.</p>
        <button class="cta-btn">Reserve Now</button>
    </div>
</section>

<?php require __DIR__ . '/layout/footer.php'; ?>