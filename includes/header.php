<?php
$currentPage = basename($_SERVER['SCRIPT_NAME'] ?? 'index.php');
$isHomeActive = ($currentPage === 'index.php' || $currentPage === '');
$isDestinationActive = in_array($currentPage, ['tours.php', 'package-details.php'], true);
$isAboutActive = ($currentPage === 'about.php');
$isCabActive = ($currentPage === 'cab-booking.php');
$isContactActive = ($currentPage === 'contact.php');
?>
<!-- header Section Start-->
<header class="header-area style-1">
    <div class="rht-mobile-top-slogan d-lg-none" aria-label="Retro Holiday Trip Slogan">
        <div class="container">
            <div class="rht-slogan-inner">
                <span class="rht-slogan-tagline">Explore More, Worry Less</span>
                <span class="rht-slogan-sep" aria-hidden="true">&bull;</span>
                <span class="rht-incredible-3d" data-text="Incredible India">Incredible India</span>
            </div>
        </div>
    </div>
    <div class="topbar-area">
        <div class="container position-relative">
            <div class="topbar-content">
                <div class="topbar-left">
                    <ul class="topbar-contact-list">
                        <li class="topbar-contact-item">
                            <i class="bi bi-geo-alt-fill" aria-hidden="true"></i>
                            <span>Jaipur, Rajasthan</span>
                        </li>
                        <li class="topbar-contact-item">
                            <i class="bi bi-telephone" aria-hidden="true"></i>
                            <a href="tel:+917665333000">+91 7665333000</a>
                        </li>
                        <li class="topbar-contact-item">
                            <i class="bi bi-envelope" aria-hidden="true"></i>
                            <a href="mailto:retroholidaytrip@gmail.com">retroholidaytrip@gmail.com</a>
                        </li>
                    </ul>
                </div>
                <div class="topbar-right">
                    <div class="topbar-social">
                        <span class="follow-label">Follow Us:</span>
                        <div class="social-icons">
                            <a href="https://www.facebook.com/share/1K3A4iDAS1/" class="social-icon facebook"
                                aria-label="Facebook" target="_blank">
                                <i class="fa-brands fa-facebook-f" aria-hidden="true"></i>
                            </a>
                            <a href="https://www.instagram.com/retro_holiday_trip?jplx=MXc0a3ozNjI0aGZ6MA=="
                                class="social-icon instagram" aria-label="Instagram" target="_blank">
                                <i class="fa-brands fa-instagram" aria-hidden="true"></i>
                            </a>
                            <a href="https://youtube.com/@retroholidaytriptour?si=iIXpjFqeWWsIwude"
                                class="social-icon youtube" aria-label="YouTube" target="_blank">
                                <i class="fa-brands fa-youtube" aria-hidden="true"></i>
                            </a>
                            <a href="https://x.com/retro_holiday" class="social-icon twitter" aria-label="Twitter"
                                target="_blank">
                                <i class="fa-brands fa-x-twitter" aria-hidden="true"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="container d-flex flex-nowrap align-items-center justify-content-between position-relative">
        <div class="logo-and-menu-area">
            <a href="index.php" class="header-logo">
                <img src="assets/img/logo/retro-logo.webp" alt="Retro Holiday Trip">
            </a>
            <div class="main-menu">
                <div class="mobile-logo-area d-lg-none d-flex align-items-center justify-content-between">
                    <a href="index.php" class="mobile-logo-wrap">
                        <img src="assets/img/logo/retro-logo.webp" alt="Retro Holiday Trip">
                    </a>
                    <div class="menu-close-btn">
                        <i class="bi bi-x"></i>
                    </div>
                </div>
                <ul class="menu-list">
                    <li class="<?php echo $isHomeActive ? 'active' : ''; ?>">
                        <a href="index.php" class="drop-down">
                            Home
                        </a>
                    </li>
                    <li
                        class="menu-item-has-children position-inherit<?php echo $isDestinationActive ? ' active' : ''; ?>">
                        <a href="tours.php" class="drop-down">
                            Destination
                            <i class="bi bi-caret-down-fill"></i>
                        </a>
                        <i class="bi bi-plus dropdown-icon"></i>
                        <div class="mega-menu">
                            <div class="mega-menu-wrapper">
                                <div class="menu-destination-area show">
                                    <div class="mega-dest-header">
                                        <h3>Popular Destinations</h3>
                                        <a href="tours.php" class="mega-view-all">View All Packages <i
                                                class="bi bi-arrow-right"></i></a>
                                    </div>
                                    <ul class="destination-list">
                                        <li class="single-destination">
                                            <a href="tours.php?destination=rajasthan" class="destination-img">
                                                <img src="assets/img/destination/rajasthan.jpg" alt="Rajasthan">
                                            </a>
                                            <div class="destination-content">
                                                <h4>
                                                    <a href="tours.php?destination=rajasthan">Rajasthan</a>
                                                </h4>
                                            </div>
                                        </li>
                                        <li class="single-destination">
                                            <a href="tours.php?destination=andaman-nicobar" class="destination-img">
                                                <img src="assets/img/themes/beach-escapes.jpg"
                                                    alt="Andaman &amp; Nicobar">
                                            </a>
                                            <div class="destination-content">
                                                <h4>
                                                    <a href="tours.php?destination=andaman-nicobar">Andaman &amp;
                                                        Nicobar</a>
                                                </h4>
                                            </div>
                                        </li>
                                        <li class="single-destination">
                                            <a href="tours.php?destination=leh" class="destination-img">
                                                <img src="assets/img/destination/leh.jpg" alt="Leh">
                                            </a>
                                            <div class="destination-content">
                                                <h4>
                                                    <a href="tours.php?destination=leh">Leh</a>
                                                </h4>
                                            </div>
                                        </li>
                                        <li class="single-destination">
                                            <a href="tours.php?destination=madhya-pradesh" class="destination-img">
                                                <img src="assets/img/destination/madhya-pradesh.jpg"
                                                    alt="Madhya Pradesh">
                                            </a>
                                            <div class="destination-content">
                                                <h4>
                                                    <a href="tours.php?destination=madhya-pradesh">Madhya Pradesh</a>
                                                </h4>
                                            </div>
                                        </li>
                                        <li class="single-destination">
                                            <a href="tours.php?destination=gujarat" class="destination-img">
                                                <img src="assets/img/destination/gujarat.jpg" alt="Gujarat">
                                            </a>
                                            <div class="destination-content">
                                                <h4>
                                                    <a href="tours.php?destination=gujarat">Gujarat</a>
                                                </h4>
                                            </div>
                                        </li>
                                        <li class="single-destination">
                                            <a href="tours.php?destination=himachal-pradesh" class="destination-img">
                                                <img src="assets/img/destination/himachal-pradesh.jpg"
                                                    alt="Himachal Pradesh">
                                            </a>
                                            <div class="destination-content">
                                                <h4>
                                                    <a href="tours.php?destination=himachal-pradesh">Himachal
                                                        Pradesh</a>
                                                </h4>
                                            </div>
                                        </li>
                                        <li class="single-destination">
                                            <a href="tours.php?destination=karnataka" class="destination-img">
                                                <img src="assets/img/destination/karnataka.jpg" alt="Karnataka">
                                            </a>
                                            <div class="destination-content">
                                                <h4>
                                                    <a href="tours.php?destination=karnataka">Karnataka</a>
                                                </h4>
                                            </div>
                                        </li>
                                        <li class="single-destination">
                                            <a href="tours.php?destination=goa" class="destination-img">
                                                <img src="assets/img/destination/goa.jpg" alt="Goa">
                                            </a>
                                            <div class="destination-content">
                                                <h4>
                                                    <a href="tours.php?destination=goa">Goa</a>
                                                </h4>
                                            </div>
                                        </li>
                                        <li class="single-destination">
                                            <a href="tours.php?destination=kashmir" class="destination-img">
                                                <img src="assets/img/destination/kashmir.jpg" alt="Kashmir">
                                            </a>
                                            <div class="destination-content">
                                                <h4>
                                                    <a href="tours.php?destination=kashmir">Kashmir</a>
                                                </h4>
                                            </div>
                                        </li>
                                        <li class="single-destination">
                                            <a href="tours.php?destination=kerala" class="destination-img">
                                                <img src="assets/img/destination/kerala.jpg" alt="Kerala">
                                            </a>
                                            <div class="destination-content">
                                                <h4>
                                                    <a href="tours.php?destination=kerala">Kerala</a>
                                                </h4>
                                            </div>
                                        </li>
                                        <li class="single-destination">
                                            <a href="tours.php?destination=uttarakhand" class="destination-img">
                                                <img src="assets/img/destination/uttarakhand.jpg" alt="Uttarakhand">
                                            </a>
                                            <div class="destination-content">
                                                <h4>
                                                    <a href="tours.php?destination=uttarakhand">Uttarakhand</a>
                                                </h4>
                                            </div>
                                        </li>
                                        <li class="single-destination">
                                            <a href="tours.php?destination=uttar-pradesh" class="destination-img">
                                                <img src="assets/img/destination/uttar-pradesh.jpg" alt="Uttar Pradesh">
                                            </a>
                                            <div class="destination-content">
                                                <h4>
                                                    <a href="tours.php?destination=uttar-pradesh">Uttar Pradesh</a>
                                                </h4>
                                            </div>
                                        </li>
                                        <li class="single-destination">
                                            <a href="tours.php?destination=maharashtra" class="destination-img">
                                                <img src="assets/img/destination/maharashtra.jpg" alt="Maharashtra">
                                            </a>
                                            <div class="destination-content">
                                                <h4>
                                                    <a href="tours.php?destination=maharashtra">Maharashtra</a>
                                                </h4>
                                            </div>
                                        </li>
                                    </ul>
                                </div>
                                <div class="menu-offer-banner">
                                    <img src="assets/img/home1/about-img2.jpg" alt="Special Holiday Packages">
                                    <div class="offer-banner-content">
                                        <div class="badge-and-content">
                                            <span>Explore Handcrafted India Holiday Packages</span>
                                        </div>
                                        <a href="tours.php" class="primary-btn1 two">
                                            <span>See Packages</span>
                                            <span>See Packages</span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </li>
                    <li class="<?php echo $isAboutActive ? 'active' : ''; ?>"><a href="about.php">About Us</a></li>
                    <li class="<?php echo $isCabActive ? 'active' : ''; ?>"><a href="cab-booking.php">Cab Booking</a>
                    </li>
                    <li class="<?php echo $isContactActive ? 'active' : ''; ?>"><a href="contact.php">Contact</a></li>
                </ul>
                <div class="btn-grp d-lg-none d-flex">
                    <a href="https://wa.me/917665333000" target="_blank" class="ai-btn">
                        <span class="ai-btn-outline">
                            <span class="ai-btn-outline-sweep"></span>
                        </span>
                        <span class="ai-btn-bg"></span>
                        <span class="ai-btn-content">
                            <svg width="18" height="18" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"
                                fill="currentColor">
                                <path
                                    d="M20.52 3.48A11.86 11.86 0 0 0 12.04 0C5.46 0 .11 5.35.11 11.93c0 2.1.55 4.15 1.6 5.96L0 24l6.27-1.64a11.9 11.9 0 0 0 5.76 1.47h.01c6.58 0 11.93-5.35 11.93-11.93a11.86 11.86 0 0 0-3.45-8.42ZM12.04 21.8a9.9 9.9 0 0 1-5.04-1.38l-.36-.21-3.72.97.99-3.63-.23-.37a9.85 9.85 0 0 1-1.52-5.25c0-5.45 4.44-9.89 9.89-9.89a9.83 9.83 0 0 1 7 2.9 9.83 9.83 0 0 1 2.89 7c0 5.45-4.44 9.89-9.9 9.89Zm5.43-7.4c-.3-.15-1.77-.87-2.04-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.95 1.17-.17.2-.35.22-.65.07-.3-.15-1.26-.47-2.4-1.5-.89-.79-1.49-1.77-1.66-2.07-.18-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.03-.52-.08-.15-.67-1.62-.92-2.22-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.08-.8.37-.27.3-1.04 1.02-1.04 2.49s1.07 2.89 1.22 3.09c.15.2 2.1 3.2 5.09 4.49.71.31 1.27.49 1.7.63.72.23 1.37.2 1.88.12.57-.09 1.77-.72 2.02-1.42.25-.7.25-1.3.17-1.42-.07-.12-.27-.2-.57-.35Z" />
                            </svg>
                            <span>Whatsapp Now</span>
                        </span>
                    </a>
                    <a href="tel:+917665333000" class="contact-btn">
                        <svg width="18" height="18" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path
                                d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6A19.79 19.79 0 0 1 2.12 4.2 2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.12.96.35 1.9.69 2.8a2 2 0 0 1-.45 2.11L8.08 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.9.34 1.84.57 2.8.69A2 2 0 0 1 22 16.92Z" />
                        </svg>
                        Call Now
                    </a>
                </div>
                <div class="mobile-contact-info d-lg-none">
                    <div class="mobile-contact-item">
                        <i class="bi bi-geo-alt-fill" aria-hidden="true"></i>
                        <span>Shop No.- 15, Vijay Nagar D, Kartarpura Phatak, Jaipur, Rajasthan PIN - 302015</span>
                    </div>
                    <div class="mobile-contact-item">
                        <i class="bi bi-envelope-fill" aria-hidden="true"></i>
                        <a href="mailto:retroholidaytrip@gmail.com">retroholidaytrip@gmail.com</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="nav-right">
            <div class="btn-grp d-lg-flex d-none">
                <a href="https://wa.me/917665333000" target="_blank" class="ai-btn">
                    <span class="ai-btn-outline">
                        <span class="ai-btn-outline-sweep"></span>
                    </span>
                    <span class="ai-btn-bg"></span>
                    <span class="ai-btn-content">
                        <svg width="18" height="18" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"
                            fill="currentColor">
                            <path
                                d="M20.52 3.48A11.86 11.86 0 0 0 12.04 0C5.46 0 .11 5.35.11 11.93c0 2.1.55 4.15 1.6 5.96L0 24l6.27-1.64a11.9 11.9 0 0 0 5.76 1.47h.01c6.58 0 11.93-5.35 11.93-11.93a11.86 11.86 0 0 0-3.45-8.42ZM12.04 21.8a9.9 9.9 0 0 1-5.04-1.38l-.36-.21-3.72.97.99-3.63-.23-.37a9.85 9.85 0 0 1-1.52-5.25c0-5.45 4.44-9.89 9.89-9.89a9.83 9.83 0 0 1 7 2.9 9.83 9.83 0 0 1 2.89 7c0 5.45-4.44 9.89-9.9 9.89Zm5.43-7.4c-.3-.15-1.77-.87-2.04-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.95 1.17-.17.2-.35.22-.65.07-.3-.15-1.26-.47-2.4-1.5-.89-.79-1.49-1.77-1.66-2.07-.18-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.03-.52-.08-.15-.67-1.62-.92-2.22-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.08-.8.37-.27.3-1.04 1.02-1.04 2.49s1.07 2.89 1.22 3.09c.15.2 2.1 3.2 5.09 4.49.71.31 1.27.49 1.7.63.72.23 1.37.2 1.88.12.57-.09 1.77-.72 2.02-1.42.25-.7.25-1.3.17-1.42-.07-.12-.27-.2-.57-.35Z" />
                        </svg>
                        <span>Whatsapp Now</span>
                    </span>
                </a>
                <button type="button" class="rht-pay-btn" data-bs-toggle="modal" data-bs-target="#rhtPayNowModal">
                    <span class="rht-pay-btn__sweep" aria-hidden="true"></span>
                    <i class="bi bi-qr-code-scan" aria-hidden="true"></i>
                    <span>Pay Now</span>
                </button>
                <a href="tel:+917665333000" class="contact-btn">
                    <svg width="18" height="18" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path
                            d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6A19.79 19.79 0 0 1 2.12 4.2 2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.12.96.35 1.9.69 2.8a2 2 0 0 1-.45 2.11L8.08 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.9.34 1.84.57 2.8.69A2 2 0 0 1 22 16.92Z" />
                    </svg>
                    Call Now
                </a>
            </div>
            <button type="button" class="rht-pay-btn rht-pay-btn--mobile d-lg-none" data-bs-toggle="modal" data-bs-target="#rhtPayNowModal">
                <span class="rht-pay-btn__sweep" aria-hidden="true"></span>
                <i class="bi bi-qr-code-scan" aria-hidden="true"></i>
                <span>Pay Now</span>
            </button>
            <div class="sidebar-button mobile-menu-btn">
                <svg width="20" height="18" viewbox="0 0 20 18" xmlns="http://www.w3.org/2000/svg">
                    <path
                        d="M1.29445 2.8421H10.5237C11.2389 2.8421 11.8182 2.2062 11.8182 1.42105C11.8182 0.635903 11.2389 0 10.5237 0H1.29445C0.579249 0 0 0.635903 0 1.42105C0 2.2062 0.579249 2.8421 1.29445 2.8421Z">
                    </path>
                    <path
                        d="M1.23002 10.421H18.77C19.4496 10.421 20 9.78506 20 8.99991C20 8.21476 19.4496 7.57886 18.77 7.57886H1.23002C0.550421 7.57886 0 8.21476 0 8.99991C0 9.78506 0.550421 10.421 1.23002 10.421Z">
                    </path>
                    <path
                        d="M18.8052 15.1579H10.2858C9.62563 15.1579 9.09094 15.7938 9.09094 16.5789C9.09094 17.3641 9.62563 18 10.2858 18H18.8052C19.4653 18 20 17.3641 20 16.5789C20 15.7938 19.4653 15.1579 18.8052 15.1579Z">
                    </path>
                </svg>
            </div>
        </div>
    </div>
</header>
<!-- header Section End-->