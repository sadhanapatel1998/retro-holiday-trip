<?php
ob_start();
include 'includes/data.php';
include_once 'includes/seo.php';

$seo = [
    'title' => 'Travel Blog & Guides | Retro Holiday Trip',
    'description' => 'Read travel tips, destination guides, wildlife safari insights, and seasonal inspiration from Retro Holiday Trip experts.',
    'keywords' => 'Retro Holiday Trip blog, India travel tips, Maldives travel guide, wildlife safari tips, Switzerland travel',
    'canonical' => 'blogs.php',
    'image' => 'assets/img/home1/blog-img1.jpg',
    'schema' => [
        '@context' => 'https://schema.org',
        '@type' => 'Blog',
        'name' => 'Retro Holiday Trip Travel Blog',
        'url' => rhtAbsoluteUrl('blogs.php'),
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
                    <h1>Blogs</h1>
                    <ul class="breadcrumb-list">
                        <li><a href="index.php">Home</a></li>
                        <li>
                            <svg width="16" height="16" viewbox="0 0 16 16" xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M6.18836 13.9101L13.8084 8.28506C13.8682 8.23644 13.9165 8.17508 13.9496 8.10545C13.9828 8.03582 14 7.95967 14 7.88256C14 7.80544 13.9828 7.72929 13.9496 7.65966C13.9165 7.59003 13.8682 7.52867 13.8084 7.48005L6.18836 1.85505C5.73036 1.68606 5.46586 1.81472 5.39486 2.24105L12.4934 7.48005C12.5532 7.52867 12.6015 7.59003 12.6346 7.65966C12.6678 7.72929 12.685 7.80544 12.685 7.88256C12.685 7.95967 12.6678 8.03582 12.6346 8.10545C12.6015 8.17508 12.5532 8.23644 12.4934 8.28506L5.39836 13.5216C5.40299 13.6112 5.43147 13.6979 5.48086 13.7729C5.53024 13.8478 5.59874 13.9082 5.67927 13.9478C5.7598 13.9874 5.84945 14.0048 5.93895 13.9981C6.02844 13.9915 6.11455 13.9611 6.18836 13.9101ZM3.18836 1.85555L5.05236 3.23106L6.18236 4.06505L10.8094 7.48005C10.8724 7.52653 10.9237 7.58716 10.959 7.65708C10.9943 7.72699 11.0127 7.80422 11.0127 7.88256C11.0127 7.96089 10.9943 8.03812 10.959 8.10803C10.9237 8.17795 10.8724 8.23858 10.8094 8.28506L6.18186 11.7001L5.05236 12.5341L3.18886 13.9091L3.18786 13.9101C3.09786 13.9725 2.98997 14.0039 2.88052 13.9996C2.77106 13.9953 2.666 13.9554 2.58123 13.886C2.49647 13.8166 2.43663 13.7215 2.41076 13.615C2.38489 13.5086 2.3944 13.3966 2.43786 13.2961L4.96436 7.88256L2.43836 2.46906C2.40738 2.40285 2.39133 2.33065 2.39136 2.25756C2.39291 2.16566 2.41953 2.07594 2.46834 1.99807C2.51716 1.92021 2.58632 1.85715 2.66836 1.81573C2.7504 1.7743 2.84219 1.75606 2.93384 1.76299C3.02548 1.76992 3.11349 1.80226 3.18836 1.85555Z">
                                </path>
                            </svg>
                            Blogs
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- home1 Breadcrumb Section End-->

<!--  Blog Section Start -->
<div class="home1-blog-section mb-80">
    <div class="container">
        <div class="row align-items-end justify-content-between mb-60 gy-4 wow animate fadeInDown"
            data-wow-delay="200ms" data-wow-duration="1500ms">
            <div class="col-lg-7">
                <div class="section-title">
                    <span>Travel Stories & Guides</span>
                    <h2>Explore, Discover & Get Inspired.</h2>
                </div>
            </div>
        </div>
        <div class="row gx-xl-4 gx-lg-3 gy-4">
            <div class="col-lg-4 col-md-6 wow animate fadeInUp" data-wow-delay="200ms" data-wow-duration="1500ms">
                <div class="blog-card">
                    <div class="blog-img-wrap">
                        <a class="blog-img" href="blogs.php">
                            <img src="assets/img/blog/blog-img1.jpg" alt="Explore the Royal Heritage of Rajasthan">
                        </a>
                        <a class="location" href="javascript:void(0)">
                            <svg width="14" height="14" viewbox="0 0 14 14" xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M6.83615 0C3.77766 0 1.28891 2.48879 1.28891 5.54892C1.28891 7.93837 4.6241 11.8351 6.05811 13.3994C6.25669 13.6175 6.54154 13.7411 6.83615 13.7411C7.13076 13.7411 7.41561 13.6175 7.6142 13.3994C9.04821 11.8351 12.3834 7.93833 12.3834 5.54892C12.3834 2.48879 9.89464 0 6.83615 0ZM7.31469 13.1243C7.18936 13.2594 7.02008 13.3342 6.83615 13.3342C6.65222 13.3342 6.48295 13.2594 6.35761 13.1243C4.95614 11.5959 1.69584 7.79515 1.69584 5.54896C1.69584 2.7134 4.00067 0.406933 6.83615 0.406933C9.67164 0.406933 11.9765 2.7134 11.9765 5.54896C11.9765 7.79515 8.71617 11.5959 7.31469 13.1243Z">
                                </path>
                                <path
                                    d="M6.83618 8.54529C8.4624 8.54529 9.7807 7.22698 9.7807 5.60077C9.7807 3.97456 8.4624 2.65625 6.83618 2.65625C5.20997 2.65625 3.89166 3.97456 3.89166 5.60077C3.89166 7.22698 5.20997 8.54529 6.83618 8.54529Z">
                                </path>
                            </svg>
                            Rajasthan
                        </a>
                    </div>
                    <div class="blog-content">
                        <div class="blog-meta">
                            <span class="blog-tag">Cultural Travel</span>
                            <span class="blog-read-time"><i class="fa-regular fa-clock" aria-hidden="true"></i> 4 min
                                read</span>
                        </div>
                        <h2>
                            <a href="blogs.php">Discover Rajasthan: A Journey Through Royal India.</a>
                        </h2>
                        <p>Explore magnificent forts, royal palaces, colourful markets and rich Rajasthani culture.</p>
                        <div class="blog-author-date">
                            <span class="blog-author"><i class="fa-regular fa-user" aria-hidden="true"></i>Travel
                                Team</span>
                            <time class="blog-date" datetime="2026-11-18"><i class="fa-regular fa-calendar"
                                    aria-hidden="true"></i> 18 Nov 2026</time>
                        </div>
                        <a href="blogs.php" class="read-more-btn">
                            <span>Read More</span>
                            <svg width="9" height="9" viewbox="0 0 9 9" xmlns="http://www.w3.org/2000/svg">
                                <g>
                                    <path d="M8 4.5L2 9L2 0L8 4.5Z"></path>
                                </g>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 wow animate fadeInUp" data-wow-delay="400ms" data-wow-duration="1500ms">
                <div class="blog-card">
                    <div class="blog-img-wrap">
                        <a class="blog-img" href="blogs.php">
                            <img src="assets/img/blog/blog-img2.jpg" alt="Discover the Scenic Beauty of Leh Ladakh">
                        </a>
                        <a class="location" href="javascript:void(0)">
                            <svg width="14" height="14" viewbox="0 0 14 14" xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M6.83615 0C3.77766 0 1.28891 2.48879 1.28891 5.54892C1.28891 7.93837 4.6241 11.8351 6.05811 13.3994C6.25669 13.6175 6.54154 13.7411 6.83615 13.7411C7.13076 13.7411 7.41561 13.6175 7.6142 13.3994C9.04821 11.8351 12.3834 7.93833 12.3834 5.54892C12.3834 2.48879 9.89464 0 6.83615 0ZM7.31469 13.1243C7.18936 13.2594 7.02008 13.3342 6.83615 13.3342C6.65222 13.3342 6.48295 13.2594 6.35761 13.1243C4.95614 11.5959 1.69584 7.79515 1.69584 5.54896C1.69584 2.7134 4.00067 0.406933 6.83615 0.406933C9.67164 0.406933 11.9765 2.7134 11.9765 5.54896C11.9765 7.79515 8.71617 11.5959 7.31469 13.1243Z">
                                </path>
                                <path
                                    d="M6.83618 8.54529C8.4624 8.54529 9.7807 7.22698 9.7807 5.60077C9.7807 3.97456 8.4624 2.65625 6.83618 2.65625C5.20997 2.65625 3.89166 3.97456 3.89166 5.60077C3.89166 7.22698 5.20997 8.54529 6.83618 8.54529Z">
                                </path>
                            </svg>
                            Leh Ladakh
                        </a>
                    </div>
                    <div class="blog-content">
                        <div class="blog-meta">
                            <span class="blog-tag">Adventure Travel</span>
                            <span class="blog-read-time"><i class="fa-regular fa-clock" aria-hidden="true"></i> 5 min
                                read</span>
                        </div>
                        <h2>
                            <a href="blogs.php">Leh Ladakh: The Ultimate Mountain Adventure.</a>
                        </h2>
                        <p>Experience breathtaking mountain roads, peaceful lakes and unforgettable Himalayan views.</p>
                        <div class="blog-author-date">
                            <span class="blog-author"><i class="fa-regular fa-user" aria-hidden="true"></i> Travel Team
                            </span>
                            <time class="blog-date" datetime="2026-11-10"><i class="fa-regular fa-calendar"
                                    aria-hidden="true"></i> 10 Nov 2026</time>
                        </div>
                        <a href="blogs.php" class="read-more-btn">
                            <span>Read More</span>
                            <svg width="9" height="9" viewbox="0 0 9 9" xmlns="http://www.w3.org/2000/svg">
                                <g>
                                    <path d="M8 4.5L2 9L2 0L8 4.5Z"></path>
                                </g>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 wow animate fadeInUp" data-wow-delay="600ms" data-wow-duration="1500ms">
                <div class="blog-card">
                    <div class="blog-img-wrap">
                        <a class="blog-img" href="blogs.php">
                            <img src="assets/img/blog/blog-img3.jpg" alt="Explore the Backwaters and Beauty of Kerala">
                        </a>
                        <a class="location" href="javascript:void(0)">
                            <svg width="14" height="14" viewbox="0 0 14 14" xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M6.83615 0C3.77766 0 1.28891 2.48879 1.28891 5.54892C1.28891 7.93837 4.6241 11.8351 6.05811 13.3994C6.25669 13.6175 6.54154 13.7411 6.83615 13.7411C7.13076 13.7411 7.41561 13.6175 7.6142 13.3994C9.04821 11.8351 12.3834 7.93833 12.3834 5.54892C12.3834 2.48879 9.89464 0 6.83615 0ZM7.31469 13.1243C7.18936 13.2594 7.02008 13.3342 6.83615 13.3342C6.65222 13.3342 6.48295 13.2594 6.35761 13.1243C4.95614 11.5959 1.69584 7.79515 1.69584 5.54896C1.69584 2.7134 4.00067 0.406933 6.83615 0.406933C9.67164 0.406933 11.9765 2.7134 11.9765 5.54896C11.9765 7.79515 8.71617 11.5959 7.31469 13.1243Z">
                                </path>
                                <path
                                    d="M6.83618 8.54529C8.4624 8.54529 9.7807 7.22698 9.7807 5.60077C9.7807 3.97456 8.4624 2.65625 6.83618 2.65625C5.20997 2.65625 3.89166 3.97456 3.89166 5.60077C3.89166 7.22698 5.20997 8.54529 6.83618 8.54529Z">
                                </path>
                            </svg>
                            Kerala
                        </a>
                    </div>
                    <div class="blog-content">
                        <div class="blog-meta">
                            <span class="blog-tag">Nature Escape</span>
                            <span class="blog-read-time"><i class="fa-regular fa-clock" aria-hidden="true"></i> 3 min
                                read</span>
                        </div>
                        <h2>
                            <a href="blogs.php">Kerala: Discover India's Beautiful Green Paradise.</a>
                        </h2>
                        <p>Enjoy scenic backwaters, lush tea gardens, beautiful beaches and peaceful nature escapes.</p>

                        <div class="blog-author-date">
                            <span class="blog-author"><i class="fa-regular fa-user" aria-hidden="true"></i>Travel Team
                            </span>
                            <time class="blog-date" datetime="2026-11-02"><i class="fa-regular fa-calendar"
                                    aria-hidden="true"></i> 02 Nov 2026</time>
                        </div>
                        <a href="blogs.php" class="read-more-btn">
                            <span>Read More</span>
                            <svg width="9" height="9" viewbox="0 0 9 9" xmlns="http://www.w3.org/2000/svg">
                                <g>
                                    <path d="M8 4.5L2 9L2 0L8 4.5Z"></path>
                                </g>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 wow animate fadeInUp" data-wow-delay="200ms" data-wow-duration="1500ms">
                <div class="blog-card">
                    <div class="blog-img-wrap">
                        <a class="blog-img" href="tours.php?destination=uttarakhand">
                            <img src="assets/img/destination/uttarakhand.jpg" alt="Explore Uttarakhand: Nainital, Rishikesh & Himalayan Retreats">
                        </a>
                        <a class="location" href="tours.php?destination=uttarakhand">
                            <svg width="14" height="14" viewbox="0 0 14 14" xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M6.83615 0C3.77766 0 1.28891 2.48879 1.28891 5.54892C1.28891 7.93837 4.6241 11.8351 6.05811 13.3994C6.25669 13.6175 6.54154 13.7411 6.83615 13.7411C7.13076 13.7411 7.41561 13.6175 7.6142 13.3994C9.04821 11.8351 12.3834 7.93833 12.3834 5.54892C12.3834 2.48879 9.89464 0 6.83615 0ZM7.31469 13.1243C7.18936 13.2594 7.02008 13.3342 6.83615 13.3342C6.65222 13.3342 6.48295 13.2594 6.35761 13.1243C4.95614 11.5959 1.69584 7.79515 1.69584 5.54896C1.69584 2.7134 4.00067 0.406933 6.83615 0.406933C9.67164 0.406933 11.9765 2.7134 11.9765 5.54896C11.9765 7.79515 8.71617 11.5959 7.31469 13.1243Z">
                                </path>
                                <path
                                    d="M6.83618 8.54529C8.4624 8.54529 9.7807 7.22698 9.7807 5.60077C9.7807 3.97456 8.4624 2.65625 6.83618 2.65625C5.20997 2.65625 3.89166 3.97456 3.89166 5.60077C3.89166 7.22698 5.20997 8.54529 6.83618 8.54529Z">
                                </path>
                            </svg>
                            Uttarakhand
                        </a>
                    </div>
                    <div class="blog-content">
                        <div class="blog-meta">
                            <span class="blog-tag">Hill &amp; Spiritual</span>
                            <span class="blog-read-time"><i class="fa-regular fa-clock" aria-hidden="true"></i> 4 min
                                read</span>
                        </div>
                        <h2>
                            <a href="tours.php?destination=uttarakhand">Explore Uttarakhand: Nainital, Rishikesh &amp; Himalayan Retreats.</a>
                        </h2>
                        <p>Experience serene Himalayan lakes, evening Ganga aarti in Rishikesh, and thrilling safaris in Jim Corbett.</p>
                        <div class="blog-author-date">
                            <span class="blog-author"><i class="fa-regular fa-user" aria-hidden="true"></i>Travel Team</span>
                            <time class="blog-date" datetime="2026-12-05"><i class="fa-regular fa-calendar"
                                    aria-hidden="true"></i> 05 Dec 2026</time>
                        </div>
                        <a href="tours.php?destination=uttarakhand" class="read-more-btn">
                            <span>Explore Tours</span>
                            <svg width="9" height="9" viewbox="0 0 9 9" xmlns="http://www.w3.org/2000/svg">
                                <g>
                                    <path d="M8 4.5L2 9L2 0L8 4.5Z"></path>
                                </g>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 wow animate fadeInUp" data-wow-delay="400ms" data-wow-duration="1500ms">
                <div class="blog-card">
                    <div class="blog-img-wrap">
                        <a class="blog-img" href="tours.php?destination=himachal-pradesh">
                            <img src="assets/img/destination/himachal-pradesh.jpg" alt="Himachal Pradesh: Snow Peaks, Manali Valleys & Mountain Trails">
                        </a>
                        <a class="location" href="tours.php?destination=himachal-pradesh">
                            <svg width="14" height="14" viewbox="0 0 14 14" xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M6.83615 0C3.77766 0 1.28891 2.48879 1.28891 5.54892C1.28891 7.93837 4.6241 11.8351 6.05811 13.3994C6.25669 13.6175 6.54154 13.7411 6.83615 13.7411C7.13076 13.7411 7.41561 13.6175 7.6142 13.3994C9.04821 11.8351 12.3834 7.93833 12.3834 5.54892C12.3834 2.48879 9.89464 0 6.83615 0ZM7.31469 13.1243C7.18936 13.2594 7.02008 13.3342 6.83615 13.3342C6.65222 13.3342 6.48295 13.2594 6.35761 13.1243C4.95614 11.5959 1.69584 7.79515 1.69584 5.54896C1.69584 2.7134 4.00067 0.406933 6.83615 0.406933C9.67164 0.406933 11.9765 2.7134 11.9765 5.54896C11.9765 7.79515 8.71617 11.5959 7.31469 13.1243Z">
                                </path>
                                <path
                                    d="M6.83618 8.54529C8.4624 8.54529 9.7807 7.22698 9.7807 5.60077C9.7807 3.97456 8.4624 2.65625 6.83618 2.65625C5.20997 2.65625 3.89166 3.97456 3.89166 5.60077C3.89166 7.22698 5.20997 8.54529 6.83618 8.54529Z">
                                </path>
                            </svg>
                            Himachal Pradesh
                        </a>
                    </div>
                    <div class="blog-content">
                        <div class="blog-meta">
                            <span class="blog-tag">Mountain Guide</span>
                            <span class="blog-read-time"><i class="fa-regular fa-clock" aria-hidden="true"></i> 5 min
                                read</span>
                        </div>
                        <h2>
                            <a href="tours.php?destination=himachal-pradesh">Himachal Pradesh: Snow Peaks, Manali Valleys &amp; Mountain Trails.</a>
                        </h2>
                        <p>Discover Shimla heritage streets, Solang Valley adventures, and peaceful pine forests across Himachal.</p>
                        <div class="blog-author-date">
                            <span class="blog-author"><i class="fa-regular fa-user" aria-hidden="true"></i>Travel Team</span>
                            <time class="blog-date" datetime="2026-11-28"><i class="fa-regular fa-calendar"
                                    aria-hidden="true"></i> 28 Nov 2026</time>
                        </div>
                        <a href="tours.php?destination=himachal-pradesh" class="read-more-btn">
                            <span>Explore Tours</span>
                            <svg width="9" height="9" viewbox="0 0 9 9" xmlns="http://www.w3.org/2000/svg">
                                <g>
                                    <path d="M8 4.5L2 9L2 0L8 4.5Z"></path>
                                </g>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 wow animate fadeInUp" data-wow-delay="600ms" data-wow-duration="1500ms">
                <div class="blog-card">
                    <div class="blog-img-wrap">
                        <a class="blog-img" href="tours.php?destination=kashmir">
                            <img src="assets/img/destination/kashmir.jpg" alt="Jammu & Kashmir: Dal Lake Shikara Rides & Gulmarg Meadows">
                        </a>
                        <a class="location" href="tours.php?destination=kashmir">
                            <svg width="14" height="14" viewbox="0 0 14 14" xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M6.83615 0C3.77766 0 1.28891 2.48879 1.28891 5.54892C1.28891 7.93837 4.6241 11.8351 6.05811 13.3994C6.25669 13.6175 6.54154 13.7411 6.83615 13.7411C7.13076 13.7411 7.41561 13.6175 7.6142 13.3994C9.04821 11.8351 12.3834 7.93833 12.3834 5.54892C12.3834 2.48879 9.89464 0 6.83615 0ZM7.31469 13.1243C7.18936 13.2594 7.02008 13.3342 6.83615 13.3342C6.65222 13.3342 6.48295 13.2594 6.35761 13.1243C4.95614 11.5959 1.69584 7.79515 1.69584 5.54896C1.69584 2.7134 4.00067 0.406933 6.83615 0.406933C9.67164 0.406933 11.9765 2.7134 11.9765 5.54896C11.9765 7.79515 8.71617 11.5959 7.31469 13.1243Z">
                                </path>
                                <path
                                    d="M6.83618 8.54529C8.4624 8.54529 9.7807 7.22698 9.7807 5.60077C9.7807 3.97456 8.4624 2.65625 6.83618 2.65625C5.20997 2.65625 3.89166 3.97456 3.89166 5.60077C3.89166 7.22698 5.20997 8.54529 6.83618 8.54529Z">
                                </path>
                            </svg>
                            J &amp; K
                        </a>
                    </div>
                    <div class="blog-content">
                        <div class="blog-meta">
                            <span class="blog-tag">Paradise Escape</span>
                            <span class="blog-read-time"><i class="fa-regular fa-clock" aria-hidden="true"></i> 4 min
                                read</span>
                        </div>
                        <h2>
                            <a href="tours.php?destination=kashmir">Jammu &amp; Kashmir: Dal Lake Shikara Rides &amp; Gulmarg Meadows.</a>
                        </h2>
                        <p>Glide across Srinagar’s Dal Lake, ride the Gulmarg Gondola, and unwind in scenic Pahalgam valleys.</p>
                        <div class="blog-author-date">
                            <span class="blog-author"><i class="fa-regular fa-user" aria-hidden="true"></i>Travel Team</span>
                            <time class="blog-date" datetime="2026-11-22"><i class="fa-regular fa-calendar"
                                    aria-hidden="true"></i> 22 Nov 2026</time>
                        </div>
                        <a href="tours.php?destination=kashmir" class="read-more-btn">
                            <span>Explore Tours</span>
                            <svg width="9" height="9" viewbox="0 0 9 9" xmlns="http://www.w3.org/2000/svg">
                                <g>
                                    <path d="M8 4.5L2 9L2 0L8 4.5Z"></path>
                                </g>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Blog Section End -->




<?php
$content = ob_get_clean();
require 'layout.php';
?>