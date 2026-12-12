<?php
ob_start();
include 'includes/data.php';
include 'includes/packages-data.php';
include_once 'includes/seo.php';
$selectedDest = trim((string)($_GET['destination'] ?? ''));

$seo = [
    'title' => 'Contact Us | Plan Your Trip with Retro Holiday Trip',
    'description' => 'Get in touch with Retro Holiday Trip in Jaipur for custom India holiday quotes, itinerary planning, and 24/7 travel support via WhatsApp or phone.',
    'keywords' => 'Contact Retro Holiday Trip, Jaipur travel agency phone, custom tour enquiry, WhatsApp travel booking',
    'canonical' => 'contact.php',
    'schema' => [
        '@context' => 'https://schema.org',
        '@type' => 'ContactPage',
        'name' => 'Contact Retro Holiday Trip',
        'url' => rhtAbsoluteUrl('contact.php'),
    ],
];
?>


<!-- home1 Breadcrumb Section Start-->
<div class="home1-breadcrumb-section mb-80"
    style="background-image: linear-gradient(rgb(8 63 134 / 30%), rgb(0 2 6)), url(assets/img/breadcrumb.jpg);">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-9">
                <div class="banner-content">
                    <h1>Contact Us</h1>
                    <ul class="breadcrumb-list">
                        <li><a href="index.php">Home</a></li>
                        <li>
                            <svg width="16" height="16" viewbox="0 0 16 16" xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M6.18836 13.9101L13.8084 8.28506C13.8682 8.23644 13.9165 8.17508 13.9496 8.10545C13.9828 8.03582 14 7.95967 14 7.88256C14 7.80544 13.9828 7.72929 13.9496 7.65966C13.9165 7.59003 13.8682 7.52867 13.8084 7.48005L6.18836 1.85505C5.73036 1.68606 5.46586 1.81472 5.39486 2.24105L12.4934 7.48005C12.5532 7.52867 12.6015 7.59003 12.6346 7.65966C12.6678 7.72929 12.685 7.80544 12.685 7.88256C12.685 7.95967 12.6678 8.03582 12.6346 8.10545C12.6015 8.17508 12.5532 8.23644 12.4934 8.28506L5.39836 13.5216C5.40299 13.6112 5.43147 13.6979 5.48086 13.7729C5.53024 13.8478 5.59874 13.9082 5.67927 13.9478C5.7598 13.9874 5.84945 14.0048 5.93895 13.9981C6.02844 13.9915 6.11455 13.9611 6.18836 13.9101ZM3.18836 1.85555L5.05236 3.23106L6.18236 4.06505L10.8094 7.48005C10.8724 7.52653 10.9237 7.58716 10.959 7.65708C10.9943 7.72699 11.0127 7.80422 11.0127 7.88256C11.0127 7.96089 10.9943 8.03812 10.959 8.10803C10.9237 8.17795 10.8724 8.23858 10.8094 8.28506L6.18186 11.7001L5.05236 12.5341L3.18886 13.9091L3.18786 13.9101C3.09786 13.9725 2.98997 14.0039 2.88052 13.9996C2.77106 13.9953 2.666 13.9554 2.58123 13.886C2.49647 13.8166 2.43663 13.7215 2.41076 13.615C2.38489 13.5086 2.3944 13.3966 2.43786 13.2961L4.96436 7.88256L2.43836 2.46906C2.40738 2.40285 2.39133 2.33065 2.39136 2.25756C2.39291 2.16566 2.41953 2.07594 2.46834 1.99807C2.51716 1.92021 2.58632 1.85715 2.66836 1.81573C2.7504 1.7743 2.84219 1.75606 2.93384 1.76299C3.02548 1.76992 3.11349 1.80226 3.18836 1.85555Z">
                                </path>
                            </svg>
                            Contact Us
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- home1 Breadcrumb Section End-->


