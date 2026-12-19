<?php
ob_start();
include 'includes/data.php';
include_once 'includes/seo.php';

$seo = [
    'title' => 'Cab & Taxi Booking | Retro Cab — Retro Holiday Trip',
    'description' => 'Need only a cab or taxi? Book reliable airport transfers, outstation cabs, one-way drops, and local sightseeing taxis directly on Retro Cab (www.retro.cab).',
    'keywords' => 'Retro Cab, www.retro.cab, cab booking India, outstation taxi, Jaipur cab service, airport transfer, Retro Holiday Trip cab',
    'canonical' => 'cab-booking.php',
    'image' => 'assets/img/breadcrumb.jpg',
    'schema' => [
        '@context' => 'https://schema.org',
        '@type' => 'Service',
        'name' => 'Cab & Taxi Booking — Retro Cab',
        'provider' => [
            '@type' => 'Organization',
            'name' => 'Retro Cab',
            'url' => 'https://www.retro.cab',
        ],
        'areaServed' => 'IN',
        'url' => rhtAbsoluteUrl('cab-booking.php'),
    ],
];
?>

<!-- Breadcrumb Section Start -->
<div class="home1-breadcrumb-section mb-60"
    style="background-image: linear-gradient(rgb(8 63 134 / 35%), rgb(0 2 6)), url(assets/img/breadcrumb.jpg);">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-9">
                <div class="banner-content">
                    <h1>Cab &amp; Taxi Booking</h1>
                    <ul class="breadcrumb-list">
                        <li><a href="index.php">Home</a></li>
                        <li>
                            <svg width="16" height="16" viewBox="0 0 16 16" xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M6.18836 13.9101L13.8084 8.28506C13.8682 8.23644 13.9165 8.17508 13.9496 8.10545C13.9828 8.03582 14 7.95967 14 7.88256C14 7.80544 13.9828 7.72929 13.9496 7.65966C13.9165 7.59003 13.8682 7.52867 13.8084 7.48005L6.18836 1.85505C5.73036 1.68606 5.46586 1.81472 5.39486 2.24105L12.4934 7.48005C12.5532 7.52867 12.6015 7.59003 12.6346 7.65966C12.6678 7.72929 12.685 7.80544 12.685 7.88256C12.685 7.95967 12.6678 8.03582 12.6346 8.10545C12.6015 8.17508 12.5532 8.23644 12.4934 8.28506L5.39836 13.5216C5.40299 13.6112 5.43147 13.6979 5.48086 13.7729C5.53024 13.8478 5.59874 13.9082 5.67927 13.9478C5.7598 13.9874 5.84945 14.0048 5.93895 13.9981C6.02844 13.9915 6.11455 13.9611 6.18836 13.9101ZM3.18836 1.85555L5.05236 3.23106L6.18236 4.06505L10.8094 7.48005C10.8724 7.52653 10.9237 7.58716 10.959 7.65708C10.9943 7.72699 11.0127 7.80422 11.0127 7.88256C11.0127 7.96089 10.9943 8.03812 10.959 8.10803C10.9237 8.17795 10.8724 8.23858 10.8094 8.28506L6.18186 11.7001L5.05236 12.5341L3.18886 13.9091L3.18786 13.9101C3.09786 13.9725 2.98997 14.0039 2.88052 13.9996C2.77106 13.9953 2.666 13.9554 2.58123 13.886C2.49647 13.8166 2.43663 13.7215 2.41076 13.615C2.38489 13.5086 2.3944 13.3966 2.43786 13.2961L4.96436 7.88256L2.43836 2.46906C2.40738 2.40285 2.39133 2.33065 2.39136 2.25756C2.39291 2.16566 2.41953 2.07594 2.46834 1.99807C2.51716 1.92021 2.58632 1.85715 2.66836 1.81573C2.7504 1.7743 2.84219 1.75606 2.93384 1.76299C3.02548 1.76992 3.11349 1.80226 3.18836 1.85555Z">
                                </path>
                            </svg>
                            Cab &amp; Taxi Booking
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Breadcrumb Section End -->

