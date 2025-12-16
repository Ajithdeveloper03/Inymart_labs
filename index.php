<!DOCTYPE html>
<html lang="en">
<!--<< Header Area >>-->

<head>
    <!-- ========== Meta Tags ========== -->
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="author" content="Inymart ">
    <meta name="description" content="Inymart Labs">
    <!-- ======== Page title ============ -->
    <title>Inymart</title>
    <!--<< Favcion >>-->
    <link rel="shortcut icon" href="assets/img/favicon.svg">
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
                            <a href="index.html">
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
                        Nullam dignissim, ante scelerisque the is euismod fermentum odio sem semper the is erat, a
                        feugiat leo urna eget eros. Duis Aenean a imperdiet risus.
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
                                    <a target="_blank" href="#">Main Street, Melbourne, Australia</a>
                                </div>
                            </li>
                            <li class="d-flex align-items-center">
                                <div class="offcanvas__contact-icon mr-15">
                                    <i class="fal fa-envelope"></i>
                                </div>
                                <div class="offcanvas__contact-text">
                                    <a href="mailto:info@example.com"><span
                                            class="mailto:info@example.com">info@example.com</span></a>
                                </div>
                            </li>
                            <li class="d-flex align-items-center">
                                <div class="offcanvas__contact-icon mr-15">
                                    <i class="fal fa-clock"></i>
                                </div>
                                <div class="offcanvas__contact-text">
                                    <a target="_blank" href="#">Mod-friday, 09am -05pm</a>
                                </div>
                            </li>
                            <li class="d-flex align-items-center">
                                <div class="offcanvas__contact-icon mr-15">
                                    <i class="far fa-phone"></i>
                                </div>
                                <div class="offcanvas__contact-text">
                                    <a href="tel:+11002345909">+11002345909</a>
                                </div>
                            </li>
                        </ul>
                        <div class="header-button mt-4">

                        </div>
                        <div class="main-button">
                            <a href="contact.html"> <span class="theme-btn"> Get Started </span><span
                                    class="arrow-btn"><i class="fa-regular fa-arrow-up-right"></i></span></a>
                        </div>
                        <div class="social-icon d-flex align-items-center">
                            <a href="#"><i class="fab fa-facebook-f"></i></a>
                            <a href="#"><i class="fab fa-twitter"></i></a>
                            <a href="#"><i class="fab fa-youtube"></i></a>
                            <a href="#"><i class="fab fa-linkedin-in"></i></a>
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
                        <a href="index.html" class="header-logo">
                            <img src="assets/img/logo.png" alt="logo-img" width="200">
                        </a>
                        <a href="index.html" class="header-logo-2">
                            <img src="assets/img/logo.png" alt="logo-img" width="200">
                        </a>
                    </div>
                    <div class="mean__menu-wrapper">
                        <div class="main-menu">
                            <nav id="mobile-menu">
                                <ul>
                                    <li class=" active menu-thumb">
                                        <a href="index.php">
                                            Home
                                            
                                        </a>
                                        
                                        
                                    </li>
                                    <li class=" active menu-thumb">
                                        <a href="index.php">
                                            About us
                                            
                                        </a>
                                        
                                        
                                    </li>
                                    <li class="has-dropdown">
                                        <a href="news.html">
                                            Services
                                            <i class="fa-solid fa-chevron-down"></i>
                                        </a>
                                        <ul class="submenu">
                                            <li><a href="about.html">Basic Package</a></li>
                                            <li><a href="team.html">Premium Package</a></li>
                                            <li><a href="team-details.html">Ecommerce Package</a></li>
                                           
                                        </ul>
                                    </li>
                                    <li>
                                        <a href="service-details.html">
                                            Why choose us
                                            
                                        </a>
                                        
                                    </li>
                                    
                                    <li>
                                        <a href="contact.html">Contact Us</a>
                                    </li>
                                </ul>
                            </nav>
                        </div>
                    </div>
                    <div class="header-right d-flex justify-content-end align-items-center">
                        
                        <div class="main-button">
                            <a href="contact.html"> <span class="theme-btn"> Get Started </span><span
                                    class="arrow-btn"><i class="fa-regular fa-arrow-up-right"></i></span></a>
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

    <!-- Search Area Start -->
    <!-- <div class="search-wrap">
        <div class="search-inner">
            <i class="fas fa-times search-close" id="search-close"></i>
            <div class="search-cell">
                <form method="get">
                    <div class="search-field-holder">
                        <input type="search" class="main-search-input" placeholder="Search...">
                    </div>
                </form>
            </div>
        </div>
    </div> -->

    <!-- Hero Section Start -->
   <section class="agntix-hero agntix-hero-dark">

  <!-- MOVING TITLE -->
  <h1 class="agntix-marquee">
    <span>AGNTIX · STUDIO · DESIGN · AGNTIX · STUDIO · DESIGN ·</span>
  </h1>

  <!-- IMAGE LAYER -->
  <div class="agntix-cursor-layer"></div>

  <!-- CTA -->
  <div class="agntix-cta-block">
    <p>Designing advanced & intuitive digital ecosystems.</p>
    <a href="#" class="agntix-btn">Explore work</a>
  </div>

