<head>
    @include('navbar.headerhome')
</head>

<body class="index-page">

    <header id="header" class="header d-flex align-items-center sticky-top">
    <div class="container d-flex align-items-center justify-content-between">

        <!-- LOGO -->
        <a href="{{ route('home') }}" class="logo me-auto">
            <h1><strong>Portfolio</strong></h1>
        </a>

        <!-- NAVBAR MENU -->
        <nav id="navmenu" class="navmenu ms-auto">
            <ul>
                <li><a class="nav-link scrollto {{ Request::routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Home</a></li>
                <li><a class="nav-link scrollto {{ Request::routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">About</a></li>
                <li><a class="nav-link scrollto {{ Request::routeIs('education') ? 'active' : '' }}" href="{{ route('education') }}">Education</a></li>
                <li><a class="nav-link scrollto {{ Request::routeIs('skills') ? 'active' : '' }}" href="{{ route('skills') }}">Skills</a></li>
                <li><a class="nav-link scrollto {{ Request::routeIs('project') ? 'active' : '' }}" href="{{ route('project') }}">Project</a></li>
                <li><a class="nav-link scrollto {{ Request::routeIs('gallery') ? 'active' : '' }}" href="{{ route('gallery') }}">Gallery</a></li>
                <li><a class="nav-link scrollto {{ Request::routeIs('kontak') ? 'active' : '' }}" href="{{ route('kontak') }}">Contact</a></li>
            </ul>
            <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
        </nav>
    </div>
</header>

    <main class="main">

        <!-- Hero Section -->
        <section id="hero" class="hero section">
            <div class="container" data-aos="fade-up" data-aos-delay="100">
                <div class="row gy-4 align-items-center">
                    <div class="col-lg-6 order-2 order-lg-1">
                        <div class="hero-content">
                            <h1 data-aos="fade-up" data-aos-delay="200">
                                Hello,<br>
                                This is <span class="highlight">M. Romza Zikrian</span>, I'm a<br>
                                <span class="role">
                                    <span class="dev">Website Developer</span>,
                                    <span class="edit">Editor</span>
                                    <span class="design">& Design</span>.
                                </span>
                            </h1>
                            <h2 data-aos="fade-up" data-aos-delay="300">
                                Creative <span class="typed" data-typed-items="Portfolio"></span>
                            </h2>
                            <div class="hero-actions" data-aos="fade-up" data-aos-delay="500">
                                <a href="{{ route('about') }}" class="btn btn-primary">View My Work</a>
                                <a href="{{ route('kontak') }}" class="btn btn-outline">Kontak Saya</a>
                            </div>

                            <div class="social-links" data-aos="fade-up" data-aos-delay="600">
                                <a href="https://www.instagram.com/mhmmdromza/" target="_blank"><i
                                        class="bi bi-instagram"></i></a>
                                <a href="https://github.com/romzazikrian" target="_blank"><i
                                        class="bi bi-github"></i></a>
                                <a href="http://www.linkedin.com/in/mromzazikrian/" target="_blank"><i
                                        class="bi bi-linkedin"></i></a>
                                <a href="https://www.facebook.com/romza.zikrian.2025/" target="_blank"><i
                                        class="bi bi-facebook"></i></a>
                            </div>

                        </div>
                    </div>
                    <div class="col-lg-6 order-1 order-lg-2">
                        <div class="hero-image" data-aos="zoom-in" data-aos-delay="300">
                            <div class="image-wrapper">
                                <img src="{{ asset('assets/img/profile/romza.jpg') }}" alt="M. Romza Zikrian"
                                    class="img-fluid">
                                <div class="floating-elements">
                                    <div class="floating-card design" data-aos="fade-left" data-aos-delay="700">
                                        <i class="bi bi-palette"></i>
                                        <span>Design</span>
                                    </div>
                                    <div class="floating-card code" data-aos="fade-right" data-aos-delay="800">
                                        <i class="bi bi-code-slash"></i>
                                        <span>Pemrograman</span>
                                    </div>
                                    <div class="floating-card creativity" data-aos="zoom-in" data-aos-delay="900">
                                        <i class="bi bi-lightbulb-fill"></i>
                                        <span>Editor</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section><!-- /Hero Section -->

    </main>

    <footer id="footer" class="footer">
        <div class="container">
            <div class="copyright text-center ">
                <p>© <span>Portfolio</span> <strong class="px-1 sitename"></strong></p>
            </div>
            <div class="social-links d-flex justify-content-center">
                <a href=""><i class="bi bi-twitter-x"></i></a>
                <a href=""><i class="bi bi-facebook"></i></a>
                <a href=""><i class="bi bi-instagram"></i></a>
                <a href=""><i class="bi bi-linkedin"></i></a>
            </div>
            <div class="credits">
                Developer Portfolio by <a href="https://bootstrapmade.com/">M. Romza Zikrian</a>
            </div>
        </div>
    </footer>

    <!-- Scroll Top -->
    <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center">
        <i class="bi bi-arrow-up-short"></i>
    </a>

    <!-- Preloader -->
    <div id="preloader"></div>

    <!-- Vendor JS Files -->
    <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="assets/vendor/php-email-form/validate.js"></script>
    <script src="assets/vendor/aos/aos.js"></script>
    <script src="assets/vendor/typed.js/typed.umd.js"></script>
    <script src="assets/vendor/waypoints/noframework.waypoints.js"></script>
    <script src="assets/vendor/purecounter/purecounter_vanilla.js"></script>
    <script src="assets/vendor/swiper/swiper-bundle.min.js"></script>
    <script src="assets/vendor/imagesloaded/imagesloaded.pkgd.min.js"></script>
    <script src="assets/vendor/isotope-layout/isotope.pkgd.min.js"></script>
    <script src="assets/vendor/glightbox/js/glightbox.min.js"></script>
    <script src="assets/js/main.js"></script>

</body>

</html>
