<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>eBazaar - Vibrant Shopping Experience</title>
    
    <!-- Load Poppins Font for a Modern Look -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&display=swap" rel="stylesheet">
    <!-- Load Bootstrap 5.3 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Load Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <style>
        /* Minimal styles for layout and attractive color overrides */
        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            font-family: 'Poppins', sans-serif; /* Applied Modern Font */
            background-color: #f7f7f7; /* Subtle light background for depth */
        }
        main {
            flex: 1; 
            padding-top: 2rem; /* Increased padding */
        }

        /* --- VIBRANT COLOR OVERRIDES (Teal/Aqua Palette) --- */
        :root {
            --ebazaar-primary: #00BFA5; /* Vibrant Aqua/Teal - Fresh and Energetic */
            --ebazaar-accent: #1DE9B6; /* Lighter shade for hover */
            --ebazaar-dark-footer: #1A1A1A; /* Deep modern gray/black for contrast */
            --ebazaar-hover-text: #00897B; /* Deeper shade for link hover */
        }

        /* Applying the Attractive Color to Primary Buttons */
        .btn-primary, .btn-primary:active {
            background-color: var(--ebazaar-primary) !important;
            border-color: var(--ebazaar-primary) !important;
            font-weight: 600;
            border-radius: 0.5rem;
            transition: all 0.2s ease;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1); /* Subtle shadow even when not hovering */
        }
        .btn-primary:hover {
            background-color: var(--ebazaar-accent) !important;
            border-color: var(--ebazaar-accent) !important;
            transform: translateY(-2px); /* Slightly more prominent lift */
            box-shadow: 0 6px 12px rgba(0, 191, 165, 0.5); /* Stronger glow/shadow */
        }
        
        .btn-outline-primary {
            color: var(--ebazaar-primary) !important;
            border-color: var(--ebazaar-primary) !important;
            font-weight: 600;
            border-radius: 0.5rem;
            transition: all 0.2s ease;
        }
        /* Enhanced hover for outline buttons */
        .btn-outline-primary:hover {
            background-color: var(--ebazaar-primary) !important;
            color: white !important;
        }

        /* Highlighting the Brand Name */
        .navbar-brand {
            color: var(--ebazaar-primary) !important;
            font-weight: 800; /* Extra bold */
            font-size: 1.8rem; 
            letter-spacing: -1px; /* Tighter spacing */
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.1); /* Subtle text shadow */
        }
        
        /* Navbar Links */
        .nav-link {
            transition: color 0.2s;
            font-weight: 500;
        }
        .nav-link:hover {
            color: var(--ebazaar-hover-text) !important;
        }

        /* Footer Links Hover Effect - Primary color on dark background */
        .footer a:hover {
            color: var(--ebazaar-primary) !important;
        }
        
        /* Styling the Cart Badge to Pop */
        .bg-danger {
            background-color: #FF1744 !important; /* Brighter Red */
        }
    </style>
