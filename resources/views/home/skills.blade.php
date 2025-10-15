<!DOCTYPE html>
<html lang="en">

<head>
    @include('navbar.headerhome')
</head>

<body>

    <!-- ======= Header ======= -->
    <header id="header" class="header d-flex align-items-center sticky-top">
    <div class="container d-flex align-items-center justify-content-between">

        <!-- LOGO -->
        <a href="{{ route('home') }}" class="logo me-auto">
            <h1><strong>Skills</strong></h1>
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

    <section id="skills" class="skills section-bg py-5">
        <div class="container" data-aos="fade-up">

            <!-- SOFT SKILLS -->
            <div class="skills-card mb-5">
                <h4 class="mb-3 text-white"><i class="bi bi-people-fill text-info me-2"></i> Soft Skills</h4>
                <div class="d-flex flex-wrap gap-2">
                    <span class="tag">Jujur</span>
                    <span class="tag">Bertanggung Jawab</span>
                    <span class="tag">Adaptif</span>
                    <span class="tag">Kerja Tim & Individu</span>
                    <span class="tag">Disiplin</span>
                    <span class="tag">Kreatif</span>
                    <span class="tag">Cekatan</span>
                    <span class="tag">Teliti & Detail</span>
                    <span class="tag">Mudah Beradaptasi</span>
                </div>
            </div>

            <!-- HARD SKILLS -->
            <div class="skills-card mb-5">
                <h4 class="mb-3 text-white"><i class="bi bi-code-slash text-success me-2"></i> Hard Skills</h4>
                <div class="row row-cols-2 row-cols-md-4 g-4 text-center">
                    <div class="col">
                        <div class="skill-item">
                            <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/laravel/laravel-original.svg"
                                width="50">
                            <p>Laravel</p>
                        </div>
                    </div>
                    <div class="col">
                        <div class="skill-item">
                            <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/nextjs/nextjs-original.svg"
                                width="50">
                            <p>Next.js</p>
                        </div>
                    </div>
                    <div class="col">
                        <div class="skill-item">
                            <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/bootstrap/bootstrap-original.svg"
                                width="50">
                            <p>Bootstrap</p>
                        </div>
                    </div>
                    <div class="col">
                        <div class="skill-item">
                            <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/css3/css3-original.svg"
                                width="50">
                            <p>CSS</p>
                        </div>
                    </div>
                    <div class="col">
                        <div class="skill-item">
                            <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/python/python-original.svg"
                                width="50">
                            <p>Python</p>
                        </div>
                    </div>
                    <div class="col">
                        <div class="skill-item">
                            <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/java/java-original.svg"
                                width="50">
                            <p>Java</p>
                        </div>
                    </div>
                    <div class="col">
                        <div class="skill-item">
                            <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/html5/html5-original.svg"
                                width="50">
                            <p>HTML</p>
                        </div>
                    </div>
                    <div class="col">
                        <div class="skill-item">
                            <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/mysql/mysql-original.svg"
                                width="50">
                            <p>MySQL</p>
                        </div>
                    </div>
                    <div class="col">
                        <div class="skill-item">
                            <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/firebase/firebase-plain.svg"
                                width="50">
                            <p>Firebase</p>
                        </div>
                    </div>
                    <div class="col">
                        <div class="skill-item">
                            <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/oracle/oracle-original.svg"
                                width="50">
                            <p>Oracle</p>
                        </div>
                    </div>
                    <div class="col">
                        <div class="skill-item">
                            <i class="bi bi-tools text-secondary fs-1"></i>
                            <p>Troubleshooting</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- SOFTWARE SKILLS -->
            <div class="skills-card">
                <h4 class="mb-3 text-white"><i class="bi bi-laptop text-warning me-2"></i> Software Skills</h4>
                <div class="row row-cols-2 row-cols-md-4 g-4 text-center">
                    <div class="col">
                        <div class="skill-item">
                            <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/windows8/windows8-original.svg"
                                width="50">
                            <p>Microsoft Office</p>
                        </div>
                    </div>
                    <div class="col">
                        <div class="skill-item">
                            <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/figma/figma-original.svg"
                                width="50">
                            <p>Figma</p>
                        </div>
                    </div>
                    <div class="col">
                        <div class="skill-item">
                            <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/canva/canva-original.svg"
                                width="50">
                            <p>Canva</p>
                        </div>
                    </div>
                    <div class="col">
                        <div class="skill-item">
                            <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/photoshop/photoshop-original.svg"
                                width="50">
                            <p>Photoshop</p>
                        </div>
                    </div>
                    <div class="col">
                        <div class="skill-item">
                            <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/premierepro/premierepro-original.svg"
                                width="50">
                            <p>Premiere Pro</p>
                        </div>
                    </div>
                    <div class="col">
                        <div class="skill-item">
                            <img class="icon-github"
                                src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/github/github-original.svg"
                                width="50">
                            <p>GitHub</p>
                        </div>
                    </div>

                    <div class="col">
                        <div class="skill-item">
                            <i class="bi bi-database-fill text-warning fs-1"></i>
                            <p>SQLyog</p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>


    <!-- End Header -->

    <!-- ======= Footer ======= -->
    <footer id="footer" class="footer">
        <div class="container">

            <div class="copyright text-center">
                <p>© <span>Portfolio</span> <strong class="px-1 sitename"></strong></p>
            </div>

            <div class="social-links d-flex justify-content-center">
                <a href="#"><i class="bi bi-twitter-x"></i></a>
                <a href="#"><i class="bi bi-facebook"></i></a>
                <a href="#"><i class="bi bi-instagram"></i></a>
                <a href="#"><i class="bi bi-linkedin"></i></a>
            </div>

            <div class="credits">
                Developer Portfolio by <a href="https://bootstrapmade.com/">M. Romza Zikrian</a>
            </div>

        </div>
    </footer>
    <!-- End Footer -->

    <!-- Scroll Top -->
    <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center">
        <i class="bi bi-arrow-up-short"></i>
    </a>

    <!-- Preloader -->
    <div id="preloader"></div>

    <!-- ======= Vendor JS Files ======= -->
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

</html>