</section>

    <!-- Marque Section Start -->
    <div class="marquee-section-1">
        <div class="mycustom-marque style-2">
            <div class="scrolling-wrap">
                <div class="comm">
                    <div class="cmn-textslide"><img src="assets/img/star.png" alt="img">THE BEST SOULTION</div>
                    <div class="cmn-textslide"><img src="assets/img/star.png" alt="img">THE BEST SOULTION</div>
                    <div class="cmn-textslide"><img src="assets/img/star.png" alt="img">THE BEST SOULTION</div>
                    <div class="cmn-textslide"><img src="assets/img/star.png" alt="img">THE BEST SOULTION</div>
                    <div class="cmn-textslide"><img src="assets/img/star.png" alt="img">THE BEST SOULTION</div>
                </div>
                <div class="comm">
                    <div class="cmn-textslide"><img src="assets/img/star.png" alt="img">THE BEST SOULTION</div>
                    <div class="cmn-textslide"><img src="assets/img/star.png" alt="img">THE BEST SOULTION</div>
                    <div class="cmn-textslide"><img src="assets/img/star.png" alt="img">THE BEST SOULTION</div>
                    <div class="cmn-textslide"><img src="assets/img/star.png" alt="img">THE BEST SOULTION</div>
                    <div class="cmn-textslide"><img src="assets/img/star.png" alt="img">THE BEST SOULTION</div>
                </div>
                <div class="comm">
                    <div class="cmn-textslide"><img src="assets/img/star.png" alt="img">THE BEST SOULTION</div>
                    <div class="cmn-textslide"><img src="assets/img/star.png" alt="img">THE BEST SOULTION</div>
                    <div class="cmn-textslide"><img src="assets/img/star.png" alt="img">THE BEST SOULTION</div>
                    <div class="cmn-textslide"><img src="assets/img/star.png" alt="img">THE BEST SOULTION</div>
                    <div class="cmn-textslide"><img src="assets/img/star.png" alt="img">THE BEST SOULTION</div>
                </div>
                <div class="comm">
                    <div class="cmn-textslide"><img src="assets/img/star.png" alt="img">THE BEST SOULTION</div>
                    <div class="cmn-textslide"><img src="assets/img/star.png" alt="img">THE BEST SOULTION</div>
                    <div class="cmn-textslide"><img src="assets/img/star.png" alt="img">THE BEST SOULTION</div>
                    <div class="cmn-textslide"><img src="assets/img/star.png" alt="img">THE BEST SOULTION</div>
                    <div class="cmn-textslide"><img src="assets/img/star.png" alt="img">THE BEST SOULTION</div>
                </div>
            </div>
        </div>
        <div class="mycustom-marque style-3">
            <div class="scrolling-wrap">
                <div class="comm">
                    <div class="cmn-textslide"><img src="assets/img/star.png" alt="img">THE BEST SOULTION</div>
                    <div class="cmn-textslide"><img src="assets/img/star.png" alt="img">THE BEST SOULTION</div>
                    <div class="cmn-textslide"><img src="assets/img/star.png" alt="img">THE BEST SOULTION</div>
                    <div class="cmn-textslide"><img src="assets/img/star.png" alt="img">THE BEST SOULTION</div>
                    <div class="cmn-textslide"><img src="assets/img/star.png" alt="img">THE BEST SOULTION</div>
                </div>
                <div class="comm">
                    <div class="cmn-textslide"><img src="assets/img/star.png" alt="img">THE BEST SOULTION</div>
                    <div class="cmn-textslide"><img src="assets/img/star.png" alt="img">THE BEST SOULTION</div>
                    <div class="cmn-textslide"><img src="assets/img/star.png" alt="img">THE BEST SOULTION</div>
                    <div class="cmn-textslide"><img src="assets/img/star.png" alt="img">THE BEST SOULTION</div>
                    <div class="cmn-textslide"><img src="assets/img/star.png" alt="img">THE BEST SOULTION</div>
                </div>
                <div class="comm">
                    <div class="cmn-textslide"><img src="assets/img/star.png" alt="img">THE BEST SOULTION</div>
                    <div class="cmn-textslide"><img src="assets/img/star.png" alt="img">THE BEST SOULTION</div>
                    <div class="cmn-textslide"><img src="assets/img/star.png" alt="img">THE BEST SOULTION</div>
                    <div class="cmn-textslide"><img src="assets/img/star.png" alt="img">THE BEST SOULTION</div>
                    <div class="cmn-textslide"><img src="assets/img/star.png" alt="img">THE BEST SOULTION</div>
                </div>
                <div class="comm">
                    <div class="cmn-textslide"><img src="assets/img/star.png" alt="img">THE BEST SOULTION</div>
                    <div class="cmn-textslide"><img src="assets/img/star.png" alt="img">THE BEST SOULTION</div>
                    <div class="cmn-textslide"><img src="assets/img/star.png" alt="img">THE BEST SOULTION</div>
                    <div class="cmn-textslide"><img src="assets/img/star.png" alt="img">THE BEST SOULTION</div>
                    <div class="cmn-textslide"><img src="assets/img/star.png" alt="img">THE BEST SOULTION</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Service Section Start -->
    <section class="service-section fix section-padding">
        <div class="left-shape float-bob-y">
            <img src="assets/img/service/left-shape.png" alt="img">
        </div>
        <div class="right-shape">
            <img src="assets/img/service/right-shape.png" alt="img">
        </div>
        <div class="bg-shape">
            <img src="assets/img/service/bg-shape.png" alt="img">
        </div>
        <div class="container">
            <div class="section-title-area">
                <div class="section-title">
                    <div class="sub-title wow fadeInUp">
                        <span>WHY services uS</span>
                    </div>
                    <h2 class="wow fadeInUp" data-wow-delay=".3s">
                        Use SEO to Drive Growth <br> at Your Business
                    </h2>
                </div>
                <p class="wow fadeInUp" data-wow-delay=".5s">
                    Pellentesque ut vehicula sapien <br> dictumst. Maecenas ante.
                </p>
            </div>
            <div class="row">
                <div class="col-xl-4 col-lg-6 col-md-6 wow fadeInUp" data-wow-delay=".3s">
                    <div class="service-box-items">
                        <div class="icon">
                            <img src="assets/img/service/icon-1.png" alt="img">
                        </div>
                        <div class="content">
                            <h4><a href="service-details.html">Digital Marketing</a></h4>
                            <p>Lorem dolor amet consectetur read adipiscing any more elit.</p>
                            <a href="service-details.html" class="link-btn">Read More <i
                                    class="fa-regular fa-arrow-right-long"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-6 col-md-6 wow fadeInUp" data-wow-delay=".5s">
                    <div class="service-box-items">
                        <div class="icon">
                            <img src="assets/img/service/icon-2.png" alt="img">
                        </div>
                        <div class="content">
                            <h4><a href="service-details.html">SEO Analytics</a></h4>
                            <p>Lorem dolor amet consectetur read adipiscing any more elit.</p>
                            <a href="service-details.html" class="link-btn">Read More <i
                                    class="fa-regular fa-arrow-right-long"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-6 col-md-6 wow fadeInUp" data-wow-delay=".7s">
                    <div class="service-box-items">
                        <div class="icon">
                            <img src="assets/img/service/icon-3.png" alt="img">
                        </div>
                        <div class="content">
                            <h4><a href="service-details.html">Social Marketing</a></h4>
                            <p>Lorem dolor amet consectetur read adipiscing any more elit.</p>
                            <a href="service-details.html" class="link-btn">Read More <i
                                    class="fa-regular fa-arrow-right-long"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section Start -->
    <section class="about-section fix section-padding" style="background-image: url('assets/img/about/about-bg.png');">
        <div class="left-shape float-bob-y">
            <img src="assets/img/about/left-shape.png" alt="img">
        </div>
        <div class="container">
            <div class="brand-wrapper">
                <h4 class="brand-title">1k + Brands Trust Us</h4>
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
                    </div>
                </div>
            </div>
            <div class="about-wrapper">
                <div class="row g-4">
                    <div class="col-lg-6">
                        <div class="about-image">
                            <img src="assets/img/ceo.png" width="400" alt="img" class="wow img-custom-anim-left"
                                data-wow-duration="1.5s" data-wow-delay="0.3s">
                            <div class="bg-shape">
                                <img src="assets/img/about/bg-shape.png" alt="img">
                            </div>
                            <div class="grap-shape float-bob-x">
                                <img src="assets/img/about/grap.png" alt="img">
                            </div>
                            <div class="box-shape float-bob-y">
                                <img src="assets/img/about/box-shape.png" alt="img">
                            </div>
                            <div class="emoji-shape">
                                <img src="assets/img/about/emoji.png" alt="img">
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="about-content">
                            <div class="section-title">
                                <div class="sub-title bg-color-2 wow fadeInUp">
                                    <span>ABOUT COMPANY</span>
                                </div>
                                <h2 class="wow fadeInUp" data-wow-delay=".3s">
                                    Inymart Labs – AI-Driven Web Traffic Generation Company 
                                </h2>
                            </div>
                            <p class="mt-3 mb-5 mt-md-0 wow fadeInUp" data-wow-delay=".5s">
                               Inymart Labs is a next-generation Search Visibility & Web Traffic Generation company helping brands dominate Google Search, Google Maps, Voice Search (Alexa, Google assistant & Siri) and AI-based Search Engines such as ChatGPT, Gemini, Copilot, Perplexity, Claude, Grok and DeepSeek. 

