<?php
ob_start();
include 'includes/data.php';
include 'includes/packages-data.php';

$slug = trim((string) ($_GET['slug'] ?? ''));
$package = $slug !== '' ? getPackageBySlug($tourPackages, $slug) : null;

if (!$package) {
    $package = $tourPackages[0];
}

$relatedPackages = getRelatedPackages($tourPackages, $package, 3);
$destSlug = $package['destinationSlug'];

include_once 'includes/seo.php';
$pkgCanonical = 'package-details.php?slug=' . urlencode($package['slug']);
$pkgTitle = $package['title'] . ' (' . (int)$package['durationDays'] . 'D/' . (int)$package['durationNights'] . 'N) | ' . $package['destination'] . ' | Retro Holiday Trip';
$seo = [
    'title' => $pkgTitle,
    'description' => $package['description'],
    'keywords' => $package['title'] . ', ' . $package['destination'] . ' tour package, Retro Holiday Trip',
    'canonical' => $pkgCanonical,
    'image' => $package['images'][0] ?? 'assets/img/logo/retro-logo.png',
    'type' => 'product',
    'schema' => [
        '@context' => 'https://schema.org',
        '@type' => 'TouristTrip',
        'name' => $package['title'],
        'description' => $package['description'],
        'touristType' => $package['destination'],
        'image' => rhtAbsoluteUrl($package['images'][0] ?? 'assets/img/logo/retro-logo.png'),
        'url' => rhtAbsoluteUrl($pkgCanonical),
        'offers' => [
            '@type' => 'Offer',
            'price' => (int)$package['price'],
            'priceCurrency' => 'INR',
            'availability' => 'https://schema.org/InStock',
        ],
        'aggregateRating' => [
            '@type' => 'AggregateRating',
            'ratingValue' => (float)$package['rating'],
            'reviewCount' => (int)$package['reviewsCount'],
        ],
    ],
];
?>

