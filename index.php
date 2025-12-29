<!DOCTYPE html>
<html lang="en">

<head>
    <!-- ========== Meta Tags ========== -->
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="author" content="Inymart ">
    <meta name="description" content="Inymart Labs">
    <!-- ======== Page title ============ -->
    <title>Inymart Labs</title>
    <!--<< Favcion >>-->
    <link rel="shortcut icon" href="assets/img/logo.png">
    <!--<< Bootstrap min.css >>-->
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <!--<< All Min Css >>-->
    <link rel="stylesheet" href="assets/css/all.min.css">
    <!--<< Animate.css >>-->
    <link rel="stylesheet" href="assets/css/animate.css">
    <!--<< Icomoon.css >>-->
    <link rel="stylesheet" href="assets/css/icomoon.css">
    <!--<< Magnific Popup.css >>-->
    <link rel="stylesheet" href="assets/css/magnific-popup.css">
    <!--<< MeanMenu.css >>-->
    <link rel="stylesheet" href="assets/css/meanmenu.css">
    <!--<< Swiper Bundle.css >>-->
    <link rel="stylesheet" href="assets/css/swiper-bundle.min.css">
    <!--<< Nice Select.css >>-->
    <link rel="stylesheet" href="assets/css/nice-select.css">
    <!--<< Color.css >>-->
    <link rel="stylesheet" href="assets/css/color.css">
    <!--<< Main.css >>-->
    <link rel="stylesheet" href="assets/css/main.css">

    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
</head>

