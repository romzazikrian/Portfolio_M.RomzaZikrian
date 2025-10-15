<!DOCTYPE html>
<html lang="en">

<head>
    @include('navbar.headerhome')
</head>

<body class="about-page">

    <header id="header" class="header d-flex align-items-center sticky-top">
    <div class="container d-flex align-items-center justify-content-between">

        <!-- LOGO -->
        <a href="{{ route('home') }}" class="logo me-auto">
            <h1><strong>About</strong></h1>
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

        <!-- About Section -->
        <section id="about" class="about section">
            <div class="container" data-aos="fade-up" data-aos-delay="100">
                <div class="row align-items-center justify-content-between gy-5 mb-5">
                    <div class="col-lg-7" data-aos="fade-right" data-aos-delay="150">
                        <div class="intro-content">
                            <span class="eyebrow">Hello there</span>
                            <h2 class="headline">WHO AM I ?</h2>
                            <p class="lead">
                                Saya merupakan lulusan S1 Informatika Universitas Teknokrat Indonesia yang siap
                                berkontribusi secara positif pada perusahaan.
                                Memiliki keterampilan dalam administrasi, pengolahan data, serta penguasaan Microsoft
                                Office.
                                Berpengalaman dalam pengembangan website dan pengelolaan sistem berbasis teknologi,
                                sehingga mampu mendukung proses digitalisasi administrasi.
                                Terbiasa menyusun dokumentasi dan laporan, serta memiliki kemampuan komunikasi, kerja
                                tim, dan manajemen waktu yang baik
                                untuk menunjang kelancaran operasional perusahaan.
                            </p>
                            <div class="cta-group">
                                <a href="https://drive.google.com/file/d/1mFhzMFyJJSLKoIuBpqI73aVwoGMkt_hI/view?usp=sharing"
                                    class="btn-download" target="_blank">
                                    <i class="bi bi-download"></i> Download Resume
                                </a>
                            </div>

                        </div>
                    </div>

                    <div class="col-lg-5" data-aos="zoom-in" data-aos-delay="250">
                        <figure class="profile-figure text-center text-lg-end">
                            <img src="assets/img/profile/romza1.png" alt="M. Romza Zikrian"
                                class="img-fluid profile-photo">
                        </figure>
                    </div>
                </div>
            </div>
        </section>
        <!-- /About Section -->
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
