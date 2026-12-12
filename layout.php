<?php include_once __DIR__ . '/includes/seo.php'; ?>
<!doctype html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Dynamic SEO Meta Tags -->
    <?php rhtRenderSeoTags($seo ?? []); ?>

    <!-- Standard Favicon -->
    <link rel="icon" type="image/x-icon" href="assets/favicon/favicon.ico">
    <link rel="icon" type="image/png" sizes="16x16" href="assets/favicon/favicon-16x16.png">
    <link rel="icon" type="image/png" sizes="32x32" href="assets/favicon/favicon-32x32.png">
    <link rel="apple-touch-icon" sizes="180x180" href="assets/favicon/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="192x192" href="assets/favicon/android-chrome-192x192.png">
    <link rel="icon" type="image/png" sizes="512x512" href="assets/favicon/android-chrome-512x512.png">
    <link rel="manifest" href="assets/favicon/site.webmanifest">

    <!-- Bootstrap CSS -->
    <link href="assets/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icon CSS -->
    <link href="assets/css/bootstrap-icons.css" rel="stylesheet">
    <!-- Animate CSS -->
    <link href="assets/css/animate.min.css" rel="stylesheet">
    <!-- Nice Select CSS -->
    <link href="assets/css/nice-select.css" rel="stylesheet">
    <!-- Swiper slider CSS -->
    <link rel="stylesheet" href="assets/css/swiper-bundle.min.css">
    <!--  Style CSS  -->
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
</head>

<body class="tt-magic-cursor">
    <!-- <div id="magic-cursor">
        <div id="ball"></div>
    </div> -->

    <!-- Back To Top -->
    <div id="scroll-percentage">
        <span id="scroll-percentage-value">0%</span>
        <svg class="arrow" width="14" height="14" viewbox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
            <g>
                <path d="M7 1.55632L14 10.8896L0 10.8896L7 1.55632Z"></path>
            </g>
        </svg>
    </div>


    <?php require_once("includes/header.php") ?>
    <?= $content ?? ''; ?>
    <?php require_once('includes/footer.php') ?>

    <div class="floating-contact">
        <a href="https://wa.me/917665333000" class="floating-contact__link floating-contact__link--whatsapp"
            target="_blank" rel="noopener noreferrer" aria-label="Chat on WhatsApp">
            <i class="bi bi-whatsapp" aria-hidden="true"></i>
        </a>

        <a href="tel:+917665333000" class="floating-contact__link floating-contact__link--call"
            aria-label="Call Mahadev Travel Services">
            <i class="bi bi-telephone-fill" aria-hidden="true"></i>
        </a>
    </div>



    <!--  Main jQuery  -->
    <script src="assets/js/jquery-3.7.1.min.js"></script>
    <!-- Bootstrap JS -->
    <script src="assets/js/bootstrap.min.js"></script>
    <!-- Swiper slider JS -->
    <script src="assets/js/swiper-bundle.min.js"></script>
    <!-- Wow JS -->
    <script src="assets/js/wow.min.js"></script>
    <!-- Nice Select JS -->
    <script src="assets/js/jquery.nice-select.min.js"></script>
    <!-- Custom JS -->
    <script src="assets/js/custom.js"></script>
</body>

</html>