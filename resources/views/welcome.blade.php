<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>Kredit Motor</title>
    <meta name="description" content="">
    <meta name="keywords" content="">

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com" rel="preconnect">
    <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@100;200;300;400;500;600;700;800;900&family=EB+Garamond:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400;1,500;1,600;1,700;1,800&display=swap"
        rel="stylesheet">

    <!-- Vendor CSS Files -->
    <link href="{{ asset('welcomeassets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('welcomeassets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
    <link href="{{ asset('welcomeassets/vendor/aos/aos.css') }}" rel="stylesheet">
    <link href="{{ asset('welcomeassets/vendor/swiper/swiper-bundle.min.css') }}" rel="stylesheet">

    <!-- Main CSS File -->
    <link href="{{ asset('welcomeassets/css/main.css') }}" rel="stylesheet">

</head>

<body class="index-page">

    <header id="header" class="header d-flex align-items-center sticky-top">
        <div class="container position-relative d-flex align-items-center justify-content-between">

            <a href="index.html" class="logo d-flex align-items-center me-auto me-xl-0">
                <h1 class="sitename">Roda Bersama</h1>
            </a>

            <nav id="navmenu" class="navmenu">
                <ul>
                    <li><a href="/">Beranda</a></li>
                </ul>
                <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
            </nav>

            <div class="header-social-links">
                <a href="/login">Login</a>
            </div>
        </div>
    </header>

    <main class="main">
        <!-- Welcome Section -->
        <section id="trending-category" class="trending-category section bg-light py-5">
            <div class="container" data-aos="fade-up" data-aos-delay="100">
                <div class="row justify-content-center text-center">
                    <div class="col-lg-8">
                        <h1 class="mb-4">Selamat Datang di Roda Bersama</h1>
                        <p class="lead">
                            Temukan solusi kredit motor yang mudah, cepat, dan terpercaya. Kami hadir untuk membantu
                            Anda memiliki motor impian tanpa ribet.
                        </p>
                        <p>
                            Dengan berbagai pilihan kendaraan dari merek ternama, proses pengajuan yang simpel, serta
                            dukungan tim profesional, kami siap memberikan pengalaman terbaik dalam pengajuan kredit
                            motor Anda.
                        </p>
                        <a href="{{ url('/') }}" class="btn btn-primary mt-4 px-5 py-2">Ajukan Kredit
                            Sekarang</a>
                    </div>
                </div>
            </div>
        </section>
        <!-- /Welcome Section -->

        <!-- Brand Section -->
        <section id="culture-category" class="culture-category section">

            <div class="container section-title" data-aos="fade-up">
                <div class="section-title-container d-flex align-items-center justify-content-between">
                    <h2>Merek Kendaraan</h2>
                </div>
            </div>

            <div class="container" data-aos="fade-up" data-aos-delay="100">
                <div class="row justify-content-center">
                    @foreach ($vehicleBrands as $brand)
                        <div class="col-6 col-md-3 col-lg-2 mb-4">
                            <div class="card text-center border-0 shadow-sm h-100">
                                <div class="card-body d-flex align-items-center justify-content-center">
                                    <img src="{{ asset('uploads/vehiclebrands/' . $brand->logo) }}"
                                        alt="{{ $brand->name }}" class="img-fluid" style="max-height: 80px;">
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
        <!-- /Brand Section -->

        <!-- Vehicles Section -->
        <section id="business-category" class="business-category section">
            <div class="container section-title" data-aos="fade-up">
                <div class="section-title-container d-flex align-items-center justify-content-between">
                    <h2>Daftar Kendaraan</h2>
                </div>
            </div>

            <div class="container" data-aos="fade-up" data-aos-delay="100">
                <div class="row justify-content-center">
                    @foreach ($vehicles as $vehicle)
                        <div class="col-6 col-md-4 col-lg-3 mb-4">
                            <div class="card text-center border-0 shadow-sm h-100">
                                <img src="{{ asset('uploads/vehicles/' . $vehicle->pict) }}"
                                    alt="{{ $vehicle->vehicle_name }}" class="card-img-top"
                                    style="max-height: 150px; object-fit: contain; padding: 10px;">
                                <div class="card-body">
                                    <h5 class="card-title mb-1">{{ $vehicle->vehicle_name }}</h5>
                                    <p class="mb-1">{{ $vehicle->cc }} CC</p>
                                    <p class="text-muted small mb-0">{{ $vehicle->brand_name }}</p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
        <!-- /Vehicles Section -->

    </main>

    <footer id="footer" class="footer dark-background">

        <div class="container footer-top">
            <div class="row gy-4">
                <div class="col-lg-4 col-md-6 footer-about">
                    <a href="index.html" class="logo d-flex align-items-center">
                        <span class="sitename">Roda Bersama</span>
                    </a>
                    <div class="footer-contact pt-3">
                        <p>Jl. Jatuh Hati</p>
                        <p>Bogor</p>
                        <p class="mt-3"><strong>Phone:</strong> <span>+62 822-4900-3387</span></p>
                        <p><strong>Email:</strong> <span>marketing@kreditmotor.com</span></p>
                    </div>
                </div>
            </div>
        </div>

        <div class="container copyright text-center mt-4">
            <p>© <span>Copyright</span> <strong class="px-1 sitename">Roda Bersama</strong> <span>All Rights
                    Reserved</span>
            </p>
        </div>

    </footer>

    <!-- Scroll Top -->
    <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i
            class="bi bi-arrow-up-short"></i></a>

    <!-- Preloader -->
    <div id="preloader"></div>

    <!-- Vendor JS Files -->
    <script src="{{ asset('welcomeassets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('welcomeassets/vendor/php-email-form/validate.js') }}"></script>
    <script src="{{ asset('welcomeassets/vendor/aos/aos.js') }}"></script>
    <script src="{{ asset('welcomeassets/vendor/swiper/swiper-bundle.min.js') }}"></script>

    <!-- Main JS File -->
    <script src="{{ asset('welcomeassets/js/main.js') }}"></script>

</body>

</html>
