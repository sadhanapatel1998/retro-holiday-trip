<?php
ob_start();
include 'includes/data.php';
include 'includes/packages-data.php';

$activeDestination = trim((string)($_GET['destination'] ?? ''));
$activeTheme = trim((string)($_GET['theme'] ?? ''));
$activeTraveller = trim((string)($_GET['traveller'] ?? ''));
$activeMinPrice = isset($_GET['min_price']) && $_GET['min_price'] !== '' ? (int)$_GET['min_price'] : 10000;
$activeMaxPrice = isset($_GET['max_price']) && $_GET['max_price'] !== '' ? (int)$_GET['max_price'] : 35000;
$activeNights = trim((string)($_GET['nights'] ?? ''));
$activeSort = trim((string)($_GET['sort'] ?? 'recommended'));

// Determine dynamic heading & description
$pageHeading = 'All Tour Packages';
$pageDescription = 'Explore handcrafted holiday packages across India with curated stays, private transfers, and 24/7 travel support from Retro Holiday Trip.';
$breadcrumbCurrent = 'Tour Packages';

if ($activeDestination !== '' && isset($destinationCategories[$activeDestination])) {
    $cat = $destinationCategories[$activeDestination];
    $pageHeading = $cat['name'] . ' Tour Packages';
    $pageDescription = $cat['description'];
    $breadcrumbCurrent = $cat['name'];
} elseif ($activeTheme !== '' && isset($themeCategories[$activeTheme])) {
    $cat = $themeCategories[$activeTheme];
    $pageHeading = $cat['name'];
    $pageDescription = $cat['description'];
    $breadcrumbCurrent = $cat['name'];
} elseif ($activeTraveller !== '' && isset($travellerCategories[$activeTraveller])) {
    $cat = $travellerCategories[$activeTraveller];
    $pageHeading = $cat['name'] . ' Tour Packages';
    $pageDescription = $cat['description'];
    $breadcrumbCurrent = $cat['name'];
}

$initialFilters = [
    'destination' => $activeDestination,
    'theme' => $activeTheme,
    'traveller' => $activeTraveller,
    'min_price' => isset($_GET['min_price']) && $_GET['min_price'] !== '' ? $activeMinPrice : '',
    'max_price' => isset($_GET['max_price']) && $_GET['max_price'] !== '' ? $activeMaxPrice : '',
    'nights' => $activeNights,
    'sort' => $activeSort,
];

$filteredPackages = getFilteredPackages($tourPackages, $initialFilters);
$totalPackages = count($filteredPackages);

include_once 'includes/seo.php';
$seoImage = 'assets/img/destination/rajasthan.jpg';
$seoCanonical = 'tours.php';
$seoKeywords = 'India tour packages, holiday packages, ' . $pageHeading;

if ($activeDestination !== '' && isset($destinationCategories[$activeDestination])) {
    $seoImage = $destinationCategories[$activeDestination]['image'];
    $seoCanonical = 'tours.php?destination=' . urlencode($activeDestination);
    $seoKeywords = $destinationCategories[$activeDestination]['name'] . ' tour packages, ' . $destinationCategories[$activeDestination]['name'] . ' holidays, Retro Holiday Trip';
} elseif ($activeTheme !== '' && isset($themeCategories[$activeTheme])) {
    $seoCanonical = 'tours.php?theme=' . urlencode($activeTheme);
    $seoKeywords = $themeCategories[$activeTheme]['name'] . ', India theme tours, Retro Holiday Trip';
} elseif ($activeTraveller !== '' && isset($travellerCategories[$activeTraveller])) {
    $seoCanonical = 'tours.php?traveller=' . urlencode($activeTraveller);
    $seoKeywords = $travellerCategories[$activeTraveller]['name'] . ' tour packages, Retro Holiday Trip';
}

