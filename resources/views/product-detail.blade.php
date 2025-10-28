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
            transform: translateY(-1px); 
            box-shadow: 0 4px 10px rgba(0, 191, 165, 0.5); 
        }
        
        /* Product Media Styles */
        .main-image-container {
            border-radius: 1rem;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            background-color: #fff;
            padding: 1rem;
        }
        .main-product-image {
            width: 100%;
            height: auto;
            border-radius: 0.75rem;
            object-fit: contain;
        }
        .thumbnail-img {
            width: 100%;
            height: 80px;
            object-fit: cover;
            border-radius: 0.5rem;
            cursor: pointer;
            border: 2px solid transparent;
            transition: all 0.2s ease;
        }
        .thumbnail-img:hover {
            border-color: #ccc;
        }
        .thumbnail-img.active {
            border-color: var(--ebazaar-primary);
            box-shadow: 0 0 5px rgba(0, 191, 165, 0.8);
        }

        /* Review List Styles (List Group equivalent) */
        .review-item {
            border-bottom: 1px solid #eee;
            padding-bottom: 1rem;
            margin-bottom: 1rem;
        }
        .review-item:last-child {
            border-bottom: none;
        }
        .rating-stars {
            color: #ffc107; /* Bootstrap yellow for stars */
            font-size: 1.1rem;
        }
        
        /* Stock Status Badge */
        .stock-badge {
            font-size: 1rem;
            padding: 0.5rem 1rem;
            border-radius: 0.5rem;
            font-weight: 700;
        }

        /* Info Card */
        .info-card {
            border-radius: 1rem;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }
        
    </style>

    <!-- 
    ======================================
    1. eBazaar Navigation Bar
    ====================================== 
    -->
   

    <!-- 
    ======================================
    2. Main Content (PRODUCT DETAIL)
    ====================================== 
    -->
    @extends('layout')
    @section('content')
    <main class="py-5">
        <div class="container-lg">
            
            <!-- Breadcrumbs -->
            <nav aria-label="breadcrumb" class="mb-4">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#" class="text-decoration-none">Home</a></li>
                    <li class="breadcrumb-item"><a href="#" class="text-decoration-none">Electronics</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Ultra Slim Laptop 14"</li>
                </ol>
            </nav>

            <div class="row g-5">
                
                <!-- LEFT/TOP COLUMN: MEDIA GALLERY (A) -->
                <div class="col-lg-7">
                    <div class="main-image-container">
                        <img id="mainImage" class="main-product-image mb-3" 
                             src="https://placehold.co/800x600/e0f2f1/00BFA5?text=Laptop+Front" 
                             alt="Main Product View" 
                             data-img-id="1">
                    </div>
                    
                    <!-- Thumbnail Gallery -->
                    <div class="row row-cols-4 row-cols-sm-5 g-2 mt-2">
                        <div class="col">
                            <img class="thumbnail-img active" 
                                 src="https://placehold.co/200x150/e0f2f1/00BFA5?text=Laptop+Front" 
                                 data-full-src="https://placehold.co/800x600/e0f2f1/00BFA5?text=Laptop+Front"
                                 alt="Thumbnail 1">
                        </div>
                        <div class="col">
                            <img class="thumbnail-img" 
                                 src="https://placehold.co/200x150/b2dfdb/00897B?text=Laptop+Side" 
                                 data-full-src="https://placehold.co/800x600/b2dfdb/00897B?text=Laptop+Side"
                                 alt="Thumbnail 2">
                        </div>
                        <div class="col">
                            <img class="thumbnail-img" 
                                 src="https://placehold.co/200x150/80cbc4/004d40?text=Laptop+Keyboard" 
                                 data-full-src="https://placehold.co/800x600/80cbc4/004d40?text=Laptop+Keyboard"
                                 alt="Thumbnail 3">
                        </div>
                        <div class="col">
                            <img class="thumbnail-img" 
                                 src="https://placehold.co/200x150/4db6ac/00251a?text=Laptop+Ports" 
                                 data-full-src="https://placehold.co/800x600/4db6ac/00251a?text=Laptop+Ports"
                                 alt="Thumbnail 4">
                        </div>
                    </div>
                </div>

                <!-- RIGHT/BOTTOM COLUMN: PRODUCT INFO & CTA (B & C) -->
                <div class="col-lg-5">
                    <div class="info-card bg-white p-4">
                        
                        <!-- Product Title (B) -->
                        <h1 class="fw-bolder mb-2">Ultra Slim Pro Laptop 14"</h1>
                        <h2 class="h5 text-muted mb-4">Model: AT-14-SLM-256 | Brand: AuraTech</h2>
                        
                        <!-- Rating Display -->
                        <div class="d-flex align-items-center mb-4">
                            <span class="rating-stars me-2">
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-half"></i>
                            </span>
                            <span class="text-primary fw-bold me-3">4.5 Average</span>
                            <span class="text-muted">(215 Customer Reviews)</span>
                        </div>
                        
                        <!-- Price (B) -->
                        <div class="d-flex align-items-baseline mb-4">
                            <span class="text-success fw-bolder" style="font-size: 2.5rem;">$899.00</span>
                            <span class="text-muted ms-3 small">MSRP $999.00</span>
                        </div>
                        
                        <!-- Stock Status (B) -->
                        <p class="mb-4">
                            <span class="stock-badge bg-success text-white">
                                <i class="bi bi-check-circle-fill me-2"></i> IN STOCK
                            </span>
                            <span class="text-muted small ms-3">Ready to ship in 1-2 business days.</span>
                        </p>

                        <!-- Product Highlights/Description Snippet (B) -->
                        <ul class="list-unstyled mb-5">
                            <li class="mb-2"><i class="bi bi-cpu-fill text-primary me-2"></i> **Processor:** Latest Gen i7</li>
                            <li class="mb-2"><i class="bi bi-memory text-primary me-2"></i> **RAM:** 16GB DDR4</li>
                            <li class="mb-2"><i class="bi bi-device-ssd-fill text-primary me-2"></i> **Storage:** 512GB NVMe SSD</li>
                            <li class="mb-2"><i class="bi bi-battery-full text-primary me-2"></i> **Battery:** Up to 12 hours</li>
                        </ul>

                        <!-- Call to Action (C) -->
                        <div class="d-flex align-items-center mb-4">
                            <!-- Quantity Selector (Form Control) -->
                            <label for="quantitySelect" class="form-label me-3 mb-0 fw-bold">Quantity:</label>
                            <input type="number" id="quantitySelect" class="form-control me-3 text-center" value="1" min="1" max="10" style="width: 80px;">
                            
                            <!-- Add to Cart Button (Call to Action) -->
                            <button id="addToCartButton" class="btn btn-lg btn-primary flex-grow-1" onclick="handleAddToCart()">
                                <i class="bi bi-cart-plus-fill me-2"></i> Add to Cart
                            </button>
                        </div>
                        
                        <!-- Additional Actions -->
                        <div class="d-flex justify-content-between small text-muted">
                            <button class="btn btn-sm btn-outline-secondary rounded-pill"><i class="bi bi-heart me-1"></i> Add to Wishlist</button>
                            <button class="btn btn-sm btn-outline-secondary rounded-pill"><i class="bi bi-share me-1"></i> Share</button>
                        </div>
                        
                    </div>
                </div>
            </div>

            <!-- PRODUCT DETAILS AND SPECIFICATIONS -->
            <hr class="my-5">

            <div class="row">
                <div class="col-12">
                    <!-- Tabbed Interface for Description/Specs/Shipping -->
                    <ul class="nav nav-tabs" id="productTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active fw-bold" id="description-tab" data-bs-toggle="tab" data-bs-target="#description" type="button" role="tab" aria-controls="description" aria-selected="true">Full Description</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link fw-bold" id="specs-tab" data-bs-toggle="tab" data-bs-target="#specs" type="button" role="tab" aria-controls="specs" aria-selected="false">Specifications</button>
                        </li>
                    </ul>
                    <div class="tab-content p-4 bg-white border border-top-0 rounded-bottom-3 shadow-sm mb-5">
                        <div class="tab-pane fade show active" id="description" role="tabpanel" aria-labelledby="description-tab">
                            <h3 class="h5 fw-bold text-primary">Unmatched Power, Unbelievable Portability</h3>
                            <p>The AuraTech Ultra Slim Pro is engineered for professionals who demand high performance without compromise on mobility. At just 14mm thin and under 3 lbs, this laptop is perfect for travel, remote work, and creative tasks. The all-metal chassis ensures durability while the edge-to-edge display offers an immersive visual experience.</p>
                            <p>Featuring rapid boot times, an advanced cooling system, and a precision-engineered keyboard, the Ultra Slim Pro boosts productivity and delivers a flawless user experience for hours on a single charge.</p>
                        </div>
                        <div class="tab-pane fade" id="specs" role="tabpanel" aria-labelledby="specs-tab">
                            <table class="table table-striped">
                                <tbody>
                                    <tr><th>Screen Size</th><td>14 inches</td></tr>
                                    <tr><th>Resolution</th><td>2560 x 1600 (QHD+)</td></tr>
                                    <tr><th>Operating System</th><td>Windows 11 Pro</td></tr>
                                    <tr><th>Graphics</th><td>Integrated Intel Iris Xe</td></tr>
                                    <tr><th>Webcam</th><td>1080p FHD with Privacy Shutter</td></tr>
                                    <tr><th>Connectivity</th><td>Wi-Fi 6E, Bluetooth 5.2</td></tr>
                                    <tr><th>Ports</th><td>2x USB-C (Thunderbolt 4), 1x USB-A 3.2, 1x HDMI</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- REVIEWS SECTION (D) -->
            <div class="row">
                <div class="col-12">
                    <h2 class="fw-bolder mb-4 text-dark">Customer Reviews (215)</h2>
                    
                    <div class="row g-4">
                        
                        <!-- Review Summary Card -->
                        <div class="col-lg-4">
                            <div class="card bg-white p-4 border-0 shadow-sm info-card">
                                <p class="mb-1 text-muted">Overall Rating</p>
                                <div class="d-flex align-items-end mb-3">
                                    <span class="display-3 fw-bolder me-2 text-primary">4.5</span>
                                    <span class="rating-stars">
                                        <i class="bi bi-star-fill"></i>
                                        <i class="bi bi-star-fill"></i>
                                        <i class="bi bi-star-fill"></i>
                                        <i class="bi bi-star-fill"></i>
                                        <i class="bi bi-star-half"></i>
                                    </span>
                                </div>
                                <p class="small text-muted">Based on 215 verified ratings.</p>
                                
                                <hr>
                                <button class="btn btn-outline-primary fw-bold mt-2">
                                    <i class="bi bi-pencil-square me-2"></i> Write a Review
                                </button>
                            </div>
                        </div>
                        
                        <!-- Individual Reviews (List Group functionality with divs) -->
                        <div class="col-lg-8">
                            <div class="bg-white p-4 rounded-3 shadow-sm">
                                
                                <!-- Review 1 -->
                                <div class="review-item">
                                    <h5 class="fw-bold">Lightning Fast and Light!</h5>
                                    <div class="rating-stars mb-2">
                                        <i class="bi bi-star-fill"></i>
                                        <i class="bi bi-star-fill"></i>
                                        <i class="bi bi-star-fill"></i>
                                        <i class="bi bi-star-fill"></i>
                                        <i class="bi bi-star-fill"></i> (5/5)
                                    </div>
                                    <p class="mb-1">"Seriously impressed with the speed and the thin profile. It handles video editing like a champ. The screen quality is phenomenal."</p>
                                    <p class="text-muted small mb-0">— **Amit S.**, <span class="text-success">Verified Buyer</span> | Reviewed 2 days ago</p>
                                </div>
                                
                                <!-- Review 2 -->
                                <div class="review-item">
                                    <h5 class="fw-bold">Great for Work, Battery is Good</h5>
                                    <div class="rating-stars mb-2">
                                        <i class="bi bi-star-fill"></i>
                                        <i class="bi bi-star-fill"></i>
                                        <i class="bi bi-star-fill"></i>
                                        <i class="bi bi-star-fill"></i>
                                        <i class="bi bi-star text-muted"></i> (4/5)
                                    </div>
                                    <p class="mb-1">"Solid machine. Only knocked off one star because the webcam quality could be a little better in low light, but otherwise flawless for my remote work setup."</p>
                                    <p class="text-muted small mb-0">— **Priya K.**, <span class="text-success">Verified Buyer</span> | Reviewed 1 week ago</p>
                                </div>
                                
                                <!-- Review 3 (Last) -->
                                <div class="review-item" style="border-bottom: none;">
                                    <h5 class="fw-bold">Fantastic keyboard feel</h5>
                                    <div class="rating-stars mb-2">
                                        <i class="bi bi-star-fill"></i>
                                        <i class="bi bi-star-fill"></i>
                                        <i class="bi bi-star-fill"></i>
                                        <i class="bi bi-star-fill"></i>
                                        <i class="bi bi-star-half"></i> (4.5/5)
                                    </div>
                                    <p class="mb-1">"As a writer, the keyboard is the most important feature, and this one is excellent. Quiet, clicky, and responsive. Highly recommend this laptop."</p>
                                    <p class="text-muted small mb-0">— **John D.**, Reviewed 2 weeks ago</p>
                                </div>
                                
                                <div class="text-center mt-4">
                                    <button class="btn btn-outline-secondary btn-sm rounded-pill px-4">Load More Reviews</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
        </div>
    </main>

    <script>
        // JS for switching the main product image when a thumbnail is clicked
        const mainImage = document.getElementById('mainImage');
        const thumbnails = document.querySelectorAll('.thumbnail-img');
        const cartButton = document.getElementById('addToCartButton');

        thumbnails.forEach(thumbnail => {
            thumbnail.addEventListener('click', () => {
                // Update main image source
                const newSrc = thumbnail.getAttribute('data-full-src');
                mainImage.src = newSrc;
                
                // Update active state for styling
                thumbnails.forEach(t => t.classList.remove('active'));
                thumbnail.classList.add('active');
            });
        });
        
        // Simple function to demonstrate the Add to Cart action
        function handleAddToCart() {
            const quantity = document.getElementById('quantitySelect').value;
            
            // Temporary UI feedback (since we can't use alert())
            cartButton.textContent = 'Added ' + quantity + ' item(s)!';
            cartButton.classList.remove('btn-primary');
            cartButton.classList.add('btn-success');
            cartButton.disabled = true;

            // Reset after a short delay
            setTimeout(() => {
                cartButton.innerHTML = '<i class="bi bi-cart-plus-fill me-2"></i> Add to Cart';
                cartButton.classList.remove('btn-success');
                cartButton.classList.add('btn-primary');
                cartButton.disabled = false;
            }, 1500);
        }
    </script>
@endsection
