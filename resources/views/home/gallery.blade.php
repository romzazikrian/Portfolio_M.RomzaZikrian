<html lang="en">

<head>


    @include('navbar.headerhome')

</head>

<body class="portfolio-page">

    <!-- ======= HEADER ======= -->
    <header id="header" class="header d-flex align-items-center sticky-top">
        <div class="container d-flex align-items-center justify-content-between">

            <a href="{{ route('home') }}" class="logo me-auto">
                <h1><strong>Gallery</strong></h1>
            </a>

            <nav id="navmenu" class="navmenu ms-auto">
                <ul>
                    <li><a href="{{ route('home') }}"
                            class="nav-link scrollto {{ Request::routeIs('home') ? 'active' : '' }}">Home</a></li>
                    <li><a href="{{ route('about') }}"
                            class="nav-link scrollto {{ Request::routeIs('about') ? 'active' : '' }}">About</a></li>
                    <li><a href="{{ route('education') }}"
                            class="nav-link scrollto {{ Request::routeIs('education') ? 'active' : '' }}">Education</a>
                    </li>
                    <li><a href="{{ route('skills') }}"
                            class="nav-link scrollto {{ Request::routeIs('skills') ? 'active' : '' }}">Skills</a></li>
                    <li><a href="{{ route('project') }}"
                            class="nav-link scrollto {{ Request::routeIs('project') ? 'active' : '' }}">Project</a>
                    </li>
                    <li><a href="{{ route('gallery') }}"
                            class="nav-link scrollto {{ Request::routeIs('gallery') ? 'active' : '' }}">Gallery</a>
                    </li>
                    <li><a href="{{ route('kontak') }}"
                            class="nav-link scrollto {{ Request::routeIs('kontak') ? 'active' : '' }}">Contact</a></li>
                </ul>
                <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
            </nav>
        </div>
    </header>

    <!-- ======= GALLERY SECTION ======= -->
    <section id="gallery" class="gallery">
        <div class="container" data-aos="fade-up">

            <div class="row gy-4">

                <!-- GALLERY ITEM 1 -->
                <div class="col-lg-4 col-md-6" data-aos="zoom-in" data-aos-delay="100">
                    <div class="gallery-item">
                        <a href="assets/img/gallery/1.jpeg" class="glightbox" data-gallery="gallery-images">
                            <img src="assets/img/gallery/1.jpeg" alt="Project UI Dashboard" class="img-fluid">
                            <div class="gallery-info">
                                <h5>Bagi Bagi Takjil Bersama Karang Taruna Kecamatan</h5>
                            </div>
                        </a>
                    </div>
                </div>

                <!-- GALLERY ITEM 2 -->
                <div class="col-lg-4 col-md-6" data-aos="zoom-in" data-aos-delay="200">
                    <div class="gallery-item">
                        <a href="assets/img/gallery/gallery-2.jpg" class="glightbox" data-gallery="gallery-images">
                            <img src="assets/img/gallery/2.jpeg" alt="Landing Page" class="img-fluid">
                            <div class="gallery-info">
                                <h5>Program Kampus Mengajar Angkatan 7</h5>
                            </div>
                        </a>
                    </div>
                </div>

                <!-- GALLERY ITEM 3 -->
                <div class="col-lg-4 col-md-6" data-aos="zoom-in" data-aos-delay="300">
                    <div class="gallery-item">
                        <a href="assets/img/gallery/3.jpeg" class="glightbox" data-gallery="gallery-images">
                            <img src="assets/img/gallery/3.jpeg" alt="Mobile App Interface" class="img-fluid">
                            <div class="gallery-info">
                                <h5>Gebyar Mahasiswa</h5>
                            </div>
                        </a>
                    </div>
                </div>

                <!-- GALLERY ITEM 4 -->
                <div class="col-lg-4 col-md-6" data-aos="zoom-in" data-aos-delay="400">
                    <div class="gallery-item">
                        <a href="assets/img/gallery/4.jpeg" class="glightbox" data-gallery="gallery-images">
                            <img src="assets/img/gallery/4.jpeg" alt="Photography" class="img-fluid">
                            <div class="gallery-info">
                                <h5>Foto Pengurus Himpunan Mahasiswa Informatika Angkatan 2020-2021</h5>
                            </div>
                        </a>
                    </div>
                </div>

                <!-- GALLERY ITEM 5 -->
                <div class="col-lg-4 col-md-6" data-aos="zoom-in" data-aos-delay="500">
                    <div class="gallery-item">
                        <a href="assets/img/gallery/5.jpeg" class="glightbox" data-gallery="gallery-images">
                            <img src="assets/img/gallery/5.jpeg" alt="Teamwork" class="img-fluid">
                            <div class="gallery-info">
                                <h5>Workshop Tahapan Tahapan Skripsi Untuk Pematerinya Kaprodi Informatika</h5>
                            </div>
                        </a>
                    </div>
                </div>

                <!-- GALLERY ITEM 6 -->
                <div class="col-lg-4 col-md-6" data-aos="zoom-in" data-aos-delay="600">
                    <div class="gallery-item">
                        <a href="assets/img/gallery/6.jpeg" class="glightbox" data-gallery="gallery-images">
                            <img src="assets/img/gallery/6.jpeg" alt="Coding Session" class="img-fluid">
                            <div class="gallery-info">
                                <h5>Buka Bersama Dengan Keluarga Besar Hima IF</h5>
                            </div>
                        </a>
                    </div>
                </div>
                <!-- GALLERY ITEM 7 -->
                <div class="col-lg-4 col-md-6" data-aos="zoom-in" data-aos-delay="600">
                    <div class="gallery-item">
                        <a href="assets/img/gallery/7.jpeg" class="glightbox" data-gallery="gallery-images">
                            <img src="assets/img/gallery/7.jpeg" alt="Coding Session" class="img-fluid">
                            <div class="gallery-info">
                                <h5>Buka Bersama Dengan Ukm Programming Teknokrat</h5>
                            </div>
                        </a>
                    </div>
                </div>
                <!-- GALLERY ITEM 8 -->
                <div class="col-lg-4 col-md-6" data-aos="zoom-in" data-aos-delay="600">
                    <div class="gallery-item">
                        <a href="assets/img/gallery/8.jpeg" class="glightbox" data-gallery="gallery-images">
                            <img src="assets/img/gallery/8.jpeg" alt="Coding Session" class="img-fluid">
                            <div class="gallery-info">
                                <h5>Program Kerja Duta Peduli Pendidikan Anak Bangsa</h5>
                            </div>
                        </a>
                    </div>
                </div>
                <!-- GALLERY ITEM 9 -->
                <div class="col-lg-4 col-md-6" data-aos="zoom-in" data-aos-delay="600">
                    <div class="gallery-item">
                        <a href="assets/img/gallery/9.jpeg" class="glightbox" data-gallery="gallery-images">
                            <img src="assets/img/gallery/9.jpeg" alt="Coding Session" class="img-fluid">
                            <div class="gallery-info">
                                <h5>Ke Pengurusan UKM Duta Teknokrat 2022</h5>
                            </div>
                        </a>
                    </div>
                </div>
                <!-- GALLERY ITEM 10 -->
                <div class="col-lg-4 col-md-6" data-aos="zoom-in" data-aos-delay="600">
                    <div class="gallery-item">
                        <a href="assets/img/gallery/10.jpeg" class="glightbox" data-gallery="gallery-images">
                            <img src="assets/img/gallery/10.jpeg" alt="Coding Session" class="img-fluid">
                            <div class="gallery-info">
                                <h5>Latihan Dasar Kepemimpinan Hima IF Angkatan 2021</h5>
                            </div>
                        </a>
                    </div>
                </div>
                <!-- GALLERY ITEM 11 -->
                <div class="col-lg-4 col-md-6" data-aos="zoom-in" data-aos-delay="600">
                    <div class="gallery-item">
                        <a href="assets/img/gallery/11.jpeg" class="glightbox" data-gallery="gallery-images">
                            <img src="assets/img/gallery/11.jpeg" alt="Coding Session" class="img-fluid">
                            <div class="gallery-info">
                                <h5>Final Kederisasi Hima IF untuk Angkatan 2021</h5>
                            </div>
                        </a>
                    </div>
                </div>
                <!-- GALLERY ITEM 12 -->
                <div class="col-lg-4 col-md-6" data-aos="zoom-in" data-aos-delay="600">
                    <div class="gallery-item">
                        <a href="assets/img/gallery/12.jpeg" class="glightbox" data-gallery="gallery-images">
                            <img src="assets/img/gallery/12.jpeg" alt="Coding Session" class="img-fluid">
                            <div class="gallery-info">
                                <h5>Kegiatan Futsal Sparing Bersama</h5>
                            </div>
                        </a>
                    </div>
                </div>

            </div>

        </div>
    </section>
    <!-- ======= END GALLERY ======= -->

    <!-- ======= FOOTER ======= -->
    <footer id="footer" class="footer">
        <div class="container">
            <div class="copyright text-center">
                <p>© <span>Copyright</span> <strong class="px-1 sitename">FolioOne</strong> <span>All Rights
                        Reserved</span></p>
            </div>
            <div class="social-links d-flex justify-content-center">
                <a href="#"><i class="bi bi-twitter-x"></i></a>
                <a href="#"><i class="bi bi-facebook"></i></a>
                <a href="#"><i class="bi bi-instagram"></i></a>
                <a href="#"><i class="bi bi-linkedin"></i></a>
            </div>
            <div class="credits">
                Designed by <a href="https://bootstrapmade.com/">BootstrapMade</a>
            </div>
        </div>
    </footer>

    <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center">
        <i class="bi bi-arrow-up-short"></i>
    </a>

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

    <!-- Initialize Lightbox -->
    <script>
        const lightbox = GLightbox({
            selector: '.glightbox'
        });
        AOS.init();
    </script>

    <!-- Main JS File -->
    <script src="assets/js/main.js"></script>
</body>

</html>
