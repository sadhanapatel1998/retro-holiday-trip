<?php
ob_start();
include 'includes/data.php';
include 'includes/packages-data.php';
include_once 'includes/seo.php';

$seo = [
    'title' => 'Sitemap | Retro Holiday Trip',
    'description' => 'Browse all pages, India holiday destinations, travel themes, traveller categories, and tour packages on Retro Holiday Trip.',
    'keywords' => 'Retro Holiday Trip sitemap, India tour packages list, travel destinations directory',
    'canonical' => 'sitemap.php',
    'schema' => [
        '@context' => 'https://schema.org',
        '@type' => 'WebPage',
        'name' => 'Sitemap - Retro Holiday Trip',
        'url' => rhtAbsoluteUrl('sitemap.php'),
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
                    <h1>Sitemap</h1>
                    <ul class="breadcrumb-list">
                        <li><a href="index.php">Home</a></li>
                        <li>
                            <svg width="16" height="16" viewBox="0 0 16 16" xmlns="http://www.w3.org/2000/svg">
                                <path d="M6.18836 13.9101L13.8084 8.28506C13.8682 8.23644 13.9165 8.17508 13.9496 8.10545C13.9828 8.03582 14 7.95967 14 7.88256C14 7.80544 13.9828 7.72929 13.9496 7.65966C13.9165 7.59003 13.8682 7.52867 13.8084 7.48005L6.18836 1.85505C5.73036 1.68606 5.46586 1.81472 5.39486 2.24105L12.4934 7.48005C12.5532 7.52867 12.6015 7.59003 12.6346 7.65966C12.6678 7.72929 12.685 7.80544 12.685 7.88256C12.685 7.95967 12.6678 8.03582 12.6346 8.10545C12.6015 8.17508 12.5532 8.23644 12.4934 8.28506L5.39836 13.5216C5.40299 13.6112 5.43147 13.6979 5.48086 13.7729C5.53024 13.8478 5.59874 13.9082 5.67927 13.9478C5.7598 13.9874 5.84945 14.0048 5.93895 13.9981C6.02844 13.9915 6.11455 13.9611 6.18836 13.9101ZM3.18836 1.85555L5.05236 3.23106L6.18236 4.06505L10.8094 7.48005C10.8724 7.52653 10.9237 7.58716 10.959 7.65708C10.9943 7.72699 11.0127 7.80422 11.0127 7.88256C11.0127 7.96089 10.9943 8.03812 10.959 8.10803C10.9237 8.17795 10.8724 8.23858 10.8094 8.28506L6.18186 11.7001L5.05236 12.5341L3.18886 13.9091L3.18786 13.9101C3.09786 13.9725 2.98997 14.0039 2.88052 13.9996C2.77106 13.9953 2.666 13.9554 2.58123 13.886C2.49647 13.8166 2.43663 13.7215 2.41076 13.615C2.38489 13.5086 2.3944 13.3966 2.43786 13.2961L4.96436 7.88256L2.43836 2.46906C2.40738 2.40285 2.39133 2.33065 2.39136 2.25756C2.39291 2.16566 2.41953 2.07594 2.46834 1.99807C2.51716 1.92021 2.58632 1.85715 2.66836 1.81573C2.7504 1.7743 2.84219 1.75606 2.93384 1.76299C3.02548 1.76992 3.11349 1.80226 3.18836 1.85555Z"></path>
                            </svg>
                            Sitemap
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Breadcrumb Section End -->

<section class="rht-sitemap-page mb-100">
    <div class="container">
        <div class="rht-category-banner mb-40">
            <div class="row align-items-center gy-3">
                <div class="col-lg-8">
                    <span class="rht-cat-badge"><i class="bi bi-diagram-3"></i> Site Directory</span>
                    <h2>Explore Retro Holiday Trip</h2>
                    <p class="mb-0">Quickly navigate all pages, curated Indian destinations, holiday themes, traveller categories, and tour packages.</p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <a href="sitemap.xml.php" class="primary-btn1 two" target="_blank" rel="noopener">
                        <span><i class="bi bi-filetype-xml"></i> View XML Sitemap</span>
                        <span><i class="bi bi-filetype-xml"></i> View XML Sitemap</span>
                    </a>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <!-- Main Pages -->
            <div class="col-lg-4 col-md-6">
                <div class="rht-detail-card h-100">
                    <h3 class="rht-section-sub"><i class="bi bi-compass"></i> Main Pages</h3>
                    <ul class="rht-sitemap-list">
                        <li><a href="index.php"><i class="bi bi-chevron-right"></i> Home</a></li>
                        <li><a href="about.php"><i class="bi bi-chevron-right"></i> About Us</a></li>
                        <li><a href="tours.php"><i class="bi bi-chevron-right"></i> All Tour Packages</a></li>
                        <li><a href="blogs.php"><i class="bi bi-chevron-right"></i> Travel Blog</a></li>
                        <li><a href="contact.php"><i class="bi bi-chevron-right"></i> Contact Us</a></li>
                        <li><a href="sitemap.php"><i class="bi bi-chevron-right"></i> Sitemap</a></li>
                    </ul>
                </div>
            </div>

            <!-- Destinations -->
            <div class="col-lg-4 col-md-6">
                <div class="rht-detail-card h-100">
                    <h3 class="rht-section-sub"><i class="bi bi-geo-alt-fill"></i> Destinations</h3>
                    <ul class="rht-sitemap-list">
                        <?php foreach ($destinationCategories as $slug => $cat): ?>
                            <li>
                                <a href="tours.php?destination=<?php echo urlencode($slug); ?>">
                                    <i class="bi bi-chevron-right"></i> <?php echo htmlspecialchars($cat['name']); ?> Tour Packages
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>

            <!-- Themes & Traveller Types -->
            <div class="col-lg-4 col-md-12">
                <div class="rht-detail-card h-100">
                    <h3 class="rht-section-sub"><i class="bi bi-stars"></i> Holiday Themes &amp; Travellers</h3>
                    <ul class="rht-sitemap-list mb-4">
                        <?php foreach ($themeCategories as $slug => $cat): ?>
                            <li>
                                <a href="tours.php?theme=<?php echo urlencode($slug); ?>">
                                    <i class="bi bi-chevron-right"></i> <?php echo htmlspecialchars($cat['name']); ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                    <h3 class="rht-section-sub"><i class="bi bi-people-fill"></i> By Traveller Type</h3>
                    <ul class="rht-sitemap-list">
                        <?php foreach ($travellerCategories as $slug => $cat): ?>
                            <li>
                                <a href="tours.php?traveller=<?php echo urlencode($slug); ?>">
                                    <i class="bi bi-chevron-right"></i> <?php echo htmlspecialchars($cat['name']); ?> Holidays
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>

            <!-- All Tour Packages -->
            <div class="col-12">
                <div class="rht-detail-card">
                    <h3 class="rht-section-sub"><i class="bi bi-suitcase-lg-fill"></i> All Tour Packages (<?php echo count($tourPackages); ?>)</h3>
                    <div class="row g-3">
                        <?php foreach ($tourPackages as $pkg): ?>
                            <div class="col-lg-4 col-md-6">
                                <a href="package-details.php?slug=<?php echo urlencode($pkg['slug']); ?>" class="rht-sitemap-pkg-link">
                                    <strong><?php echo htmlspecialchars($pkg['title']); ?></strong>
                                    <span><?php echo htmlspecialchars($pkg['destination']); ?> &bull; <?php echo (int)$pkg['durationDays']; ?>D / <?php echo (int)$pkg['durationNights']; ?>N &bull; &#8377;<?php echo number_format($pkg['price']); ?></span>
                                </a>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php
$content = ob_get_clean();
require 'layout.php';
?>
