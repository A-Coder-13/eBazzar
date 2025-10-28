<style>
        /* Minimal styles for layout and attractive color overrides */
        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            font-family: 'Poppins', sans-serif; 
            background-color: #f7f7f7; /* Subtle light background for depth */
        }
        main {
            flex: 1; 
            padding-top: 0; /* Adjusted padding as Nav has its own spacing */
        }

        /* --- VIBRANT COLOR OVERRIDES (Teal/Aqua Palette) --- */
        :root {
            --ebazaar-primary: #00BFA5; /* Vibrant Aqua/Teal - Fresh and Energetic */
            --ebazaar-accent: #1DE9B6; /* Lighter shade for hover */
            --ebazaar-dark-footer: #1A1A1A; /* Deep modern gray/black for contrast */
            --ebazaar-hover-text: #00897B; /* Deeper shade for link hover */
            --ebazaar-dark-section: #2c3e50; /* Deep blue/grey for contrast section */
        }

        /* Primary Button Styling (Vibrant and Elevated) */
        .btn-primary, .btn-primary:active {
            background-color: var(--ebazaar-primary) !important;
            border-color: var(--ebazaar-primary) !important;
            font-weight: 600;
            border-radius: 0.5rem;
            transition: all 0.2s ease;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1); 
        }
        .btn-primary:hover {
            background-color: var(--ebazaar-accent) !important;
            border-color: var(--ebazaar-accent) !important;
            transform: translateY(-2px); 
            box-shadow: 0 6px 12px rgba(0, 191, 165, 0.5); 
        }
        
        .btn-outline-primary {
            color: var(--ebazaar-primary) !important;
            border-color: var(--ebazaar-primary) !important;
            font-weight: 600;
            border-radius: 0.5rem;
            transition: all 0.2s ease;
        }
        .btn-outline-primary:hover {
            background-color: var(--ebazaar-primary) !important;
            color: white !important;
        }
        /* Hero Carousel specific styles for background gradients */
        .carousel-item-teal {
            background: linear-gradient(135deg, var(--ebazaar-primary), #1DE9B6);
        }
        .carousel-item-orange {
             background: linear-gradient(135deg, #FF9800, #FFC107);
        }
        /* New section specific styles */
        .trust-bar {
            background-color: var(--ebazaar-dark-section);
            color: white;
        }
        .mega-deal-card {
            background-color: #fff;
            border: 1px solid #eee;
            border-radius: 0.75rem;
            transition: transform 0.3s;
            box-shadow: 0 4px 8px rgba(0,0,0,0.05);
        }
        .mega-deal-card:hover {
             transform: scale(1.02);
             box-shadow: 0 8px 16px rgba(0,0,0,0.1);
        }

</style>
    
    <!-- 
    ======================================
    2. Main Content (HOME PAGE) - Dynamic Grid Layout
    ====================================== 
    -->
    @extends('layout')


    @section('content')  


    <!-- 
    ======================================
    2. Main Content (HOME PAGE) - Less Minimal Layout
    ====================================== 
    -->
    <main>
        <div class="container-lg">
            
            <!-- 1. HERO CAROUSEL / MAIN BANNER (High Impact) -->
            <div id="heroCarousel" class="carousel slide mb-5 mt-4 shadow-lg rounded-3 overflow-hidden" data-bs-ride="carousel">
                <div class="carousel-indicators">
                    <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                    <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
                </div>
                <div class="carousel-inner">
                    <!-- Slide 1: Teal Theme -->
                    <div class="carousel-item active carousel-item-teal" style="height: 400px;">
                        <div class="d-flex align-items-center justify-content-center h-100 text-white text-center p-4">
                            <div class="col-md-8">
                                <h2 class="display-3 fw-bolder">E-BAZAAR: The Tech Innovation Sale!</h2>
                                <p class="lead fw-light">Get up to 60% Off on Premium Electronics for a limited time.</p>
                                <a href="#" class="btn btn-light btn-xl mt-4 fw-bold shadow-lg" style="color: var(--ebazaar-primary);">Shop Electronics Now <i class="bi bi-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                    <!-- Slide 2: Orange Theme -->
                    <div class="carousel-item carousel-item-orange" style="height: 400px;">
                         <div class="d-flex align-items-center justify-content-center h-100 text-white text-center p-4">
                            <div class="col-md-8">
                                <h2 class="display-3 fw-bolder">Style Redefined: New Season Apparel</h2>
                                <p class="lead fw-light">Explore fresh arrivals in fashion with extra discounts for members.</p>
                                <a href="#" class="btn btn-light btn-xl mt-4 fw-bold shadow-lg" style="color: #FF9800;">Explore Apparel <i class="bi bi-tags"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button>
            </div>
            
            <!-- 2. TRUST BUILDER SECTION (High Contrast) -->
            <div class="row text-center py-4 rounded-3 mb-5 trust-bar shadow-sm">
                <div class="col-md-3 mb-3 mb-md-0">
                    <i class="bi bi-box-seam fs-3 me-2 text-warning"></i>
                    <h5 class="d-inline fw-bold">Fast Delivery</h5>
                    <p class="small text-secondary mb-0">Across all major cities</p>
                </div>
                <div class="col-md-3 mb-3 mb-md-0">
                    <i class="bi bi-currency-dollar fs-3 me-2 text-warning"></i>
                    <h5 class="d-inline fw-bold">Best Prices</h5>
                    <p class="small text-secondary mb-0">Guaranteed lowest rates</p>
                </div>
                <div class="col-md-3 mb-3 mb-md-0">
                    <i class="bi bi-lock fs-3 me-2 text-warning"></i>
                    <h5 class="d-inline fw-bold">Secure Payment</h5>
                    <p class="small text-secondary mb-0">100% Protected Gateway</p>
                </div>
                <div class="col-md-3">
                    <i class="bi bi-headset fs-3 me-2 text-warning"></i>
                    <h5 class="d-inline fw-bold">24/7 Support</h5>
                    <p class="small text-secondary mb-0">Dedicated customer care</p>
                </div>
            </div>

            <!-- 3. MEGA DEALS SPOTLIGHT (Different Layout for Visual Break) -->
            <h2 class="mb-4 fw-bold text-dark" style="border-left: 5px solid var(--ebazaar-primary); padding-left: 10px;">Mega Flash Deals</h2>
            <div class="row row-cols-1 row-cols-md-3 g-4 mb-5">
                
                <!-- Deal Card 1 -->
                <div class="col">
                    <div class="p-4 mega-deal-card border shadow-sm">
                        <img src="https://placehold.co/150x150/f0f4c3/aed581?text=40%25+OFF" class="img-fluid rounded-circle float-end ms-3" alt="Deal 1">
                        <h4 class="text-danger fw-bold">Limited Time!</h4>
                        <h3 class="fw-bold">Smart Home Devices</h3>
                        <p class="text-muted">Starting at $99. Free shipping for 2 days only.</p>
                        <a href="#" class="btn btn-sm btn-outline-primary">Shop Now</a>
                    </div>
                </div>
                
                <!-- Deal Card 2 -->
                <div class="col">
                    <div class="p-4 mega-deal-card border shadow-sm">
                        <img src="https://placehold.co/150x150/ffecb3/ffd54f?text=NEW" class="img-fluid rounded-circle float-end ms-3" alt="Deal 2">
                        <h4 class="text-success fw-bold">Trending Fashion</h4>
                        <h3 class="fw-bold">Mens & Womens Wear</h3>
                        <p class="text-muted">Explore the summer collection with 15% off first purchase.</p>
                        <a href="#" class="btn btn-sm btn-outline-primary">View Collection</a>
                    </div>
                </div>
                
                <!-- Deal Card 3 -->
                <div class="col">
                    <div class="p-4 mega-deal-card border shadow-sm">
                        <img src="https://placehold.co/150x150/e1f5fe/4fc3f7?text=BOOKS" class="img-fluid rounded-circle float-end ms-3" alt="Deal 3">
                        <h4 class="text-info fw-bold">Reading Corner</h4>
                        <h3 class="fw-bold">All Best Sellers</h3>
                        <p class="text-muted">Buy 2, Get 1 Free on selected fiction and non-fiction titles.</p>
                        <a href="#" class="btn btn-sm btn-outline-primary">Browse Books</a>
                    </div>
                </div>
            </div>

            <!-- 4. LATEST PRODUCTS GRID (Standard E-commerce Grid) -->
            <h2 class="mb-4 fw-bold text-dark" style="border-left: 5px solid var(--ebazaar-primary); padding-left: 10px;">Featured For You</h2>
            <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-4 mb-5">
                
                <!-- Product Card Example 1 -->
                <div class="col">
                    <div class="card h-100 border-0 shadow-sm product-card">
                        <img src="https://placehold.co/400x300/e0f2f1/00BFA5?text=Laptop" class="card-img-top" alt="Product 1" loading="lazy">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title fw-bold">Ultra Slim Laptop 14"</h5>
                            <p class="text-success fw-bold fs-5 mb-2">$899.00</p>
                            <span class="badge bg-danger mb-3 align-self-start">-15% Off</span>
                            <a href="#" class="btn btn-sm btn-primary mt-auto">Add to Cart</a>
                        </div>
                    </div>
                </div>

                <!-- Product Card Example 2 -->
                <div class="col">
                    <div class="card h-100 border-0 shadow-sm product-card">
                        <img src="https://placehold.co/400x300/f3e5f5/673AB7?text=Sneakers" class="card-img-top" alt="Product 2" loading="lazy">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title fw-bold">Running Sneakers (Blue)</h5>
                            <p class="text-success fw-bold fs-5 mb-2">$79.99</p>
                            <span class="badge bg-secondary mb-3 align-self-start">Best Seller</span>
                            <a href="#" class="btn btn-sm btn-primary mt-auto">Add to Cart</a>
                        </div>
                    </div>
                </div>
                
                <!-- Product Card Example 3 -->
                 <div class="col">
                    <div class="card h-100 border-0 shadow-sm product-card">
                        <img src="https://placehold.co/400x300/fff3e0/FF9800?text=Backpack" class="card-img-top" alt="Product 3" loading="lazy">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title fw-bold">Travel Backpack Pro</h5>
                            <p class="text-success fw-bold fs-5 mb-2">$55.00</p>
                            <span class="badge bg-info mb-3 align-self-start">New</span>
                            <a href="#" class="btn btn-sm btn-primary mt-auto">Add to Cart</a>
                        </div>
                    </div>
                </div>

                <!-- Product Card Example 4 -->
                <div class="col">
                    <div class="card h-100 border-0 shadow-sm product-card">
                        <img src="https://placehold.co/400x300/e8f5e9/4CAF50?text=Earbuds" class="card-img-top" alt="Product 4" loading="lazy">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title fw-bold">Wireless Earbuds V2</h5>
                            <p class="text-success fw-bold fs-5 mb-2">$49.99</p>
                            <span class="badge bg-danger mb-3 align-self-start">Hurry!</span>
                            <a href="#" class="btn btn-sm btn-primary mt-auto">Add to Cart</a>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- 5. MID-PAGE CTA BANNER (Full width, High-Contrast Gradient) -->
            <div class="p-5 text-center text-white rounded-3 shadow-lg mb-5" style="background: linear-gradient(90deg, #FF6F61 0%, #FFCCBC 100%);">
                <h3 class="display-5 fw-bold mb-3">Don't Miss Out on Exclusive Offers!</h3>
                <p class="lead">Sign up for our newsletter today and get 10% off your first order.</p>
                <a href="#" class="btn btn-light btn-lg fw-bold mt-2" style="color: #FF6F61;">Subscribe Now</a>
            </div>

        </div>
    </main>

    @endsection