<!-- Breadcrumb Section Start -->
<div class="home1-breadcrumb-section mb-60"
    style="background-image: linear-gradient(rgb(8 63 134 / 30%), rgb(0 2 6)), url(assets/img/breadcrumb.jpg);">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-9">
                <div class="banner-content">
                    <h1><?php echo htmlspecialchars($package['title']); ?></h1>
                    <ul class="breadcrumb-list">
                        <li><a href="index.php">Home</a></li>
                        <li>
                            <svg width="16" height="16" viewBox="0 0 16 16" xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M6.18836 13.9101L13.8084 8.28506C13.8682 8.23644 13.9165 8.17508 13.9496 8.10545C13.9828 8.03582 14 7.95967 14 7.88256C14 7.80544 13.9828 7.72929 13.9496 7.65966C13.9165 7.59003 13.8682 7.52867 13.8084 7.48005L6.18836 1.85505C5.73036 1.68606 5.46586 1.81472 5.39486 2.24105L12.4934 7.48005C12.5532 7.52867 12.6015 7.59003 12.6346 7.65966C12.6678 7.72929 12.685 7.80544 12.685 7.88256C12.685 7.95967 12.6678 8.03582 12.6346 8.10545C12.6015 8.17508 12.5532 8.23644 12.4934 8.28506L5.39836 13.5216C5.40299 13.6112 5.43147 13.6979 5.48086 13.7729C5.53024 13.8478 5.59874 13.9082 5.67927 13.9478C5.7598 13.9874 5.84945 14.0048 5.93895 13.9981C6.02844 13.9915 6.11455 13.9611 6.18836 13.9101ZM3.18836 1.85555L5.05236 3.23106L6.18236 4.06505L10.8094 7.48005C10.8724 7.52653 10.9237 7.58716 10.959 7.65708C10.9943 7.72699 11.0127 7.80422 11.0127 7.88256C11.0127 7.96089 10.9943 8.03812 10.959 8.10803C10.9237 8.17795 10.8724 8.23858 10.8094 8.28506L6.18186 11.7001L5.05236 12.5341L3.18886 13.9091L3.18786 13.9101C3.09786 13.9725 2.98997 14.0039 2.88052 13.9996C2.77106 13.9953 2.666 13.9554 2.58123 13.886C2.49647 13.8166 2.43663 13.7215 2.41076 13.615C2.38489 13.5086 2.3944 13.3966 2.43786 13.2961L4.96436 7.88256L2.43836 2.46906C2.40738 2.40285 2.39133 2.33065 2.39136 2.25756C2.39291 2.16566 2.41953 2.07594 2.46834 1.99807C2.51716 1.92021 2.58632 1.85715 2.66836 1.81573C2.7504 1.7743 2.84219 1.75606 2.93384 1.76299C3.02548 1.76992 3.11349 1.80226 3.18836 1.85555Z">
                                </path>
                            </svg>
                            <a
                                href="tours.php?destination=<?php echo urlencode($destSlug); ?>"><?php echo htmlspecialchars($package['destination']); ?></a>
                        </li>
                        <li>
                            <svg width="16" height="16" viewBox="0 0 16 16" xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M6.18836 13.9101L13.8084 8.28506C13.8682 8.23644 13.9165 8.17508 13.9496 8.10545C13.9828 8.03582 14 7.95967 14 7.88256C14 7.80544 13.9828 7.72929 13.9496 7.65966C13.9165 7.59003 13.8682 7.52867 13.8084 7.48005L6.18836 1.85505C5.73036 1.68606 5.46586 1.81472 5.39486 2.24105L12.4934 7.48005C12.5532 7.52867 12.6015 7.59003 12.6346 7.65966C12.6678 7.72929 12.685 7.80544 12.685 7.88256C12.685 7.95967 12.6678 8.03582 12.6346 8.10545C12.6015 8.17508 12.5532 8.23644 12.4934 8.28506L5.39836 13.5216C5.40299 13.6112 5.43147 13.6979 5.48086 13.7729C5.53024 13.8478 5.59874 13.9082 5.67927 13.9478C5.7598 13.9874 5.84945 14.0048 5.93895 13.9981C6.02844 13.9915 6.11455 13.9611 6.18836 13.9101ZM3.18836 1.85555L5.05236 3.23106L6.18236 4.06505L10.8094 7.48005C10.8724 7.52653 10.9237 7.58716 10.959 7.65708C10.9943 7.72699 11.0127 7.80422 11.0127 7.88256C11.0127 7.96089 10.9943 8.03812 10.959 8.10803C10.9237 8.17795 10.8724 8.23858 10.8094 8.28506L6.18186 11.7001L5.05236 12.5341L3.18886 13.9091L3.18786 13.9101C3.09786 13.9725 2.98997 14.0039 2.88052 13.9996C2.77106 13.9953 2.666 13.9554 2.58123 13.886C2.49647 13.8166 2.43663 13.7215 2.41076 13.615C2.38489 13.5086 2.3944 13.3966 2.43786 13.2961L4.96436 7.88256L2.43836 2.46906C2.40738 2.40285 2.39133 2.33065 2.39136 2.25756C2.39291 2.16566 2.41953 2.07594 2.46834 1.99807C2.51716 1.92021 2.58632 1.85715 2.66836 1.81573C2.7504 1.7743 2.84219 1.75606 2.93384 1.76299C3.02548 1.76992 3.11349 1.80226 3.18836 1.85555Z">
                                </path>
                            </svg>
                            Package Details
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Breadcrumb Section End -->