</head>
<body>

    <!-- 
    ======================================
    1. eBazaar Navigation Bar (Vibrant and Modern)
    ====================================== 
    -->
    <header>
        <!-- Added rounded-bottom-3 for softer edges and shadow-lg for strong elevation -->
        <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom shadow-lg rounded-bottom-3">
            <div class="container-fluid container-lg">
                <!-- Brand/Logo (Vibrant) -->
                <a class="navbar-brand" href="#">eBazaar</a>

                <!-- Toggler for Mobile -->
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbarCollapse" aria-controls="mainNavbarCollapse" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="mainNavbarCollapse">
                    <!-- Primary Navigation Links -->
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                        <li class="nav-item">
                            <a class="nav-link active fw-bold" aria-current="page" href="#">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">Products</a>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                Categories
                            </a>
                            <!-- Dropdown menu also gets border-0 and shadow for consistency -->
                            <ul class="dropdown-menu border-0 shadow-sm rounded-3">
                                <li><a class="dropdown-item" href="#">Electronics</a></li>
                                <li><a class="dropdown-item" href="#">Apparel</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="#">View All</a></li>
                            </ul>
                        </li>
                    </ul>

                    <!-- Search Form -->
                    <form class="d-flex mx-lg-4 my-2 my-lg-0" role="search">
                        <input class="form-control form-control-sm me-2 rounded-pill" type="search" placeholder="Search..." aria-label="Search">
                        <button class="btn btn-sm btn-outline-primary" type="submit">Search</button>
                    </form>

                    <!-- Auth and Cart Icons (Prominent CTAs) -->
                    <ul class="navbar-nav">
                        <!-- Authentication Link -->
                        <li class="nav-item me-3 my-2 my-lg-0">
                            <a class="btn btn-sm btn-outline-primary" href="#">
                                <i class="bi bi-person"></i> Sign In
                            </a>
                        </li>
                        
                        <!-- Shopping Cart Button (Vibrant Primary Color) -->
                        <li class="nav-item">
                            <a class="btn btn-sm btn-primary position-relative" href="#">
                                <i class="bi bi-cart-fill"></i> Cart
                                <!-- Dynamic Cart Count Badge (Vibrant Red) -->
                                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                    3
                                    <span class="visually-hidden">items in cart</span>
                                </span>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <!-- 
    ======================================
    2. Main Content Placeholder 
    ====================================== 
    -->
    @yield('content')

    <!-- 
    ======================================
    3. eBazaar Footer (Structured, Clean, and Dark Contrast)
    ====================================== 
    -->
    <!-- Use custom dark background color for high contrast -->
    <footer class="text-white mt-5 pt-4 pb-2 footer" style="background-color: var(--ebazaar-dark-footer);">
        <div class="container-lg">
            <div class="row">
                
                <!-- Column 1: Brand Info & Social -->
                <div class="col-md-4 mb-3">
                    <h5 class="fw-bold" style="color: var(--ebazaar-primary);">eBazaar</h5>
                    <p class="text-secondary small">Your Digital Shopping Destination. Shop with trust and ease.</p>
                    <div class="d-flex social-icons mt-3">
                        <!-- Icon colors set to light for contrast -->
                        <a href="#" class="text-secondary me-3 footer-link"><i class="bi bi-facebook fs-5"></i></a>
                        <a href="#" class="text-secondary me-3 footer-link"><i class="bi bi-twitter fs-5"></i></a>
                        <a href="#" class="text-secondary footer-link"><i class="bi bi-instagram fs-5"></i></a>
                    </div>
                </div>

                <!-- Column 2: Quick Links -->
                <div class="col-6 col-md-2 mb-3">
                    <h6 class="text-light fw-bold">Quick Links</h6>
                    <ul class="list-unstyled">
                        <!-- Link text set to light for visibility on dark background -->
                        <li><a href="#" class="text-decoration-none text-light footer-link">Home</a></li>
                        <li><a href="#" class="text-decoration-none text-light footer-link">Shop All</a></li>
                        <li><a href="#" class="text-decoration-none text-light footer-link">My Orders</a></li>
                    </ul>
                </div>

                <!-- Column 3: Help & Support -->
                <div class="col-6 col-md-3 mb-3">
                    <h6 class="text-light fw-bold">Customer Service</h6>
                    <ul class="list-unstyled">
                        <li><a href="#" class="text-decoration-none text-light footer-link">Contact Us</a></li>
                        <li><a href="#" class="text-decoration-none text-light footer-link">FAQs</a></li>
                        <li><a href="#" class="text-decoration-none text-light footer-link">Track Order</a></li>
                    </ul>
                </div>
                
                <!-- Column 4: Policies -->
                <div class="col-md-3 mb-3">
                    <h6 class="text-light fw-bold">Legal</h6>
                    <ul class="list-unstyled">
                        <li><a href="#" class="text-decoration-none text-light footer-link">Privacy Policy</a></li>
                        <li><a href="#" class="text-decoration-none text-light footer-link">Terms & Conditions</a></li>
                    </ul>
                </div>
            </div>

            <!-- Copyright Line (Separated by a secondary border) -->
            <div class="border-top border-secondary mt-3 pt-3">
                <p class="text-center text-secondary small mb-0">
                    &copy; 2025 eBazaar. All rights reserved.
                </p>
            </div>
        </div>
    </footer>

    <!-- Load Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
