<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>AraVista | Graphic Design Portfolio</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="Graphic Design Portfolio, UI UX, Branding, Social Media Design" name="keywords">
    <meta content="AraVista Professional Graphic Design Portfolio Website" name="description">

    <!-- Favicon -->
    <link href="{{ asset('img/favicon.ico') }}" rel="icon">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">

    <!-- Libraries -->
    <link href="{{ asset('lib/owlcarousel/assets/owl.carousel.min.css') }}" rel="stylesheet">
    <link href="{{ asset('lib/lightbox/css/lightbox.min.css') }}" rel="stylesheet">

    <!-- Main CSS -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #f8fafc;
            color: #2d3748;
        }

        .navbar {
            transition: all 0.3s ease;
            background: rgba(255, 255, 255, 0.96) !important;
            backdrop-filter: blur(10px);
            padding: 8px 0;
            /* sebelumnya 18px */
            min-height: 68px;
        }

        .navbar-brand h1 {
            font-size: 28px;
            /* sebelumnya 34px */
            font-weight: 800;
            letter-spacing: -0.5px;
            margin: 0;
            line-height: 1;
        }

        .navbar-nav .nav-link {
            font-weight: 500;
            font-size: 15px;
            /* lebih kecil */
            color: #2d3748 !important;
            margin: 0 8px;
            /* sebelumnya 10px */
            padding: 8px 0 !important;
            position: relative;
            transition: 0.3s;
        }

        /* BUTTON NAVBAR */
        .btn-custom-outline,
        .btn-custom-primary {
            padding: 8px 18px;
            /* sebelumnya 10px 24px */
            font-size: 14px;
            border-radius: 40px;
        }

        /* NAVBAR TOGGLER */
        .navbar-toggler {
            padding: 4px 8px;
            font-size: 14px;
        }

        /* MOBILE */
        @media (max-width: 991px) {
            .navbar {
                padding: 10px 0;
            }

            .navbar-brand h1 {
                font-size: 24px;
            }

            .navbar-nav .nav-link {
                font-size: 14px;
                margin: 4px 0;
            }

            .btn-custom-outline,
            .btn-custom-primary {
                width: 100%;
                text-align: center;
                padding: 10px 16px;
            }
        }

        /* BUTTONS */
        .btn-custom-outline {
            border: 2px solid #20c997;
            color: #20c997;
            padding: 10px 24px;
            border-radius: 50px;
            font-weight: 600;
            transition: 0.3s;
            text-decoration: none;
        }

        .btn-custom-outline:hover {
            background: #20c997;
            color: white;
            box-shadow: 0 8px 20px rgba(32, 201, 151, 0.25);
        }

        .btn-custom-primary {
            background: linear-gradient(135deg, #20c997, #17a589);
            color: white;
            padding: 10px 24px;
            border-radius: 50px;
            font-weight: 600;
            border: none;
            text-decoration: none;
            transition: 0.3s;
        }

        .btn-custom-primary:hover {
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(32, 201, 151, 0.3);
        }

        /* MAIN CONTENT */
        main {
            min-height: 100vh;
        }

        /* FOOTER */
        .footer-section {
            background: linear-gradient(135deg, #20c997, #17a589);
            color: white;
        }

        .footer-section a {
            color: white;
            transition: 0.3s;
        }

        .footer-section a:hover {
            color: #d1fae5;
            text-decoration: none;
        }

        .btn-social {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            display: inline-flex;
            justify-content: center;
            align-items: center;
            transition: 0.3s;
        }

        .btn-social:hover {
            transform: translateY(-3px);
        }

        /* BACK TO TOP */
        .back-to-top {
            border-radius: 50%;
            width: 45px;
            height: 45px;
            display: inline-flex;
            justify-content: center;
            align-items: center;
        }

        /* MOBILE */
        @media (max-width: 991px) {
            .navbar-nav {
                padding-top: 15px;
            }

            .navbar-nav .nav-link {
                margin: 8px 0;
            }

            .navbar .d-flex {
                flex-direction: column;
                gap: 10px;
                margin-top: 15px;
            }

            .btn-custom-outline,
            .btn-custom-primary {
                width: 100%;
                text-align: center;
            }
        }
    </style>
</head>

<body data-spy="scroll" data-target=".navbar" data-offset="51">

    <!-- Navbar Start -->
    <nav class="navbar fixed-top shadow-sm navbar-expand-lg navbar-light">
        <div class="container">
            <a href="{{ url('/') }}" class="navbar-brand">
                <h1><span class="text-primary">Ara</span>Vista</h1>
            </a>

            <button type="button" class="navbar-toggler" data-toggle="collapse" data-target="#navbarCollapse">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarCollapse">
                <div class="navbar-nav mx-auto">
                    <a href="#home" class="nav-item nav-link active">Home</a>
                    <a href="#about" class="nav-item nav-link">About</a>
                    <a href="#qualification" class="nav-item nav-link">Quality</a>
                    <a href="#skill" class="nav-item nav-link">Skill</a>
                    <a href="#service" class="nav-item nav-link">Service</a>
                    <a href="#portfolio" class="nav-item nav-link">Portfolio</a>
                    <a href="#testimonial" class="nav-item nav-link">Review</a>
                    <a href="#blog" class="nav-item nav-link">Blog</a>
                    <a href="#contact" class="nav-item nav-link">Contact</a>
                    <a href="{{ route('cek.booking') }}" class="nav-item nav-link">Cek Booking</a>
                </div>

                <div class="d-flex align-items-center">
                    <a href="{{ route('booking') }}" class="btn-custom-outline mr-2">
                        Booking Now
                    </a>

                    <a href="#contact" class="btn-custom-primary">
                        Hire Me
                    </a>
                </div>
            </div>
        </div>
    </nav>
    <!-- Navbar End -->


    <!-- Main Content -->
    <main>
        @yield('content')
    </main>


    <!-- Footer Start -->
    <footer class="container-fluid footer-section mt-5 py-5 px-sm-3 px-md-5">
        <div class="container text-center py-4">

            <!-- Social -->
            <div class="d-flex justify-content-center mb-4">
                <a class="btn btn-light btn-social mr-2" href="#"><i class="fab fa-twitter"></i></a>
                <a class="btn btn-light btn-social mr-2" href="#"><i class="fab fa-facebook-f"></i></a>
                <a class="btn btn-light btn-social mr-2" href="#"><i class="fab fa-linkedin-in"></i></a>
                <a class="btn btn-light btn-social" href="#"><i class="fab fa-instagram"></i></a>
            </div>

            <!-- Footer Links -->
            <div class="d-flex justify-content-center flex-wrap mb-3">
                <a href="#" class="mx-2">Privacy</a>
                <span>|</span>
                <a href="#" class="mx-2">Terms</a>
                <span>|</span>
                <a href="#" class="mx-2">FAQs</a>
                <span>|</span>
                <a href="#" class="mx-2">Help</a>
            </div>

            <!-- Copyright -->
            <p class="m-0">
                &copy; {{ date('Y') }}
                <strong>AraVista</strong>.
                All Rights Reserved. Designed with passion by
                <strong>Farras Mumtaz Audinah</strong>
            </p>
        </div>
    </footer>
    <!-- Footer End -->


    <!-- Scroll to Bottom -->
    <i class="fa fa-2x fa-angle-down text-white scroll-to-bottom"></i>

    <!-- Back to Top -->
    <a href="#" class="btn btn-outline-dark back-to-top">
        <i class="fa fa-angle-double-up"></i>
    </a>


    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.bundle.min.js"></script>

    <script src="{{ asset('lib/typed/typed.min.js') }}"></script>
    <script src="{{ asset('lib/easing/easing.min.js') }}"></script>
    <script src="{{ asset('lib/waypoints/waypoints.min.js') }}"></script>
    <script src="{{ asset('lib/owlcarousel/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('lib/isotope/isotope.pkgd.min.js') }}"></script>
    <script src="{{ asset('lib/lightbox/js/lightbox.min.js') }}"></script>

    <!-- Contact JS -->
    <script src="{{ asset('mail/jqBootstrapValidation.min.js') }}"></script>
    <script src="{{ asset('mail/contact.js') }}"></script>

    <!-- Main JS -->
    <script src="{{ asset('js/main.js') }}"></script>

</body>

</html>