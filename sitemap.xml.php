<?php
include 'includes/packages-data.php';
include_once 'includes/seo.php';

header('Content-Type: application/xml; charset=utf-8');

$today = date('Y-m-d');
$urls = [
    ['loc' => rhtAbsoluteUrl('index.php'), 'priority' => '1.0', 'changefreq' => 'weekly'],
    ['loc' => rhtAbsoluteUrl('about.php'), 'priority' => '0.8', 'changefreq' => 'monthly'],
    ['loc' => rhtAbsoluteUrl('tours.php'), 'priority' => '0.9', 'changefreq' => 'weekly'],
    ['loc' => rhtAbsoluteUrl('cab-booking.php'), 'priority' => '0.85', 'changefreq' => 'monthly'],
    ['loc' => rhtAbsoluteUrl('blogs.php'), 'priority' => '0.8', 'changefreq' => 'weekly'],
    ['loc' => rhtAbsoluteUrl('contact.php'), 'priority' => '0.8', 'changefreq' => 'monthly'],
    ['loc' => rhtAbsoluteUrl('refund-policy.php'), 'priority' => '0.6', 'changefreq' => 'yearly'],
];

foreach ($destinationCategories as $slug => $cat) {
    $urls[] = [
        'loc' => rhtAbsoluteUrl('tours.php?destination=' . urlencode($slug)),
        'priority' => '0.8',
        'changefreq' => 'weekly',
    ];
}

foreach ($themeCategories as $slug => $cat) {
    $urls[] = [
        'loc' => rhtAbsoluteUrl('tours.php?theme=' . urlencode($slug)),
        'priority' => '0.8',
        'changefreq' => 'weekly',
    ];
}

foreach ($travellerCategories as $slug => $cat) {
    $urls[] = [
        'loc' => rhtAbsoluteUrl('tours.php?traveller=' . urlencode($slug)),
        'priority' => '0.7',
        'changefreq' => 'weekly',
    ];
}

foreach ($tourPackages as $pkg) {
    $urls[] = [
        'loc' => rhtAbsoluteUrl('package-details.php?slug=' . urlencode($pkg['slug'])),
        'priority' => '0.9',
        'changefreq' => 'weekly',
    ];
}

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
<?php foreach ($urls as $item): ?>
    <url>
        <loc><?php echo htmlspecialchars($item['loc'], ENT_QUOTES, 'UTF-8'); ?></loc>
        <lastmod><?php echo $today; ?></lastmod>
        <changefreq><?php echo $item['changefreq']; ?></changefreq>
        <priority><?php echo $item['priority']; ?></priority>
    </url>
<?php endforeach; ?>
</urlset>
