<?php
ob_start();
include 'includes/data.php';
include_once 'includes/seo.php';

$seo = [
    'title' => 'Refund & Cancellation Policy | Retro Holiday Trip',
    'description' => 'Read Retro Holiday Trip’s transparent refund, cancellation, rescheduling, and 10% advance payment policy for tour packages and cab bookings.',
    'keywords' => 'Retro Holiday Trip refund policy, tour cancellation policy, travel refund India, Retro Holiday Trip Jaipur',
    'canonical' => 'refund-policy.php',
    'image' => 'assets/img/breadcrumb.jpg',
    'schema' => [
        '@context' => 'https://schema.org',
        '@type' => 'WebPage',
        'name' => 'Refund & Cancellation Policy — Retro Holiday Trip',
        'url' => rhtAbsoluteUrl('refund-policy.php'),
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
                    <h1>Refund &amp; Cancellation Policy</h1>
                    <ul class="breadcrumb-list">
                        <li><a href="index.php">Home</a></li>
                        <li>
                            <svg width="16" height="16" viewBox="0 0 16 16" xmlns="http://www.w3.org/2000/svg">
                                <path d="M6.18836 13.9101L13.8084 8.28506C13.8682 8.23644 13.9165 8.17508 13.9496 8.10545C13.9828 8.03582 14 7.95967 14 7.88256C14 7.80544 13.9828 7.72929 13.9496 7.65966C13.9165 7.59003 13.8682 7.52867 13.8084 7.48005L6.18836 1.85505C5.73036 1.68606 5.46586 1.81472 5.39486 2.24105L12.4934 7.48005C12.5532 7.52867 12.6015 7.59003 12.6346 7.65966C12.6678 7.72929 12.685 7.80544 12.685 7.88256C12.685 7.95967 12.6678 8.03582 12.6346 8.10545C12.6015 8.17508 12.5532 8.23644 12.4934 8.28506L5.39836 13.5216C5.40299 13.6112 5.43147 13.6979 5.48086 13.7729C5.53024 13.8478 5.59874 13.9082 5.67927 13.9478C5.7598 13.9874 5.84945 14.0048 5.93895 13.9981C6.02844 13.9915 6.11455 13.9611 6.18836 13.9101ZM3.18836 1.85555L5.05236 3.23106L6.18236 4.06505L10.8094 7.48005C10.8724 7.52653 10.9237 7.58716 10.959 7.65708C10.9943 7.72699 11.0127 7.80422 11.0127 7.88256C11.0127 7.96089 10.9943 8.03812 10.959 8.10803C10.9237 8.17795 10.8724 8.23858 10.8094 8.28506L6.18186 11.7001L5.05236 12.5341L3.18886 13.9091L3.18786 13.9101C3.09786 13.9725 2.98997 14.0039 2.88052 13.9996C2.77106 13.9953 2.666 13.9554 2.58123 13.886C2.49647 13.8166 2.43663 13.7215 2.41076 13.615C2.38489 13.5086 2.3944 13.3966 2.43786 13.2961L4.96436 7.88256L2.43836 2.46906C2.40738 2.40285 2.39133 2.33065 2.39136 2.25756C2.39291 2.16566 2.41953 2.07594 2.46834 1.99807C2.51716 1.92021 2.58632 1.85715 2.66836 1.81573C2.7504 1.7743 2.84219 1.75606 2.93384 1.76299C3.02548 1.76992 3.11349 1.80226 3.18836 1.85555Z"></path>
                            </svg>
                            Refund Policy
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Breadcrumb Section End -->

<!-- Refund Policy Section Start -->
<section class="rht-policy-page mb-80">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <!-- Intro Card -->
                <div class="rht-policy-intro mb-40 wow animate fadeInDown" data-wow-delay="120ms" data-wow-duration="1100ms">
                    <span class="rht-policy-badge"><i class="bi bi-shield-check" aria-hidden="true"></i> Clear &amp; Transparent Terms</span>
                    <h2>Retro Holiday Trip — Refund &amp; Cancellation Policy</h2>
                    <p class="mb-0">
                        We understand that travel plans can change unexpectedly. At <strong>Retro Holiday Trip</strong> (operated by Mahadev Travel Services, Jaipur), we aim to keep cancellations, rescheduling, and refunds straightforward and fair.
                    </p>
                </div>

                <!-- Highlight Summary Pills -->
                <div class="row g-3 mb-40">
                    <div class="col-md-4">
                        <div class="rht-policy-stat">
                            <i class="bi bi-percent" aria-hidden="true"></i>
                            <div>
                                <strong>10% Advance</strong>
                                <small>To confirm your tour booking</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="rht-policy-stat">
                            <i class="bi bi-clock-history" aria-hidden="true"></i>
                            <div>
                                <strong>7–10 Business Days</strong>
                                <small>Standard refund processing</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="rht-policy-stat">
                            <i class="bi bi-calendar2-check" aria-hidden="true"></i>
                            <div>
                                <strong>Easy Rescheduling</strong>
                                <small>Subject to hotel &amp; cab availability</small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Policy Sections -->
                <div class="rht-policy-card mb-30">
                    <h3><span class="policy-num">01</span> Booking Confirmation &amp; 10% Advance Payment</h3>
                    <ul>
                        <li>A minimum <strong>10% advance payment</strong> of the total package cost is required to initiate and confirm your tour reservation, hotel blocking, and transport allocation.</li>
                        <li>The remaining balance is payable prior to trip commencement as mentioned in your confirmed itinerary or invoice.</li>
                        <li>Once payment is made via UPI / QR or bank transfer, please share the transaction screenshot on WhatsApp (<strong>+91 76653 33000</strong>) for instant receipt and confirmation.</li>
                    </ul>
                </div>

                <div class="rht-policy-card mb-30">
                    <h3><span class="policy-num">02</span> Tour Package Cancellation &amp; Refund Schedule</h3>
                    <p>If you need to cancel your confirmed holiday package, the following cancellation slabs apply based on the date we receive your written cancellation request (via email or WhatsApp):</p>
                    <div class="table-responsive">
                        <table class="table rht-policy-table mb-0">
                            <thead>
                                <tr>
                                    <th>Notice Period Before Travel Date</th>
                                    <th>Cancellation Deduction</th>
                                    <th>Refund / Credit Eligibility</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td data-label="Notice Period Before Travel"><strong>30 Days or More</strong></td>
                                    <td data-label="Cancellation Deduction">Nominal processing &amp; non-refundable vendor fees</td>
                                    <td data-label="Refund / Credit Eligibility"><span class="badge-good">Up to 90–100% Refund or Full Credit</span></td>
                                </tr>
                                <tr>
                                    <td data-label="Notice Period Before Travel"><strong>15 to 29 Days</strong></td>
                                    <td data-label="Cancellation Deduction">25% of total package cost</td>
                                    <td data-label="Refund / Credit Eligibility"><span class="badge-mid">75% Refund (less actual non-refundable bookings)</span></td>
                                </tr>
                                <tr>
                                    <td data-label="Notice Period Before Travel"><strong>7 to 14 Days</strong></td>
                                    <td data-label="Cancellation Deduction">50% of total package cost</td>
                                    <td data-label="Refund / Credit Eligibility"><span class="badge-warn">50% Refund (subject to hotel/transport policy)</span></td>
                                </tr>
                                <tr>
                                    <td data-label="Notice Period Before Travel"><strong>Less than 7 Days / No-Show</strong></td>
                                    <td data-label="Cancellation Deduction">100% of total package cost</td>
                                    <td data-label="Refund / Credit Eligibility"><span class="badge-none">No Refund</span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="rht-policy-card mb-30">
                    <h3><span class="policy-num">03</span> Non-Refundable Third-Party Components</h3>
                    <ul>
                        <li>Flight tickets, train tickets, wildlife safari permits, monument entry passes, and peak-season / festive hotel bookings (e.g., Diwali, Christmas, New Year, long weekends) are governed by the respective airline, railway, or hotel cancellation policies and may be <strong>non-refundable</strong>.</li>
                        <li>Any convenience or payment gateway charges incurred during payment are non-refundable.</li>
                    </ul>
                </div>

                <div class="rht-policy-card mb-30">
                    <h3><span class="policy-num">04</span> Cab &amp; Taxi Bookings (Retro Cab)</h3>
                    <ul>
                        <li>Standalone cab or taxi bookings placed through <strong>www.retro.cab</strong> are governed by Retro Cab’s dispatch and cancellation terms.</li>
                        <li>Cancellations informed well before vehicle dispatch are eligible for full refund or free rescheduling; last-minute cancellations after driver dispatch may incur a base dispatch/waiting fee.</li>
                    </ul>
                </div>

                <div class="rht-policy-card mb-30">
                    <h3><span class="policy-num">05</span> Refund Processing &amp; Mode</h3>
                    <ul>
                        <li>All approved refunds are initiated within <strong>7–10 business days</strong> from the date of cancellation confirmation.</li>
                        <li>Refunds are credited back to the original payment source (UPI ID or bank account) used at the time of booking.</li>
                    </ul>
                </div>

                <div class="rht-policy-card mb-40">
                    <h3><span class="policy-num">06</span> Date Changes &amp; Force Majeure</h3>
                    <ul>
                        <li>If you wish to reschedule your travel dates, please inform us at least <strong>10 days in advance</strong>; we will assist with date modifications subject to hotel and transport availability and any seasonal fare differences.</li>
                        <li>In case of natural calamities, government travel restrictions, landslides, or severe weather disruptions, we work with partner hotels and transport providers to offer maximum possible credit notes or rescheduled dates.</li>
                    </ul>
                </div>

                <!-- Support CTA -->
                <div class="rht-policy-cta">
                    <div class="row align-items-center gy-3">
                        <div class="col-lg-7">
                            <h3>Need Help with a Cancellation or Refund?</h3>
                            <p class="mb-0">Reach our Jaipur support desk with your booking reference and payment screenshot.</p>
                        </div>
                        <div class="col-lg-5 d-flex flex-wrap gap-2 justify-content-lg-end">
                            <a href="https://wa.me/917665333000?text=Hi%2C%20I%20need%20help%20regarding%20a%20booking%20cancellation%20or%20refund." target="_blank" rel="noopener noreferrer" class="rht-policy-wa-btn">
                                <i class="fa-brands fa-whatsapp" aria-hidden="true"></i>
                                <span>WhatsApp Support</span>
                            </a>
                            <a href="contact.php" class="rht-policy-contact-btn">
                                <span>Contact Us</span>
                                <i class="bi bi-arrow-right" aria-hidden="true"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Refund Policy Section End -->

<?php
$content = ob_get_clean();
require 'layout.php';
?>