We combine SEO + LEO + AEO + GEO to make your business discoverable everywhere your customer searches in the online world. Founded in 2016, Inymart Labs brings over 9 years of hands-on experience with clients across India, UAE, and the USA, delivering measurable visibility, leads, and conversions through data-led search growth systems delivering real visibility, relevant website traffic, and higher conversion rates.


                            </p>
                            <!-- <div class="circle-progress-bar-wrapper">
                                <div class="single-circle-bar wow fadeInUp" data-wow-delay=".3s">
                                    <div class="circle-bar" data-percent="65" data-duration="2000">
                                    </div>
                                    <div class="content">
                                        <h6>
                                            Paid search <br> marketing
                                        </h6>
                                    </div>
                                </div>
                                <div class="single-circle-bar wow fadeInUp" data-wow-delay=".5s">
                                    <div class="circle-bar" data-percent="95" data-duration="2000">
                                    </div>
                                    <div class="content">
                                        <h6>
                                            Search engine <br> optimization
                                        </h6>
                                    </div>
                                </div>
                            </div> -->
                            <div class="main-button wow fadeInUp" data-wow-delay=".3s">
                                <a href="about.html"> <span class="theme-btn"> EXPLORE MORE </span><span
                                        class="arrow-btn"><i class="fa-regular fa-arrow-up-right"></i></span></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

 <!-- Team Section Start -->
        <section class="team-section-3 fix section-padding">
            <div class="container-fluid">
                <div class="row g-4">
                    <div class="col-xl-3 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".2s">
                        <div class="team-card-items mt-0">
                            <div class="team-image">
                                <img src="assets/img/team/01.jpg" alt="img">
                            </div>
                            <div class="team-content">
                                <h3><a href="team-details.html">Mr. Manoj Jeevagan</a></h3>
                                <p>Web Traffic Ideator</p>
                            </div>
                            <div class="icon-shape">
                                <img src="assets/img/team/icon-shape.png" alt="img">
                                <div class="social-profile">
                                    <ul>
                                        <li><a href="#"><i class="fab fa-instagram"></i></a></li>
                                        <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                                        <li><a href="#"><i class="fa-brands fa-twitter"></i></a></li>
                                        <li><a href="#"><i class="fab fa-linkedin-in"></i></a></li>
                                    </ul>
                                    <span class="plus-btn"><i class="fas fa-share-alt"></i></span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".4s">
                        <div class="team-card-items mt-0">
                            <div class="team-image">
                                <img src="assets/img/team/02.jpg" alt="img">
                            </div>
                            <div class="team-content">
                                <h3><a href="team-details.html">Mr. Deen Mohamed</a></h3>
                                <p>Traffic Team Manager</p>
                            </div>
                            <div class="icon-shape">
                                <img src="assets/img/team/icon-shape.png" alt="img">
                                <div class="social-profile">
                                    <ul>
                                        <li><a href="#"><i class="fab fa-instagram"></i></a></li>
                                        <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                                        <li><a href="#"><i class="fa-brands fa-twitter"></i></a></li>
                                        <li><a href="#"><i class="fab fa-linkedin-in"></i></a></li>
                                    </ul>
                                    <span class="plus-btn"><i class="fas fa-share-alt"></i></span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".6s">
                        <div class="team-card-items mt-0">
                            <div class="team-image">
                                <img src="assets/img/team/03.jpg" alt="img">
                            </div>
                            <div class="team-content">
                                <h3><a href="team-details.html">Mr. Ajith Kumar</a></h3>
                                <p>Web Team Lead</p>
                            </div>
                            <div class="icon-shape">
                                <img src="assets/img/team/icon-shape.png" alt="img">
                                <div class="social-profile">
                                    <ul>
                                        <li><a href="#"><i class="fab fa-instagram"></i></a></li>
                                        <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                                        <li><a href="#"><i class="fa-brands fa-twitter"></i></a></li>
                                        <li><a href="#"><i class="fab fa-linkedin-in"></i></a></li>
                                    </ul>
                                    <span class="plus-btn"><i class="fas fa-share-alt"></i></span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".8s">
                        <div class="team-card-items mt-0">
                            <div class="team-image">
                                <img src="assets/img/team/04.jpg" alt="img">
                            </div>
                            <div class="team-content">
                                <h3><a href="team-details.html">Mrs. Shanthini</a></h3>
                                <p>Traffic Team Co-ordinator</p>
                            </div>
                            <div class="icon-shape">
                                <img src="assets/img/team/icon-shape.png" alt="img">
                                <div class="social-profile">
                                    <ul>
                                        <li><a href="#"><i class="fab fa-instagram"></i></a></li>
                                        <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                                        <li><a href="#"><i class="fa-brands fa-twitter"></i></a></li>
                                        <li><a href="#"><i class="fab fa-linkedin-in"></i></a></li>
                                    </ul>
                                    <span class="plus-btn"><i class="fas fa-share-alt"></i></span>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                </div>
            </div>
        </section>


    <!-- Case Study Section Start -->
    <section class="case-study-section fix section-padding">
        <div class="overlay-shape">
            <img src="assets/img/case-studies/overlay-shape.png" alt="img">
        </div>
        <div class="left-shape float-bob-x">
            <img src="assets/img/case-studies/left-shape.png" alt="img">
        </div>
        <div class="right-shape float-bob-x">
            <img src="assets/img/case-studies/right-shaape.png" alt="img">
        </div>
        <div class="container">
            <div class="section-title-area">
                <div class="section-title">
                    <div class="sub-title wow fadeInUp">
                        <span>Case Studies</span>
                    </div>
                    <h2 class="wow fadeInUp" data-wow-delay=".3s">
                        We Are A Creative Digital <br>
                        Marketing Agency
                    </h2>
                </div>
                <div class="main-button wow fadeInUp" data-wow-delay=".5s">
                    <a href="about.html"> <span class="theme-btn"> EXPLORE MORE </span><span class="arrow-btn"><i
                                class="fa-regular fa-arrow-up-right"></i></span></a>

                </div>
            </div>
            <div class="case-study-wrapper">
                <div class="row">
                    <div class="col-xxl-6 wow fadeInUp">
                        <div class="case-study-box-items">
                            <div class="thumb">
                                <img src="assets/img/case-studies/01.jpg" alt="img">
                                <div class="post-box-items">
                                    <ul>
                                        <li>
                                            <a href="project-details.html">Real-time Analytics <i
                                                    class="fa-regular fa-arrow-up-right"></i></a>
                                        </li>
                                        <li>
                                            <a href="project-details.html">Social <i
                                                    class="fa-regular fa-arrow-up-right"></i></a>
                                        </li>
                                    </ul>
                                    <ul>
                                        <li>
                                            <a href="project-details.html">Agile Advance <i
                                                    class="fa-regular fa-arrow-up-right"></i></a>
                                        </li>
                                        <li>
                                            <a href="project-details.html">Advance <i
                                                    class="fa-regular fa-arrow-up-right"></i></a>
                                        </li>
                                    </ul>
                                </div>
                                <h3 class="project-title">
                                    <a href="project-details.html">
                                        <img src="assets/img/case-studies/icon.png" alt="img">
                                        Rising Stars Obscure
                                    </a>
                                </h3>
                                <span class="number">01</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-xxl-6">
                        <div class="main-box">
                            <div class="box wow fadeInUp">
                                <div class="title-items">
                                    <h3><a href="project-details.html">Digital Marketing</a></h3>
                                    <span class="number">02</span>
                                </div>
                                <span class="number-hover">02</span>
                                <div class="project-content">
                                    <h3><a href="project-details.html">Digital Marketing</a></h3>
                                    <p>
                                        Reprehendeirure irit in volut
                                        ate velit esse cillum dolDuis aute irure dolor in ore
                                    </p>
                                    <a href="project-details.html" class="link-btn">Read More <i
                                            class="fa-regular fa-arrow-right-long"></i></a>
                                </div>
                            </div>
                            <div class="box bg-1 wow fadeInUp wow" data-wow-delay=".2s">
                                <div class="title-items">
                                    <h3><a href="project-details.html">Instantly Analyze</a></h3>
                                    <span class="number">03</span>
                                </div>
                                <span class="number-hover">03</span>
                                <div class="project-content">
                                    <h3><a href="project-details.html">Instantly Analyze</a></h3>
                                    <p>
                                        Reprehendeirure irit in volut
                                        ate velit esse cillum dolDuis aute irure dolor in ore
                                    </p>
                                    <a href="project-details.html" class="link-btn">Read More <i
                                            class="fa-regular fa-arrow-right-long"></i></a>
                                </div>
                            </div>
                            <div class="box bg-2 active wow fadeInUp wow" data-wow-delay=".4s">
                                <div class="title-items">
                                    <h3><a href="project-details.html">Web & Mobile</a></h3>
                                    <span class="number">04</span>
                                </div>
                                <span class="number-hover">04</span>
                                <div class="project-content">
                                    <h3><a href="project-details.html">Web & Mobile</a></h3>
                                    <p>
                                        Reprehendeirure irit in volut
                                        ate velit esse cillum dolDuis aute irure dolor in ore
                                    </p>
                                    <a href="project-details.html" class="link-btn">Read More <i
                                            class="fa-regular fa-arrow-right-long"></i></a>
                                </div>
                            </div>
                            <div class="box bg-3 wow fadeInUp wow" data-wow-delay=".6s">
                                <div class="title-items">
                                    <h3><a href="project-details.html">Email marketing</a></h3>
                                    <span class="number">05</span>
                                </div>
                                <span class="number-hover">05</span>
                                <div class="project-content">
                                    <h3><a href="project-details.html">Email marketing</a></h3>
                                    <p>
                                        Reprehendeirure irit in volut
                                        ate velit esse cillum dolDuis aute irure dolor in ore
                                    </p>
                                    <a href="project-details.html" class="link-btn">Read More <i
                                            class="fa-regular fa-arrow-right-long"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <!-- Pricing Section Start -->
    <section class="pricing-section fix section-padding section-bg">
        <div class="left-shape float-bob-y">
            <img src="assets/img/pricing-left.png" alt="img">
        </div>
        <div class="right-shape float-bob-y">
            <img src="assets/img/pricing-right.png" alt="img">
        </div>
        <div class="container">
            <div class="row">
                <div class="col-xl-4">
                    <div class="pricing-content">
                        <div class="section-title">
                            <div class="sub-title bg-color-2 wow fadeInUp">
                                <span>OUR PRICNG PLAN</span>
                            </div>
                            <h2 class="wow fadeInUp" data-wow-delay=".3s">
                                Our awesome <br> Pricing Plan
                            </h2>
                        </div>
                        <div class="pricing-tab-header mt-4 mt-md-0">
                            <div class="arrow-shape">
                                <img src="assets/img/arrow.png" alt="img">
                            </div>
                            <ul class="nav" role="tablist">
                                <li class="nav-item wow fadeInUp" data-wow-delay=".3s" role="presentation">
                                    <a href="#monthly" data-bs-toggle="tab" class="nav-link active" aria-selected="true"
                                        role="tab">
                                        Monthly
                                    </a>
                                </li>
                                <li class="nav-item wow fadeInUp" data-wow-delay=".5s" role="presentation">
                                    <a href="#yearly" data-bs-toggle="tab" class="nav-link" aria-selected="false"
                                        role="tab" tabindex="-1">
                                        Yearly
                                    </a>
                                </li>
                            </ul>
                            <div class="save-text">
                                Save 25%
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-8">
                    <div class="tab-content">
                        <div id="monthly" class="tab-pane fade show active" role="tabpanel">
                            <div class="row g-4">
                                <div class="col-xl-6 col-lg-6 col-md-6 wow fadeInUp" data-wow-delay=".3s">
                                    <div class="pricing-box-items">
                                        <div class="pricing-header">
                                            <div class="content">
                                                <h4>Premium Plans</h4>
                                                <h2>$99 <sub>/ Month</sub></h2>
                                            </div>
                                            <div class="icon">
                                                <img src="assets/img/cloud.png" alt="img">
                                            </div>
                                        </div>
                                        <ul class="price-list">
                                            <li>
                                                <span class="price-1"><i class="fa-regular fa-check"></i> 100 GB SSD
                                                    Storage</span>
                                                <span class="icon"><i class="fa-regular fa-circle-question"></i></span>
                                            </li>
                                            <li>
                                                <span class="price-1"><i class="fa-regular fa-check"></i> Weekly
                                                    Backups</span>
                                                <span class="icon"><i class="fa-regular fa-circle-question"></i></span>
                                            </li>
                                            <li>
                                                <span class="price-1"><i class="fa-regular fa-check"></i> Unlimited Free
                                                    SSL</span>
                                                <span class="icon"><i class="fa-regular fa-circle-question"></i></span>
                                            </li>
                                            <li>
                                                <span class="price-1"><i class="fa-regular fa-check"></i> 24/7 system
                                                    Monitoring</span>
                                                <span class="icon"><i class="fa-regular fa-circle-question"></i></span>
                                            </li>
                                            <li>
                                                <span class="price-1"><i class="fa-regular fa-check"></i> Free Domain
                                                    ($9.99 value)</span>
                                                <span class="icon"><i class="fa-regular fa-circle-question"></i></span>
                                            </li>
                                            <li>
                                                <span class="price-1 color-2"><i class="fa-solid fa-xmark"></i>
                                                    Dedicated IP Address</span>
                                                <span class="icon"><i class="fa-regular fa-circle-question"></i></span>
                                            </li>
                                            <li>
                                                <span class="price-1 color-2"><i class="fa-solid fa-xmark"></i> 20+
                                                    Payment Methods</span>
                                                <span class="icon"><i class="fa-regular fa-circle-question"></i></span>
                                            </li>
                                        </ul>
                                        <div class="price-button">
                                            <a href="pricing.html" class="theme-btn">Get Started Now <i
                                                    class="fa-regular fa-arrow-right-long"></i></a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-6 col-lg-6 col-md-6 wow fadeInUp" data-wow-delay=".5s">
                                    <div class="pricing-box-items style-2">
                                        <div class="pricing-header">
                                            <div class="content">
                                                <h4>Extended Plan</h4>
                                                <h2>$149 <sub>/ Month</sub></h2>
                                            </div>
                                            <div class="icon">
                                                <img src="assets/img/cloud.png" alt="img">
                                            </div>
                                        </div>
                                        <ul class="price-list">
                                            <li>
                                                <span class="price-1"><i class="fa-regular fa-check"></i> 100 GB SSD
                                                    Storage</span>
                                                <span class="icon"><i class="fa-regular fa-circle-question"></i></span>
                                            </li>
                                            <li>
                                                <span class="price-1"><i class="fa-regular fa-check"></i> Weekly
                                                    Backups</span>
                                                <span class="icon"><i class="fa-regular fa-circle-question"></i></span>
                                            </li>
                                            <li>
                                                <span class="price-1"><i class="fa-regular fa-check"></i> Unlimited Free
                                                    SSL</span>
                                                <span class="icon"><i class="fa-regular fa-circle-question"></i></span>
                                            </li>
                                            <li>
                                                <span class="price-1"><i class="fa-regular fa-check"></i> 24/7 system
                                                    Monitoring</span>
                                                <span class="icon"><i class="fa-regular fa-circle-question"></i></span>
                                            </li>
                                            <li>
                                                <span class="price-1"><i class="fa-regular fa-check"></i> Free Domain
                                                    ($9.99 value)</span>
                                                <span class="icon"><i class="fa-regular fa-circle-question"></i></span>
                                            </li>
                                            <li>
                                                <span class="price-1 color-2"><i class="fa-solid fa-xmark"></i>
                                                    Dedicated IP Address</span>
                                                <span class="icon"><i class="fa-regular fa-circle-question"></i></span>
                                            </li>
                                            <li>
                                                <span class="price-1 color-2"><i class="fa-solid fa-xmark"></i> 20+
                                                    Payment Methods</span>
                                                <span class="icon"><i class="fa-regular fa-circle-question"></i></span>
                                            </li>
                                        </ul>
                                        <div class="price-button">
                                            <a href="pricing.html" class="theme-btn">Get Started Now <i
                                                    class="fa-regular fa-arrow-right-long"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div id="yearly" class="tab-pane fade" role="tabpanel">
                            <div class="row g-4">
                                <div class="col-xl-6 col-lg-6 col-md-6">
                                    <div class="pricing-box-items">
                                        <div class="pricing-header">
                                            <div class="content">
                                                <h4>Premium Plans</h4>
                                                <h2>$99 <sub>/ Month</sub></h2>
                                            </div>
                                            <div class="icon">
                                                <img src="assets/img/cloud.png" alt="img">
                                            </div>
                                        </div>
                                        <ul class="price-list">
                                            <li>
                                                <span class="price-1"><i class="fa-regular fa-check"></i> 100 GB SSD
                                                    Storage</span>
                                                <span class="icon"><i class="fa-regular fa-circle-question"></i></span>
                                            </li>
                                            <li>
                                                <span class="price-1"><i class="fa-regular fa-check"></i> Weekly
                                                    Backups</span>
                                                <span class="icon"><i class="fa-regular fa-circle-question"></i></span>
                                            </li>
                                            <li>
                                                <span class="price-1"><i class="fa-regular fa-check"></i> Unlimited Free
                                                    SSL</span>
                                                <span class="icon"><i class="fa-regular fa-circle-question"></i></span>
                                            </li>
                                            <li>
                                                <span class="price-1"><i class="fa-regular fa-check"></i> 24/7 system
                                                    Monitoring</span>
                                                <span class="icon"><i class="fa-regular fa-circle-question"></i></span>
                                            </li>
                                            <li>
                                                <span class="price-1"><i class="fa-regular fa-check"></i> Free Domain
                                                    ($9.99 value)</span>
                                                <span class="icon"><i class="fa-regular fa-circle-question"></i></span>
                                            </li>
                                            <li>
                                                <span class="price-1 color-2"><i class="fa-solid fa-xmark"></i>
                                                    Dedicated IP Address</span>
                                                <span class="icon"><i class="fa-regular fa-circle-question"></i></span>
                                            </li>
                                            <li>
                                                <span class="price-1 color-2"><i class="fa-solid fa-xmark"></i> 20+
                                                    Payment Methods</span>
                                                <span class="icon"><i class="fa-regular fa-circle-question"></i></span>
                                            </li>
                                        </ul>
                                        <div class="price-button">
                                            <a href="pricing.html" class="theme-btn">Get Started Now <i
                                                    class="fa-regular fa-arrow-right-long"></i></a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-6 col-lg-6 col-md-6">
                                    <div class="pricing-box-items style-2">
                                        <div class="pricing-header">
                                            <div class="content">
                                                <h4>Extended Plan</h4>
                                                <h2>$149 <sub>/ Month</sub></h2>
                                            </div>
                                            <div class="icon">
                                                <img src="assets/img/cloud.png" alt="img">
                                            </div>
                                        </div>
                                        <ul class="price-list">
                                            <li>
                                                <span class="price-1"><i class="fa-regular fa-check"></i> 100 GB SSD
                                                    Storage</span>
                                                <span class="icon"><i class="fa-regular fa-circle-question"></i></span>
                                            </li>
                                            <li>
                                                <span class="price-1"><i class="fa-regular fa-check"></i> Weekly
                                                    Backups</span>
                                                <span class="icon"><i class="fa-regular fa-circle-question"></i></span>
                                            </li>
                                            <li>
                                                <span class="price-1"><i class="fa-regular fa-check"></i> Unlimited Free
                                                    SSL</span>
                                                <span class="icon"><i class="fa-regular fa-circle-question"></i></span>
                                            </li>
                                            <li>
                                                <span class="price-1"><i class="fa-regular fa-check"></i> 24/7 system
                                                    Monitoring</span>
                                                <span class="icon"><i class="fa-regular fa-circle-question"></i></span>
                                            </li>
                                            <li>
                                                <span class="price-1"><i class="fa-regular fa-check"></i> Free Domain
                                                    ($9.99 value)</span>
                                                <span class="icon"><i class="fa-regular fa-circle-question"></i></span>
                                            </li>
                                            <li>
                                                <span class="price-1 color-2"><i class="fa-solid fa-xmark"></i>
                                                    Dedicated IP Address</span>
                                                <span class="icon"><i class="fa-regular fa-circle-question"></i></span>
                                            </li>
                                            <li>
                                                <span class="price-1 color-2"><i class="fa-solid fa-xmark"></i> 20+
                                                    Payment Methods</span>
                                                <span class="icon"><i class="fa-regular fa-circle-question"></i></span>
                                            </li>
                                        </ul>
                                        <div class="price-button">
                                            <a href="pricing.html" class="theme-btn">Get Started Now <i
                                                    class="fa-regular fa-arrow-right-long"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonial Section Start -->
    <section class="testimonial-section fix section-padding">
        <div class="container">
            <div class="testimonial-wrapper">
                <div class="section-title-area">
                    <div class="section-title">
                        <div class="sub-title bg-color-2 wow fadeInUp">
                            <span>TESTIMONIALS</span>
                        </div>
                        <h2 class="wow fadeInUp" data-wow-delay=".3s">
                            What our awesome <br> customers say
                        </h2>
                    </div>
                    <p class="wow fadeInUp" data-wow-delay=".5s">
                        Every client has a story. Listen to the people <br>whose journeys touched us the most.
                    </p>
                </div>
                <div class="row">
                    <div class="col-xl-2 col-lg-4">
                        <div class="testimonial-left wow fadeInUp" data-wow-delay=".3s">
                            <div class="client-img">
                                <img src="assets/img/testimonial/10.png" alt="img">
                                <div class="content">
                                    <div class="star">
                                        <i class="fa-solid fa-star"></i>
                                        <i class="fa-solid fa-star"></i>
                                        <i class="fa-solid fa-star"></i>
                                        <i class="fa-solid fa-star"></i>
                                        <i class="fa-solid fa-star"></i>
                                    </div>
                                    <p>15k+(reviews)</p>
                                </div>
                            </div>
                            <div class="array-button wow fadeInUp" data-wow-delay=".5s">
                                <button class="array-prev"><i class="fa-regular fa-arrow-left-long"></i></button>
                                <button class="array-next"><i class="fa-regular fa-arrow-right-long"></i></button>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-10 col-lg-8">
                        <div class="swiper testimonial-slider">
                            <div class="swiper-wrapper">
                                <div class="swiper-slide">
                                    <div class="testimonial-box-items">
                                        <div class="icon">
                                            <img src="assets/img/testimonial/icon.png" alt="img">
                                        </div>
                                        <div class="testimonial-img">
                                            <img src="assets/img/testimonial/01.png" alt="img">
                                            <div class="shape-img">
                                                <img src="assets/img/testimonial/shape.png" alt="img">
                                            </div>
                                        </div>
                                        <div class="content">
                                            <div class="client-info">
                                                <div class="star">
                                                    <i class="fa-solid fa-star"></i>
                                                    <i class="fa-solid fa-star"></i>
                                                    <i class="fa-solid fa-star"></i>
                                                    <i class="fa-solid fa-star"></i>
                                                    <i class="fa-solid fa-star"></i>
                                                </div>
                                                <h5>Esther Howard</h5>
                                                <span>Nursing Assistant</span>
                                            </div>
                                            <p>
                                               Inymartlabs didn’t just fix our website… they brought our business back to life
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="testimonial-box-items">
                                        <div class="icon">
                                            <img src="assets/img/testimonial/icon.png" alt="img">
                                        </div>
                                        <div class="testimonial-img">
                                            <img src="assets/img/testimonial/02.png" alt="img">
                                            <div class="shape-img">
                                                <img src="assets/img/testimonial/shape.png" alt="img">
                                            </div>
                                        </div>
                                        <div class="content">
                                            <div class="client-info">
                                                <div class="star">
                                                    <i class="fa-solid fa-star"></i>
                                                    <i class="fa-solid fa-star"></i>
                                                    <i class="fa-solid fa-star"></i>
                                                    <i class="fa-solid fa-star"></i>
                                                    <i class="fa-solid fa-star"></i>
                                                </div>
                                                <h5>Courtney Henry</h5>
                                                <span>Nursing Assistant</span>
                                            </div>
                                            <p>
                                                For the first time, we felt our hard work was finally reaching the right people.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="testimonial-box-items">
                                        <div class="icon">
                                            <img src="assets/img/testimonial/icon.png" alt="img">
                                        </div>
                                        <div class="testimonial-img">
                                            <img src="assets/img/testimonial/02.png" alt="img">
                                            <div class="shape-img">
                                                <img src="assets/img/testimonial/shape.png" alt="img">
                                            </div>
                                        </div>
                                        <div class="content">
                                            <div class="client-info">
                                                <div class="star">
                                                    <i class="fa-solid fa-star"></i>
                                                    <i class="fa-solid fa-star"></i>
                                                    <i class="fa-solid fa-star"></i>
                                                    <i class="fa-solid fa-star"></i>
                                                    <i class="fa-solid fa-star"></i>
                                                </div>
                                                <h5>Courtney Henry</h5>
                                                <span>Nursing Assistant</span>
                                            </div>
                                            <p>
                                                For the first time, we felt our hard work was finally reaching the right people.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="testimonial-box-items">
                                        <div class="icon">
                                            <img src="assets/img/testimonial/icon.png" alt="img">
                                        </div>
                                        <div class="testimonial-img">
                                            <img src="assets/img/testimonial/02.png" alt="img">
                                            <div class="shape-img">
                                                <img src="assets/img/testimonial/shape.png" alt="img">
                                            </div>
                                        </div>
                                        <div class="content">
                                            <div class="client-info">
                                                <div class="star">
                                                    <i class="fa-solid fa-star"></i>
                                                    <i class="fa-solid fa-star"></i>
                                                    <i class="fa-solid fa-star"></i>
                                                    <i class="fa-solid fa-star"></i>
                                                    <i class="fa-solid fa-star"></i>
                                                </div>
                                                <h5>Courtney Henry</h5>
                                                <span>Nursing Assistant</span>
                                            </div>
                                            <p>
                                                For the first time, we felt our hard work was finally reaching the right people.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="testimonial-box-items">
                                        <div class="icon">
                                            <img src="assets/img/testimonial/icon.png" alt="img">
                                        </div>
                                        <div class="testimonial-img">
                                            <img src="assets/img/testimonial/02.png" alt="img">
                                            <div class="shape-img">
                                                <img src="assets/img/testimonial/shape.png" alt="img">
                                            </div>
                                        </div>
                                        <div class="content">
                                            <div class="client-info">
                                                <div class="star">
                                                    <i class="fa-solid fa-star"></i>
                                                    <i class="fa-solid fa-star"></i>
                                                    <i class="fa-solid fa-star"></i>
                                                    <i class="fa-solid fa-star"></i>
                                                    <i class="fa-solid fa-star"></i>
                                                </div>
                                                <h5>Courtney Henry</h5>
                                                <span>Nursing Assistant</span>
                                            </div>
                                            <p>
                                                For the first time, we felt our hard work was finally reaching the right people.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="testimonial-box-items">
                                        <div class="icon">
                                            <img src="assets/img/testimonial/icon.png" alt="img">
                                        </div>
                                        <div class="testimonial-img">
                                            <img src="assets/img/testimonial/02.png" alt="img">
                                            <div class="shape-img">
                                                <img src="assets/img/testimonial/shape.png" alt="img">
                                            </div>
                                        </div>
                                        <div class="content">
                                            <div class="client-info">
                                                <div class="star">
                                                    <i class="fa-solid fa-star"></i>
                                                    <i class="fa-solid fa-star"></i>
                                                    <i class="fa-solid fa-star"></i>
                                                    <i class="fa-solid fa-star"></i>
                                                    <i class="fa-solid fa-star"></i>
                                                </div>
                                                <h5>Courtney Henry</h5>
                                                <span>Nursing Assistant</span>
                                            </div>
                                            <p>
                                                For the first time, we felt our hard work was finally reaching the right people.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="testimonial-box-items">
                                        <div class="icon">
                                            <img src="assets/img/testimonial/icon.png" alt="img">
                                        </div>
                                        <div class="testimonial-img">
                                            <img src="assets/img/testimonial/02.png" alt="img">
                                            <div class="shape-img">
                                                <img src="assets/img/testimonial/shape.png" alt="img">
                                            </div>
                                        </div>
                                        <div class="content">
                                            <div class="client-info">
                                                <div class="star">
                                                    <i class="fa-solid fa-star"></i>
                                                    <i class="fa-solid fa-star"></i>
                                                    <i class="fa-solid fa-star"></i>
                                                    <i class="fa-solid fa-star"></i>
                                                    <i class="fa-solid fa-star"></i>
                                                </div>
                                                <h5>Courtney Henry</h5>
                                                <span>Nursing Assistant</span>
                                            </div>
                                            <p>
                                                For the first time, we felt our hard work was finally reaching the right people.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="testimonial-box-items">
                                        <div class="icon">
                                            <img src="assets/img/testimonial/icon.png" alt="img">
                                        </div>
                                        <div class="testimonial-img">
                                            <img src="assets/img/testimonial/02.png" alt="img">
                                            <div class="shape-img">
                                                <img src="assets/img/testimonial/shape.png" alt="img">
                                            </div>
                                        </div>
                                        <div class="content">
                                            <div class="client-info">
                                                <div class="star">
                                                    <i class="fa-solid fa-star"></i>
                                                    <i class="fa-solid fa-star"></i>
                                                    <i class="fa-solid fa-star"></i>
                                                    <i class="fa-solid fa-star"></i>
                                                    <i class="fa-solid fa-star"></i>
                                                </div>
                                                <h5>Courtney Henry</h5>
                                                <span>Nursing Assistant</span>
                                            </div>
                                            <p>
                                                For the first time, we felt our hard work was finally reaching the right people.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="testimonial-box-items">
                                        <div class="icon">
                                            <img src="assets/img/testimonial/icon.png" alt="img">
                                        </div>
                                        <div class="testimonial-img">
                                            <img src="assets/img/testimonial/02.png" alt="img">
                                            <div class="shape-img">
                                                <img src="assets/img/testimonial/shape.png" alt="img">
                                            </div>
                                        </div>
                                        <div class="content">
                                            <div class="client-info">
                                                <div class="star">
                                                    <i class="fa-solid fa-star"></i>
                                                    <i class="fa-solid fa-star"></i>
                                                    <i class="fa-solid fa-star"></i>
                                                    <i class="fa-solid fa-star"></i>
                                                    <i class="fa-solid fa-star"></i>
                                                </div>
                                                <h5>Courtney Henry</h5>
                                                <span>Nursing Assistant</span>
                                            </div>
                                            <p>
                                                
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section Start -->
    <section class="contact-section fix section-padding">
        <div class="container">
            <div class="section-title-area">
                <div class="section-title">
                    <div class="sub-title bg-color-3 wow fadeInUp">
                        <span class="wow fadeInUp">Contact us</span>
                    </div>
                    <h2 class="text-white wow fadeInUp" data-wow-delay=".3s">
                        How can we help you today?
                    </h2>
                </div>
                <p class="white-text wow fadeInUp" data-wow-delay=".5s">
                    The a long established fact that a reader will be <br> distracted the readable content of page when
                    <br> looking at layout the point.
                </p>
            </div>
            <div class="contact-wrapper">
                <div class="row g-4">
                    <div class="col-xl-6">
                        <div class="contact-form-area">
                            <h3>Get in Touch</h3>
                            <form action="#" id="contact-form" method="POST">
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
                                            <select name="orderby" class="single-select" aria-label="Shop order">
                                                <option value="subject" selected="selected">Subject</option>
                                                <option value="complain">Complain</option>
                                                <option value="greetings">Greetings</option>
                                                <option value="date">Expire Date</option>
                                                <option value="price">About Price</option>
                                                <option value="order">About order</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="form-clt">
                                            <textarea name="message" id="message" placeholder="Messages"></textarea>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" value=""
                                                id="flexCheckChecked" checked="">
                                            <label class="form-check-label" for="flexCheckChecked">
                                                Collaboratively formulate principle capital. Progressively evolve user
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <button type="submit" class="theme-btn">
                                            Submit Now
                                            <i class="fa-solid fa-arrow-right ms-1"></i>
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                    <div class="col-xl-6">
                        <div class="contact-map">
                            <iframe
                                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d6678.7619084840835!2d144.9618311901502!3d-37.81450084255415!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x6ad642b4758afc1d%3A0x3119cc820fdfc62e!2sEnvato!5e0!3m2!1sen!2sbd!4v1641984054261!5m2!1sen!2sbd"
                                style="border:0;" allowfullscreen="" loading="lazy"></iframe>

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
                                            Gregory Cartwright, 4059 <br> Carling Avenue, Ugglebarnby
                                        </h3>
                                    </div>
                                </div>
                                <div class="contact-info style2">
                                    <div class="icon">
                                        <i class="fa-regular fa-phone"></i>
                                    </div>
                                    <div class="content">
                                        <h3>
                                            <a href="tel:61086660112">+6108-666-0112</a>
                                        </h3>
                                    </div>
                                </div>
                                <div class="contact-info style2 border-none">
                                    <div class="icon">
                                        <i class="fa-regular fa-envelope"></i>
                                    </div>
                                    <div class="content">
                                        <h3>
                                            <a href="mailto::info@example.com">info@example.com</a>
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

    <!-- Cta Section Start -->
    <section class="cta-section section-bg section-padding pb-0">
        <div class="rokect-shape float-bob-y">
            <img src="assets/img/rokect.png" alt="img">
        </div>
        <div class="container">
            <div class="cta-wrapper bg-cover" style="background-image: url('assets/img/cta-bg.jpg');">
                <div class="cta-img wow img-custom-anim-left" data-wow-duration="1.5s" data-wow-delay="0.3s">
                    <img src="assets/img/cta-img.png" alt="img">
                </div>
                <h2 class="wow fadeInUp" data-wow-delay=".3s">
                    Stay Connected With <br> Cutting Edge IT
                </h2>
                <div class="main-button wow fadeInUp" data-wow-delay=".5s">
                    <a href="contact.html"> <span class="theme-btn"> talk TO A SPECIALIST </span><span
                            class="arrow-btn"><i class="fa-regular fa-arrow-up-right"></i></span></a>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer Section Start -->
    <section class="footer-section footer-bg fix">
        <div class="container">
            <div class="footer-widgets-wrapper">
                <div class="row">
                    <div class="col-xl-3 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".2s">
                        <div class="single-footer-widget">
                            <div class="widget-head">
                                <a href="index.html">
                                    <img src="assets/img/logo.png" alt="img" width="200">
                                </a>
                            </div>
                            <div class="footer-content">
                                <p>
                                    Phasellus ultricies aliquam volutpat
                                    ullamcorper laoreet neque, a lacinia
                                    curabitur lacinia mollis
                                </p>
                                <div class="social-icon d-flex align-items-center">
                                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                                    <a href="#"><i class="fab fa-twitter"></i></a>
                                    <a href="#"><i class="fab fa-youtube"></i></a>
                                    <a href="#"><i class="fab fa-linkedin-in"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-4 col-md-6 ps-lg-5 wow fadeInUp" data-wow-delay=".4s">
                        <div class="single-footer-widget">
                            <div class="widget-head">
                                <h3>Quick Links</h3>
                            </div>
                            <ul class="list-area">
                                <li>
                                    <a href="about.html">
                                        <i class="fa-solid fa-chevrons-right"></i>
                                        Inymart Labs About
                                    </a>
                                </li>
                                <li>
                                    <a href="service.html">
                                        <i class="fa-solid fa-chevrons-right"></i>
                                        Our Services
                                    </a>
                                </li>
                                <li>
                                    <a href="news.html">
                                        <i class="fa-solid fa-chevrons-right"></i>
                                        Our Blogs
                                    </a>
                                </li>
                                <li>
                                    <a href="faq.html">
                                        <i class="fa-solid fa-chevrons-right"></i>
                                        FAQ’S
                                    </a>
                                </li>
                                <li>
                                    <a href="contact.html">
                                        <i class="fa-solid fa-chevrons-right"></i>
                                        Contact Us
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".6s">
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
                    </div>
                    <div class="col-xl-3 col-lg-4 col-md-6 ps-xl-5 wow fadeInUp" data-wow-delay=".8s">
                        <div class="single-footer-widget">
                            <div class="widget-head">
                                <h3>Contact Us</h3>
                            </div>
                            <div class="footer-content">
                                <ul class="contact-info">
                                    <li>
                                        <i class="fa-regular fa-envelope"></i>
                                        <a href="mailto:info@example.com">info@example.com</a>
                                    </li>
                                    <li>
                                        <i class="fa-solid fa-phone-volume"></i>
                                        <a href="tel:2086660112">+208-666-0112</a>
                                    </li>
                                </ul>
                                <div class="footer-input">
                                    <input type="email" id="email2" placeholder="Your email address">
                                    <button class="newsletter-btn" type="submit">
                                        <i class="fa-regular fa-arrow-right-long"></i>
                                    </button>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" value="" id="flexCheckChecked"
                                        checked="">
                                    <label class="form-check-label" for="flexCheckChecked">
                                        I agree to the <a href="contact.html">Privacy Policy.</a>
                                    </label>
                                </div>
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
                        © All Copyright 2026 by Inymart Labs
                    </p>
                    <ul class="footer-menu wow fadeInRight" data-wow-delay=".5s">
                        <li>
                            <a href="contact.html">
                                Terms & Condition
                            </a>
                        </li>
                        <li>
                            <a href="contact.html">
                                Privacy Policy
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
    
    <script src="assets/js/wow.min.js"></script>
    <!--<< Circle Progress Js >>-->
    <script src="assets/js/circle-progress.js"></script>
    <!--<< Main.js >>-->
    <script src="assets/js/main.js"></script>
    <script src="assets/js/gsap.js"></script>
</body>

</html>