$seo = [
    'title' => $pageHeading . ' | Retro Holiday Trip',
    'description' => $pageDescription,
    'keywords' => $seoKeywords,
    'canonical' => $seoCanonical,
    'image' => $seoImage,
    'schema' => [
        '@context' => 'https://schema.org',
        '@type' => 'CollectionPage',
        'name' => $pageHeading,
        'description' => $pageDescription,
        'url' => rhtAbsoluteUrl($seoCanonical),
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
                    <h1 id="rht-listing-heading"><?php echo htmlspecialchars($pageHeading); ?></h1>
                    <ul class="breadcrumb-list">
                        <li><a href="index.php">Home</a></li>
                        <li>
                            <svg width="16" height="16" viewBox="0 0 16 16" xmlns="http://www.w3.org/2000/svg">
                                <path d="M6.18836 13.9101L13.8084 8.28506C13.8682 8.23644 13.9165 8.17508 13.9496 8.10545C13.9828 8.03582 14 7.95967 14 7.88256C14 7.80544 13.9828 7.72929 13.9496 7.65966C13.9165 7.59003 13.8682 7.52867 13.8084 7.48005L6.18836 1.85505C5.73036 1.68606 5.46586 1.81472 5.39486 2.24105L12.4934 7.48005C12.5532 7.52867 12.6015 7.59003 12.6346 7.65966C12.6678 7.72929 12.685 7.80544 12.685 7.88256C12.685 7.95967 12.6678 8.03582 12.6346 8.10545C12.6015 8.17508 12.5532 8.23644 12.4934 8.28506L5.39836 13.5216C5.40299 13.6112 5.43147 13.6979 5.48086 13.7729C5.53024 13.8478 5.59874 13.9082 5.67927 13.9478C5.7598 13.9874 5.84945 14.0048 5.93895 13.9981C6.02844 13.9915 6.11455 13.9611 6.18836 13.9101ZM3.18836 1.85555L5.05236 3.23106L6.18236 4.06505L10.8094 7.48005C10.8724 7.52653 10.9237 7.58716 10.959 7.65708C10.9943 7.72699 11.0127 7.80422 11.0127 7.88256C11.0127 7.96089 10.9943 8.03812 10.959 8.10803C10.9237 8.17795 10.8724 8.23858 10.8094 8.28506L6.18186 11.7001L5.05236 12.5341L3.18886 13.9091L3.18786 13.9101C3.09786 13.9725 2.98997 14.0039 2.88052 13.9996C2.77106 13.9953 2.666 13.9554 2.58123 13.886C2.49647 13.8166 2.43663 13.7215 2.41076 13.615C2.38489 13.5086 2.3944 13.3966 2.43786 13.2961L4.96436 7.88256L2.43836 2.46906C2.40738 2.40285 2.39133 2.33065 2.39136 2.25756C2.39291 2.16566 2.41953 2.07594 2.46834 1.99807C2.51716 1.92021 2.58632 1.85715 2.66836 1.81573C2.7504 1.7743 2.84219 1.75606 2.93384 1.76299C3.02548 1.76992 3.11349 1.80226 3.18836 1.85555Z"></path>
                            </svg>
                            <a href="tours.php">Tour Packages</a>
                        </li>
                        <?php if ($breadcrumbCurrent !== 'Tour Packages'): ?>
                        <li>
                            <svg width="16" height="16" viewBox="0 0 16 16" xmlns="http://www.w3.org/2000/svg">
                                <path d="M6.18836 13.9101L13.8084 8.28506C13.8682 8.23644 13.9165 8.17508 13.9496 8.10545C13.9828 8.03582 14 7.95967 14 7.88256C14 7.80544 13.9828 7.72929 13.9496 7.65966C13.9165 7.59003 13.8682 7.52867 13.8084 7.48005L6.18836 1.85505C5.73036 1.68606 5.46586 1.81472 5.39486 2.24105L12.4934 7.48005C12.5532 7.52867 12.6015 7.59003 12.6346 7.65966C12.6678 7.72929 12.685 7.80544 12.685 7.88256C12.685 7.95967 12.6678 8.03582 12.6346 8.10545C12.6015 8.17508 12.5532 8.23644 12.4934 8.28506L5.39836 13.5216C5.40299 13.6112 5.43147 13.6979 5.48086 13.7729C5.53024 13.8478 5.59874 13.9082 5.67927 13.9478C5.7598 13.9874 5.84945 14.0048 5.93895 13.9981C6.02844 13.9915 6.11455 13.9611 6.18836 13.9101ZM3.18836 1.85555L5.05236 3.23106L6.18236 4.06505L10.8094 7.48005C10.8724 7.52653 10.9237 7.58716 10.959 7.65708C10.9943 7.72699 11.0127 7.80422 11.0127 7.88256C11.0127 7.96089 10.9943 8.03812 10.959 8.10803C10.9237 8.17795 10.8724 8.23858 10.8094 8.28506L6.18186 11.7001L5.05236 12.5341L3.18886 13.9091L3.18786 13.9101C3.09786 13.9725 2.98997 14.0039 2.88052 13.9996C2.77106 13.9953 2.666 13.9554 2.58123 13.886C2.49647 13.8166 2.43663 13.7215 2.41076 13.615C2.38489 13.5086 2.3944 13.3966 2.43786 13.2961L4.96436 7.88256L2.43836 2.46906C2.40738 2.40285 2.39133 2.33065 2.39136 2.25756C2.39291 2.16566 2.41953 2.07594 2.46834 1.99807C2.51716 1.92021 2.58632 1.85715 2.66836 1.81573C2.7504 1.7743 2.84219 1.75606 2.93384 1.76299C3.02548 1.76992 3.11349 1.80226 3.18836 1.85555Z"></path>
                            </svg>
                            <span id="rht-breadcrumb-current"><?php echo htmlspecialchars($breadcrumbCurrent); ?></span>
                        </li>
                        <?php else: ?>
                        <li id="rht-breadcrumb-extra" style="display:none;">
                            <svg width="16" height="16" viewBox="0 0 16 16" xmlns="http://www.w3.org/2000/svg">
                                <path d="M6.18836 13.9101L13.8084 8.28506C13.8682 8.23644 13.9165 8.17508 13.9496 8.10545C13.9828 8.03582 14 7.95967 14 7.88256C14 7.80544 13.9828 7.72929 13.9496 7.65966C13.9165 7.59003 13.8682 7.52867 13.8084 7.48005L6.18836 1.85505C5.73036 1.68606 5.46586 1.81472 5.39486 2.24105L12.4934 7.48005C12.5532 7.52867 12.6015 7.59003 12.6346 7.65966C12.6678 7.72929 12.685 7.80544 12.685 7.88256C12.685 7.95967 12.6678 8.03582 12.6346 8.10545C12.6015 8.17508 12.5532 8.23644 12.4934 8.28506L5.39836 13.5216C5.40299 13.6112 5.43147 13.6979 5.48086 13.7729C5.53024 13.8478 5.59874 13.9082 5.67927 13.9478C5.7598 13.9874 5.84945 14.0048 5.93895 13.9981C6.02844 13.9915 6.11455 13.9611 6.18836 13.9101ZM3.18836 1.85555L5.05236 3.23106L6.18236 4.06505L10.8094 7.48005C10.8724 7.52653 10.9237 7.58716 10.959 7.65708C10.9943 7.72699 11.0127 7.80422 11.0127 7.88256C11.0127 7.96089 10.9943 8.03812 10.959 8.10803C10.9237 8.17795 10.8724 8.23858 10.8094 8.28506L6.18186 11.7001L5.05236 12.5341L3.18886 13.9091L3.18786 13.9101C3.09786 13.9725 2.98997 14.0039 2.88052 13.9996C2.77106 13.9953 2.666 13.9554 2.58123 13.886C2.49647 13.8166 2.43663 13.7215 2.41076 13.615C2.38489 13.5086 2.3944 13.3966 2.43786 13.2961L4.96436 7.88256L2.43836 2.46906C2.40738 2.40285 2.39133 2.33065 2.39136 2.25756C2.39291 2.16566 2.41953 2.07594 2.46834 1.99807C2.51716 1.92021 2.58632 1.85715 2.66836 1.81573C2.7504 1.7743 2.84219 1.75606 2.93384 1.76299C3.02548 1.76992 3.11349 1.80226 3.18836 1.85555Z"></path>
                            </svg>
                            <span id="rht-breadcrumb-current"></span>
                        </li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Breadcrumb Section End -->

<!-- Tour Listing Page Start -->
<section class="rht-tours-page mb-100">
    <div class="container">
        <!-- Intro & Summary Bar -->
        <div class="rht-category-banner mb-40">
            <div class="row align-items-center gy-3">
                <div class="col-lg-8">
                    <span class="rht-cat-badge"><i class="bi bi-compass"></i> Curated India Holidays</span>
                    <h2 id="rht-cat-title"><?php echo htmlspecialchars($pageHeading); ?></h2>
                    <p id="rht-cat-desc" class="mb-0"><?php echo htmlspecialchars($pageDescription); ?></p>
                    <!-- <div class="rht-banner-highlights">
                        <span><i class="bi bi-patch-check-fill"></i> Handpicked Stays</span>
                        <span><i class="bi bi-car-front-fill"></i> Private Transfers</span>
                        <span><i class="bi bi-headset"></i> 24/7 Travel Support</span>
                    </div> -->
                </div>
                <div class="col-lg-4 text-lg-end">
                    <div class="rht-total-pill">
                        <strong id="rht-package-count"><?php echo $totalPackages; ?></strong>
                        <span>Packages Available</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <!-- Sidebar Filters -->
            <div class="col-lg-3">
                <div class="rht-filter-backdrop d-lg-none" id="rhtFilterBackdrop"></div>
                <aside class="rht-filter-sidebar" id="rhtFilterSidebar" aria-label="Filter Packages">
                    <div class="rht-drawer-handle d-lg-none" aria-hidden="true"></div>
                    <div class="rht-filter-header">
                        <h4><i class="bi bi-sliders"></i> Filter Packages</h4>
                        <div class="d-flex align-items-center gap-3">
                            <button type="button" id="rhtClearFilters" class="rht-clear-btn">Clear All</button>
                            <button type="button" id="rhtMobileFilterClose" class="rht-drawer-close d-lg-none" aria-label="Close filters">
                                <i class="bi bi-x-lg"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Destination Filter -->
                    <div class="rht-filter-group">
                        <label class="rht-filter-label" for="filterDestination">Destination</label>
                        <select id="filterDestination" class="form-select rht-select">
                            <option value="">All Destinations</option>
                            <?php foreach ($destinationCategories as $slug => $cat): ?>
                                <option value="<?php echo htmlspecialchars($slug); ?>" <?php echo $activeDestination === $slug ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($cat['name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Theme Filter -->
                    <div class="rht-filter-group">
                        <label class="rht-filter-label" for="filterTheme">Holiday Theme</label>
                        <select id="filterTheme" class="form-select rht-select">
                            <option value="">All Themes</option>
                            <?php foreach ($themeCategories as $slug => $cat): ?>
                                <option value="<?php echo htmlspecialchars($slug); ?>" <?php echo $activeTheme === $slug ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($cat['name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Traveller Type Filter -->
                    <div class="rht-filter-group">
                        <label class="rht-filter-label" for="filterTraveller">Who is Travelling?</label>
                        <select id="filterTraveller" class="form-select rht-select">
                            <option value="">All Travellers</option>
                            <?php foreach ($travellerCategories as $slug => $cat): ?>
                                <option value="<?php echo htmlspecialchars($slug); ?>" <?php echo $activeTraveller === $slug ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($cat['name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Price Range Filter -->
                    <div class="rht-filter-group">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <label class="rht-filter-label mb-0" for="filterMaxPrice">Max Budget (Per Person)</label>
                            <span class="rht-price-readout" id="priceReadout">Up to &#8377;<?php echo number_format($activeMaxPrice); ?></span>
                        </div>
                        <input type="range" class="form-range rht-range" id="filterMaxPrice" min="10000" max="35000" step="500"
                            value="<?php echo (int)$activeMaxPrice; ?>">
                        <div class="d-flex justify-content-between text-muted small mt-1">
                            <span>&#8377;10,000</span>
                            <span>&#8377;35,000</span>
                        </div>
                    </div>

                    <!-- Duration (Nights) Filter -->
                    <div class="rht-filter-group mb-0">
                        <span class="rht-filter-label">Duration (Nights)</span>
                        <div class="rht-nights-list">
                            <?php
                            $nightsOptions = [
                                '' => 'Any Duration',
                                '1-3' => '1 – 3 Nights',
                                '4-5' => '4 – 5 Nights',
                                '6-7' => '6 – 7 Nights',
                                '8+' => '8+ Nights',
                            ];
                            foreach ($nightsOptions as $val => $label):
                            ?>
                            <label class="rht-radio-pill">
                                <input type="radio" name="filterNights" value="<?php echo htmlspecialchars($val); ?>"
                                    <?php echo $activeNights === $val ? 'checked' : ''; ?>>
                                <span><?php echo htmlspecialchars($label); ?></span>
                            </label>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div class="rht-filter-mobile-actions d-lg-none">
                        <button type="button" id="rhtMobileFilterCancel" class="rht-mobile-cancel-btn">Cancel</button>
                        <button type="button" id="rhtMobileFilterApply" class="rht-mobile-apply-btn">Show Results</button>
                    </div>
                </aside>
            </div>

            <!-- Main Packages Grid -->
            <div class="col-lg-9">
                <!-- Toolbar: Active Filter Chips + Sort By -->
                <div class="rht-listing-toolbar mb-4">
                    <button type="button" class="rht-mobile-filter-btn d-lg-none" id="rhtMobileFilterOpen">
                        <i class="bi bi-sliders"></i> Filters
                    </button>
                    <div class="rht-active-chips" id="rhtActiveChips"></div>
                    <div class="rht-sort-wrap">
                        <label for="sortPackages" class="me-2">Sort By:</label>
                        <select id="sortPackages" class="form-select rht-select-sm">
                            <option value="recommended" <?php echo $activeSort === 'recommended' ? 'selected' : ''; ?>>Recommended</option>
                            <option value="price_asc" <?php echo $activeSort === 'price_asc' ? 'selected' : ''; ?>>Price: Low to High</option>
                            <option value="price_desc" <?php echo $activeSort === 'price_desc' ? 'selected' : ''; ?>>Price: High to Low</option>
                            <option value="duration_asc" <?php echo $activeSort === 'duration_asc' ? 'selected' : ''; ?>>Duration: Short to Long</option>
                            <option value="duration_desc" <?php echo $activeSort === 'duration_desc' ? 'selected' : ''; ?>>Duration: Long to Short</option>
                        </select>
                    </div>
                </div>

                <!-- Package Cards Grid -->
                <div class="row g-4" id="rhtPackagesGrid">
                    <?php if ($totalPackages > 0): ?>
                        <?php foreach ($filteredPackages as $idx => $pkg): ?>
                            <?php $hiddenClass = $idx >= 6 ? 'd-none rht-extra-card' : ''; ?>
                            <div class="col-md-6 <?php echo $hiddenClass; ?>">
                                <article class="rht-package-card">
                                    <div class="rht-card-img-wrap">
                                        <a href="package-details.php?slug=<?php echo urlencode($pkg['slug']); ?>">
                                            <img src="<?php echo htmlspecialchars($pkg['images'][0]); ?>" alt="<?php echo htmlspecialchars($pkg['title']); ?>">
                                        </a>
                                        <?php if (!empty($pkg['badge'])): ?>
                                            <span class="rht-card-badge"><?php echo htmlspecialchars($pkg['badge']); ?></span>
                                        <?php endif; ?>
                                        <span class="rht-card-duration">
                                            <i class="bi bi-clock"></i> <?php echo (int)$pkg['durationDays']; ?> Days / <?php echo (int)$pkg['durationNights']; ?> Nights
                                        </span>
                                    </div>
                                    <div class="rht-card-body">
                                        <div class="rht-card-meta">
                                            <span class="rht-card-dest"><i class="bi bi-geo-alt-fill"></i> <?php echo htmlspecialchars($pkg['destination']); ?></span>
                                            <span class="rht-card-rating"><i class="bi bi-star-fill"></i> <?php echo number_format($pkg['rating'], 1); ?> (<?php echo (int)$pkg['reviewsCount']; ?>)</span>
                                        </div>
                                        <h3 class="rht-card-title">
                                            <a href="package-details.php?slug=<?php echo urlencode($pkg['slug']); ?>">
                                                <?php echo htmlspecialchars($pkg['title']); ?>
                                            </a>
                                        </h3>
                                        <p class="rht-card-desc"><?php echo htmlspecialchars($pkg['description']); ?></p>
                                        <ul class="rht-card-highlights">
                                            <?php foreach (array_slice($pkg['highlights'], 0, 2) as $hl): ?>
                                                <li><i class="bi bi-check2-circle"></i> <?php echo htmlspecialchars($hl); ?></li>
                                            <?php endforeach; ?>
                                        </ul>
                                        <div class="rht-card-footer">
                                            <div class="rht-card-price">
                                                <small>Starting from</small>
                                                <div class="price-row">
                                                    <strong>&#8377;<?php echo number_format($pkg['price']); ?></strong>
                                                    <?php if (!empty($pkg['originalPrice'])): ?>
                                                        <del>&#8377;<?php echo number_format($pkg['originalPrice']); ?></del>
                                                    <?php endif; ?>
                                                </div>
                                                <small>per person</small>
                                            </div>
                                            <div class="rht-card-actions">
                                                <a href="package-details.php?slug=<?php echo urlencode($pkg['slug']); ?>" class="primary-btn1 rht-btn-sm">
                                                    <span>View Details</span>
                                                    <span>View Details</span>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </article>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>

                <!-- Empty State -->
                <div id="rhtEmptyState" class="rht-empty-state <?php echo $totalPackages > 0 ? 'd-none' : ''; ?>">
                    <div class="empty-icon"><i class="bi bi-search"></i></div>
                    <h3>No Matching Tour Packages Found</h3>
                    <p>Try adjusting your budget, duration, or category filters to discover more handcrafted holidays.</p>
                    <button type="button" id="rhtEmptyReset" class="primary-btn1">
                        <span>Reset All Filters</span>
                        <span>Reset All Filters</span>
                    </button>
                </div>

                <!-- Load More -->
                <div class="text-center mt-5 <?php echo $totalPackages <= 6 ? 'd-none' : ''; ?>" id="rhtLoadMoreWrap">
                    <button type="button" id="rhtLoadMoreBtn" class="primary-btn1 two">
                        <span>Load More Packages</span>
                        <span>Load More Packages</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Tour Listing Page End -->

<script>
(function() {
    const ALL_PACKAGES = <?php echo json_encode($tourPackages, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE); ?>;
    const DEST_META = <?php echo json_encode($destinationCategories, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE); ?>;
    const THEME_META = <?php echo json_encode($themeCategories, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE); ?>;
    const TRAVELLER_META = <?php echo json_encode($travellerCategories, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE); ?>;

    const elDest = document.getElementById('filterDestination');
    const elTheme = document.getElementById('filterTheme');
    const elTraveller = document.getElementById('filterTraveller');
    const elMaxPrice = document.getElementById('filterMaxPrice');
    const elPriceReadout = document.getElementById('priceReadout');
    const elSort = document.getElementById('sortPackages');
    const elGrid = document.getElementById('rhtPackagesGrid');
    const elCount = document.getElementById('rht-package-count');
    const elHeading = document.getElementById('rht-listing-heading');
    const elCatTitle = document.getElementById('rht-cat-title');
    const elCatDesc = document.getElementById('rht-cat-desc');
    const elEmpty = document.getElementById('rhtEmptyState');
    const elLoadMoreWrap = document.getElementById('rhtLoadMoreWrap');
    const elLoadMoreBtn = document.getElementById('rhtLoadMoreBtn');
    const elChips = document.getElementById('rhtActiveChips');
    const elClearBtn = document.getElementById('rhtClearFilters');
    const elEmptyReset = document.getElementById('rhtEmptyReset');

    let visibleLimit = 6;

    window.addEventListener('load', function() {
        if (window.jQuery && window.jQuery.fn && window.jQuery.fn.niceSelect) {
            window.jQuery('.rht-tours-page select').niceSelect('destroy');
        }
    });

    function getNightsValue() {
        const checked = document.querySelector('input[name="filterNights"]:checked');
        return checked ? checked.value : '';
    }

    function setNightsValue(val) {
        const radio = document.querySelector('input[name="filterNights"][value="' + (val || '') + '"]');
        if (radio) radio.checked = true;
    }

    function escapeHtml(str) {
        return String(str).replace(/[&<>"']/g, function(m) {
            return ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' })[m];
        });
    }

    function formatINR(num) {
        return Number(num).toLocaleString('en-IN');
    }

    function getState() {
        return {
            destination: elDest.value,
            theme: elTheme.value,
            traveller: elTraveller.value,
            max_price: parseInt(elMaxPrice.value, 10),
            nights: getNightsValue(),
            sort: elSort.value
        };
    }

    function syncURL(state, push) {
        const params = new URLSearchParams();
        if (state.destination) params.set('destination', state.destination);
        if (state.theme) params.set('theme', state.theme);
        if (state.traveller) params.set('traveller', state.traveller);
        if (state.max_price && state.max_price < 35000) params.set('max_price', state.max_price);
        if (state.nights) params.set('nights', state.nights);
        if (state.sort && state.sort !== 'recommended') params.set('sort', state.sort);

        const qs = params.toString();
        const newUrl = window.location.pathname + (qs ? '?' + qs : '');
        if (push) {
            window.history.pushState(state, '', newUrl);
        } else {
            window.history.replaceState(state, '', newUrl);
        }
    }

    function updateHeaderMeta(state) {
        let heading = 'All Tour Packages';
        let desc = 'Explore handcrafted holiday packages across India with curated stays, private transfers, and 24/7 travel support from Retro Holiday Trip.';

        if (state.destination && DEST_META[state.destination]) {
            heading = DEST_META[state.destination].name + ' Tour Packages';
            desc = DEST_META[state.destination].description;
        } else if (state.theme && THEME_META[state.theme]) {
            heading = THEME_META[state.theme].name;
            desc = THEME_META[state.theme].description;
        } else if (state.traveller && TRAVELLER_META[state.traveller]) {
            heading = TRAVELLER_META[state.traveller].name + ' Tour Packages';
            desc = TRAVELLER_META[state.traveller].description;
        }

        elHeading.textContent = heading;
        elCatTitle.textContent = heading;
        elCatDesc.textContent = desc;
    }

    function renderChips(state) {
        const chips = [];
        if (state.destination && DEST_META[state.destination]) {
            chips.push({ key: 'destination', label: DEST_META[state.destination].name });
        }
        if (state.theme && THEME_META[state.theme]) {
            chips.push({ key: 'theme', label: THEME_META[state.theme].name });
        }
        if (state.traveller && TRAVELLER_META[state.traveller]) {
            chips.push({ key: 'traveller', label: TRAVELLER_META[state.traveller].name });
        }
        if (state.max_price < 35000) {
            chips.push({ key: 'max_price', label: 'Under ₹' + formatINR(state.max_price) });
        }
        if (state.nights) {
            chips.push({ key: 'nights', label: state.nights + ' Nights' });
        }

        elChips.innerHTML = chips.map(function(c) {
            return '<span class="rht-chip">' + escapeHtml(c.label) +
                ' <button type="button" data-clear="' + c.key + '" aria-label="Remove filter">&times;</button></span>';
        }).join('');
    }

    function renderPackages(pushHistory) {
        const state = getState();
        elPriceReadout.innerHTML = 'Up to &#8377;' + formatINR(state.max_price);

        let list = ALL_PACKAGES.filter(function(pkg) {
            if (state.destination && pkg.destinationSlug !== state.destination) return false;
            if (state.theme && !(pkg.themes || []).includes(state.theme)) return false;
            if (state.traveller && !(pkg.travellerTypes || []).includes(state.traveller)) return false;
            if (pkg.price > state.max_price) return false;
            if (state.nights) {
                const n = Number(pkg.durationNights);
                if (state.nights === '1-3' && (n < 1 || n > 3)) return false;
                if (state.nights === '4-5' && (n < 4 || n > 5)) return false;
                if (state.nights === '6-7' && (n < 6 || n > 7)) return false;
                if (state.nights === '8+' && n < 8) return false;
            }
            return true;
        });

        list.sort(function(a, b) {
            if (state.sort === 'price_asc') return a.price - b.price;
            if (state.sort === 'price_desc') return b.price - a.price;
            if (state.sort === 'duration_asc') return a.durationNights - b.durationNights;
            if (state.sort === 'duration_desc') return b.durationNights - a.durationNights;
            return a.id - b.id;
        });

        elCount.textContent = list.length;
        updateHeaderMeta(state);
        renderChips(state);
        syncURL(state, !!pushHistory);

        if (list.length === 0) {
            elGrid.innerHTML = '';
            elEmpty.classList.remove('d-none');
            elLoadMoreWrap.classList.add('d-none');
            return;
        }

        elEmpty.classList.add('d-none');
        const visibleItems = list.slice(0, visibleLimit);

        elGrid.innerHTML = visibleItems.map(function(pkg) {
            const detailUrl = 'package-details.php?slug=' + encodeURIComponent(pkg.slug);
            const hlHtml = (pkg.highlights || []).slice(0, 2).map(function(h) {
                return '<li><i class="bi bi-check2-circle"></i> ' + escapeHtml(h) + '</li>';
            }).join('');
            const badgeHtml = pkg.badge ? '<span class="rht-card-badge">' + escapeHtml(pkg.badge) + '</span>' : '';
            const origPriceHtml = pkg.originalPrice ? '<del>&#8377;' + formatINR(pkg.originalPrice) + '</del>' : '';

            return '<div class="col-md-6">' +
                '<article class="rht-package-card">' +
                    '<div class="rht-card-img-wrap">' +
                        '<a href="' + detailUrl + '"><img src="' + escapeHtml(pkg.images[0]) + '" alt="' + escapeHtml(pkg.title) + '"></a>' +
                        badgeHtml +
                        '<span class="rht-card-duration"><i class="bi bi-clock"></i> ' + pkg.durationDays + ' Days / ' + pkg.durationNights + ' Nights</span>' +
                    '</div>' +
                    '<div class="rht-card-body">' +
                        '<div class="rht-card-meta">' +
                            '<span class="rht-card-dest"><i class="bi bi-geo-alt-fill"></i> ' + escapeHtml(pkg.destination) + '</span>' +
                            '<span class="rht-card-rating"><i class="bi bi-star-fill"></i> ' + Number(pkg.rating).toFixed(1) + ' (' + pkg.reviewsCount + ')</span>' +
                        '</div>' +
                        '<h3 class="rht-card-title"><a href="' + detailUrl + '">' + escapeHtml(pkg.title) + '</a></h3>' +
                        '<p class="rht-card-desc">' + escapeHtml(pkg.description) + '</p>' +
                        '<ul class="rht-card-highlights">' + hlHtml + '</ul>' +
                        '<div class="rht-card-footer">' +
                            '<div class="rht-card-price">' +
                                '<small>Starting from</small>' +
                                '<div class="price-row"><strong>&#8377;' + formatINR(pkg.price) + '</strong>' + origPriceHtml + '</div>' +
                                '<small>per person</small>' +
                            '</div>' +
                            '<div class="rht-card-actions">' +
                                '<a href="' + detailUrl + '" class="primary-btn1 rht-btn-sm"><span>View Details</span><span>View Details</span></a>' +
                            '</div>' +
                        '</div>' +
                    '</div>' +
                '</article>' +
            '</div>';
        }).join('');

        if (list.length > visibleLimit) {
            elLoadMoreWrap.classList.remove('d-none');
        } else {
            elLoadMoreWrap.classList.add('d-none');
        }
    }

    function resetAllFilters() {
        elDest.value = '';
        elTheme.value = '';
        elTraveller.value = '';
        elMaxPrice.value = 35000;
        setNightsValue('');
        elSort.value = 'recommended';
        visibleLimit = 6;
        renderPackages(true);
    }

    [elDest, elTheme, elTraveller, elSort].forEach(function(el) {
        el.addEventListener('change', function() {
            visibleLimit = 6;
            renderPackages(true);
        });
    });

    elMaxPrice.addEventListener('input', function() {
        elPriceReadout.innerHTML = 'Up to &#8377;' + formatINR(elMaxPrice.value);
    });
    elMaxPrice.addEventListener('change', function() {
        visibleLimit = 6;
        renderPackages(true);
    });

    document.querySelectorAll('input[name="filterNights"]').forEach(function(radio) {
        radio.addEventListener('change', function() {
            visibleLimit = 6;
            renderPackages(true);
        });
    });

    elChips.addEventListener('click', function(e) {
        const btn = e.target.closest('button[data-clear]');
        if (!btn) return;
        const key = btn.getAttribute('data-clear');
        if (key === 'destination') elDest.value = '';
        if (key === 'theme') elTheme.value = '';
        if (key === 'traveller') elTraveller.value = '';
        if (key === 'max_price') elMaxPrice.value = 35000;
        if (key === 'nights') setNightsValue('');
        visibleLimit = 6;
        renderPackages(true);
    });

    elClearBtn.addEventListener('click', resetAllFilters);
    elEmptyReset.addEventListener('click', resetAllFilters);

    elLoadMoreBtn.addEventListener('click', function() {
        visibleLimit += 6;
        renderPackages(false);
    });

    window.addEventListener('popstate', function() {
        const params = new URLSearchParams(window.location.search);
        elDest.value = params.get('destination') || '';
        elTheme.value = params.get('theme') || '';
        elTraveller.value = params.get('traveller') || '';
        elMaxPrice.value = params.get('max_price') || 35000;
        setNightsValue(params.get('nights') || '');
        elSort.value = params.get('sort') || 'recommended';
        visibleLimit = 6;
        renderPackages(false);
    });

    renderChips(getState());

    // Mobile bottom-to-top offcanvas filter drawer
    const elSidebar = document.getElementById('rhtFilterSidebar');
    const elBackdrop = document.getElementById('rhtFilterBackdrop');
    const elOpenBtn = document.getElementById('rhtMobileFilterOpen');
    const elCloseBtn = document.getElementById('rhtMobileFilterClose');
    const elCancelBtn = document.getElementById('rhtMobileFilterCancel');
    const elApplyBtn = document.getElementById('rhtMobileFilterApply');
    let filterSnapshot = null;

    function openMobileFilters() {
        if (!elSidebar || !elBackdrop) return;
        filterSnapshot = getState();
        elSidebar.classList.add('is-open');
        elBackdrop.classList.add('is-open');
        document.body.classList.add('rht-filter-open');
    }

    function closeMobileFilters(restoreSnapshot) {
        if (!elSidebar || !elBackdrop) return;
        if (restoreSnapshot && filterSnapshot) {
            elDest.value = filterSnapshot.destination || '';
            elTheme.value = filterSnapshot.theme || '';
            elTraveller.value = filterSnapshot.traveller || '';
            elMaxPrice.value = filterSnapshot.max_price || 35000;
            setNightsValue(filterSnapshot.nights || '');
            if (window.jQuery && window.jQuery.fn.niceSelect) {
                window.jQuery([elDest, elTheme, elTraveller]).niceSelect('update');
            }
            visibleLimit = 6;
            renderPackages(true);
        }
        elSidebar.classList.remove('is-open');
        elBackdrop.classList.remove('is-open');
        document.body.classList.remove('rht-filter-open');
        filterSnapshot = null;
    }

    if (elOpenBtn) elOpenBtn.addEventListener('click', openMobileFilters);
    if (elCloseBtn) elCloseBtn.addEventListener('click', function() { closeMobileFilters(true); });
    if (elCancelBtn) elCancelBtn.addEventListener('click', function() { closeMobileFilters(true); });
    if (elBackdrop) elBackdrop.addEventListener('click', function() { closeMobileFilters(true); });
    if (elApplyBtn) elApplyBtn.addEventListener('click', function() { closeMobileFilters(false); });

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && elSidebar && elSidebar.classList.contains('is-open')) {
            closeMobileFilters(true);
        }
    });
})();
</script>

<?php
$content = ob_get_clean();
require 'layout.php';
?>