<!-- Package Detail Section Start -->
<section class="rht-package-detail-page mb-100">
    <div class="container">
        <div class="row g-4">
            <!-- Left Main Content -->
            <div class="col-lg-8">
                <!-- Header Meta -->
                <div class="rht-detail-header mb-4">
                    <div class="rht-detail-badges mb-2">
                        <span class="rht-pill-blue"><i class="bi bi-geo-alt-fill"></i>
                            <?php echo htmlspecialchars($package['destination']); ?></span>
                        <span class="rht-pill-green"><i class="bi bi-clock"></i>
                            <?php echo (int) $package['durationDays']; ?> Days /
                            <?php echo (int) $package['durationNights']; ?> Nights</span>
                        <span class="rht-pill-gold"><i class="bi bi-star-fill"></i>
                            <?php echo number_format($package['rating'], 1); ?>
                            (<?php echo (int) $package['reviewsCount']; ?> Reviews)</span>
                    </div>
                    <h2 class="rht-detail-title"><?php echo htmlspecialchars($package['title']); ?></h2>
                    <div class="rht-detail-tags">
                        <?php foreach ($package['themes'] as $tSlug): ?>
                            <?php if (isset($themeCategories[$tSlug])): ?>
                                <a href="tours.php?theme=<?php echo urlencode($tSlug); ?>" class="rht-tag-link">
                                    #<?php echo htmlspecialchars($themeCategories[$tSlug]['name']); ?>
                                </a>
                            <?php endif; ?>
                        <?php endforeach; ?>
                        <?php foreach ($package['travellerTypes'] as $trSlug): ?>
                            <?php if (isset($travellerCategories[$trSlug])): ?>
                                <a href="tours.php?traveller=<?php echo urlencode($trSlug); ?>" class="rht-tag-link">
                                    <i class="bi bi-people"></i>
                                    <?php echo htmlspecialchars($travellerCategories[$trSlug]['name']); ?>
                                </a>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Image Gallery -->
                <div class="rht-gallery-box mb-4">
                    <div class="rht-main-photo">
                        <img id="rhtGalleryMain" src="<?php echo htmlspecialchars($package['images'][0]); ?>"
                            alt="<?php echo htmlspecialchars($package['title']); ?>">
                    </div>
                    <?php if (count($package['images']) > 1): ?>
                        <div class="rht-thumb-strip">
                            <?php foreach ($package['images'] as $i => $img): ?>
                                <button type="button" class="rht-thumb-btn <?php echo $i === 0 ? 'active' : ''; ?>"
                                    data-src="<?php echo htmlspecialchars($img); ?>">
                                    <img src="<?php echo htmlspecialchars($img); ?>"
                                        alt="Gallery thumbnail <?php echo $i + 1; ?>">
                                </button>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Package Overview -->
                <div class="rht-detail-card mb-4">
                    <h3 class="rht-section-sub"><i class="bi bi-info-circle"></i> Package Overview</h3>
                    <p class="mb-0"><?php echo htmlspecialchars($package['description']); ?></p>
                </div>

                <!-- Tour Highlights -->
                <div class="rht-detail-card mb-4">
                    <h3 class="rht-section-sub"><i class="bi bi-stars"></i> Tour Highlights</h3>
                    <ul class="rht-highlights-list">
                        <?php foreach ($package['highlights'] as $hl): ?>
                            <li><i class="bi bi-check-circle-fill"></i> <?php echo htmlspecialchars($hl); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <!-- Day-wise Itinerary -->
                <div class="rht-detail-card mb-4">
                    <h3 class="rht-section-sub"><i class="bi bi-calendar3"></i> Day-Wise Itinerary</h3>
                    <div class="accordion rht-itinerary-accordion" id="itineraryAccordion">
                        <?php foreach ($package['itinerary'] as $idx => $day): ?>
                            <?php $collapseId = 'dayCollapse' . ($idx + 1); ?>
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="heading<?php echo $idx + 1; ?>">
                                    <button class="accordion-button <?php echo $idx > 0 ? 'collapsed' : ''; ?>"
                                        type="button" data-bs-toggle="collapse" data-bs-target="#<?php echo $collapseId; ?>"
                                        aria-expanded="<?php echo $idx === 0 ? 'true' : 'false'; ?>">
                                        <span class="rht-day-badge">Day <?php echo (int) $day['day']; ?></span>
                                        <span class="rht-day-title"><?php echo htmlspecialchars($day['title']); ?></span>
                                    </button>
                                </h2>
                                <div id="<?php echo $collapseId; ?>"
                                    class="accordion-collapse collapse <?php echo $idx === 0 ? 'show' : ''; ?>"
                                    data-bs-parent="#itineraryAccordion">
                                    <div class="accordion-body">
                                        <div class="rht-day-meta mb-2">
                                            <span><i class="bi bi-signpost-split"></i>
                                                <?php echo htmlspecialchars($day['distance']); ?></span>
                                            <span><i class="bi bi-building"></i> Overnight:
                                                <?php echo htmlspecialchars($day['stay']); ?></span>
                                        </div>
                                        <ul class="rht-day-activities">
                                            <?php foreach ($day['activities'] as $act): ?>
                                                <li><?php echo htmlspecialchars($act); ?></li>
                                            <?php endforeach; ?>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Inclusions & Exclusions -->
                <div class="row g-4 mb-4">
                    <div class="col-md-6">
                        <div class="rht-detail-card rht-inc-card h-100">
                            <h3 class="rht-section-sub text-success"><i class="bi bi-check2-square"></i> Inclusions</h3>
                            <ul class="rht-inc-list">
                                <?php foreach ($package['inclusions'] as $inc): ?>
                                    <li><i class="bi bi-check-lg text-success"></i> <?php echo htmlspecialchars($inc); ?>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="rht-detail-card rht-exc-card h-100">
                            <h3 class="rht-section-sub text-danger"><i class="bi bi-x-square"></i> Exclusions</h3>
                            <ul class="rht-inc-list">
                                <?php foreach ($package['exclusions'] as $exc): ?>
                                    <li><i class="bi bi-x-lg text-danger"></i> <?php echo htmlspecialchars($exc); ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Accommodation Details -->
                <div class="rht-detail-card mb-4">
                    <h3 class="rht-section-sub"><i class="bi bi-house-heart"></i> Accommodation Options</h3>
                    <div class="row g-3">
                        <?php foreach ($package['accommodation'] as $tier => $desc): ?>
                            <div class="col-md-4">
                                <div class="rht-accom-box">
                                    <span class="rht-accom-tier"><?php echo htmlspecialchars($tier); ?></span>
                                    <p class="mb-0"><?php echo htmlspecialchars($desc); ?></p>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Important Information -->
                <div class="rht-detail-card">
                    <h3 class="rht-section-sub"><i class="bi bi-exclamation-circle"></i> Important Information</h3>
                    <ul class="rht-info-list mb-0">
                        <?php foreach ($package['importantInfo'] as $info): ?>
                            <li><?php echo htmlspecialchars($info); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>

            <!-- Right Sticky Price & Enquiry Sidebar -->
            <div class="col-lg-4">
                <aside class="rht-enquiry-sidebar">
                    <div class="rht-price-box mb-4">
                        <div class="rht-price-label">Starting Package Price</div>
                        <div class="rht-price-figure">
                            <strong>&#8377;<?php echo number_format($package['price']); ?></strong>
                            <?php if (!empty($package['originalPrice'])): ?>
                                <del>&#8377;<?php echo number_format($package['originalPrice']); ?></del>
                            <?php endif; ?>
                            <span>/ per person</span>
                        </div>
                        <div class="rht-price-note">
                            <i class="bi bi-shield-check"></i> Customizable itinerary &bull; Best price guarantee
                        </div>
                    </div>

                    <div class="rht-enquiry-card">
                        <h4>Get A Free Quote</h4>
                        <p class="text-muted small mb-3">Planning this trip? Share your details and our travel expert
                            will call you shortly.</p>
                        <form id="rhtEnquiryForm" novalidate>
                            <input type="hidden" name="package"
                                value="<?php echo htmlspecialchars($package['title']); ?>">
                            <div class="mb-3">
                                <input type="text" class="form-control rht-input" id="enqName" name="name"
                                    placeholder="Full Name *" maxlength="80" required>
                                <div class="rht-field-error" data-error-for="enqName"></div>
                            </div>
                            <div class="mb-3">
                                <input type="email" class="form-control rht-input" id="enqEmail" name="email"
                                    placeholder="Email Address *" required>
                                <div class="rht-field-error" data-error-for="enqEmail"></div>
                            </div>
                            <div class="mb-3">
                                <input type="tel" class="form-control rht-input" id="enqPhone" name="phone"
                                    placeholder="Mobile / WhatsApp Number *" maxlength="20" required>
                                <div class="rht-field-error" data-error-for="enqPhone"></div>
                            </div>
                            <div class="row g-2 mb-3">
                                <div class="col-6">
                                    <input type="date" class="form-control rht-input" id="enqDate" name="travel_date"
                                        min="<?php echo date('Y-m-d'); ?>" required>
                                    <div class="rht-field-error" data-error-for="enqDate"></div>
                                </div>
                                <div class="col-6">
                                    <input type="number" class="form-control rht-input" id="enqTravellers"
                                        name="travellers" min="1" max="50" placeholder="Travellers *" value="2"
                                        required>
                                    <div class="rht-field-error" data-error-for="enqTravellers"></div>
                                </div>
                            </div>
                            <div class="mb-3">
                                <textarea class="form-control rht-input" id="enqMessage" name="message" rows="3"
                                    maxlength="500" placeholder="Any hotel preference or special request?"></textarea>
                                <div class="rht-field-error" data-error-for="enqMessage"></div>
                            </div>
                            <button type="submit" class="primary-btn1 w-100 justify-content-center">
                                <span><i class="bi bi-whatsapp"></i> Send Enquiry on WhatsApp</span>
                                <span><i class="bi bi-whatsapp"></i> Send Enquiry on WhatsApp</span>
                            </button>
                            <div id="rhtEnquirySuccess" class="alert alert-success mt-3 mb-0 d-none" role="alert">
                                Opening WhatsApp with your package enquiry details...
                            </div>
                        </form>

                        <div class="rht-direct-cta mt-4 pt-3 border-top">
                            <a href="https://wa.me/917665333000?text=<?php echo urlencode('Hi, I am interested in ' . $package['title']); ?>"
                                target="_blank" rel="noopener noreferrer" class="rht-wa-btn">
                                <i class="bi bi-whatsapp"></i> Chat on WhatsApp
                            </a>
                            <a href="tel:+917665333000" class="rht-call-btn">
                                <i class="bi bi-telephone-fill"></i> +91 76653 33000
                            </a>
                        </div>
                    </div>
                </aside>
            </div>
        </div>

        <!-- Related Tour Packages -->
        <?php if (!empty($relatedPackages)): ?>
            <div class="rht-related-section mt-80 pt-5 border-top">
                <div class="section-title text-center mb-40">
                    <span>Explore More Holidays</span>
                    <h2>Related Tour Packages</h2>
                </div>
                <div class="row g-4">
                    <?php foreach ($relatedPackages as $rel): ?>
                        <div class="col-lg-4 col-md-6">
                            <article class="rht-package-card">
                                <div class="rht-card-img-wrap">
                                    <a href="package-details.php?slug=<?php echo urlencode($rel['slug']); ?>">
                                        <img src="<?php echo htmlspecialchars($rel['images'][0]); ?>"
                                            alt="<?php echo htmlspecialchars($rel['title']); ?>">
                                    </a>
                                    <span class="rht-card-duration">
                                        <i class="bi bi-clock"></i> <?php echo (int) $rel['durationDays']; ?>D /
                                        <?php echo (int) $rel['durationNights']; ?>N
                                    </span>
                                </div>
                                <div class="rht-card-body">
                                    <div class="rht-card-meta">
                                        <span class="rht-card-dest"><i class="bi bi-geo-alt-fill"></i>
                                            <?php echo htmlspecialchars($rel['destination']); ?></span>
                                        <span class="rht-card-rating"><i class="bi bi-star-fill"></i>
                                            <?php echo number_format($rel['rating'], 1); ?></span>
                                    </div>
                                    <h3 class="rht-card-title">
                                        <a
                                            href="package-details.php?slug=<?php echo urlencode($rel['slug']); ?>"><?php echo htmlspecialchars($rel['title']); ?></a>
                                    </h3>
                                    <div class="rht-card-footer">
                                        <div class="rht-card-price">
                                            <small>Starting from</small>
                                            <div class="price-row">
                                                <strong>&#8377;<?php echo number_format($rel['price']); ?></strong>
                                            </div>
                                        </div>
                                        <a href="package-details.php?slug=<?php echo urlencode($rel['slug']); ?>"
                                            class="primary-btn1 rht-btn-sm">
                                            <span>View Details</span>
                                            <span>View Details</span>
                                        </a>
                                    </div>
                                </div>
                            </article>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>
