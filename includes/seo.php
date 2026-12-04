<?php
/**
 * Dynamic SEO Helper for Retro Holiday Trip
 * Computes base URL, canonical URLs, Open Graph, Twitter Cards, and JSON-LD schema.
 */

if (!function_exists('rhtGetBaseUrl')) {
    function rhtGetBaseUrl(): string
    {
        $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
            || (isset($_SERVER['SERVER_PORT']) && (int)$_SERVER['SERVER_PORT'] === 443);
        $scheme = $isHttps ? 'https' : 'http';
        $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
        $scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/'));
        $basePath = rtrim($scriptDir, '/');
        return $scheme . '://' . $host . ($basePath !== '' ? $basePath : '');
    }
}

if (!function_exists('rhtAbsoluteUrl')) {
    function rhtAbsoluteUrl(string $path): string
    {
        if (preg_match('#^https?://#i', $path)) {
            return $path;
        }
        return rhtGetBaseUrl() . '/' . ltrim($path, '/');
    }
}

if (!function_exists('rhtRenderSeoTags')) {
    function rhtRenderSeoTags(array $seo = []): void
    {
        $siteName = 'Retro Holiday Trip';
        $defaultTitle = 'Retro Holiday Trip | Curated India Holiday Packages & Custom Tours';
        $defaultDesc = 'Discover handcrafted holiday packages across India with curated stays, private transfers, and 24/7 travel support from Retro Holiday Trip.';
        $defaultKeywords = 'Retro Holiday Trip, India tour packages, Rajasthan tours, Leh Ladakh, Kashmir, Kerala, Andaman, honeymoon packages, family holidays';
        $defaultImage = 'assets/img/logo/retro-logo.png';

        $title = trim((string)($seo['title'] ?? '')) ?: $defaultTitle;
        $description = trim((string)($seo['description'] ?? '')) ?: $defaultDesc;
        $keywords = trim((string)($seo['keywords'] ?? '')) ?: $defaultKeywords;
        $robots = trim((string)($seo['robots'] ?? '')) ?: 'index, follow';
        $ogType = trim((string)($seo['type'] ?? '')) ?: 'website';

        $currentPath = basename($_SERVER['SCRIPT_NAME'] ?? 'index.php');
        $canonicalPath = trim((string)($seo['canonical'] ?? '')) ?: $currentPath;
        $canonicalUrl = rhtAbsoluteUrl($canonicalPath);
        $imageUrl = rhtAbsoluteUrl(trim((string)($seo['image'] ?? '')) ?: $defaultImage);

        echo '<title>' . htmlspecialchars($title, ENT_QUOTES, 'UTF-8') . "</title>\n";
        echo '    <meta name="description" content="' . htmlspecialchars($description, ENT_QUOTES, 'UTF-8') . "\">\n";
        echo '    <meta name="keywords" content="' . htmlspecialchars($keywords, ENT_QUOTES, 'UTF-8') . "\">\n";
        echo '    <meta name="robots" content="' . htmlspecialchars($robots, ENT_QUOTES, 'UTF-8') . "\">\n";
        echo '    <link rel="canonical" href="' . htmlspecialchars($canonicalUrl, ENT_QUOTES, 'UTF-8') . "\">\n";

        // Open Graph
        echo '    <meta property="og:site_name" content="' . htmlspecialchars($siteName, ENT_QUOTES, 'UTF-8') . "\">\n";
        echo '    <meta property="og:type" content="' . htmlspecialchars($ogType, ENT_QUOTES, 'UTF-8') . "\">\n";
        echo '    <meta property="og:title" content="' . htmlspecialchars($title, ENT_QUOTES, 'UTF-8') . "\">\n";
        echo '    <meta property="og:description" content="' . htmlspecialchars($description, ENT_QUOTES, 'UTF-8') . "\">\n";
        echo '    <meta property="og:url" content="' . htmlspecialchars($canonicalUrl, ENT_QUOTES, 'UTF-8') . "\">\n";
        echo '    <meta property="og:image" content="' . htmlspecialchars($imageUrl, ENT_QUOTES, 'UTF-8') . "\">\n";

        // Twitter Card
        echo "    <meta name=\"twitter:card\" content=\"summary_large_image\">\n";
        echo '    <meta name="twitter:title" content="' . htmlspecialchars($title, ENT_QUOTES, 'UTF-8') . "\">\n";
        echo '    <meta name="twitter:description" content="' . htmlspecialchars($description, ENT_QUOTES, 'UTF-8') . "\">\n";
        echo '    <meta name="twitter:image" content="' . htmlspecialchars($imageUrl, ENT_QUOTES, 'UTF-8') . "\">\n";

        if (!empty($seo['schema']) && is_array($seo['schema'])) {
            $json = json_encode($seo['schema'], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
            if ($json !== false) {
                echo "    <script type=\"application/ld+json\">\n" . $json . "\n    </script>\n";
            }
        }
    }
}