<!-- Cab Booking Showcase Section Start -->
<section class="rht-cab-page mb-80">
    <div class="container">
        <!-- Enhanced Visual Hero Partner Banner -->
        <div class="rht-cab-hero mb-60 wow animate fadeInDown" data-wow-delay="150ms" data-wow-duration="1200ms">
            <div class="row align-items-center gy-5">
                <div class="col-xxl-6 col-xl-7">
                    <span class="rht-cab-eyebrow"><i class="fa-solid fa-taxi" aria-hidden="true"></i> Official Cab
                        Partner &bull; www.retro.cab</span>
                    <h2>Looking Only for a Cab or Taxi? Book Direct on <span class="rht-cab-highlight">Retro Cab</span>
                    </h2>
                    <p>
                        Skip the full holiday package when all you need is a reliable ride. Whether it's an airport
                        pickup,
                        one-way intercity drop, multi-day outstation road trip, or local city sightseeing, our dedicated
                        cab portal <strong>www.retro.cab</strong> delivers clean AC cars, verified chauffeurs, and
                        transparent fares.
                    </p>
                    <div class="rht-cab-pills mb-4">
                        <span><i class="bi bi-patch-check-fill" aria-hidden="true"></i> Transparent Pricing</span>
                        <span><i class="bi bi-car-front-fill" aria-hidden="true"></i> Sedan, SUV &amp; Tempo</span>
                        <span><i class="bi bi-clock-fill" aria-hidden="true"></i> 24/7 On-Time Pickup</span>
                    </div>

                    <div class="rht-cab-spotlight-actions">
                        <a href="https://www.retro.cab" target="_blank" rel="noopener noreferrer"
                            class="rht-cab-btn-primary">
                            <span>Book Cab on retro.cab</span>
                            <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i>
                        </a>
                        <a href="tel:+917742333000" class="rht-cab-btn-outline">
                            <i class="bi bi-telephone" aria-hidden="true"></i>
                            <span>+91 77423 33000</span>
                        </a>
                        <a href="https://wa.me/917742333000?text=Hi%2C%20I%20would%20like%20to%20book%20a%20cab%20with%20Retro%20Cab."
                            target="_blank" rel="noopener noreferrer" class="rht-cab-btn-whatsapp"
                            aria-label="Chat on WhatsApp +91 77423 33000">
                            <i class="fa-brands fa-whatsapp" aria-hidden="true"></i>
                            <span>WhatsApp Now</span>
                        </a>
                    </div>
                </div>
                <div class="col-xxl-6 col-xl-5">
                    <div class="rht-cab-collage">
                        <div class="rht-cab-floating-badge">
                            <span class="pulse-dot" aria-hidden="true"></span>
                            <div>
                                <strong>Instant Cab Dispatch</strong>
                                <small>Verified Drivers &bull; Pan-India</small>
                            </div>
                        </div>

                        <div class="rht-cab-main-photo">
                            <img src="assets/img/home1/retro-cab-suv.jpg"
                                style="transform: rotate(180deg);transform: scaleX(-1);"
                                onerror="this.onerror=null;this.src='assets/img/home1/retro-cab-suv.png';"
                                alt="Retro Cab SUV &amp; Innova Crysta Outstation Taxi">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Fleet Showcase Grid -->
        <div class="section-title text-center mb-40 wow animate fadeInDown" data-wow-delay="150ms"
            data-wow-duration="1200ms">
            <span>Our Verified Fleet</span>
            <h2>Choose the Right Ride for Your Journey</h2>
            <p>Clean, air-conditioned vehicles maintained for highway and city comfort on Retro Cab.</p>
        </div>

        <div class="row g-4 mb-60">
            <div class="col-lg-4 col-md-6">
                <div class="rht-cab-fleet-card">
                    <div class="fleet-thumb">
                        <img src="assets/img/cab/retro-cab-sedan.jpg"
                            onerror="this.onerror=null;this.src='assets/img/home1/about-img1.jpg';"
                            alt="AC Sedan Taxi on Retro Cab">
                        <span class="fleet-badge">Most Popular</span>
                    </div>
                    <div class="fleet-body">
                        <h3>AC Sedan (Dzire / Etios)</h3>
                        <p>Ideal for solo travellers, couples, airport transfers, and crisp intercity one-way drops.</p>
                        <ul class="fleet-specs">
                            <li><i class="bi bi-people-fill" aria-hidden="true"></i> 4 Passengers</li>
                            <li><i class="bi bi-luggage-fill" aria-hidden="true"></i> 2 Large Bags</li>
                            <li><i class="bi bi-snow" aria-hidden="true"></i> Full AC</li>
                        </ul>
                        <a href="https://www.retro.cab" target="_blank" rel="noopener noreferrer" class="fleet-cta">
                            Book Sedan on retro.cab <i class="fa-solid fa-arrow-up-right-from-square"
                                aria-hidden="true"></i>
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="rht-cab-fleet-card featured">
                    <div class="fleet-thumb">
                        <img src="assets/img/cab/retro-cab-suv.jpg"
                            onerror="this.onerror=null;this.src='assets/img/home1/about-img2.jpg';"
                            alt="Innova Crysta &amp; SUV Taxi on Retro Cab">
                        <span class="fleet-badge gold">Highway Favourite</span>
                    </div>
                    <div class="fleet-body">
                        <h3>Luxury SUV (Innova Crysta / Ertiga)</h3>
                        <p>Spacious legroom and hill-ready power for family outstation trips, Rajasthan, &amp; mountain
                            tours.</p>
                        <ul class="fleet-specs">
                            <li><i class="bi bi-people-fill" aria-hidden="true"></i> 6–7 Passengers</li>
                            <li><i class="bi bi-luggage-fill" aria-hidden="true"></i> 4–5 Bags</li>
                            <li><i class="bi bi-snow" aria-hidden="true"></i> Dual AC</li>
                        </ul>
                        <a href="https://www.retro.cab" target="_blank" rel="noopener noreferrer" class="fleet-cta">
                            Book SUV on retro.cab <i class="fa-solid fa-arrow-up-right-from-square"
                                aria-hidden="true"></i>
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-12">
                <div class="rht-cab-fleet-card">
                    <div class="fleet-thumb">
                        <img src="assets/img/cab/tempo.jpg" alt="Tempo Traveller Group Rental on Retro Cab">
                        <span class="fleet-badge">Group Travel</span>
                    </div>
                    <div class="fleet-body">
                        <h3>Tempo Traveller (12–26 Seater)</h3>
                        <p>Push-back seats and ample luggage space for corporate offsites, weddings, and pilgrimage
                            groups.</p>
                        <ul class="fleet-specs">
                            <li><i class="bi bi-people-fill" aria-hidden="true"></i> 12–26 Seats</li>
                            <li><i class="bi bi-luggage-fill" aria-hidden="true"></i> Roof Carrier</li>
                            <li><i class="bi bi-snow" aria-hidden="true"></i> AC Cabin</li>
                        </ul>
                        <a href="https://www.retro.cab" target="_blank" rel="noopener noreferrer" class="fleet-cta">
                            Book Tempo on retro.cab <i class="fa-solid fa-arrow-up-right-from-square"
                                aria-hidden="true"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Cab Services Grid -->
        <div class="section-title text-center mb-40 wow animate fadeInDown" data-wow-delay="150ms"
            data-wow-duration="1200ms">
            <span>Our Taxi Services</span>
            <h2>Flexible Cab Options for Every Journey</h2>
            <p>Choose the ride that fits your schedule on Retro Cab.</p>
        </div>

        <div class="row g-4 mb-60">
            <div class="col-lg-3 col-md-6">
                <div class="rht-cab-service-card">
                    <div class="cab-icon"><i class="fa-solid fa-plane-arrival" aria-hidden="true"></i></div>
                    <h3>Airport &amp; Station Transfers</h3>
                    <p>Punctual pickups and drops for airports and railway stations with flight &amp; train tracking.
                    </p>
                    <a href="https://www.retro.cab" target="_blank" rel="noopener noreferrer" class="cab-link">
                        Book on retro.cab <i class="bi bi-arrow-right" aria-hidden="true"></i>
                    </a>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="rht-cab-service-card">
                    <div class="cab-icon"><i class="fa-solid fa-road" aria-hidden="true"></i></div>
                    <h3>Outstation Round Trips</h3>
                    <p>Comfortable AC sedans, Innovas, and tempo travellers with experienced highway chauffeurs.</p>
                    <a href="https://www.retro.cab" target="_blank" rel="noopener noreferrer" class="cab-link">
                        Book on retro.cab <i class="bi bi-arrow-right" aria-hidden="true"></i>
                    </a>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="rht-cab-service-card">
                    <div class="cab-icon"><i class="fa-solid fa-route" aria-hidden="true"></i></div>
                    <h3>One-Way Cab Drops</h3>
                    <p>Pay only for one-way distance on popular intercity routes without return-fare hassle.</p>
                    <a href="https://www.retro.cab" target="_blank" rel="noopener noreferrer" class="cab-link">
                        Book on retro.cab <i class="bi bi-arrow-right" aria-hidden="true"></i>
                    </a>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="rht-cab-service-card">
                    <div class="cab-icon"><i class="fa-solid fa-city" aria-hidden="true"></i></div>
                    <h3>Local City Sightseeing</h3>
                    <p>Flexible hourly and full-day local cab rentals for shopping, business, and heritage tours.</p>
                    <a href="https://www.retro.cab" target="_blank" rel="noopener noreferrer" class="cab-link">
                        Book on retro.cab <i class="bi bi-arrow-right" aria-hidden="true"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Cab Booking Showcase Section End -->

<?php
$content = ob_get_clean();
require 'layout.php';
?>