<!-- Package Detail Section End -->

<script>
    (function () {
        const mainImg = document.getElementById('rhtGalleryMain');
        document.querySelectorAll('.rht-thumb-btn').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const src = btn.getAttribute('data-src');
                if (mainImg && src) mainImg.src = src;
                document.querySelectorAll('.rht-thumb-btn').forEach(function (b) { b.classList.remove('active'); });
                btn.classList.add('active');
            });
        });

        const form = document.getElementById('rhtEnquiryForm');
        const successBox = document.getElementById('rhtEnquirySuccess');
        if (form && successBox) {
            const elPkg = form.querySelector('input[name="package"]');
            const elName = document.getElementById('enqName');
            const elEmail = document.getElementById('enqEmail');
            const elPhone = document.getElementById('enqPhone');
            const elDate = document.getElementById('enqDate');
            const elTravellers = document.getElementById('enqTravellers');
            const elMessage = document.getElementById('enqMessage');

            function setError(el, msg) {
                const errEl = form.querySelector('[data-error-for="' + el.id + '"]');
                if (msg) {
                    el.classList.add('is-invalid');
                    if (errEl) errEl.textContent = msg;
                } else {
                    el.classList.remove('is-invalid');
                    if (errEl) errEl.textContent = '';
                }
            }

            function validateEnquiry() {
                let firstInvalid = null;
                const nameVal = elName.value.trim();
                const emailVal = elEmail.value.trim();
                const phoneDigits = elPhone.value.replace(/[\s\-()+]/g, '');
                const dateVal = elDate.value.trim();
                const travellersVal = parseInt(elTravellers.value, 10);
                const msgVal = elMessage.value.trim();
                const todayStr = new Date().toISOString().split('T')[0];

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

                const isValidPhone = /^[6-9]\d{9}$/.test(phoneDigits);

                if (!isValidPhone) {
                    setError(elPhone, 'Please enter a valid 10-digit Indian mobile number.');
                    firstInvalid = firstInvalid || elPhone;
                } else {
                    setError(elPhone, '');
                }

                if (!dateVal) {
                    setError(elDate, 'Please select a travel date.');
                    firstInvalid = firstInvalid || elDate;
                } else if (dateVal < todayStr) {
                    setError(elDate, 'Travel date cannot be in the past.');
                    firstInvalid = firstInvalid || elDate;
                } else {
                    setError(elDate, '');
                }

                if (isNaN(travellersVal) || travellersVal < 1 || travellersVal > 50) {
                    setError(elTravellers, 'Enter 1 to 50 travellers.');
                    firstInvalid = firstInvalid || elTravellers;
                } else {
                    setError(elTravellers, '');
                }

                if (msgVal.length > 0 && msgVal.length < 5) {
                    setError(elMessage, 'Message must be at least 5 characters if provided.');
                    firstInvalid = firstInvalid || elMessage;
                } else {
                    setError(elMessage, '');
                }

                return firstInvalid;
            }

            [elName, elEmail, elPhone, elDate, elTravellers, elMessage].forEach(function (el) {
                el.addEventListener('input', function () { setError(el, ''); });
                el.addEventListener('change', function () { setError(el, ''); });
            });

            form.addEventListener('submit', function (e) {
                e.preventDefault();
                successBox.classList.add('d-none');

                const firstInvalid = validateEnquiry();
                if (firstInvalid) {
                    firstInvalid.focus();
                    return;
                }

                const lines = [
                    'Hello Retro Holiday Trip, I would like a free quote for:',
                    '',
                    'Package: ' + (elPkg ? elPkg.value.trim() : ''),
                    'Name: ' + elName.value.trim(),
                    'Email: ' + elEmail.value.trim(),
                    'Phone: ' + elPhone.value.trim(),
                    'Travel Date: ' + elDate.value.trim(),
                    'Travellers: ' + elTravellers.value.trim()
                ];
                if (elMessage.value.trim()) {
                    lines.push('Special Request: ' + elMessage.value.trim());
                }

                const whatsappUrl = 'https://wa.me/917665333000?text=' + encodeURIComponent(lines.join('\n'));
                window.open(whatsappUrl, '_blank', 'noopener,noreferrer');
                successBox.classList.remove('d-none');
            });
        }
    })();
</script>

<?php
$content = ob_get_clean();
require 'layout.php';
?>