<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?= e($hotelName) ?> — Luxury stays, world-class dining, and exceptional hospitality.">
    <title><?= e($hotelName) ?> — Welcome</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= asset_url('css/landing.css') ?>" rel="stylesheet">
</head>
<body class="landing-page">

<!-- Navigation -->
<nav class="landing-nav" id="landingNav">
    <div class="container">
        <div class="nav-inner">
            <a href="<?= base_url() ?>" class="brand">
                <span class="brand-icon"><i class="bi bi-gem"></i></span>
                <span class="brand-text"><?= e($hotelName) ?></span>
            </a>
            <button class="nav-toggle d-lg-none" id="navToggle" aria-label="Menu">
                <i class="bi bi-list"></i>
            </button>
            <div class="nav-links" id="navLinks">
                <a href="#home">Home</a>
                <a href="#rooms">Rooms</a>
                <a href="#amenities">Amenities</a>
                <a href="#services">Services</a>
                <a href="#contact">Contact</a>
                <a href="<?= base_url('login.php') ?>" class="btn btn-nav-login">Staff Login</a>
            </div>
        </div>
    </div>
</nav>

<!-- Hero -->
<section class="hero" id="home">
    <div class="hero-bg"></div>
    <div class="hero-overlay"></div>
    <div class="container hero-content">
        <div class="row align-items-center min-vh-100 py-5">
            <div class="col-lg-7">
                <span class="hero-badge fade-up">✦ Premium Hospitality</span>
                <h1 class="hero-title fade-up delay-1">
                    Experience Luxury<br>
                    <span class="text-gradient">Beyond Expectation</span>
                </h1>
                <p class="hero-subtitle fade-up delay-2">
                    Discover refined comfort, exceptional service, and unforgettable moments
                    at <?= e($hotelName) ?>. Your perfect stay awaits.
                </p>
                <div class="hero-actions fade-up delay-3">
                    <a href="#rooms" class="btn btn-hero-primary">
                        <i class="bi bi-calendar-check me-2"></i>Explore Rooms
                    </a>
                    <a href="#contact" class="btn btn-hero-outline">
                        <i class="bi bi-telephone me-2"></i>Contact Us
                    </a>
                </div>
                <div class="hero-stats fade-up delay-4">
                    <div class="hero-stat">
                        <strong><?= $stats['rooms'] ?>+</strong>
                        <span>Luxury Rooms</span>
                    </div>
                    <div class="hero-stat">
                        <strong><?= $stats['available'] ?></strong>
                        <span>Available Now</span>
                    </div>
                    <div class="hero-stat">
                        <strong>24/7</strong>
                        <span>Concierge</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="hero-scroll">
        <a href="#rooms"><i class="bi bi-chevron-down"></i></a>
    </div>
</section>

<!-- Rooms -->
<section class="section" id="rooms">
    <div class="container">
        <div class="section-header text-center">
            <span class="section-tag">Accommodations</span>
            <h2 class="section-title">Our Finest Rooms & Suites</h2>
            <p class="section-desc">Elegantly designed spaces crafted for comfort and relaxation</p>
        </div>
        <div class="row g-4">
            <?php if (!empty($roomTypes)): ?>
                <?php foreach ($roomTypes as $type): ?>
                <div class="col-md-6 col-lg-3">
                    <div class="room-card">
                        <div class="room-card-image <?= empty($type['sample_image']) ? 'room-img-' . (($type['id'] % 4) + 1) : '' ?>"
                             <?php if (!empty($type['sample_image'])): ?>
                             style="background-image: url('<?= upload_url($type['sample_image']) ?>')"
                             <?php endif; ?>>
                            <span class="room-price"><?= format_currency((float)$type['base_price']) ?><small>/night</small></span>
                        </div>
                        <div class="room-card-body">
                            <span class="room-category"><?= e($type['category_name']) ?></span>
                            <h5><?= e($type['name']) ?></h5>
                            <p><?= e(mb_strimwidth($type['description'] ?? '', 0, 80, '...')) ?></p>
                            <div class="room-meta">
                                <span><i class="bi bi-people"></i> <?= (int)$type['capacity'] ?> Guests</span>
                                <span><i class="bi bi-door-open"></i> <?= (int)$type['room_count'] ?> Rooms</span>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center text-muted py-5">Rooms coming soon</div>
            <?php endif; ?>
        </div>

        <?php if (!empty($featuredRooms)): ?>
        <div class="section-header text-center mt-5 pt-4">
            <span class="section-tag">Our Rooms</span>
            <h3 class="section-title" style="font-size: 1.75rem;">Individual Rooms</h3>
        </div>
        <div class="row g-4">
            <?php foreach ($featuredRooms as $room): ?>
            <div class="col-md-6 col-lg-4">
                <div class="room-card">
                    <div class="room-card-image <?= empty($room['primary_image']) ? 'room-img-' . (($room['id'] % 4) + 1) : '' ?>"
                         <?php if (!empty($room['primary_image'])): ?>
                         style="background-image: url('<?= upload_url($room['primary_image']) ?>')"
                         <?php endif; ?>>
                        <span class="room-price"><?= format_currency((float)$room['price']) ?><small>/night</small></span>
                    </div>
                    <div class="room-card-body">
                        <span class="room-category"><?= e($room['category_name']) ?></span>
                        <h5>Room <?= e($room['room_number']) ?> — <?= e($room['type_name']) ?></h5>
                        <div class="room-meta">
                            <span><i class="bi bi-people"></i> <?= (int)$room['capacity'] ?> Guests</span>
                            <span><i class="bi bi-layers"></i> Floor <?= (int)$room['floor'] ?></span>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</section>