<body>
    <!-- popup -->
    <!-- SINGLE POPUP -->
    <div class="agntix-popup-overlay" id="popupOverlay">
        <div class="agntix-popup">
            <button class="popup-close" id="closePopup">×</button>

            <h2 class="popup-title">Talk. Optimize. Grow</h2>
            <p class="popup-subtitle">
                Tell us what’s slowing you down. We’ll take care of the rest
            </p>

            <form class="popup-form" action="popup-mail.php" method="POST">
                <input type="text" name="name" placeholder="Your Name" required />
                <input type="email" name="email" placeholder="Email Address" required />
                <input type="tel" name="phone" placeholder="Phone Number" />
                <textarea name="message" placeholder="Briefly describe your requirement"></textarea>

                <button type="submit" class="agntix-btn popup-submit">
                    Submit →
                </button>
            </form>
        </div>
    </div>



    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const popupOverlay = document.getElementById("popupOverlay");
            const closePopup = document.getElementById("closePopup");

            document.querySelectorAll(".popup-trigger").forEach(btn => {
                btn.addEventListener("click", e => {
                    e.preventDefault();
                    popupOverlay.classList.add("active");
                });
            });

            closePopup.addEventListener("click", () => {
                popupOverlay.classList.remove("active");
            });

            popupOverlay.addEventListener("click", e => {
                if (e.target === popupOverlay) {
                    popupOverlay.classList.remove("active");
                }
            });
        });
    </script>



    <!-- popup-end -->
    <!-- Preloader Start -->
    <div id="preloader" class="preloader">
        <div class="animation-preloader">
            <div class="spinner">
            </div>
            <div class="txt-loading">
                <span data-text-preloader="I" class="letters-loading">
                    I
                </span>
                <span data-text-preloader="N" class="letters-loading">
                    N
                </span>
                <span data-text-preloader="Y" class="letters-loading">
                    Y
                </span>
                <span data-text-preloader="M" class="letters-loading">
                    M
                </span>
                <span data-text-preloader="A" class="letters-loading">
                    A
                </span>
                <span data-text-preloader="R" class="letters-loading">
                    R
                </span>
                <span data-text-preloader="T" class="letters-loading">
                    T
                </span>
                <br>
                <span data-text-preloader="L" class="letters-loading">
                    L
                </span>
                <span data-text-preloader="A" class="letters-loading">
                    A
                </span>
                <span data-text-preloader="B" class="letters-loading">
                    B
                </span>
                <span data-text-preloader="S" class="letters-loading">
                    S
                </span>
            </div>
            <p class="text-center">Loading</p>
        </div>
        <div class="loader">
            <div class="row">
                <div class="col-3 loader-section section-left">
                    <div class="bg"></div>
                </div>
                <div class="col-3 loader-section section-left">
                    <div class="bg"></div>
                </div>
                <div class="col-3 loader-section section-right">
                    <div class="bg"></div>
                </div>
                <div class="col-3 loader-section section-right">
                    <div class="bg"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Back To Top Start -->
    <button id="back-top" class="back-to-top">
        <i class="fa-regular fa-arrow-up"></i>
    </button>

    <!--<< Mouse Cursor Start >>-->
    <div class="mouse-cursor cursor-outer"></div>
    <div class="mouse-cursor cursor-inner"></div>

    <!-- Offcanvas Area Start -->
    <div class="fix-area">
        <div class="offcanvas__info">
            <div class="offcanvas__wrapper">
                <div class="offcanvas__content">
                    <div class="offcanvas__top mb-5 d-flex justify-content-between align-items-center">
                        <div class="offcanvas__logo">
                            <a href="index.php">
                                <img src="assets/img/logo.png" alt="logo-img" width="150">
                            </a>
                        </div>
                        <div class="offcanvas__close">
                            <button>
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    </div>
                    <p class="text d-none d-xl-block">
                        Inymart Labs is a next-generation Search Visibility & Web Traffic Generation company helping brands dominate Google Search, Google Maps, Voice Search (Alexa, Google assistant & Siri) and AI-based Search Engines such as ChatGPT, Gemini, Copilot, Perplexity, Claude, Grok and DeepSeek.
                    </p>
                    <div class="mobile-menu fix mb-3"></div>
                    <div class="offcanvas__contact">
                        <h4>Contact Info</h4>
                        <ul>
                            <li class="d-flex align-items-center">
                                <div class="offcanvas__contact-icon">
                                    <i class="fal fa-map-marker-alt"></i>
                                </div>
                                <div class="offcanvas__contact-text">
                                    <a target="_blank" href="#">No.17, C3, 3rd Floor, Ayodhya Complex, Thennur High Road, Srinivasapuram, Tennur, Tiruchirappalli, Tamil Nadu 620017.</a>
                                </div>
                            </li>
                            <li class="d-flex align-items-center">
                                <div class="offcanvas__contact-icon mr-15">
                                    <i class="fal fa-envelope"></i>
                                </div>
                                <div class="offcanvas__contact-text">
                                    <a href="https://mail.google.com/mail/?view=cm&fs=1&to=ceo@inymartlabs.com" target="_blank"><span>ceo@inymartlabs.com</span></a>
                                </div>
                            </li>
                            <li class="d-flex align-items-center">
                                <div class="offcanvas__contact-icon mr-15">
                                    <i class="fal fa-clock"></i>
                                </div>
                                <div class="offcanvas__contact-text">
                                    <a target="_blank" href="#">Mon-Sat, 10am -6.30pm</a>
                                </div>
                            </li>
                            <li class="d-flex align-items-center">
                                <div class="offcanvas__contact-icon mr-15">
                                    <i class="far fa-phone"></i>
                                </div>
                                <div class="offcanvas__contact-text">
                                    <a href="tel:+919994723446">+91 9994723446</a>
                                </div>
                            </li>
                        </ul>
                        <div class="header-button mt-4">

                        </div>
                        <div class="main-button">
                            <a href="https://mail.google.com/mail/?view=cm&fs=1&to=ceo@inymartlabs.com" target="_blank"> <span class="theme-btn ">ceo@inymartlabs.com </span></a>
                        </div>
                        <div class="social-icon d-flex align-items-center">
                            <a href="https://www.facebook.com/profile.php?id=61583856676865" target="_blank"><i class="fab fa-facebook-f"></i></a>
                            <a href="https://www.instagram.com/inymart_labs/" target="_blank"><i class="fab fa-instagram"></i></a>
                            <a href="https://www.youtube.com/@InymartLabs" target="_blank"><i class="fab fa-youtube"></i></a>
                            <a href="https://www.linkedin.com/company/inymartlabs/" target="_blank"><i class="fab fa-linkedin-in"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="offcanvas__overlay"></div>

    <!-- Header Section Start -->
    <header id="header-sticky" class="header-1">
        <div class="container-fluid">
            <div class="mega-menu-wrapper">
                <div class="header-main">
                    <div class="logo">
                        <a href="index.php" class="header-logo">
                            <img src="assets/img/logo.png" alt="logo-img" width="200">
                        </a>
                        <a href="index.php" class="header-logo-2">
                            <img src="assets/img/logo.png" alt="logo-img" width="200">
                        </a>
                    </div>
                    <div class="mean__menu-wrapper">
                        <div class="main-menu">
                            <nav id="mobile-menu">
                                <ul>
                                    <li class="">
                                        <a href="#home">
                                            Home

                                        </a>


                                    </li>
                                    <li class="">
                                        <a href="#about">
                                            About us

                                        </a>


                                    </li>

                                    <li>
                                        <a href="#why-choose-us">
                                            Why choose us

                                        </a>

                                    </li>
                                    <li class="has-dropdown">
                                        <a href="#services">
                                            Services
                                            <i class="fa-solid fa-chevron-down"></i>
                                        </a>
                                        <ul class="submenu">
                                            <li><a href="#services">Basic Package</a></li>
                                            <li><a href="#services">Premium Package</a></li>
                                            <li><a href="#services">Ecommerce Package</a></li>

                                        </ul>
                                    </li>
                                    <li>
                                        <a href="#contact">Contact Us</a>
                                    </li>
                                </ul>
                            </nav>
                        </div>
                    </div>
                    <div class="header-right d-flex justify-content-end align-items-center">

                        <div class="main-button">
                            <a href="https://mail.google.com/mail/?view=cm&fs=1&to=ceo@inymartlabs.com" target="_blank"> <span class="theme-btn" style="text-transform: none;">ceo@inymartlabs.com</span></a>
                        </div>
                        <div class="header__hamburger d-xl-none my-auto">
                            <div class="sidebar__toggle">
                                <i class="fas fa-bars"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Hero Section Start -->
    <section class="agntix-hero agntix-hero-dark">

        <div class="agntix-main-title-block">
            <h1 class="agntix-main-title">AI-DRIVEN WEB TRAFFIC GENERATION COMPANY</SPAN></h1>
            <p class="agntix-subtitle">Let’s talk! No bots. No waiting. Just real humans helping you grow</p>
            <a href="#" class="agntix-btn  popup-trigger">Work With Us →</a>

        </div>

        <div class="agntix-cursor-layer"></div>

    </section>


    <!-- About Section Start -->
    <section id="about" class="about-section fix section-padding" style="background-image: url('assets/img/about/about-bg.png');">
        <div class="left-shape float-bob-y">
            <img src="assets/img/about/left-shape.png" alt="img">
        </div>
        <div class="container">
            <div class="brand-wrapper">
                <h4 class="brand-title">50 + Brands Trust Us</h4>
                <div class="swiper brand-slider">
                    <div class="swiper-wrapper">
                        <div class="swiper-slide">
                            <div class="brand-img center">
                                <img src="assets/img/brand/01.png" alt="img">
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="brand-img center">
                                <img src="assets/img/brand/02.png" alt="img">
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="brand-img center">
                                <img src="assets/img/brand/03.png" alt="img">
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="brand-img center">
                                <img src="assets/img/brand/04.png" alt="img">
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="brand-img center">
                                <img src="assets/img/brand/05.png" alt="img">
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="brand-img center">
                                <img src="assets/img/brand/06.png" alt="img">
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="brand-img center">
                                <img src="assets/img/brand/07.png" alt="img">
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="brand-img center">
                                <img src="assets/img/brand/08.png" alt="img">
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="brand-img center">
                                <img src="assets/img/brand/09.png" alt="img">
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="brand-img center">
                                <img src="assets/img/brand/10.png" alt="img">
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="brand-img center">
                                <img src="assets/img/brand/11.webp" alt="img">
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="brand-img center">
                                <img src="assets/img/brand/12.webp" alt="img">
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="brand-img center">
                                <img src="assets/img/brand/13.png" alt="img">
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="brand-img center">
                                <img src="assets/img/brand/14.png" alt="img">
                            </div>
                        </div>

                    </div>
                </div>
            </div>
            <div class="about-wrapper">
                <div class="row g-4 " style="justify-content: center; align-items:center;">
                    <div class="col-lg-6">
                        <div class="about-image wow fadeInLeft" data-wow-duration="1.5s" data-wow-delay="0.3s">
                            <img src="assets/img/about.png" alt="image" style="width:100%; height: 400px;
                            max-width:600px;object-fit: cover; border-radius: 20px; box-shadow: 0px 0px 18px black;">
                        </div>

                    </div>
                    <div class="col-lg-6">
                        <div class="about-content">
                            <div class="section-title">
                                <div class="sub-title bg-color-2 wow fadeInUp">
                                    <span>ABOUT COMPANY</span>
                                </div>
                                <h2 class="wow fadeInUp" data-wow-delay=".3s">
                                    Digital Visibility Company
                                </h2>
                            </div>
                            <p class="mt-3 mb-2 mt-md-0 wow fadeInUp" data-wow-delay=".5s" style="font-size: 18px;">
                                Founded in 2016, <b>Inymart Labs</b> brings over 9+ years of proven expertise, serving clients across India, UAE, UK, and the USA, delivering measurable visibility, qualified leads, and higher conversion rates through data-driven search strategies.
                            </p>
                            <p class="mt-3  mt-md-0 wow fadeInUp" data-wow-delay=".5s" style="font-size: 18px;">
                                We integrate <b>SEO, Local SEO, AI Search Optimization, and Generative Engine Optimization (GEO)</b> to ensure your business dominates every search platform your customers use.


                            </p>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- why-choose -s-->



    <section class="audience-section fix section-padding" id="why-choose-us">
        <div class="container">

            <div class="col-lg-12 mb-5">
                <div class="about-content text-center">
                    <div class="section-title">
                        <div class="sub-title bg-color-2">
                            <span>Why Choose Us</span>
                        </div>
                        <!-- <h2 class="mb-5">Our Dedicated Expert Team</h2> -->
                    </div>
                </div>
            </div>

            <!-- GRID -->
            <div class="row g-4">

                <div class="col-lg-4 col-md-6">
                    <div class="gradient-card g1">
                        <p>
                            We don’t chase traffic — we engineer discoverability.
                            Real visibility where your customers actually search.
                        </p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="gradient-card g2">
                        <p>
                            Built for today’s search, not yesterday’s SEO.
                            Intent, voice, location, and AI-driven discovery.
                        </p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="gradient-card g3">
                        <p>
                            Not guesswork — data speaks at Inymart Labs.
                            Measurable outcomes backed by real analytics.
                        </p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="gradient-card g4">
                        <p>
                            Visible + Reachable + Clickable + Buyable.
                            A growth formula designed for conversions.
                        </p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="gradient-card g5">
                        <p>
                            Clear reporting and measurable growth —
                            no confusing jargon or vanity metrics.
                        </p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="gradient-card g6">
                        <p>
                            Traffic without intent is noise.
                            We bring visitors who are ready to engage, enquire, and convert. 
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Team Section Start -->
    <section id="team" class="team-section-3 fix section-padding">
        <div class="container-fluid">

            <div class="col-lg-12 mb-5">
                <div class="about-content text-center">
                    <div class="section-title">
                        <div class="sub-title bg-color-2">
                            <span>Our Team</span>
                        </div>
                        <!-- <h2 class="mb-5">Our Dedicated Expert Team</h2> -->
                    </div>
                </div>
            </div>

            <div class="row g-4">

                <!-- TEAM MEMBER -->
                <div class="col-xl-3 col-lg-6 col-md-6">
                    <div class="team-card-items mt-0">
                        <div class="team-image">
                            <img src="assets/img/ceo.webp" alt="img">
                        </div>
                        <div class="team-content">
                            <h3><a href="">Mr. Manoj Jeevagan</a></h3>
                            <p>Web Traffic Ideator</p>
                        </div>
                        <div class="icon-shape">
                            <img src="assets/img/team/icon-shape.png" alt="img">
                            <div class="social-profile">
                                <ul class="team-links">
                                    <li><a href="#"><i class="fab fa-instagram"></i></a></li>
                                    <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                                    <li><a href="#"><i class="fa-brands fa-twitter"></i></a></li>
                                    <li><a href="#"><i class="fab fa-linkedin-in"></i></a></li>
                                </ul>
                                <span class="plus-btn"><a href="https://www.linkedin.com/in/manojjeevagan/" target="_blank"><i class="fab fa-linkedin-in"></i></a></span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- TEAM MEMBER -->
                <div class="col-xl-3 col-lg-6 col-md-6">
                    <div class="team-card-items mt-0">
                        <div class="team-image">
                            <img src="assets/img/deen.png" alt="img">
                        </div>
                        <div class="team-content">
                            <h3><a href="">Mr. Deen Mohamed</a></h3>
                            <p>Traffic Team Manager</p>
                        </div>
                        <div class="icon-shape">
                            <img src="assets/img/team/icon-shape.png" alt="img">
                            <div class="social-profile">
                                <ul class="team-links">
                                    <li><a href="#"><i class="fab fa-instagram"></i></a></li>
                                    <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                                    <li><a href="#"><i class="fa-brands fa-twitter"></i></a></li>
                                    <li><a href="#"><i class="fab fa-linkedin-in"></i></a></li>
                                </ul>
                                <span class="plus-btn"><a href="https://www.linkedin.com/in/deen-mohamed-j-54878133a/" target="_blank"><i class="fab fa-linkedin-in"></i></a></span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- TEAM MEMBER -->
                <div class="col-xl-3 col-lg-6 col-md-6">
                    <div class="team-card-items mt-0">
                        <div class="team-image">
                            <img src="assets/img/ajith-web-lead2.png" alt="img">
                        </div>
                        <div class="team-content">
                            <h3><a href="">Mr. Ajith Kumar</a></h3>
                            <p>Web Team Lead</p>
                        </div>
                        <div class="icon-shape">
                            <img src="assets/img/team/icon-shape.png" alt="img">
                            <div class="social-profile">
                                <ul class="team-links">
                                    <li><a href="#"><i class="fab fa-instagram"></i></a></li>
                                    <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                                    <li><a href="#"><i class="fa-brands fa-twitter"></i></a></li>
                                    <li><a href="#"><i class="fab fa-linkedin-in"></i></a></li>
                                </ul>
                                <span class="plus-btn"><a href="https://www.linkedin.com/in/ajith-kumar-556a4a265?utm_source=share&utm_campaign=share_via&utm_content=profile&utm_medium=android_app" target="_blank"><i class="fab fa-linkedin-in"></i></a></span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- TEAM MEMBER -->
                <div class="col-xl-3 col-lg-6 col-md-6">
                    <div class="team-card-items mt-0">
                        <div class="team-image">
                            <img src="assets/img/shan.png" alt="img">
                        </div>
                        <div class="team-content">
                            <h3><a href="">Ms. Shanthini</a></h3>
                            <p>Traffic Team Co-ordinator</p>
                        </div>
                        <div class="icon-shape">
                            <img src="assets/img/team/icon-shape.png" alt="img">
                            <div class="social-profile">
                                <ul class="team-links">
                                    <li><a href="#"><i class="fab fa-instagram"></i></a></li>
                                    <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                                    <li><a href="#"><i class="fa-brands fa-twitter"></i></a></li>
                                    <li><a href="#"><i class="fab fa-linkedin-in"></i></a></li>
                                </ul>
                                <span class="plus-btn"><a href="https://www.linkedin.com/in/shanthini-ananthan-2953a2248/" target="_blank"><i class="fab fa-linkedin-in"></i></a></span>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- map section -->

    <div class="col-lg-12 ">
        <div class="about-content text-center">
            <div class="section-title">
                <div class="sub-title bg-color-2">
                    <span>Our Clients Presence</span>
                </div>
                <!-- <h2 class="mb-5">Our Dedicated Expert Team</h2> -->
            </div>
        </div>
    </div>
    <section class="global-presence">

        <!-- Background -->
        <div class="map-bg"></div>

        <!-- CITY PINS -->
        <div class="pin pin-usa" style="--phase: 0s">
            <span class="pulse"></span>
            <div class="tooltip">USA</div>
        </div>

        <div class="pin pin-india" style="--phase: 2.1s">
            <span class="pulse"></span>
            <div class="tooltip">INDIA</div>
        </div>

        <div class="pin pin-dubai" style="--phase: 1.3s">
            <span class="pulse"></span>
            <div class="tooltip">UAE</div>
        </div>

        <div class="pin pin-aus" style="--phase: 1.8s">
            <span class="pulse"></span>
            <div class="tooltip">AUSTRALIA </div>
        </div>

        <div class="pin pin-uk" style="--phase: 2.3s">
            <span class="pulse"></span>
            <div class="tooltip">UNITED KINGDOM</div>
        </div>


        <!-- AMBIENT FX -->
        <div class="comet comet-1"></div>
        <div class="comet comet-2"></div>
        <div class="rocket"></div>

    </section>
    <!-- map-section-end -->

    <!-- pricing end -->
    <section class="pricing-section section-padding" id="services">
        <!-- <div class="left-shape float-bob-y">
            <img src="assets/img/pricing-left.png" alt="img">
        </div> -->
        <div class="container">
            <div class="row">
                <div class="col-lg-12 mb-3">
                    <div class="about-content text-center">
                        <div class="section-title">
                            <div class="sub-title bg-color-2">
                                <span>Visibility Solutions</span>
                            </div>
                            <!-- <h2 class="mb-5">Experience Unmatched IT Excellence</h2> -->
                        </div>
                    </div>
                </div>
                <div class="col-xl-12">
                    <div class="tab-content">
                        <div id="monthly" class="tab-pane fade show active" role="tabpanel">
                            <div class="row g-4">
                                <div class="col-xl-4 col-lg-4 col-md-4 wow fadeInUp" data-wow-delay=".3s" style="visibility: visible; animation-delay: 0.3s; animation-name: fadeInUp;">
                                    <div class="pricing-box-items style-2">
                                        <div class="pricing-header">
                                            <div class="content">
                                                <h4 class="">Basic Package</h4>
                                                <!-- <h2>$99 <sub>/ Month</sub></h2> -->
                                            </div>
                                            <!-- <div class="icon">
                                                <img src="assets/img/cloud.png" alt="img" width="90">
                                            </div> -->
                                        </div>
                                        <ul class="price-list">
                                            <li>
                                                <span class="price-1"><i class="fa-regular fa-check"></i>Google Business Profile Setup & Verification</span>
                                                <!-- <span class="icon"><i class="fa-regular fa-circle-question"></i></span> -->
                                            </li>
                                            <li>
                                                <span class="price-1"><i class="fa-regular fa-check"></i>Location-Based Keyword Research</span>
                                                <!-- <span class="icon"><i class="fa-regular fa-circle-question"></i></span> -->
                                            </li>
                                            <li>
                                                <span class="price-1"><i class="fa-regular fa-check"></i>Business Category & Service Optimization</span>
                                                <!-- <span class="icon"><i class="fa-regular fa-circle-question"></i></span> -->
                                            </li>
                                            <li>
                                                <span class="price-1"><i class="fa-regular fa-check"></i>Optimized Business Description</span>
                                                <!-- <span class="icon"><i class="fa-regular fa-circle-question"></i></span> -->
                                            </li>
                                            <li>
                                                <span class="price-1"><i class="fa-regular fa-check"></i> Google Map Ranking Optimization (Local SEO Signals)

                                                </span>
                                                <!-- <span class="icon"><i class="fa-regular fa-circle-question"></i></span> -->
                                            </li>
                                            <li>
                                                <span class="price-1 color-2"><i class="fa-solid fa-check"></i>Geo-Tagged Image Upload & Optimization</span>
                                                <!-- <span class="icon"><i class="fa-regular fa-circle-question"></i></span> -->
                                            </li>
                                            <li>
                                                <span class="price-1 color-2"><i class="fa-solid fa-check"></i>NAP Accuracy (Name, Address, Phone Consistency)</span>
                                                <!-- <span class="icon"><i class="fa-regular fa-circle-question"></i></span> -->
                                            </li>
                                            <li>
                                                <span class="price-1 color-2"><i class="fa-solid fa-check"></i>Customer Review Strategy (Google Reviews)</span>
                                                <!-- <span class="icon"><i class="fa-regular fa-circle-question"></i></span> -->
                                            </li>
                                            <li>
                                                <span class="price-1 color-2"><i class="fa-solid fa-check"></i>Online Reputation Management (Google + Other Review Platforms)

                                                </span>
                                                <!-- <span class="icon"><i class="fa-regular fa-circle-question"></i></span> -->
                                            </li>
                                            <li>
                                                <span class="price-1 color-2"><i class="fa-solid fa-check"></i>Business Presence on Other Review Websites</span>
                                                <!-- <span class="icon"><i class="fa-regular fa-circle-question"></i></span> -->
                                            </li>
                                            <li>
                                                <span class="price-1 color-2"><i class="fa-solid fa-check"></i>Local Business Visibility Tracking & Monitoring</span>
                                                <!-- <span class="icon"><i class="fa-regular fa-circle-question"></i></span> -->
                                            </li>
                                            <li>
                                                <span class="price-1 color-2"><i class="fa-solid fa-check"></i>Calls, Directions & Enquiry Performance Analysis</span>
                                                <!-- <span class="icon"><i class="fa-regular fa-circle-question"></i></span> -->
                                            </li>
                                        </ul>
                                        <div class="price-button">
                                            <a href="#" class="theme-btn  popup-trigger" data-plan="Basic Package">Get Started Now <i class="fa-regular fa-arrow-right-long"></i></a>
                                        </div>
                                        <!-- popup -->

                                    </div>
                                </div>
                                <div class="col-xl-4 col-lg-4 col-md-4 wow fadeInUp" data-wow-delay=".5s" style="visibility: visible; animation-delay: 0.5s; animation-name: fadeInUp;">
                                    <div class="pricing-box-items style-2">
                                        <div class="pricing-header">
                                            <div class="content">
                                                <h4 class="">Premium Package</h4>
                                                <!-- <h2>$149 <sub>/ Month</sub></h2> -->
                                            </div>
                                            <!-- <div class="icon">
                                                <img src="assets/img/cloud.png" alt="img" width="90">
                                            </div> -->
                                        </div>
                                        <ul class="price-list">
                                            <li>
                                                <span class="price-1"><i class="fa-regular fa-check"></i>Complete Website SEO Audit</span>
                                                <!-- <span class="icon"><i class="fa-regular fa-circle-question"></i></span> -->
                                            </li>
                                            <li>
                                                <span class="price-1"><i class="fa-regular fa-check"></i>Advanced Keyword & Search Intent Research</span>
                                                <!-- <span class="icon"><i class="fa-regular fa-circle-question"></i></span> -->
                                            </li>
                                            <li>
                                                <span class="price-1"><i class="fa-regular fa-check"></i>On-Page SEO Optimization</span>
                                                <!-- <span class="icon"><i class="fa-regular fa-circle-question"></i></span> -->
                                            </li>
                                            <li>
                                                <span class="price-1"><i class="fa-regular fa-check"></i>Technical SEO Optimization</span>
                                                <!-- <span class="icon"><i class="fa-regular fa-circle-question"></i></span> -->
                                            </li>
                                            <li>
                                                <span class="price-1"><i class="fa-regular fa-check"></i>Link Building/Backlinks</span>
                                                <!-- <span class="icon"><i class="fa-regular fa-circle-question"></i></span> -->
                                            </li>
                                            <li>
                                                <span class="price-1 color-2"><i class="fa-solid fa-check"></i>Google Business Profile Advanced Optimization</span>
                                                <!-- <span class="icon"><i class="fa-regular fa-circle-question"></i></span> -->
                                            </li>
                                            <li>
                                                <span class="price-1 color-2"><i class="fa-solid fa-check"></i>Content Optimization for Search & Users</span>
                                                <!-- <span class="icon"><i class="fa-regular fa-circle-question"></i></span> -->
                                            </li>
                                            <li>
                                                <span class="price-1 color-2"><i class="fa-solid fa-check"></i>Voice Search Optimization (Alexa, Siri, Google Assistant)</span>
                                                <!-- <span class="icon"><i class="fa-regular fa-circle-question"></i></span> -->
                                            </li>
                                            <li>
                                                <span class="price-1 color-2"><i class="fa-solid fa-check"></i>AI Engine search optimization</span>
                                                <!-- <span class="icon"><i class="fa-regular fa-circle-question"></i></span> -->
                                            </li>
                                            <li>
                                                <span class="price-1 color-2"><i class="fa-solid fa-check"></i>Schema Markup & Structured Data Implementation</span>
                                                <!-- <span class="icon"><i class="fa-regular fa-circle-question"></i></span> -->
                                            </li>
                                            <li>
                                                <span class="price-1 color-2"><i class="fa-solid fa-check"></i>Online Reputation & Brand Authority Management</span>
                                                <!-- <span class="icon"><i class="fa-regular fa-circle-question"></i></span> -->
                                            </li>
                                            <li>
                                                <span class="price-1 color-2"><i class="fa-solid fa-check"></i>Enquiries/calls/conversions
                                                </span>
                                                <!-- <span class="icon"><i class="fa-regular fa-circle-question"></i></span> -->
                                            </li>
                                        </ul>
                                        <div class="price-button">
                                            <a href="#" class="theme-btn  popup-trigger" data-plan="Premium Package">Get Started Now <i class="fa-regular fa-arrow-right-long"></i></a>
                                        </div>
                                        <!-- popup -->

                                    </div>
                                </div>
                                <div class="col-xl-4 col-lg-4 col-md-4 wow fadeInUp" data-wow-delay=".5s" style="visibility: visible; animation-delay: 0.5s; animation-name: fadeInUp;">
                                    <div class="pricing-box-items style-2">
                                        <div class="pricing-header">
                                            <div class="content">
                                                <h4 class="">Ecommerce Package</h4>
                                                <!-- <h2>$149 <sub>/ Month</sub></h2> -->
                                            </div>
                                            <!-- <div class="icon">
                                                <img src="assets/img/cloud.png" alt="img" width="90">
                                            </div> -->
                                        </div>
                                        <ul class="price-list">
                                            <li>
                                                <span class="price-1"><i class="fa-regular fa-check"></i>Complete Ecommerce Website SEO Audit</span>
                                                <!-- <span class="icon"><i class="fa-regular fa-circle-question"></i></span> -->
                                            </li>
                                            <li>
                                                <span class="price-1"><i class="fa-regular fa-check"></i>Product & Category Keyword + Search Intent Research</span>
                                                <!-- <span class="icon"><i class="fa-regular fa-circle-question"></i></span> -->
                                            </li>
                                            <li>
                                                <span class="price-1"><i class="fa-regular fa-check"></i>Product Page SEO Optimization</span>
                                                <!-- <span class="icon"><i class="fa-regular fa-circle-question"></i></span> -->
                                            </li>
                                            <li>
                                                <span class="price-1"><i class="fa-regular fa-check"></i>Category Page Structure & Optimization</span>
                                                <!-- <span class="icon"><i class="fa-regular fa-circle-question"></i></span> -->
                                            </li>
                                            <li>
                                                <span class="price-1"><i class="fa-regular fa-check"></i>Technical SEO for Ecommerce Platforms</span>
                                                <!-- <span class="icon"><i class="fa-regular fa-circle-question"></i></span> -->
                                            </li>
                                            <li>
                                                <span class="price-1 color-2"><i class="fa-solid fa-check"></i>Off Page Optimization</span>
                                                <!-- <span class="icon"><i class="fa-regular fa-circle-question"></i></span> -->
                                            </li>
                                            <li>
                                                <span class="price-1 color-2"><i class="fa-solid fa-check"></i>Answer Engine Optimization (AEO) for Products & FAQs</span>
                                                <!-- <span class="icon"><i class="fa-regular fa-circle-question"></i></span> -->
                                            </li>
                                            <li>
                                                <span class="price-1 color-2"><i class="fa-solid fa-check"></i>Generative Engine Optimization (GEO) for AI Search Visibility</span>
                                                <!-- <span class="icon"><i class="fa-regular fa-circle-question"></i></span> -->
                                            </li>
                                            <li>
                                                <span class="price-1 color-2"><i class="fa-solid fa-check"></i>Schema Markup for Products (Price, Rating, Availability)</span>
                                                <!-- <span class="icon"><i class="fa-regular fa-circle-question"></i></span> -->
                                            </li>
                                            <li>
                                                <span class="price-1 color-2"><i class="fa-solid fa-check"></i>Site Speed & Performance Optimization</span>
                                                <!-- <span class="icon"><i class="fa-regular fa-circle-question"></i></span> -->
                                            </li>
                                            <li>
                                                <span class="price-1 color-2"><i class="fa-solid fa-check"></i>Customer Reviews & Trust Signal Optimization</span>
                                                <!-- <span class="icon"><i class="fa-regular fa-circle-question"></i></span> -->
                                            </li>
                                            <li>
                                                <span class="price-1 color-2"><i class="fa-solid fa-check"></i>Sales, Traffic & Conversion Performance Tracking</span>
                                                <!-- <span class="icon"><i class="fa-regular fa-circle-question"></i></span> -->
                                            </li>
                                        </ul>
                                        <div class="price-button">
                                            <a href="#" class="theme-btn  popup-trigger" data-plan="Ecommerce Package">Get Started Now <i class="fa-regular fa-arrow-right-long"></i></a>
                                        </div>
                                        <!-- popup -->

                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- pricing end -->

    <!-- Testimonial Section Start -->


    <section class="testimonial-section fix section-padding" style="padding-top:5px">
        <div class="container">

            <div class="section-title-area text-center mb-5" style="justify-content: center;">
                <div class="section-title">
                    <div class="sub-title bg-color-2">
                        <span>TESTIMONIALS</span>
                    </div>
                    <h2 style="font-size:38px">
                        What our awesome customers say
                    </h2>
                </div>
            </div>

            <div class="testimonial-slider-row">

                <button class="testimoniall-nav testimonial-prev">
                    <i class="fa-regular fa-arrow-left-long"></i>
                </button>

                <div class="swiper testimoniall-slider">
                    <div class="swiper-wrapper">

                        <div class="swiper-slide">
                            <div class="video-testimonial">
                                <iframe src="https://www.youtube.com/embed/8LSt8_11wbQ" allowfullscreen></iframe>
                            </div>
                        </div>

                        <div class="swiper-slide">
                            <div class="video-testimonial">
                                <iframe src="https://www.youtube.com/embed/8LSt8_11wbQ" allowfullscreen></iframe>
                            </div>
                        </div>

                        <div class="swiper-slide">
                            <div class="video-testimonial">
                                <iframe src="https://www.youtube.com/embed/8LSt8_11wbQ" allowfullscreen></iframe>
                            </div>
                        </div>

                    </div>
                </div>

                <button class="testimoniall-nav testimonial-next">
                    <i class="fa-regular fa-arrow-right-long"></i>
                </button>

            </div>
        </div>
    </section>



    <script>
        document.addEventListener("DOMContentLoaded", function() {
            new Swiper(".testimoniall-slider", {
                slidesPerView: 3,
                spaceBetween: 20,
                loop: true,
                speed: 600,

                navigation: {
                    nextEl: ".testimonial-next",
                    prevEl: ".testimonial-prev",
                },

                breakpoints: {
                    0: {
                        slidesPerView: 1
                    },
                    768: {
                        slidesPerView: 2
                    },
                    1200: {
                        slidesPerView: 3
                    }
                }
            });
        });
    </script>




    <!-- Contact Section Start -->
    <section id="contact" class="contact-section fix section-padding mb-5">
        <div class="container">
            <div class="section-title-area">
                <div class="section-title">
                    <!-- <div class="sub-title bg-color-3 wow fadeInUp">
                        <span class="wow fadeInUp">Contact us</span>
                    </div> -->
                    <h3 class="text-white wow fadeInUp" data-wow-delay=".3s">
                        Visit Our Space! A place where ideas become results.
                    </h3>
                </div>
                <!-- <p class="white-text wow fadeInUp" data-wow-delay=".5s">
                    Visit Our Space <br> A place where ideas become results.

                </p> -->
            </div>
            <div class="contact-wrapper">
                <div class="row g-4">
                    <div class="col-xl-6">
                        <div class="contact-form-area">
                            <h3>Get in Touch</h3>
                            <form action="mail.php" id="contact-form" method="POST">
                                <div class="row g-4">
                                    <div class="col-lg-6">
                                        <div class="form-clt">
                                            <input type="text" name="name" id="name" placeholder="Full Name">
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="form-clt">
                                            <input type="text" name="email" id="email" placeholder="Email Address">
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="form-clt">
                                            <input type="number" name="number" id="number" placeholder="Phone Number">
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="form-clt">
                                            <select name="subject" class="single-select" aria-label="Shop order">
                                                <option value="subject" selected="selected">Subject</option>
                                                <option value="complain">Website</option>
                                                <option value="greetings">SEO</option>
                                                <option value="date">AEO</option>
                                                <option value="price">GEO</option>
                                                <option value="order">Other</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="form-clt">
                                            <textarea name="message" id="message" placeholder="Messages"></textarea>
                                        </div>
                                    </div>
                                    <!-- <div class="col-12">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" value=""
                                                id="flexCheckChecked" checked="">
                                            <label class="form-check-label" for="flexCheckChecked">
                                                Collaboratively formulate principle capital. Progressively evolve user
                                            </label>
                                        </div>
                                    </div> -->
                                    <div class="col-lg-12">
                                        <button type="submit" class="theme-btn">
                                            SEND TO INYMART LABS
                                            <i class="fa-solid fa-arrow-right ms-1"></i>
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                    <div class="col-xl-6">
                        <div class="contact-map">
                            <!-- <iframe
                                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3918.918103359601!2d78.68172561483672!3d10.817579261390653!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3baaf5d5cb148e67%3A0x492170b1a0b0b1f8!2sInymart%20Institute%20of%20Digital%20Learning's%20%7CTop%20Digital%20Marketing%20Course%20In%20India%20and%20Best%20Digital%20Marketing%20Course!5e0!3m2!1sen!2sin!4v1598682848380!5m2!1sen!2sin"
                                style="border:0;" allowfullscreen="" loading="lazy"></iframe> -->

                            <div class="contact-info-wrapper">
                                <h2>Contact Info</h2>
                                <div class="shape-left">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="29" height="39" viewBox="0 0 29 39"
                                        fill="none">
                                        <path d="M0 0L29 39V0H0Z" fill="#6A47ED" />
                                    </svg>
                                </div>
                                <div class="shape-right">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="29" height="39" viewBox="0 0 29 39"
                                        fill="none">
                                        <path d="M29 0L0 39V0H29Z" fill="#6A47ED" />
                                    </svg>
                                </div>
                                <div class="contact-info style2">
                                    <div class="icon">
                                        <i class="fa-solid fa-location-dot"></i>
                                    </div>
                                    <div class="content">
                                        <h3>
                                            No.17, C3, 3rd Floor, Ayodhya Complex, Thennur High Road, Srinivasapuram, Tennur, Tiruchirappalli, Tamil Nadu 620017.
                                        </h3>
                                    </div>
                                </div>
                                <div class="contact-info style2">
                                    <div class="icon">
                                        <i class="fa-regular fa-phone"></i>
                                    </div>
                                    <div class="content">
                                        <h3>
                                            <a href="tel:9994723446">+91 9994723446</a>
                                        </h3>
                                    </div>
                                </div>
                                <div class="contact-info style2 border-none">
                                    <div class="icon">
                                        <i class="fa-regular fa-envelope"></i>
                                    </div>
                                    <div class="content">
                                        <h3>
                                            <a href="https://mail.google.com/mail/?view=cm&fs=1&to=ceo@inymartlabs.com" target="_blank" style="text-transform: none;">ceo@inymartlabs.com</a>
                                        </h3>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer Section Start -->
    <section class="footer-section footer-bg fix">
        <div class="container">
            <div class="footer-widgets-wrapper">
                <div class="row">
                    <div class="col-xl-4 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".2s">
                        <div class="single-footer-widget">
                            <div class="widget-head">
                                <a href="index.php">
                                    <img src="assets/img/logo.png" alt="img" width="200">
                                </a>
                            </div>
                            <div class="footer-content">
                                <p>
                                    Inymart Labs is a next-generation Search Visibility & Web Traffic Generation company helping brands dominate Google Search, Google Maps, Voice Search and AI-based Search Engines such as ChatGPT, Gemini, Copilot, Perplexity, Claude, Grok and DeepSeek
                                </p>
                                <div class="social-icon d-flex align-items-center">
                                    <a href="https://www.facebook.com/profile.php?id=61583856676865" target="_blank"><i class="fab fa-facebook-f"></i></a>
                                    <a href="https://www.instagram.com/inymart_labs/" target="_blank"><i class="fab fa-instagram"></i></a>
                                    <a href="https://www.youtube.com/@InymartLabs" target="_blank"><i class="fab fa-youtube"></i></a>
                                    <a href="https://www.linkedin.com/company/inymartlabs/" target="_blank"><i class="fab fa-linkedin-in"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4 col-lg-4 col-md-6 ps-lg-5 wow fadeInUp" data-wow-delay=".4s">
                        <div class="single-footer-widget">
                            <div class="widget-head">
                                <h3>Quick Links</h3>
                            </div>
                            <ul class="list-area">
                                <li>
                                    <a href="#about">
                                        <i class="fa-solid fa-chevrons-right"></i>
                                        About us
                                    </a>
                                </li>
                                <li>
                                    <a href="#services">
                                        <i class="fa-solid fa-chevrons-right"></i>
                                        Services
                                    </a>
                                </li>
                                <li>
                                    <a href="#why-choose-us">
                                        <i class="fa-solid fa-chevrons-right"></i>
                                        Why choose us
                                    </a>
                                </li>
                                <!-- <li>
                                    <a href="faq.html">
                                        <i class="fa-solid fa-chevrons-right"></i>
                                        FAQ’S
                                    </a>
                                </li> -->
                                <li>
                                    <a href="#contact">
                                        <i class="fa-solid fa-chevrons-right"></i>
                                        Contact Us
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <!-- <div class="col-xl-3 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".6s">
                        <div class="single-footer-widget">
                            <div class="widget-head">
                                <h3>Recent Posts</h3>
                            </div>
                            <div class="recent-post-area">
                                <div class="recent-post-items">
                                    <div class="thumb">
                                        <img src="assets/img/news/pp1.jpg" alt="post-img">
                                    </div>
                                    <div class="content">
                                        <ul class="post-date">
                                            <li>
                                                <i class="fa-solid fa-calendar-days me-2"></i>
                                                20 Feb, 2026
                                            </li>
                                        </ul>
                                        <h6>
                                            <a href="news-details.html">
                                                Top 5 Most Famous <br>
                                                Technology Trend In 2026
                                            </a>
                                        </h6>
                                    </div>
                                </div>
                                <div class="recent-post-items mb-0">
                                    <div class="thumb">
                                        <img src="assets/img/news/pp2.jpg" alt="post-img">
                                    </div>
                                    <div class="content">
                                        <ul class="post-date">
                                            <li>
                                                <i class="fa-solid fa-calendar-days me-2"></i>
                                                15 Dec, 2026
                                            </li>
                                        </ul>
                                        <h6>
                                            <a href="news-details.html">
                                                The Surfing Man Will Blow <br>
                                                Your Mind
                                            </a>
                                        </h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div> -->
                    <div class="col-xl-4 col-lg-4 col-md-6 ps-xl-5 wow fadeInUp" data-wow-delay=".8s">
                        <div class="single-footer-widget">
                            <div class="widget-head">
                                <h3>Contact Us</h3>
                            </div>
                            <div class="footer-content">
                                <ul class="contact-info">
                                    <li>
                                        <i class="fa-regular fa-envelope"></i>
                                        <a href="https://mail.google.com/mail/?view=cm&fs=1&to=ceo@inymartlabs.com" target="_blank">ceo@inymartlabs.com</a>
                                    </li>
                                    <li>
                                        <i class="fa-solid fa-phone-volume"></i>
                                        <a href="tel:919994723446">+91 9994723446</a>
                                    </li>
                                    <li>
                                        <i class="fa-solid fa-location"></i>
                                        <a href="">No.17, C3, 3rd Floor, Ayodhya Complex, Thennur High Road, Srinivasapuram, Tennur, Tiruchirappalli, Tamil Nadu 620017.</a>
                                    </li>
                                </ul>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <div class="container">
                <div class="footer-wrapper d-flex align-items-center justify-content-between">
                    <p class="wow fadeInLeft color-2" data-wow-delay=".3s">
                        © 2026 Inymart Labs. All Rights Reserved.
                    </p>
                    <ul class="footer-menu wow fadeInRight" data-wow-delay=".5s">
                        <li>
                            <a>
                                Terms & Conditions
                            </a>
                        </li>
                        <li>
                            <a>
                                Privacy Policies
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
            <a href="#" id="scrollUp" class="scroll-icon">
                <i class="far fa-arrow-up"></i>
            </a>
        </div>
    </section>

    <!--<< All JS Plugins >>-->
    <script src="assets/js/jquery-3.7.1.min.js"></script>
    <!--<< Viewport Js >>-->
    <script src="assets/js/viewport.jquery.js"></script>
    <!--<< Bootstrap Js >>-->
    <script src="assets/js/bootstrap.bundle.min.js"></script>
    <!--<< Nice Select Js >>-->
    <script src="assets/js/jquery.nice-select.min.js"></script>
    <!--<< Waypoints Js >>-->
    <script src="assets/js/jquery.waypoints.js"></script>
    <!--<< Counterup Js >>-->
    <script src="assets/js/jquery.counterup.min.js"></script>
    <!--<< Swiper Slider Js >>-->
    <script src="assets/js/swiper-bundle.min.js"></script>
    <!--<< MeanMenu Js >>-->
    <script src="assets/js/jquery.meanmenu.min.js"></script>
    <!--<< Magnific Popup Js >>-->
    <script src="assets/js/jquery.magnific-popup.min.js"></script>
    <!--<< Wow Animation Js >>-->
    <script src="https://unpkg.com/@lottiefiles/lottie-player@latest/dist/lottie-player.js"></script>

    <script src="assets/js/wow.min.js"></script>
    <!--<< Circle Progress Js >>-->
    <script src="assets/js/circle-progress.js"></script>
    <!--<< Main.js >>-->
    <script src="assets/js/main.js"></script>
    <script src="assets/js/gsap.js"></script>
</body>

</html>