<!-- home1 Contact Page Start -->
<div class="home1-contact-page mb-80">
    <div class="container">
        <div class="address-area mb-60">
            <div class="section-title text-center mb-50 wow animate fadeInDown" data-wow-delay="200ms"
                data-wow-duration="1500ms">
                <span>Get In Touch</span>
                <h2>Have Questions About Your Next Trip?</h2>
                <p>Our travel experts are ready to help you plan seamless, unforgettable journeys.</p>
            </div>
            <div class="row g-4">
                <div class="col-lg-4 col-md-6 wow animate fadeInUp" data-wow-delay="200ms" data-wow-duration="1200ms">
                    <div class="single-contact">
                        <div class="icon">
                            <i class="fa-solid fa-location-dot" aria-hidden="true"></i>
                        </div>
                        <h3>Visit Our Office</h3>
                        <strong>Jaipur, Rajasthan</strong>
                        <p>Shop No.- 15, Vijay Nagar D, Kartarpura Phatak, Jaipur, Rajasthan PIN - 302015</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 wow animate fadeInUp" data-wow-delay="350ms" data-wow-duration="1200ms">
                    <div class="single-contact two">
                        <div class="icon">
                            <i class="fa-solid fa-phone-volume" aria-hidden="true"></i>
                        </div>
                        <h3>Call Us</h3>
                        <strong><a href="tel:+917665333000">+91 7665333000</a></strong>
                        <p>Mon – Sat: 9:30 AM – 7:00 PM IST &bull; 24/7 Trip Support</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-12 wow animate fadeInUp" data-wow-delay="500ms" data-wow-duration="1200ms">
                    <div class="single-contact three">
                        <div class="icon">
                            <i class="fa-solid fa-envelope-open-text" aria-hidden="true"></i>
                        </div>
                        <h3>Email Us</h3>
                        <strong><a href="mailto:retroholidaytrip@gmail.com">retroholidaytrip@gmail.com</a></strong>
                        <p>Send us your travel requirements and we’ll reply within 24 hours.</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4 align-items-stretch">
            <div class="col-lg-5 wow animate fadeInLeft" data-wow-delay="200ms" data-wow-duration="1400ms">
                <div class="contact-info-panel">
                    <div>
                        <span class="panel-badge">24/7 Travel Desk</span>
                        <h3>Plan Your Trip With Confidence</h3>
                        <p>Whether it’s a family holiday, honeymoon escape, or group tour, our specialists craft every detail around you.</p>
                        <ul class="panel-highlights">
                            <li><i class="fa-solid fa-circle-check" aria-hidden="true"></i> Custom itineraries within 24 hours</li>
                            <li><i class="fa-solid fa-circle-check" aria-hidden="true"></i> Best price guarantee &amp; zero hidden fees</li>
                            <li><i class="fa-solid fa-circle-check" aria-hidden="true"></i> Dedicated trip coordinator from start to finish</li>
                        </ul>
                    </div>
                    <div class="panel-map-wrap">
                        <iframe
                            title="Retro Holiday Trip - Jaipur Office"
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3558.4753645364917!2d75.78730399999999!3d26.888404700000002!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x396db534c481a5d5%3A0x2f2f22044b3378b3!2sRetro%20Holiday%20Trip!5e0!3m2!1sen!2sin!4v1796984049332!5m2!1sen!2sin"
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                </div>
            </div>
            <div class="col-lg-7 wow animate fadeInRight" data-wow-delay="200ms" data-wow-duration="1400ms">
                <div class="contact-form contact-form-card">
                    <div class="contact-form-header">
                        <h3>Send Us a Message</h3>
                        <p>Fill out the form below and our travel team will get back to you shortly.</p>
                    </div>
                    <form id="rhtContactForm" novalidate>
                        <div class="contact-field-area">
                            <div class="row g-4 mb-4">
                                <div class="col-md-6">
                                    <div class="form-inner">
                                        <label for="contactName">Full Name</label>
                                        <input id="contactName" type="text" placeholder="Enter your full name" maxlength="80" required>
                                        <div class="rht-field-error" data-error-for="contactName"></div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-inner">
                                        <label for="contactEmail">Email Address</label>
                                        <input id="contactEmail" type="email" placeholder="you@example.com" required>
                                        <div class="rht-field-error" data-error-for="contactEmail"></div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-inner">
                                        <label for="contactPhone">Phone Number</label>
                                        <input id="contactPhone" type="tel" placeholder="+91 7665333000" maxlength="20" required>
                                        <div class="rht-field-error" data-error-for="contactPhone"></div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-inner">
                                        <label for="contactDestination">Where are you going?</label>
                                        <select id="contactDestination" required>
                                            <option value="">Select destination</option>
                                            <?php foreach ($destinationCategories as $slug => $cat): ?>
                                                <option value="<?php echo htmlspecialchars($cat['name']); ?>"
                                                    <?php echo ($selectedDest === $slug || strcasecmp($selectedDest, $cat['name']) === 0) ? 'selected' : ''; ?>>
                                                    <?php echo htmlspecialchars($cat['name']); ?>
                                                </option>
                                            <?php endforeach; ?>
                                            <option value="Custom Package">Custom Package</option>
                                        </select>
                                        <div class="rht-field-error" data-error-for="contactDestination"></div>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-inner">
                                        <label for="contactMessage">Message</label>
                                        <textarea id="contactMessage" maxlength="500" placeholder="Tell us about your travel dates, group size, and preferences..."></textarea>
                                        <div class="rht-field-error" data-error-for="contactMessage"></div>
                                    </div>
                                </div>

                            </div>
                            <button class="primary-btn1 two" type="submit">
                                <span><i class="fa-brands fa-whatsapp" aria-hidden="true"></i> Send via WhatsApp</span>
                                <span><i class="fa-brands fa-whatsapp" aria-hidden="true"></i> Send via WhatsApp</span>
                            </button>
                            <div id="rhtContactStatus" class="mt-3 small text-success d-none" role="status"></div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- home1 Contact Page End -->






