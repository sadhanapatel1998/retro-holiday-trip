<?php
include_once('includes/data.php');
include_once 'seo.php';
?>

<!Doctype html>
<html class="no-js" lang="zxx">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title><?= htmlspecialchars($pageMeta['title']); ?></title>
    <meta name="description" content="<?= htmlspecialchars($pageMeta['description']); ?>">
    <meta name="keywords" content="<?= htmlspecialchars($pageMeta['keywords']); ?>">
    <meta name="robots" content="<?= htmlspecialchars($pageMeta['robots']); ?>">

    <!-- Canonical URL -->
    <link rel="canonical" href="<?= htmlspecialchars($canonicalUrl); ?>">

    <!-- Open Graph -->
    <meta property="og:type" content="website">
    <meta property="og:title" content="<?= htmlspecialchars($pageMeta['title']); ?>">
    <meta property="og:description" content="<?= htmlspecialchars($pageMeta['description']); ?>">
    <meta property="og:url" content="<?= htmlspecialchars($canonicalUrl); ?>">
    <meta property="og:site_name" content="HIH Designs">

    <!-- Standard Favicon -->
    <link rel="icon" type="image/x-icon" href="assets/img/favicon/favicon.ico">
    <link rel="icon" type="image/png" sizes="16x16" href="assets/img/favicon/favicon-16x16.png">
    <link rel="icon" type="image/png" sizes="32x32" href="assets/img/favicon/favicon-32x32.png">
    <link rel="apple-touch-icon" sizes="180x180" href="assets/img/favicon/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="192x192" href="assets/img/favicon/android-chrome-192x192.png">
    <link rel="icon" type="image/png" sizes="512x512" href="assets/img/favicon/android-chrome-512x512.png">
    <link rel="manifest" href="assets/img/favicon/site.webmanifest">

    <!-- Preconnect & Preload Critical Resources -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preload" as="image" href="assets/img/logo/logo.png">
    <?php if (($currentPage ?? '') === 'index.php'): ?>
    <link rel="preload" as="image" href="assets/img/hero/h3-img-1.png" fetchpriority="high">
    <link rel="preload" as="image" href="assets/img/hero/h3-bg-1.jpg" fetchpriority="high">
    <?php endif; ?>

    <!-- Google Fonts -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Roboto:wght@100;300;400;500;700;900&family=Teko:wght@300;400;500;600;700&display=swap">

    <!-- CSS here -->
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/all.min.css">
    <link rel="stylesheet" href="assets/css/nice-select.css">
    <link rel="stylesheet" href="assets/css/swiper.min.css">
    <link rel="stylesheet" href="assets/css/animate.css">
    <?php if (($currentPage ?? '') === 'projects.php'): ?>
    <link rel="stylesheet" href="assets/css/magnific-popup.css">
    <?php endif; ?>
    <link rel="stylesheet" href="assets/css/main.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body class="fd-home-3">
    <!-- preloader-start -->
    <!-- <div id="preloader">
        <div class="preloader-wrap">
            <div class="loading">
                <div class="icon-ani">
                    <img src="assets/img/preloader.gif" alt="Preloader">
                </div>
            </div>
        </div>
    </div> -->
    <!-- preloader-end -->

    <!-- <div class="fx-gap-16"></div> -->
    <?php require_once("includes/header.php") ?>
    <?= $content ?? ''; ?>
    <?php require_once('includes/footer.php') ?>
    <div class="fx-gap-12"></div>


    <!-- offcanvas-start -->
    <div class="txa-offcanvas-box offcanvas_box_active">
        <button class="txa-offcanvas-box-close offcanvas_box_close" aria-label="Close Menu">
          <i class="bi bi-x-lg"></i>
        </button>
        <div class="txa-offcanvas-box-container lenis lenis-smooth">
            <!-- Services -->
            <div class="txa-offcanvas-services-wrap d-lg-block d-none">
                <h5 class="txa-offcanvas-services-title fx-heading-1 fx-font-400">
                    Our Services:
                </h5>
                <ul class="txa-offcanvas-services">
                    <li>
                        <span class="offcanvas-slideup">
                            <a class="txa-offcanvas-services-item fx-heading-1 fx-font-400" href="porta-cabins.php">
                                <i class="fa-solid fa-arrow-right"></i>
                                Porta Cabins
                            </a>
                        </span>
                    </li>
                    <li>
                        <span class="offcanvas-slideup">
                            <a class="txa-offcanvas-services-item fx-heading-1 fx-font-400" href="pergolas.php">
                                <i class="fa-solid fa-arrow-right"></i>
                                Pergolas
                            </a>
                        </span>
                    </li>
                    <li>
                        <span class="offcanvas-slideup">
                            <a class="txa-offcanvas-services-item fx-heading-1 fx-font-400"
                                href="roof-metal-structures.php">
                                <i class="fa-solid fa-arrow-right"></i>
                                Roof Metal Structures
                            </a>
                        </span>
                    </li>
                    <li>
                        <span class="offcanvas-slideup">
                            <a class="txa-offcanvas-services-item fx-heading-1 fx-font-400" href="roof-metal-sheds.php">
                                <i class="fa-solid fa-arrow-right"></i>
                                Roof Metal Sheds
                            </a>
                        </span>
                    </li>
                    <li>
                        <span class="offcanvas-slideup">
                            <a class="txa-offcanvas-services-item fx-heading-1 fx-font-400" href="industrial-sheds.php">
                                <i class="fa-solid fa-arrow-right"></i>
                                Industrial Sheds
                            </a>
                        </span>
                    </li>
                    <li>
                        <span class="offcanvas-slideup">
                            <a class="txa-offcanvas-services-item fx-heading-1 fx-font-400" href="civil-works.php">
                                <i class="fa-solid fa-arrow-right"></i>
                                Civil Works
                            </a>
                        </span>
                    </li>
                </ul>
            </div>

            <!-- Mobile Menu -->
            <div class="mobile-menu-navigation d-lg-none d-block">
                <nav class="mobile-main-navigation clearfix ul-li">
                    <ul id="main-nav2" class="nav navbar-nav clearfix">
                        <li>
                            <a href="index.php">Home</a>
                        </li>
                        <li>
                            <a href="about.php">About Us</a>
                        </li>
                        <li class="dropdown">
                            <a href="services.php">Services</a>
                            <ul class="dropdown-menu clearfix">
                                <li>
                                    <a href="porta-cabins.php">Porta Cabins</a>
                                </li>
                                <li>
                                    <a href="pergolas.php">Pergolas</a>
                                </li>
                                <li>
                                    <a href="roof-metal-structures.php">Roof Metal Structures</a>
                                </li>
                                <li>
                                    <a href="roof-metal-sheds.php">Roof Metal Sheds</a>
                                </li>
                                <li>
                                    <a href="industrial-sheds.php">Industrial Sheds</a>
                                </li>
                                <li>
                                    <a href="civil-works.php">Civil Works</a>
                                </li>
                            </ul>
                        </li>
                        <li>
                            <a href="projects.php">Projects</a>
                        </li>
                        <li>
                            <a href="blog.php">Blog</a>
                        </li>
                        <li>
                            <a href="contact.php">Contact</a>
                        </li>
                    </ul>
                </nav>
            </div>

            <!-- Offcanvas Contact & Social -->
            <div class="txa-offcanvas-content">

                <!-- Quick Contact -->
                <div class="txa-offcanvas-content-box">

                    <h6 class="txa-offcanvas-content-box-title fx-heading-1 fx-font-400">
                        Quick Contact:
                    </h6>

                    <ul class="txa-offcanvas-contact">

                        <!-- Address -->
                        <li class="fx-heading-1 fix">
                            <span class="offcanvas-slideup">
                                <i class="fa-solid fa-location-dot"></i>
                                <?= htmlspecialchars($site['address']); ?>
                            </span>
                        </li>

                        <!-- Phone -->
                        <li class="fx-heading-1 fix">
                            <span class="offcanvas-slideup">
                                <a href="tel:<?= htmlspecialchars($site['phone_raw']); ?>">
                                    <i class="fa-solid fa-phone"></i>
                                    <?= htmlspecialchars($site['phone']); ?>
                                </a>
                            </span>
                        </li>

                        <!-- Email -->
                        <li class="fx-heading-1 fix">
                            <span class="offcanvas-slideup">
                                <a href="mailto:<?= htmlspecialchars($site['email']); ?>">
                                    <i class="fa-solid fa-envelope-open-text"></i>
                                    <?= htmlspecialchars($site['email']); ?>
                                </a>
                            </span>
                        </li>

                        <!-- Working Hours -->
                        <li class="fx-heading-1 fix">
                            <span class="offcanvas-slideup">
                                <i class="fa-regular fa-clock"></i>
                                <?= htmlspecialchars($site['hours']); ?>
                            </span>
                        </li>

                    </ul>
                </div>

                <!-- Social Media -->
                <div class="txa-offcanvas-content-box">

                    <h6 class="txa-offcanvas-content-box-title fx-heading-1 fx-font-400">
                        Connect With Us:
                    </h6>

                    <ul class="txa-offcanvas-social">

                        <li>
                            <span class="offcanvas-slideup">
                                <a href="contact.php" class="txa-offcanvas-social-item fx-heading-1 fx-font-500">
                                    <i class="fa-solid fa-envelope"></i>
                                    Get In Touch
                                </a>
                            </span>
                        </li>

                        <li>
                            <span class="offcanvas-slideup">
                                <a href="https://wa.me/<?= htmlspecialchars($site['phone_raw']); ?>" target="_blank"
                                    rel="noopener noreferrer"
                                    class="txa-offcanvas-social-item fx-heading-1 fx-font-500">
                                    <i class="fa-brands fa-whatsapp"></i>
                                    WhatsApp
                                </a>
                            </span>
                        </li>

                    </ul>

                </div>

            </div>
        </div>
    </div>
    <!-- offcanvas-end -->



    <div class="overlay"></div>
    <!-- JS here (deferred to prevent render blocking while preserving execution order) -->
    <script defer src="assets/js/jquery-3.7.1.min.js"></script>
    <script defer src="assets/js/bootstrap.bundle.min.js"></script>
    <script defer src="assets/js/swiper-bundle.min.js"></script>
    <script defer src="assets/js/wow.js"></script>
    <script defer src="assets/js/nice-select.min.js"></script>
    <script defer src="assets/js/marquee.min.js"></script>
    <?php if (($currentPage ?? '') === 'projects.php'): ?>
    <script defer src="assets/js/magnific-popup.min.js"></script>
    <?php endif; ?>
    <script defer src="assets/js/SplitText.min.js"></script>
    <script defer src="assets/js/gsap.min.js"></script>
    <script defer src="assets/js/CustomEase.min.js"></script>
    <script defer src="assets/js/counterup.min.js"></script>
    <script defer src="assets/js/waypoints.min.js"></script>
    <script defer src="assets/js/lenis.min.js"></script>
    <script defer src="assets/js/ScrollTrigger.min.js"></script>
    <script defer src="assets/js/main.js"></script>

    <script>
        function initFxServices3Slider() {
            var sliderEl = document.querySelector('.fx-s3-active');
            if (sliderEl && typeof Swiper !== 'undefined' && !sliderEl.swiper) {
                new Swiper(sliderEl, {
                    loop: true,
                    spaceBetween: 24,
                    speed: 500,
                    autoplay: {
                        delay: 3500,
                        disableOnInteraction: false
                    },
                    slidesPerView: 5,
                    breakpoints: {
                        0: {
                            slidesPerView: 1
                        },
                        576: {
                            slidesPerView: 2
                        },
                        768: {
                            slidesPerView: 3
                        },
                        992: {
                            slidesPerView: 3
                        },
                        1200: {
                            slidesPerView: 4
                        },
                        1400: {
                            slidesPerView: 4
                        },
                        1600: {
                            slidesPerView: 5
                        }
                    }
                });
            }
        }
        document.addEventListener('DOMContentLoaded', initFxServices3Slider);
        window.addEventListener('load', initFxServices3Slider);
    </script>
    <?php if (($currentPage ?? '') === 'projects.php'): ?>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (typeof jQuery !== 'undefined' && jQuery.fn.magnificPopup) {
                jQuery('.gallery-popup').magnificPopup({
                    delegate: '.gallery-popup-link',
                    type: 'image',

                    gallery: {
                        enabled: true,
                        navigateByImgClick: true,
                        preload: [0, 1],
                        tPrev: 'Previous',
                        tNext: 'Next',
                        tCounter: '%curr% of %total%'
                    },

                    mainClass: 'mfp-fade',
                    removalDelay: 300,

                    closeOnContentClick: false,
                    closeBtnInside: false,
                    showCloseBtn: true,
                    enableEscapeKey: true,
                    closeOnBgClick: true,

                    zoom: {
                        enabled: true,
                        duration: 300
                    }
                });
            }
        });
    </script>
    <?php endif; ?>
    <script>
        document.addEventListener("DOMContentLoaded", function () {

            const form = document.getElementById("whatsappForm");

            if (!form) return;

            const fields = {
                name: document.getElementById("name"),
                phone: document.getElementById("phone"),
                email: document.getElementById("email"),
                subject: document.getElementById("subject"),
                message: document.getElementById("message")
            };

            const submitBtn = document.getElementById("submitBtn");

            const whatsappNumber = "919958235459";

            // Show validation error
            function showError(field, message) {
                field.classList.add("is-invalid");
                field.classList.remove("is-valid");
                field.setAttribute("aria-invalid", "true");

                document.getElementById(field.id + "Error").textContent = message;
            }

            // Clear validation error
            function showSuccess(field) {
                field.classList.remove("is-invalid");
                field.classList.add("is-valid");
                field.setAttribute("aria-invalid", "false");

                document.getElementById(field.id + "Error").textContent = "";
            }

            // Name Validation
            function validateName() {
                const value = fields.name.value.trim();

                if (!value) {
                    showError(fields.name, "Please enter your full name.");
                    return false;
                }

                if (value.length < 2 || value.length > 60) {
                    showError(fields.name, "Name must be between 2 and 60 characters.");
                    return false;
                }

                if (!/^[\p{L}][\p{L}\p{M}\s.'-]*$/u.test(value)) {
                    showError(fields.name, "Please enter a valid name without numbers or special symbols.");
                    return false;
                }

                showSuccess(fields.name);
                return true;
            }

            // Phone Validation
            function validatePhone() {
                const value = fields.phone.value.trim();
                let digits = value.replace(/\D/g, "");

                if (!value) {
                    showError(fields.phone, "Please enter your mobile number.");
                    return false;
                }

                // Accept 10-digit Indian number or 91 + 10 digits
                if (digits.length === 12 && digits.startsWith("91")) {
                    digits = digits.slice(2);
                }

                if (!/^[6-9]\d{9}$/.test(digits)) {
                    showError(fields.phone, "Enter a valid 10-digit Indian mobile number.");
                    return false;
                }

                showSuccess(fields.phone);
                return true;
            }

            // Email Validation (Optional)
            function validateEmail() {
                const value = fields.email.value.trim();

                if (!value) {
                    showSuccess(fields.email);
                    return true;
                }

                if (value.length > 254 ||
                    !/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(value)) {
                    showError(fields.email, "Please enter a valid email address.");
                    return false;
                }

                showSuccess(fields.email);
                return true;
            }

            // Subject Validation
            function validateSubject() {
                const value = fields.subject.value.trim();

                if (!value) {
                    showError(fields.subject, "Please enter a subject.");
                    return false;
                }

                if (value.length < 3 || value.length > 100) {
                    showError(fields.subject, "Subject must be between 3 and 100 characters.");
                    return false;
                }

                showSuccess(fields.subject);
                return true;
            }

            // Message Validation
            function validateMessage() {
                const value = fields.message.value.trim();

                if (!value) {
                    showError(fields.message, "Please enter your message.");
                    return false;
                }

                if (value.length < 10 || value.length > 1000) {
                    showError(fields.message, "Message must be between 10 and 1000 characters.");
                    return false;
                }

                if (!/[\p{L}\p{N}]/u.test(value)) {
                    showError(fields.message, "Please enter a meaningful message.");
                    return false;
                }

                showSuccess(fields.message);
                return true;
            }

            // Validate on blur
            fields.name.addEventListener("blur", validateName);
            fields.phone.addEventListener("blur", validatePhone);
            fields.email.addEventListener("blur", validateEmail);
            fields.subject.addEventListener("blur", validateSubject);
            fields.message.addEventListener("blur", validateMessage);

            // Clear error while typing
            Object.values(fields).forEach(function (field) {
                field.addEventListener("input", function () {
                    if (field.classList.contains("is-invalid")) {
                        field.classList.remove("is-invalid");
                        field.removeAttribute("aria-invalid");
                        document.getElementById(field.id + "Error").textContent = "";
                    }
                });
            });

            // Form Submit
            form.addEventListener("submit", function (e) {
                e.preventDefault();

                const isNameValid = validateName();
                const isPhoneValid = validatePhone();
                const isEmailValid = validateEmail();
                const isSubjectValid = validateSubject();
                const isMessageValid = validateMessage();

                if (
                    !isNameValid ||
                    !isPhoneValid ||
                    !isEmailValid ||
                    !isSubjectValid ||
                    !isMessageValid
                ) {
                    const firstInvalid = form.querySelector(".is-invalid");
                    if (firstInvalid) firstInvalid.focus();
                    return;
                }

                const phoneDigits = fields.phone.value.replace(/\D/g, "");
                const customerPhone = phoneDigits.length === 12
                    ? phoneDigits.slice(2)
                    : phoneDigits;

                const whatsappMessage =
                    `Hello HIH Designs,

                    I would like to enquire about your services.
                    
                    Name: ${fields.name.value.trim()}
                    Phone: ${customerPhone}
                    Email: ${fields.email.value.trim() || "Not provided"}
                    Subject: ${fields.subject.value.trim()}
                    
                    Message:
                    ${fields.message.value.trim()}`;

                const whatsappURL =
                    "https://wa.me/" + whatsappNumber +
                    "?text=" + encodeURIComponent(whatsappMessage);

                const newWindow = window.open(whatsappURL, "_blank");

                if (newWindow) {
                    newWindow.opener = null;
                } else {
                    window.location.href = whatsappURL;
                }
            });

        });
    </script>
</body>

</html>