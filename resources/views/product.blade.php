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
            padding-top: 0; 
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

        
        .product-card {
            transition: transform 0.2s, box-shadow 0.2s;
            border-radius: 0.75rem !important; 
            overflow: hidden;
            position: relative; /* Needed for absolute badge positioning */
        }
        .product-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15) !important;
        }
        .product-card img {
            border-top-left-radius: 0.75rem;
            border-top-right-radius: 0.75rem;
        }
        
        /* Filter and Sidebar Styling */
        .filter-header {
            background-color: var(--ebazaar-primary);
            color: white;
            padding: 0.75rem 1.25rem;
            border-radius: 0.5rem 0.5rem 0 0;
            margin-bottom: 0;
            cursor: pointer;
            font-weight: 600;
        }
        .filter-card {
            border-radius: 0.75rem !important;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
        }
        .filter-body {
            padding: 1rem;
        }

        /* Product Badge Styling */
        .product-badge {
            position: absolute;
            top: 10px;
            right: 10px;
            padding: 0.3rem 0.6rem;
            border-radius: 0.5rem;
            font-size: 0.75rem;
            font-weight: 700;
            color: white;
            text-shadow: 0 0 2px rgba(0,0,0,0.5);
            z-index: 10;
        }
        .badge-sale {
            background-color: #FF1744; /* Bright Red */
        }
        .badge-new {
            background-color: var(--ebazaar-primary); /* Teal/Aqua */
        }

        /* New: Promotional Banner Style */
        .promo-banner {
            background-color: #fce4ec; /* Light pink background */
            background-image: linear-gradient(135deg, #fce4ec 0%, #ffebee 100%);
            border-radius: 1rem;
            padding: 3rem 2rem;
            margin-bottom: 3rem;
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.05);
            text-align: center;
        }
        .promo-banner h2 {
            font-weight: 800;
            color: #d81b60; /* Deep Pink Headline */
        }
        .promo-banner p {
            font-size: 1.1rem;
            color: #4a4a4a;
        }
        
        /* New: Featured Collections Card Style */
        .collection-card {
            height: 200px;
            background-size: cover;
            background-position: center;
            border-radius: 0.75rem;
            overflow: hidden;
            position: relative;
            cursor: pointer;
            transition: transform 0.3s ease;
        }
        .collection-card:hover {
            transform: scale(1.03);
        }
        .collection-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.4); /* Dark overlay */
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            font-size: 1.5rem;
            transition: background 0.3s ease;
        }
        .collection-card:hover .collection-overlay {
            background: rgba(0, 191, 165, 0.6); /* Teal overlay on hover */
        }

    </style>

    <!-- 
    ======================================
    NEW SECTION: PROMOTIONAL BANNER
    ====================================== 
    -->
    @extends('layout')
    @section('content')
    <section class="container-lg pt-5">
        <div class="promo-banner">
            <h2>SUMMER ESSENTIALS SALE: UP TO 50% OFF!</h2>
            <p class="mb-4">Gear up for the season with incredible savings on electronics, apparel, and home goods. Limited time offer!</p>
            <a href="#" class="btn btn-lg btn-primary fw-bold px-5">Shop Now <i class="bi bi-arrow-right-short"></i></a>
        </div>
    </section>

    <!-- 
    ======================================
    2. Main Content (PRODUCTS CATALOG)
    ====================================== 
    -->
    <main>
        <div class="container-lg">
            
            <!-- Breadcrumbs & Page Title -->
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#" class="text-decoration-none">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Products</li>
                </ol>
            </nav>
            <h1 class="mb-4 fw-bolder text-dark">Shop All Products</h1>
            
            <!-- Main Catalog Grid -->
            <div class="row g-4">
                
                <!-- LEFT COLUMN: FILTER SIDEBAR (3 COLUMNS) -->
                <div class="col-lg-3">
                    
                    <h4 class="mb-3 fw-bold text-muted d-none d-lg-block">Filter Results</h4>
                    
                    <!-- Mobile Filter Toggle (Visible on Small Screens) -->
                    <button class="btn btn-primary w-100 d-lg-none mb-3" type="button" data-bs-toggle="collapse" data-bs-target="#filtersCollapse" aria-expanded="false" aria-controls="filtersCollapse">
                        <i class="bi bi-funnel me-2"></i> Show Filters
                    </button>

                    <div class="collapse d-lg-block" id="filtersCollapse">
                        
                        <!-- Filter Card: Categories -->
                        <div class="card filter-card mb-4 border-0">
                            <div class="filter-header" data-bs-toggle="collapse" data-bs-target="#categoryFilter">
                                Categories <i class="bi bi-chevron-down float-end"></i>
                            </div>
                            <div class="collapse show filter-body" id="categoryFilter">
                                <ul class="list-unstyled mb-0">
                                    <li><div class="form-check"><input class="form-check-input" type="checkbox" checked><label class="form-check-label">All (120)</label></div></li>
                                    <li><div class="form-check"><input class="form-check-input" type="checkbox"><label class="form-check-label">Electronics (42)</label></div></li>
                                    <li><div class="form-check"><input class="form-check-input" type="checkbox"><label class="form-check-label">Apparel (30)</label></div></li>
                                    <li><div class="form-check"><input class="form-check-input" type="checkbox"><label class="form-check-label">Home Goods (18)</label></div></li>
                                    <li><div class="form-check"><input class="form-check-input" type="checkbox"><label class="form-check-label">Books & Media (30)</label></div></li>
                                </ul>
                            </div>
                        </div>

                        <!-- Filter Card: Price Range -->
                        <div class="card filter-card mb-4 border-0">
                            <div class="filter-header" data-bs-toggle="collapse" data-bs-target="#priceFilter">
                                Price Range <i class="bi bi-chevron-down float-end"></i>
                            </div>
                            <div class="collapse show filter-body" id="priceFilter">
                                <!-- Price Range Slider Controls -->
                                <label for="minPrice" class="form-label small">Min Price: $<span id="minPriceValue">10</span></label>
                                <input type="range" class="form-range" id="minPrice" min="0" max="1000" value="10" step="10">
                                <label for="maxPrice" class="form-label small">Max Price: $<span id="maxPriceValue">500</span></label>
                                <input type="range" class="form-range" id="maxPrice" min="0" max="1000" value="500" step="10">
                                <div class="d-flex justify-content-between small mt-2">
                                    <span class="fw-bold">$0</span>
                                    <span class="fw-bold">$1000+</span>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Filter Card: Brand -->
                        <div class="card filter-card mb-4 border-0">
                            <div class="filter-header" data-bs-toggle="collapse" data-bs-target="#brandFilter">
                                Brand <i class="bi bi-chevron-down float-end"></i>
                            </div>
                            <div class="collapse show filter-body" id="brandFilter">
                                <ul class="list-unstyled mb-0">
                                    <li><div class="form-check"><input class="form-check-input" type="checkbox" checked><label class="form-check-label">AuraTech (25)</label></div></li>
                                    <li><div class="form-check"><input class="form-check-input" type="checkbox"><label class="form-check-label">FastFashion (30)</label></div></li>
                                    <li><div class="form-check"><input class="form-check-input" type="checkbox"><label class="form-check-label">HomeMaker (18)</label></div></li>
                                    <li><div class="form-check"><input class="form-check-input" type="checkbox"><label class="form-check-label">Bookworm Inc. (35)</label></div></li>
                                </ul>
                            </div>
                        </div>
                        
                        <button class="btn btn-outline-primary w-100 fw-bold">Apply Filters</button>
                    </div>

                </div>

                <!-- RIGHT COLUMN: PRODUCT LISTING (9 COLUMNS) -->
                <div class="col-lg-9">
                    
                    <!-- Sorting and View Options Bar -->
                    <div class="d-flex justify-content-between align-items-center mb-4 p-3 bg-white rounded-3 shadow-sm border">
                        <span class="fw-bold text-muted small d-none d-sm-block">Showing 1 to 16 of 120 Products</span>
                        
                        <div class="d-flex align-items-center">
                            <label for="sortSelect" class="form-label me-2 mb-0 small fw-bold d-none d-sm-block">Sort By:</label>
                            <select class="form-select form-select-sm" id="sortSelect" style="width: auto;">
                                <option selected>Relevance</option>
                                <option>Price: Low to High</option>
                                <option>Price: High to Low</option>
                                <option>Newest Arrivals</option>
                                <option>Customer Rating</option>
                            </select>
                        </div>
                    </div>
                    
                    <!-- Product Grid -->
                    <div class="row row-cols-2 row-cols-md-3 row-cols-xl-4 g-4 mb-5">
                        
                        <!-- Product Card 1: Laptop Pro (New) -->
                        <div class="col">
                            <div class="card h-100 border-0 shadow-sm product-card">
                                <span class="product-badge badge-new">NEW</span>
                                <img src="https://placehold.co/400x300/e0f2f1/00BFA5?text=Laptop+Pro" class="card-img-top" alt="Laptop Pro" loading="lazy">
                                <div class="card-body d-flex flex-column">
                                    <h5 class="card-title fw-bold">Ultra Slim Laptop 14"</h5>
                                    <p class="text-success fw-bold fs-5 mb-2">$899.00</p>
                                    <div class="d-flex align-items-center small mb-3">
                                        <i class="bi bi-star-fill text-warning me-1"></i> 4.5 (120 reviews)
                                    </div>
                                    <a href="#" class="btn btn-sm btn-primary mt-auto">Add to Cart</a>
                                </div>
                            </div>
                        </div>

                        <!-- Product Card 2: Running Sneakers (Sale) -->
                        <div class="col">
                            <div class="card h-100 border-0 shadow-sm product-card">
                                <span class="product-badge badge-sale">SALE 20%</span>
                                <img src="https://placehold.co/400x300/f3e5f5/673AB7?text=Sneakers+V2" class="card-img-top" alt="Running Sneakers" loading="lazy">
                                <div class="card-body d-flex flex-column">
                                    <h5 class="card-title fw-bold">Performance Running Shoes</h5>
                                    <p class="text-danger fw-bold fs-5 mb-2">$120.00 <span class="text-muted small text-decoration-line-through">$150</span></p>
                                    <div class="d-flex align-items-center small mb-3">
                                        <i class="bi bi-star-fill text-warning me-1"></i> 4.8 (85 reviews)
                                    </div>
                                    <a href="#" class="btn btn-sm btn-primary mt-auto">Add to Cart</a>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Product Card 3: Urban Backpack -->
                         <div class="col">
                            <div class="card h-100 border-0 shadow-sm product-card">
                                <img src="https://placehold.co/400x300/fff3e0/FF9800?text=Backpack+Urban" class="card-img-top" alt="Travel Backpack" loading="lazy">
                                <div class="card-body d-flex flex-column">
                                    <h5 class="card-title fw-bold">Urban Commuter Backpack</h5>
                                    <p class="text-success fw-bold fs-5 mb-2">$65.00</p>
                                    <div class="d-flex align-items-center small mb-3">
                                        <i class="bi bi-star-fill text-warning me-1"></i> 4.3 (210 reviews)
                                    </div>
                                    <a href="#" class="btn btn-sm btn-primary mt-auto">Add to Cart</a>
                                </div>
                            </div>
                        </div>

                        <!-- Product Card 4: Wireless Earbuds (New) -->
                        <div class="col">
                            <div class="card h-100 border-0 shadow-sm product-card">
                                <span class="product-badge badge-new">NEW</span>
                                <img src="https://placehold.co/400x300/e8f5e9/4CAF50?text=Earbuds+ANC" class="card-img-top" alt="Wireless Earbuds" loading="lazy">
                                <div class="card-body d-flex flex-column">
                                    <h5 class="card-title fw-bold">ANC Wireless Earbuds V3</h5>
                                    <p class="text-success fw-bold fs-5 mb-2">$89.99</p>
                                    <div class="d-flex align-items-center small mb-3">
                                        <i class="bi bi-star-fill text-warning me-1"></i> 4.7 (350 reviews)
                                    </div>
                                    <a href="#" class="btn btn-sm btn-primary mt-auto">Add to Cart</a>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Product Card 5: Smart Watch -->
                        <div class="col">
                            <div class="card h-100 border-0 shadow-sm product-card">
                                <img src="https://placehold.co/400x300/c8e6c9/81c784?text=Smart+Watch" class="card-img-top" alt="Smart Watch" loading="lazy">
                                <div class="card-body d-flex flex-column">
                                    <h5 class="card-title fw-bold">AuraFit Smart Watch</h5>
                                    <p class="text-success fw-bold fs-5 mb-2">$150.00</p>
                                    <div class="d-flex align-items-center small mb-3">
                                        <i class="bi bi-star-fill text-warning me-1"></i> 4.6 (95 reviews)
                                    </div>
                                    <a href="#" class="btn btn-sm btn-primary mt-auto">Add to Cart</a>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Product Card 6: Gaming Monitor -->
                        <div class="col">
                            <div class="card h-100 border-0 shadow-sm product-card">
                                <img src="https://placehold.co/400x300/bbdefb/42a5f5?text=Gaming+Monitor" class="card-img-top" alt="Gaming Monitor" loading="lazy">
                                <div class="card-body d-flex flex-column">
                                    <h5 class="card-title fw-bold">27" 4K Gaming Monitor</h5>
                                    <p class="text-success fw-bold fs-5 mb-2">$399.00</p>
                                    <div class="d-flex align-items-center small mb-3">
                                        <i class="bi bi-star-fill text-warning me-1"></i> 4.9 (45 reviews)
                                    </div>
                                    <a href="#" class="btn btn-sm btn-primary mt-auto">Add to Cart</a>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Product Card 7: T-Shirt (Sale) -->
                        <div class="col">
                            <div class="card h-100 border-0 shadow-sm product-card">
                                <span class="product-badge badge-sale">FLASH</span>
                                <img src="https://placehold.co/400x300/ffccbc/ff8a65?text=T-Shirt" class="card-img-top" alt="Casual T-Shirt" loading="lazy">
                                <div class="card-body d-flex flex-column">
                                    <h5 class="card-title fw-bold">Organic Cotton T-Shirt</h5>
                                    <p class="text-danger fw-bold fs-5 mb-2">$19.99 <span class="text-muted small text-decoration-line-through">$25</span></p>
                                    <div class="d-flex align-items-center small mb-3">
                                        <i class="bi bi-star-fill text-warning me-1"></i> 4.2 (150 reviews)
                                    </div>
                                    <a href="#" class="btn btn-sm btn-primary mt-auto">Add to Cart</a>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Product Card 8: Leather Handbag -->
                        <div class="col">
                            <div class="card h-100 border-0 shadow-sm product-card">
                                <img src="https://placehold.co/400x300/f8bbd0/e91e63?text=Handbag" class="card-img-top" alt="Leather Handbag" loading="lazy">
                                <div class="card-body d-flex flex-column">
                                    <h5 class="card-title fw-bold">Premium Leather Handbag</h5>
                                    <p class="text-success fw-bold fs-5 mb-2">$199.00</p>
                                    <div class="d-flex align-items-center small mb-3">
                                        <i class="bi bi-star-fill text-warning me-1"></i> 4.4 (72 reviews)
                                    </div>
                                    <a href="#" class="btn btn-sm btn-primary mt-auto">Add to Cart</a>
                                </div>
                            </div>
                        </div>

                        <!-- Product Card 9: Home Speaker -->
                        <div class="col">
                            <div class="card h-100 border-0 shadow-sm product-card">
                                <img src="https://placehold.co/400x300/d7ccc8/6d4c41?text=Speaker+Home" class="card-img-top" alt="Home Speaker" loading="lazy">
                                <div class="card-body d-flex flex-column">
                                    <h5 class="card-title fw-bold">Smart Home Speaker Max</h5>
                                    <p class="text-success fw-bold fs-5 mb-2">$79.99</p>
                                    <div class="d-flex align-items-center small mb-3">
                                        <i class="bi bi-star-fill text-warning me-1"></i> 4.1 (65 reviews)
                                    </div>
                                    <a href="#" class="btn btn-sm btn-primary mt-auto">Add to Cart</a>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Product Card 10: Coffee Maker (New) -->
                        <div class="col">
                            <div class="card h-100 border-0 shadow-sm product-card">
                                <span class="product-badge badge-new">NEW</span>
                                <img src="https://placehold.co/400x300/c5cae9/3f51b5?text=Coffee+Maker" class="card-img-top" alt="Coffee Maker" loading="lazy">
                                <div class="card-body d-flex flex-column">
                                    <h5 class="card-title fw-bold">Automatic Drip Coffee Maker</h5>
                                    <p class="text-success fw-bold fs-5 mb-2">$45.00</p>
                                    <div class="d-flex align-items-center small mb-3">
                                        <i class="bi bi-star-fill text-warning me-1"></i> 4.7 (240 reviews)
                                    </div>
                                    <a href="#" class="btn btn-sm btn-primary mt-auto">Add to Cart</a>
                                </div>
                            </div>
                        </div>

                        <!-- Product Card 11: Sci-Fi Book -->
                        <div class="col">
                            <div class="card h-100 border-0 shadow-sm product-card">
                                <img src="https://placehold.co/400x300/e3f2fd/2196f3?text=Book+SciFi" class="card-img-top" alt="Sci-Fi Novel" loading="lazy">
                                <div class="card-body d-flex flex-column">
                                    <h5 class="card-title fw-bold">The Last Starship Novel</h5>
                                    <p class="text-success fw-bold fs-5 mb-2">$14.99</p>
                                    <div class="d-flex align-items-center small mb-3">
                                        <i class="bi bi-star-fill text-warning me-1"></i> 4.5 (88 reviews)
                                    </div>
                                    <a href="#" class="btn btn-sm btn-primary mt-auto">Add to Cart</a>
                                </div>
                            </div>
                        </div>

                        <!-- Product Card 12: Denim Jacket -->
                        <div class="col">
                            <div class="card h-100 border-0 shadow-sm product-card">
                                <img src="https://placehold.co/400x300/fce4ec/e91e63?text=Jacket+Denim" class="card-img-top" alt="Denim Jacket" loading="lazy">
                                <div class="card-body d-flex flex-column">
                                    <h5 class="card-title fw-bold">Classic Blue Denim Jacket</h5>
                                    <p class="text-success fw-bold fs-5 mb-2">$75.00</p>
                                    <div class="d-flex align-items-center small mb-3">
                                        <i class="bi bi-star-fill text-warning me-1"></i> 4.6 (130 reviews)
                                    </div>
                                    <a href="#" class="btn btn-sm btn-primary mt-auto">Add to Cart</a>
                                </div>
                            </div>
                        </div>

                        <!-- Product Card 13: Tablet Pro -->
                        <div class="col">
                            <div class="card h-100 border-0 shadow-sm product-card">
                                <img src="https://placehold.co/400x300/e1f5fe/03a9f4?text=Tablet+Pro" class="card-img-top" alt="Tablet Pro" loading="lazy">
                                <div class="card-body d-flex flex-column">
                                    <h5 class="card-title fw-bold">11-inch Tablet Pro</h5>
                                    <p class="text-success fw-bold fs-5 mb-2">$499.00</p>
                                    <div class="d-flex align-items-center small mb-3">
                                        <i class="bi bi-star-fill text-warning me-1"></i> 4.7 (90 reviews)
                                    </div>
                                    <a href="#" class="btn btn-sm btn-primary mt-auto">Add to Cart</a>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Product Card 14: Desk Lamp (Sale) -->
                        <div class="col">
                            <div class="card h-100 border-0 shadow-sm product-card">
                                <span class="product-badge badge-sale">25% OFF</span>
                                <img src="https://placehold.co/400x300/fff8e1/ffc107?text=Desk+Lamp" class="card-img-top" alt="Desk Lamp" loading="lazy">
                                <div class="card-body d-flex flex-column">
                                    <h5 class="card-title fw-bold">Minimalist LED Desk Lamp</h5>
                                    <p class="text-danger fw-bold fs-5 mb-2">$37.50 <span class="text-muted small text-decoration-line-through">$50</span></p>
                                    <div class="d-flex align-items-center small mb-3">
                                        <i class="bi bi-star-fill text-warning me-1"></i> 4.0 (250 reviews)
                                    </div>
                                    <a href="#" class="btn btn-sm btn-primary mt-auto">Add to Cart</a>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Product Card 15: Wireless Mouse -->
                        <div class="col">
                            <div class="card h-100 border-0 shadow-sm product-card">
                                <img src="https://placehold.co/400x300/f0f4c3/8bc34a?text=Mouse+Ergo" class="card-img-top" alt="Ergonomic Mouse" loading="lazy">
                                <div class="card-body d-flex flex-column">
                                    <h5 class="card-title fw-bold">Ergonomic Wireless Mouse</h5>
                                    <p class="text-success fw-bold fs-5 mb-2">$35.00</p>
                                    <div class="d-flex align-items-center small mb-3">
                                        <i class="bi bi-star-fill text-warning me-1"></i> 4.5 (180 reviews)
                                    </div>
                                    <a href="#" class="btn btn-sm btn-primary mt-auto">Add to Cart</a>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Product Card 16: Hiking Boots -->
                        <div class="col">
                            <div class="card h-100 border-0 shadow-sm product-card">
                                <img src="https://placehold.co/400x300/efebe9/795548?text=Boots+Hike" class="card-img-top" alt="Hiking Boots" loading="lazy">
                                <div class="card-body d-flex flex-column">
                                    <h5 class="card-title fw-bold">Waterproof Hiking Boots</h5>
                                    <p class="text-success fw-bold fs-5 mb-2">$145.00</p>
                                    <div class="d-flex align-items-center small mb-3">
                                        <i class="bi bi-star-fill text-warning me-1"></i> 4.8 (55 reviews)
                                    </div>
                                    <a href="#" class="btn btn-sm btn-primary mt-auto">Add to Cart</a>
                                </div>
                            </div>
                        </div>
                        
                    </div>
                    
                    <!-- Pagination -->
                    <nav aria-label="Product Page Navigation" class="d-flex justify-content-center">
                        <ul class="pagination shadow-sm rounded-3 overflow-hidden">
                            <li class="page-item disabled"><a class="page-link" href="#" aria-label="Previous"><span aria-hidden="true">&laquo;</span></a></li>
                            <li class="page-item active"><a class="page-link" href="#">1</a></li>
                            <li class="page-item"><a class="page-link" href="#">2</a></li>
                            <li class="page-item"><a class="page-link" href="#">3</a></li>
                            <li class="page-item"><a class="page-link" href="#" aria-label="Next"><span aria-hidden="true">&raquo;</span></a></li>
                        </ul>
                    </nav>

                </div>
            </div>

        </div>
    </main>
    
    <!-- 
    ======================================
    NEW SECTION: FEATURED COLLECTIONS
    ====================================== 
    -->
    <section class="py-5 bg-white border-top border-bottom mt-5">
        <div class="container-lg">
            <h2 class="text-center fw-bolder mb-5">Explore Curated Collections</h2>
            <div class="row row-cols-1 row-cols-md-3 g-4">
                
                <div class="col">
                    <a href="#" class="text-decoration-none">
                        <div class="collection-card" style="background-image: url('https://placehold.co/600x400/00bcd4/ffffff?text=Gadgets');">
                            <div class="collection-overlay">
                                Tech & Electronics
                            </div>
                        </div>
                    </a>
                </div>
                
                <div class="col">
                    <a href="#" class="text-decoration-none">
                        <div class="collection-card" style="background-image: url('https://placehold.co/600x400/4db6ac/ffffff?text=Clothing');">
                            <div class="collection-overlay">
                                Seasonal Apparel
                            </div>
                        </div>
                    </a>
                </div>
                
                <div class="col">
                    <a href="#" class="text-decoration-none">
                        <div class="collection-card" style="background-image: url('https://placehold.co/600x400/80cbc4/ffffff?text=Home');">
                            <div class="collection-overlay">
                                Modern Home Decor
                            </div>
                        </div>
                    </a>
                </div>

            </div>
        </div>
    </section>

    <!-- 
    ======================================
    NEW SECTION: TRUST BADGES / NEWSLETTER CTA
    ====================================== 
    -->
    <section class="py-5 bg-light">
        <div class="container-lg">
            <div class="row text-center g-4">
                <div class="col-md-4">
                    <i class="bi bi-credit-card-2-front text-success display-5"></i>
                    <h5 class="fw-bold mt-2">Secure Payments</h5>
                    <p class="text-muted small">All transactions are secured with 256-bit encryption.</p>
                </div>
                <div class="col-md-4">
                    <i class="bi bi-arrow-return-left text-primary display-5"></i>
                    <h5 class="fw-bold mt-2">30-Day Returns</h5>
                    <p class="text-muted small">Not satisfied? Return any item hassle-free within 30 days.</p>
                </div>
                <div class="col-md-4">
                    <i class="bi bi-envelope-open text-danger display-5"></i>
                    <h5 class="fw-bold mt-2">Get 10% Off</h5>
                    <p class="text-muted small">Sign up for our newsletter to receive exclusive deals and discounts.</p>
                    <div class="input-group input-group-sm w-75 mx-auto">
                        <input type="email" class="form-control rounded-start-pill" placeholder="Enter email">
                        <button class="btn btn-primary rounded-end-pill" type="button">Sign Up</button>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <script>
        // Logic for the price range slider values and synchronization
        document.addEventListener('DOMContentLoaded', () => {
            const minPriceInput = document.getElementById('minPrice');
            const maxPriceInput = document.getElementById('maxPrice');
            const minPriceValue = document.getElementById('minPriceValue');
            const maxPriceValue = document.getElementById('maxPriceValue');

            const updateMin = (e) => {
                let minValue = parseInt(e.target.value);
                let maxValue = parseInt(maxPriceInput.value);

                if (minValue > maxValue) {
                    minPriceInput.value = maxValue;
                    minValue = maxValue;
                }
                minPriceValue.textContent = minValue;
            };

            const updateMax = (e) => {
                let maxValue = parseInt(e.target.value);
                let minValue = parseInt(minPriceInput.value);

                if (maxValue < minValue) {
                    maxPriceInput.value = minValue;
                    maxValue = minValue;
                }
                maxPriceValue.textContent = maxValue;
            };

            if (minPriceInput && maxPriceInput) {
                minPriceInput.addEventListener('input', updateMin);
                maxPriceInput.addEventListener('input', updateMax);

                // Initial setup
                minPriceValue.textContent = minPriceInput.value;
                maxPriceValue.textContent = maxPriceInput.value;
            }
        });
    </script>
@endsection