<script>
(function() {
    const form = document.getElementById('rhtContactForm');
    if (!form) return;

    const elName = document.getElementById('contactName');
    const elEmail = document.getElementById('contactEmail');
    const elPhone = document.getElementById('contactPhone');
    const elDest = document.getElementById('contactDestination');
    const elMessage = document.getElementById('contactMessage');
    const statusEl = document.getElementById('rhtContactStatus');

    function setError(el, msg) {
        const errEl = form.querySelector('[data-error-for="' + el.id + '"]');
        const targetEl = (el === elDest && el.nextElementSibling && el.nextElementSibling.classList.contains('nice-select'))
            ? el.nextElementSibling
            : el;

        if (msg) {
            el.classList.add('is-invalid');
            if (targetEl !== el) targetEl.classList.add('is-invalid');
            if (errEl) errEl.textContent = msg;
        } else {
            el.classList.remove('is-invalid');
            if (targetEl !== el) targetEl.classList.remove('is-invalid');
            if (errEl) errEl.textContent = '';
        }
    }

    function validateContact() {
        let firstInvalid = null;
        const nameVal = elName.value.trim();
        const emailVal = elEmail.value.trim();
        const phoneDigits = elPhone.value.replace(/[\s\-()+]/g, '');
        const destVal = elDest.value.trim();
        const msgVal = elMessage.value.trim();

        if (!/^[a-zA-Z\s.'-]{2,80}$/.test(nameVal)) {
            setError(elName, 'Please enter a valid full name (letters only, min 2 characters).');
            firstInvalid = firstInvalid || elName;
        } else {
            setError(elName, '');
        }

        if (!/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(emailVal)) {
            setError(elEmail, 'Please enter a valid email address.');
            firstInvalid = firstInvalid || elEmail;
        } else {
            setError(elEmail, '');
        }

if (!/^[6-9]\d{9}$/.test(phoneDigits) || /^(\d)\1{9}$/.test(phoneDigits)) {
    setError(elPhone, 'Please enter a valid 10-digit mobile number.');
    firstInvalid = firstInvalid || elPhone;
} else {
    setError(elPhone, '');
}

        if (!destVal) {
            setError(elDest, 'Please select a destination.');
            firstInvalid = firstInvalid || elDest;
        } else {
            setError(elDest, '');
        }

        if (msgVal.length > 0 && msgVal.length < 5) {
            setError(elMessage, 'Message must be at least 5 characters if provided.');
            firstInvalid = firstInvalid || elMessage;
        } else {
            setError(elMessage, '');
        }

        return firstInvalid;
    }

    [elName, elEmail, elPhone, elDest, elMessage].forEach(function(el) {
        el.addEventListener('input', function() { setError(el, ''); });
        el.addEventListener('change', function() { setError(el, ''); });
    });

    if (window.jQuery) {
        window.jQuery(elDest).on('change', function() { setError(elDest, ''); });
    }

    form.addEventListener('submit', function(e) {
        e.preventDefault();
        if (statusEl) statusEl.classList.add('d-none');

        const firstInvalid = validateContact();
        if (firstInvalid) {
            firstInvalid.focus();
            return;
        }

        const lines = [
            'Hello Retro Holiday Trip, I would like to enquire about a trip:',
            '',
            'Name: ' + elName.value.trim(),
            'Email: ' + elEmail.value.trim(),
            'Phone: ' + elPhone.value.trim(),
            'Destination: ' + elDest.value.trim()
        ];

        if (elMessage.value.trim()) {
            lines.push('Message: ' + elMessage.value.trim());
        }

        const whatsappUrl = 'https://wa.me/917665333000?text=' + encodeURIComponent(lines.join('\n'));
        window.open(whatsappUrl, '_blank', 'noopener,noreferrer');

        if (statusEl) {
            statusEl.textContent = 'Opening WhatsApp with your enquiry details...';
            statusEl.classList.remove('d-none');
        }
    });
})();
</script>

<?php
$content = ob_get_clean();
require 'layout.php';
?>