<!-- Amenities -->
<section class="section section-alt" id="amenities">
    <div class="container">
        <div class="section-header text-center">
            <span class="section-tag">Why Choose Us</span>
            <h2 class="section-title">World-Class Amenities</h2>
        </div>
        <div class="row g-4">
            <?php
            $amenities = [
                ['icon' => 'wifi', 'title' => 'High-Speed WiFi', 'desc' => 'Complimentary fiber internet throughout the property'],
                ['icon' => 'cup-hot', 'title' => 'Fine Dining', 'desc' => 'Award-winning restaurant with international cuisine'],
                ['icon' => 'water', 'title' => 'Spa & Wellness', 'desc' => 'Rejuvenating spa treatments and fitness center'],
                ['icon' => 'car-front', 'title' => 'Valet Parking', 'desc' => 'Secure parking with 24-hour valet service'],
                ['icon' => 'shield-check', 'title' => '24/7 Security', 'desc' => 'Round-the-clock surveillance and concierge'],
                ['icon' => 'snow', 'title' => 'Climate Control', 'desc' => 'Individual climate control in every room'],
            ];
            foreach ($amenities as $a): ?>
            <div class="col-md-6 col-lg-4">
                <div class="amenity-card">
                    <div class="amenity-icon"><i class="bi bi-<?= $a['icon'] ?>"></i></div>
                    <h5><?= $a['title'] ?></h5>
                    <p><?= $a['desc'] ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Services -->
<section class="section" id="services">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <span class="section-tag">Our Services</span>
                <h2 class="section-title">Everything You Need,<br>All in One Place</h2>
                <p class="section-desc text-start">
                    From seamless check-in to room service, restaurant dining, laundry,
                    and housekeeping — we handle every detail so you can simply relax.
                </p>
                <ul class="service-list">
                    <li><i class="bi bi-check-circle-fill"></i> Online & Walk-in Booking</li>
                    <li><i class="bi bi-check-circle-fill"></i> Restaurant & Room Service</li>
                    <li><i class="bi bi-check-circle-fill"></i> Laundry & Dry Cleaning</li>
                    <li><i class="bi bi-check-circle-fill"></i> Housekeeping & Maintenance</li>
                    <li><i class="bi bi-check-circle-fill"></i> Flexible Payment Options</li>
                </ul>
            </div>
            <div class="col-lg-6">
                <div class="services-grid">
                    <div class="service-tile"><i class="bi bi-calendar-check"></i><span>Booking</span></div>
                    <div class="service-tile"><i class="bi bi-cup-hot"></i><span>Restaurant</span></div>
                    <div class="service-tile"><i class="bi bi-basket"></i><span>Laundry</span></div>
                    <div class="service-tile"><i class="bi bi-brush"></i><span>Housekeeping</span></div>
                    <div class="service-tile"><i class="bi bi-receipt"></i><span>Billing</span></div>
                    <div class="service-tile"><i class="bi bi-headset"></i><span>Concierge</span></div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="cta-section">
    <div class="container text-center">
        <h2>Ready for an Unforgettable Stay?</h2>
        <p>Book your room today or contact our team for special arrangements.</p>
        <div class="d-flex gap-3 justify-content-center flex-wrap">
            <a href="#contact" class="btn btn-hero-primary btn-lg">
                <i class="bi bi-calendar-plus me-2"></i>Book a Room
            </a>
            <a href="tel:<?= e(preg_replace('/\s+/', '', $hotelPhone)) ?>" class="btn btn-hero-outline btn-lg">
                <i class="bi bi-telephone me-2"></i><?= e($hotelPhone) ?>
            </a>
        </div>
    </div>
</section>

<!-- Contact -->
<section class="section section-alt" id="contact">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-5">
                <span class="section-tag">Get in Touch</span>
                <h2 class="section-title">Contact Us</h2>
                <p class="section-desc text-start">We're here to help with reservations, events, and any special requests.</p>
                <div class="contact-info">
                    <div class="contact-item">
                        <i class="bi bi-geo-alt"></i>
                        <div><strong>Address</strong><p><?= e($hotelAddress) ?></p></div>
                    </div>
                    <div class="contact-item">
                        <i class="bi bi-telephone"></i>
                        <div><strong>Phone</strong><p><?= e($hotelPhone) ?></p></div>
                    </div>
                    <div class="contact-item">
                        <i class="bi bi-envelope"></i>
                        <div><strong>Email</strong><p><?= e($hotelEmail) ?></p></div>
                    </div>
                </div>
            </div>
            <div class="col-lg-7">
                <form class="contact-form" onsubmit="event.preventDefault(); alert('Thank you! We will contact you shortly.');">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <input type="text" class="form-control" placeholder="Your Name" required>
                        </div>
                        <div class="col-md-6">
                            <input type="email" class="form-control" placeholder="Email Address" required>
                        </div>
                        <div class="col-12">
                            <input type="text" class="form-control" placeholder="Subject">
                        </div>
                        <div class="col-12">
                            <textarea class="form-control" rows="4" placeholder="Your Message" required></textarea>
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-hero-primary">Send Message</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- Footer -->
<footer class="landing-footer">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6">
                <div class="brand mb-2">
                    <span class="brand-icon"><i class="bi bi-gem"></i></span>
                    <span class="brand-text"><?= e($hotelName) ?></span>
                </div>
                <p class="footer-copy">&copy; <?= date('Y') ?> <?= e($hotelName) ?>. All rights reserved.</p>
            </div>
            <div class="col-md-6 text-md-end">
                <a href="<?= base_url('login.php') ?>" class="footer-link">Staff Portal</a>
            </div>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= asset_url('js/landing.js') ?>"></script>
</body>
</html>
