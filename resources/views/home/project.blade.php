<!DOCTYPE html>
    <head>
        @include('navbar.headerhome')
    </head>

    <body class="project-page">

        <header id="header" class="header d-flex align-items-center sticky-top">
            <div class="container d-flex align-items-center justify-content-between">

                <!-- LOGO -->
                <a href="{{ route('home') }}" class="logo me-auto">
                    <h1><strong>Project</strong></h1>
                </a>

                <!-- NAVBAR MENU -->
                <nav id="navmenu" class="navmenu ms-auto">
                    <ul>
                        <li><a class="nav-link scrollto {{ Request::routeIs('home') ? 'active' : '' }}"
                                href="{{ route('home') }}">Home</a></li>
                        <li><a class="nav-link scrollto {{ Request::routeIs('about') ? 'active' : '' }}"
                                href="{{ route('about') }}">About</a></li>
                        <li><a class="nav-link scrollto {{ Request::routeIs('education') ? 'active' : '' }}"
                                href="{{ route('education') }}">Education</a></li>
                        <li><a class="nav-link scrollto {{ Request::routeIs('skills') ? 'active' : '' }}"
                                href="{{ route('skills') }}">Skills</a></li>
                        <li><a class="nav-link scrollto {{ Request::routeIs('project') ? 'active' : '' }}"
                                href="{{ route('project') }}">Project</a></li>
                        <li><a class="nav-link scrollto {{ Request::routeIs('gallery') ? 'active' : '' }}"
                                href="{{ route('gallery') }}">Gallery</a></li>
                        <li><a class="nav-link scrollto {{ Request::routeIs('kontak') ? 'active' : '' }}"
                                href="{{ route('kontak') }}">Contact</a></li>
                    </ul>
                    <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
                </nav>
            </div>
        </header>

        <main class="main">
            <!-- Projects Section -->
            <section id="projects" class="projects section">
                <div class="container" data-aos="fade-up">
                    <div class="row gy-4 justify-content-center">

                        <!-- Project 1 -->
                        <div class="col-lg-5 col-md-6" data-aos="fade-up" data-aos-delay="100">
                            <div class="project-item shadow-sm rounded-4 p-3 text-center">
                                <img src="assets/img/project/perpustakaan.png" class="img-fluid rounded-3 mb-3"
                                    alt="Website Perpustakaan SDN 4 Way Laga">
                                <h4>Website Perpustakaan SDN 4 Way Laga Menggunakan Framework Next.js</h4>
                                <p>Sebuah website sederhana untuk pengelolaan data buku, anggota, dan peminjaman di SDN
                                    4
                                    Way Laga. Website ini membantu proses administrasi sekolah menjadi lebih
                                    terorganisir.
                                </p>
                                <a href="#" class="btn btn-primary btn-sm mt-2"><i
                                        class="bi bi-box-arrow-up-right"></i> Detail Project</a>
                            </div>
                        </div>

                        <!-- Project 2 -->
                        <div class="col-lg-5 col-md-6" data-aos="fade-up" data-aos-delay="200">
                            <div class="project-item shadow-sm rounded-4 p-3 text-center">
                                <img src="assets/img/project/gym.png" class="img-fluid rounded-3 mb-3"
                                    alt="Website Gym di Centra Fitness">
                                <h4>Website Gym di Centra Fitness Menggunakan Framework Laravel</h4>
                                <p>Website yang dirancang untuk membantu pengelolaan data member gym, jadwal latihan,
                                    dan
                                    promosi kelas kebugaran di Centra Fitness. Fokus pada tampilan modern dan responsif.
                                </p>
                                <a href="#" class="btn btn-primary btn-sm mt-2"><i
                                        class="bi bi-box-arrow-up-right"></i> Detail Project</a>
                            </div>
                        </div>

                    </div>
                </div>
            </section>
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
                    <!-- All the links in the footer should remain intact. -->
                    <!-- You can delete the links only if you've purchased the pro version. -->
                    <!-- Licensing information: https://bootstrapmade.com/license/ -->
                    <!-- Purchase the pro version with working PHP/AJAX contact form: [buy-url] -->
                    Developer Portfolio by <a href="https://bootstrapmade.com/">M. Romza Zikrian</a>
                </div>
            </div>

        </footer>

        <!-- Scroll Top -->
        <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i
                class="bi bi-arrow-up-short"></i></a>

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

        <!-- Main JS File -->
        <script src="assets/js/main.js"></script>

    </body>


    ubah kode ini me jad php
