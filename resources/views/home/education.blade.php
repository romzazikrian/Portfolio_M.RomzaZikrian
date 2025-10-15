<!DOCTYPE html>
<html lang="en">

<head>


    @include('navbar.headerhome')

</head>

<body class="resume-page">

    <header id="header" class="header d-flex align-items-center sticky-top">
        <div class="container d-flex align-items-center justify-content-between">

            <!-- LOGO -->
            <a href="{{ route('home') }}" class="logo me-auto">
                <h1><strong>Education</strong></h1>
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

    </div>
    </header>

    <main class="main">
        <section id="resume" class="resume section">
            <div class="container" data-aos="fade-up" data-aos-delay="100">

                <!-- Baris 1: Pendidikan & Pengalaman Akademik -->
                <div class="row">
                    <!-- Pendidikan -->
                    <div class="col-lg-6">
                        <div class="resume-item mb-4" data-aos="fade-up">
                            <h3 class="resume-title">PENDIDIKAN</h3>
                            <div class="resume-content">
                                <article class="education-item mb-4">
                                    <h4>Universitas Teknokrat Indonesia</h4>
                                    <h5>Sep 2021 – Dec 2024</h5>
                                    <p><em>S1 Informatika</em></p>
                                </article>
                            </div>
                        </div>
                    </div>

                    <!-- Pengalaman Akademik -->
                    <div class="col-lg-6">
                        <div class="resume-item mb-4" data-aos="fade-up">
                            <h3 class="resume-title">PENGALAMAN AKADEMIK</h3>
                            <div class="resume-content">
                                <article class="education-item mb-4">
                                    <h4>Program Kampus Mengajar Angkatan 7 – MBKM</h4>
                                    <h5>Feb 2024 – Jun 2024</h5>
                                    <p><em>Kementerian Pendidikan, Kebudayaan, Riset, dan Teknologi
                                            (Kemendikbudristek)</em></p>
                                    <ul>
                                        <li>Berpartisipasi dalam program <em>Merdeka Belajar Kampus Merdeka (MBKM)</em>
                                            sebagai asisten pengajar di sekolah dasar.</li>
                                        <li>Membantu guru dalam proses pembelajaran literasi dan numerasi.</li>
                                        <li>Melatih kemampuan komunikasi, kepemimpinan, dan kolaborasi lintas bidang
                                            pendidikan.</li>
                                    </ul>
                                </article>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Baris 2: Pengalaman Organisasi -->
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <div class="resume-item mb-4 text-center" data-aos="fade-up">
                            <h3 class="resume-title">PENGALAMAN ORGANISASI</h3>
                            <div class="resume-content text-start">

                                <article class="education-item mb-4">
                                    <h4>UKM Duta Kampus Teknokrat</h4>
                                    <h5>Okt 2022 – Sep 2023</h5>
                                    <p><em>Wakil Ketua Divisi Kominfo</em></p>
                                    <ul>
                                        <li>Mengelola publikasi digital, dokumentasi kegiatan setiap program kerja.</li>
                                        <li>Terlibat dalam promosi universitas dan pengembangan kegiatan kampus.</li>
                                        <li>Menjalin komunikasi efektif antaranggota, pengurus, dan alumni untuk
                                            memperkuat kolaborasi.</li>
                                    </ul>
                                </article>

                                <article class="education-item mb-4">
                                    <h4>Himpunan Mahasiswa Informatika (HIMA IF)</h4>
                                    <h5>Jan 2024 – Jan 2025</h5>
                                    <p><em>Anggota Hubungan Masyarakat</em></p>
                                    <ul>
                                        <li>Merancang dan melaksanakan kegiatan internal untuk meningkatkan solidaritas
                                            anggota.</li>
                                        <li>Menjalin dan menjaga hubungan komunikasi antarlembaga untuk memperkuat
                                            jaringan organisasi.</li>
                                        <li>Mendukung koordinasi acara dan kegiatan sosial kampus.</li>
                                    </ul>
                                </article>

                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </section>
        <!-- ======= Sertifikat Akademik Section ======= -->
        <section id="certifications" class="certifications section py-5"
            style="background: linear-gradient(135deg, #111827, #1f2937);">
            <div class="container" data-aos="fade-up" data-aos-delay="100">

                <!-- Section Title -->
                <div class="section-title text-center mb-5">
                    <h2 class="fw-bold text-white">SERTIFIKAT AKADEMIK</h2>
                    <p class="text-light">
                        Beberapa sertifikat pelatihan dan kompetensi yang telah saya peroleh untuk
                        mendukung keahlian profesional saya.
                    </p>
                </div>

                <!-- Certificate Cards -->
                <div class="row g-4 justify-content-center">

                    <!-- Sertifikat 1 -->
                    <div class="col-md-6 col-lg-4" data-aos="zoom-in" data-aos-delay="150">
                        <div class="card shadow-lg border-0 h-100 bg-dark text-white hover-zoom">
                            <a href="assets/img/sertifikat/mikrotik.png" class="glightbox"
                                data-gallery="sertifikat-akademik"
                                data-title="Pelatihan Mikrotik - Universitas Teknokrat Indonesia">
                                <img src="assets/img/sertifikat/mikrotik.png" class="card-img-top rounded-top"
                                    alt="Certificate Pelatihan Mikrotik">
                            </a>
                            <div class="card-body text-center">
                                <h5 class="card-title fw-semibold text-white">Pelatihan Mikrotik</h5>
                                <p class="text-muted mb-1">Universitas Teknokrat Indonesia</p>
                                <p class="small text-light opacity-75 mb-2">Diterbitkan: 4 Mei 2024</p>
                            </div>
                        </div>
                    </div>

                    <!-- Sertifikat 2 -->
                    <div class="col-md-6 col-lg-4" data-aos="zoom-in" data-aos-delay="250">
                        <div class="card shadow-lg border-0 h-100 bg-dark text-white hover-zoom">
                            <a href="assets/img/sertifikat/office.png" class="glightbox"
                                data-gallery="sertifikat-akademik"
                                data-title="Competency Based Microsoft Office - Universitas Teknokrat Indonesia">
                                <img src="assets/img/sertifikat/office.png" class="card-img-top rounded-top"
                                    alt="Certificate Microsoft Office">
                            </a>
                            <div class="card-body text-center">
                                <h5 class="card-title fw-semibold text-white">Competency Based Microsoft Office</h5>
                                <p class="text-muted mb-1">Universitas Teknokrat Indonesia</p>
                                <p class="small text-light opacity-75 mb-2">Diterbitkan: 9 September 2024</p>
                            </div>
                        </div>
                    </div>

                    <!-- Sertifikat 3 -->
                    <div class="col-md-6 col-lg-4" data-aos="zoom-in" data-aos-delay="350">
                        <div class="card shadow-lg border-0 h-100 bg-dark text-white hover-zoom">
                            <a href="assets/img/sertifikat/dg.png" class="glightbox" data-gallery="sertifikat-akademik"
                                data-title="Competency Based Desain Grafis - Universitas Teknokrat Indonesia">
                                <img src="assets/img/sertifikat/dg.png" class="card-img-top rounded-top"
                                    alt="Certificate Desain Grafis">
                            </a>
                            <div class="card-body text-center">
                                <h5 class="card-title fw-semibold text-white">Competency Based Desain Grafis</h5>
                                <p class="text-muted mb-1">Universitas Teknokrat Indonesia</p>
                                <p class="small text-secondary">Diterbitkan: 7 November 2024</p>
                            </div>
                        </div>
                    </div>

                    <!-- Sertifikat 4 -->
                    <div class="col-md-6 col-lg-4" data-aos="zoom-in" data-aos-delay="450">
                        <div class="card shadow-lg border-0 h-100 bg-dark text-white hover-zoom">
                            <a href="assets/img/sertifikat/networking.png" class="glightbox"
                                data-gallery="sertifikat-akademik"
                                data-title="Competency Based Troubleshooting & Jaringan Komputer - Universitas Teknokrat Indonesia">
                                <img src="assets/img/sertifikat/networking.png" class="card-img-top rounded-top"
                                    alt="Certificate Networking">
                            </a>
                            <div class="card-body text-center">
                                <h5 class="card-title fw-semibold text-white">
                                    Troubleshooting & Jaringan Komputer
                                </h5>
                                <p class="text-muted mb-1">Universitas Teknokrat Indonesia</p>
                                <p class="small text-light opacity-75 mb-2">Diterbitkan: 28 November 2024</p>
                            </div>
                        </div>
                    </div>

                    <!-- Sertifikat 5 -->
                    <div class="col-md-6 col-lg-4" data-aos="zoom-in" data-aos-delay="550">
                        <div class="card shadow-lg border-0 h-100 bg-dark text-white hover-zoom">
                            <a href="assets/img/sertifikat/bas.png" class="glightbox"
                                data-gallery="sertifikat-akademik"
                                data-title="Basic Research Methodology - Universitas Teknokrat Indonesia">
                                <img src="assets/img/sertifikat/bas.png" class="card-img-top rounded-top"
                                    alt="Certificate Basic Research">
                            </a>
                            <div class="card-body text-center">
                                <h5 class="card-title fw-semibold text-white">Basic Research Methodology</h5>
                                <p class="text-muted mb-1">Universitas Teknokrat Indonesia</p>
                                <p class="small text-light opacity-75 mb-2">Diterbitkan: 10 Juni 2023</p>
                            </div>
                        </div>
                    </div>

                    <!-- Sertifikat 6 -->
                    <div class="col-md-6 col-lg-4" data-aos="zoom-in" data-aos-delay="650">
                        <div class="card shadow-lg border-0 h-100 bg-dark text-white hover-zoom">
                            <a href="assets/img/sertifikat/dq.png" class="glightbox"
                                data-gallery="sertifikat-akademik"
                                data-title="R Fundamental for Data Science - DQLab">
                                <img src="assets/img/sertifikat/dq.png" class="card-img-top rounded-top"
                                    alt="Certificate DQLab">
                            </a>
                            <div class="card-body text-center">
                                <h5 class="card-title fw-semibold text-white">R Fundamental for Data Science</h5>
                                <p class="text-muted mb-1">DQLab</p>
                                <p class="small text-light opacity-75 mb-2">Diterbitkan: 20 Maret 2024</p>
                            </div>
                        </div>
                    </div>

                    <!-- Sertifikat 7 -->
                    <div class="col-md-6 col-lg-4" data-aos="zoom-in" data-aos-delay="750">
                        <div class="card shadow-lg border-0 h-100 bg-dark text-white hover-zoom">
                            <a href="assets/img/sertifikat/jun.png" class="glightbox"
                                data-gallery="sertifikat-akademik"
                                data-title="Junior Web Application Programmer - Universitas Teknokrat Indonesia">
                                <img src="assets/img/sertifikat/jun.png" class="card-img-top rounded-top"
                                    alt="Certificate Junior Web App">
                            </a>
                            <div class="card-body text-center">
                                <h5 class="card-title fw-semibold text-white">Junior Web Application Programmer</h5>
                                <p class="text-muted mb-1">Universitas Teknokrat Indonesia</p>
                                <p class="small text-light opacity-75 mb-2">Diterbitkan: 10 Juni 2023</p>
                            </div>
                        </div>
                    </div>

                    <!-- Sertifikat 8 -->
                    <div class="col-md-6 col-lg-4" data-aos="zoom-in" data-aos-delay="850">
                        <div class="card shadow-lg border-0 h-100 bg-dark text-white hover-zoom">
                            <a href="assets/img/sertifikat/webii.png" class="glightbox"
                                data-gallery="sertifikat-akademik"
                                data-title="Pemrograman WEB II Academic Expo - Universitas Teknokrat Indonesia">
                                <img src="assets/img/sertifikat/webii.png" class="card-img-top rounded-top"
                                    alt="Certificate Web II">
                            </a>
                            <div class="card-body text-center">
                                <h5 class="card-title fw-semibold text-white">Pemrograman WEB II Academic Expo</h5>
                                <p class="text-muted mb-1">Universitas Teknokrat Indonesia</p>
                                <p class="small text-light opacity-75 mb-2">Diterbitkan: 31 Januari 2024</p>
                            </div>
                        </div>
                    </div>

                    <!-- Sertifikat 9 -->
                    <div class="col-md-6 col-lg-4" data-aos="zoom-in" data-aos-delay="950">
                        <div class="card shadow-lg border-0 h-100 bg-dark text-white hover-zoom">
                            <a href="assets/img/sertifikat/mob.png" class="glightbox"
                                data-gallery="sertifikat-akademik"
                                data-title="Pemrograman Mobile Academic Expo - Universitas Teknokrat Indonesia">
                                <img src="assets/img/sertifikat/mob.png" class="card-img-top rounded-top"
                                    alt="Certificate Mobile">
                            </a>
                            <div class="card-body text-center">
                                <h5 class="card-title fw-semibold text-white">Pemrograman Mobile Academic Expo</h5>
                                <p class="text-muted mb-1">Universitas Teknokrat Indonesia</p>
                                <p class="small text-light opacity-75 mb-2">Diterbitkan: 27 Juni 2023</p>
                            </div>
                        </div>
                    </div>

                    <!-- Sertifikat 10 -->
                    <div class="col-md-6 col-lg-4" data-aos="zoom-in" data-aos-delay="1050">
                        <div class="card shadow-lg border-0 h-100 bg-dark text-white hover-zoom">
                            <a href="assets/img/sertifikat/meta.png" class="glightbox"
                                data-gallery="sertifikat-akademik"
                                data-title="Pengenalan Metaverse Workshop 102 - Digital Talent Kominfo">
                                <img src="assets/img/sertifikat/meta.png" class="card-img-top rounded-top"
                                    alt="Certificate Metaverse">
                            </a>
                            <div class="card-body text-center">
                                <h5 class="card-title fw-semibold text-white">
                                    Pengenalan Metaverse Workshop 102
                                </h5>
                                <p class="text-muted mb-1">Digitalent & Kominfo</p>
                                <p class="small text-light opacity-75 mb-2">Diterbitkan: 22 November 2023</p>
                            </div>
                        </div>
                    </div>

                    <!-- Sertifikat 11 -->
                    <div class="col-md-6 col-lg-4" data-aos="zoom-in" data-aos-delay="1150">
                        <div class="card shadow-lg border-0 h-100 bg-dark text-white hover-zoom">
                            <a href="assets/img/sertifikat/km.png" class="glightbox"
                                data-gallery="sertifikat-akademik"
                                data-title="MBKM Kampus Mengajar Angkatan 7 - Kemendikbudristek">
                                <img src="assets/img/sertifikat/km.png" class="card-img-top rounded-top"
                                    alt="Certificate Kampus Mengajar">
                            </a>
                            <div class="card-body text-center">
                                <h5 class="card-title fw-semibold text-white">MBKM Kampus Mengajar Angkatan 7</h5>
                                <p class="text-muted mb-1">Kemendikbudristek</p>
                                <p class="small text-light opacity-75 mb-2">Diterbitkan: 28 Juni 2024</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ======= Sertifikat Non-Akademik Section ======= -->
        <section id="non-akademik" class="certifications section py-5"
            style="background: linear-gradient(135deg, #111827, #1f2937);">
            <div class="container" data-aos="fade-up" data-aos-delay="100">

                <div class="section-title text-center mb-5">
                    <h2 class="fw-bold text-white">SERTIFIKAT NON-AKADEMIK</h2>
                    <p class="text-light">
                        Berikut adalah sertifikat kegiatan keorganisasian dan pelatihan
                        di luar akademik yang menunjang pengembangan soft skill saya.
                    </p>
                </div>

                <div class="row g-4 justify-content-center">
                    <!-- Non-Akademik 1 -->
                    <div class="col-md-6 col-lg-4" data-aos="zoom-in" data-aos-delay="150">
                        <div class="card shadow-lg border-0 h-100 bg-dark text-white hover-zoom">
                            <a href="assets/img/sertifikat/duta.png" class="glightbox"
                                data-gallery="sertifikat-nonakademik" data-title="UKM Duta Kampus Teknokrat">
                                <img src="assets/img/sertifikat/duta.png" class="card-img-top rounded-top"
                                    alt="Certificate Duta Kampus">
                            </a>
                            <div class="card-body text-center">
                                <h5 class="card-title fw-semibold text-white">UKM Duta Kampus Teknokrat</h5>
                                <p class="small text-light opacity-75 mb-2">Diterbitkan: 22 Oktober 2022</p>
                            </div>
                        </div>
                    </div>

                    <!-- Non-Akademik 2 -->
                    <div class="col-md-6 col-lg-4" data-aos="zoom-in" data-aos-delay="250">
                        <div class="card shadow-lg border-0 h-100 bg-dark text-white hover-zoom">
                            <a href="assets/img/sertifikat/humas.png" class="glightbox"
                                data-gallery="sertifikat-nonakademik"
                                data-title="Himpunan Mahasiswa Informatika (HIMA IF)">
                                <img src="assets/img/sertifikat/humas.png" class="card-img-top rounded-top"
                                    alt="Certificate HIMA Informatika">
                            </a>
                            <div class="card-body text-center">
                                <h5 class="card-title fw-semibold text-white">Himpunan Mahasiswa Informatika (HIMA IF)
                                </h5>
                                <p class="small text-light opacity-75 mb-2">Diterbitkan: 23 Februari 2025</p>
                            </div>
                        </div>
                    </div>

                    <!-- Non-Akademik 3 -->
                    <div class="col-md-6 col-lg-4" data-aos="zoom-in" data-aos-delay="350">
                        <div class="card shadow-lg border-0 h-100 bg-dark text-white hover-zoom">
                            <a href="assets/img/sertifikat/pan.png" class="glightbox"
                                data-gallery="sertifikat-nonakademik" data-title="Panitia UKM Duta Kampus 2023">
                                <img src="assets/img/sertifikat/pan.png" class="card-img-top rounded-top"
                                    alt="Certificate Panitia UKM Duta">
                            </a>
                            <div class="card-body text-center">
                                <h5 class="card-title fw-semibold text-white">Panitia UKM Duta Kampus 2023</h5>
                                <p class="small text-light opacity-75 mb-2">Diterbitkan: 27 September 2023</p>
                            </div>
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
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const lightbox = GLightbox({
                selector: '.glightbox',
                touchNavigation: true,
                loop: true,
                zoomable: true,
                autoplayVideos: false
            });
        });
    </script>

</body>
