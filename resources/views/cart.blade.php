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
        
        .navbar-brand {
            color: var(--ebazaar-primary) !important;
            font-weight: 800; 
            font-size: 1.8rem; 
            letter-spacing: -1px;
        }

        /* Cart Specific Styles */
        .cart-table-card {
            border-radius: 1rem;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            background-color: #fff;
        }
        
        /* Ensures table rows look good on small screens */
        .cart-item-row {
            display: flex;
            align-items: center;
            padding: 1rem 0;
            border-bottom: 1px solid #eee;
        }

        /* Styling for the Quantity Input control */
        .quantity-input {
            width: 70px;
            text-align: center;
            border-radius: 0.25rem;
            border: 1px solid #ccc;
            padding: 0.375rem 0.5rem;
        }
        .quantity-control {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .product-img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 0.5rem;
            margin-right: 1rem;
            flex-shrink: 0;
        }
        
        /* The table container will hide the standard table headers on mobile */
        @media (max-width: 991px) {
            .table thead {
                display: none;
            }
            .table tbody, .table tr, .table td {
                display: block;
                width: 100%;
            }
            .table tr {
                margin-bottom: 1rem;
                border: 1px solid #ddd;
                border-radius: 0.5rem;
                padding: 1rem;
            }
            .table td:before {
                content: attr(data-label);
                float: left;
                font-weight: bold;
                text-transform: uppercase;
                margin-right: 10px;
            }
            .cart-item-info {
                display: none !important; /* Hide standard product info text on small table cells */
            }
        }
        
        /* Ensure table cells align correctly on desktop */
        @media (min-width: 992px) {
            .table td, .table th {
                vertical-align: middle;
            }
            .table tbody tr:last-child td {
                border-bottom: none;
            }
        }

        /* Order Summary Card Styling */
        .summary-card {
            background-color: #fff;
            border-radius: 1rem;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            position: sticky;
            top: 20px; /* Stick near the top of the viewport when scrolling */
        }
        .grand-total-row {
            font-size: 1.5rem;
            font-weight: 700;
        }

    </style>

    <!-- 
    ======================================
    2. Main Content (SHOPPING CART)
    ====================================== 
    -->
    @extends('layout')
    @section('content')
    <main class="py-5">
        <div class="container-lg">
            
            <h1 class="fw-bolder mb-4 text-dark">Your Shopping Cart (3 Items)</h1>
            
            <div class="row g-4">
                
                <!-- LEFT COLUMN (col-lg-8): CART TABLE (A & B) -->
                <div class="col-lg-8">
                    <div class="cart-table-card p-lg-4 p-3">
                        
                        <table class="table mb-0">
                            <thead>
                                <tr class="text-muted small">
                                    <th scope="col" class="d-none d-lg-table-cell" style="width: 40%;">Product</th>
                                    <th scope="col" class="d-none d-lg-table-cell" style="width: 15%;">Price</th>
                                    <th scope="col" class="d-none d-lg-table-cell" style="width: 25%;">Quantity</th>
                                    <th scope="col" class="text-end d-none d-lg-table-cell" style="width: 20%;">Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                
                                <!-- Cart Item 1: Laptop -->
                                <tr>
                                    <td data-label="Product">
                                        <div class="d-flex align-items-center">
                                            <img src="https://placehold.co/80x80/e0f2f1/00BFA5?text=Laptop" alt="Laptop" class="product-img">
                                            <div>
                                                <a href="#" class="fw-bold text-dark text-decoration-none">Ultra Slim Laptop 14"</a>
                                                <p class="text-muted small mb-0 cart-item-info">Brand: AuraTech | Color: Silver</p>
                                                <!-- Mobile Price and Quantity Display -->
                                                <div class="d-lg-none mt-2">
                                                    <div class="mb-1 fw-bold text-muted">Price: $899.00</div>
                                                    <div class="d-flex align-items-center">
                                                        <span class="text-muted me-2">Qty:</span>
                                                        <input type="number" value="1" min="1" class="quantity-input" onchange="updateCart(1, this.value)">
                                                        <button class="btn btn-sm btn-outline-danger ms-3"><i class="bi bi-x-lg"></i> Remove</button>
                                                    </div>
                                                    <div class="mt-2 fw-bold text-end text-success">Item Total: $899.00</div>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    
                                    <td data-label="Price" class="fw-bold d-none d-lg-table-cell">$899.00</td>
                                    
                                    <td data-label="Quantity" class="d-none d-lg-table-cell">
                                        <div class="quantity-control">
                                            <input type="number" value="1" min="1" class="quantity-input" onchange="updateCart(1, this.value)">
                                            <button class="btn btn-sm btn-outline-secondary" title="Update Quantity"><i class="bi bi-arrow-clockwise"></i></button>
                                            <button class="btn btn-sm btn-outline-danger" title="Remove Item"><i class="bi bi-trash-fill"></i></button>
                                        </div>
                                    </td>
                                    
                                    <td data-label="Item Total" class="text-end fw-bold text-success d-none d-lg-table-cell">$899.00</td>
                                </tr>
                                
                                <!-- Cart Item 2: Running Shoes -->
                                <tr>
                                    <td data-label="Product">
                                        <div class="d-flex align-items-center">
                                            <img src="https://placehold.co/80x80/f3e5f5/673AB7?text=Shoes" alt="Running Shoes" class="product-img">
                                            <div>
                                                <a href="#" class="fw-bold text-dark text-decoration-none">Performance Running Shoes</a>
                                                <p class="text-muted small mb-0 cart-item-info">Size: 9 US | Color: Violet</p>
                                                <!-- Mobile Price and Quantity Display -->
                                                <div class="d-lg-none mt-2">
                                                    <div class="mb-1 fw-bold text-muted">Price: $120.00</div>
                                                    <div class="d-flex align-items-center">
                                                        <span class="text-muted me-2">Qty:</span>
                                                        <input type="number" value="2" min="1" class="quantity-input" onchange="updateCart(2, this.value)">
                                                        <button class="btn btn-sm btn-outline-danger ms-3"><i class="bi bi-x-lg"></i> Remove</button>
                                                    </div>
                                                    <div class="mt-2 fw-bold text-end text-success">Item Total: $240.00</div>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td data-label="Price" class="fw-bold d-none d-lg-table-cell">$120.00</td>
                                    <td data-label="Quantity" class="d-none d-lg-table-cell">
                                        <div class="quantity-control">
                                            <input type="number" value="2" min="1" class="quantity-input" onchange="updateCart(2, this.value)">
                                            <button class="btn btn-sm btn-outline-secondary" title="Update Quantity"><i class="bi bi-arrow-clockwise"></i></button>
                                            <button class="btn btn-sm btn-outline-danger" title="Remove Item"><i class="bi bi-trash-fill"></i></button>
                                        </div>
                                    </td>
                                    <td data-label="Item Total" class="text-end fw-bold text-success d-none d-lg-table-cell">$240.00</td>
                                </tr>
                                
                                <!-- Cart Item 3: Coffee Maker -->
                                <tr>
                                    <td data-label="Product">
                                        <div class="d-flex align-items-center">
                                            <img src="https://placehold.co/80x80/c5cae9/3f51b5?text=Coffee" alt="Coffee Maker" class="product-img">
                                            <div>
                                                <a href="#" class="fw-bold text-dark text-decoration-none">Automatic Drip Coffee Maker</a>
                                                <p class="text-muted small mb-0 cart-item-info">Model: CM-200 | Brand: HomeMaker</p>
                                                <!-- Mobile Price and Quantity Display -->
                                                <div class="d-lg-none mt-2">
                                                    <div class="mb-1 fw-bold text-muted">Price: $45.00</div>
                                                    <div class="d-flex align-items-center">
                                                        <span class="text-muted me-2">Qty:</span>
                                                        <input type="number" value="1" min="1" class="quantity-input" onchange="updateCart(3, this.value)">
                                                        <button class="btn btn-sm btn-outline-danger ms-3"><i class="bi bi-x-lg"></i> Remove</button>
                                                    </div>
                                                    <div class="mt-2 fw-bold text-end text-success">Item Total: $45.00</div>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td data-label="Price" class="fw-bold d-none d-lg-table-cell">$45.00</td>
                                    <td data-label="Quantity" class="d-none d-lg-table-cell">
                                        <div class="quantity-control">
                                            <input type="number" value="1" min="1" class="quantity-input" onchange="updateCart(3, this.value)">
                                            <button class="btn btn-sm btn-outline-secondary" title="Update Quantity"><i class="bi bi-arrow-clockwise"></i></button>
                                            <button class="btn btn-sm btn-outline-danger" title="Remove Item"><i class="bi bi-trash-fill"></i></button>
                                        </div>
                                    </td>
                                    <td data-label="Item Total" class="text-end fw-bold text-success d-none d-lg-table-cell">$45.00</td>
                                </tr>
                                
                            </tbody>
                        </table>

                        <hr class="d-lg-none my-3">
                        <div class="d-flex justify-content-between p-2">
                            <a href="/products" class="btn btn-outline-secondary fw-bold rounded-pill">
                                <i class="bi bi-arrow-left me-2"></i> Continue Shopping
                            </a>
                            <button class="btn btn-danger fw-bold rounded-pill">
                                Empty Cart <i class="bi bi-trash-fill ms-2"></i>
                            </button>
                        </div>
                    </div>
                </div>
                
                <!-- RIGHT COLUMN (col-lg-4): ORDER SUMMARY CARD (C & D) -->
                <div class="col-lg-4">
                    <div class="summary-card p-4">
                        <h4 class="fw-bolder mb-4 border-bottom pb-3">Order Summary</h4>
                        
                        <!-- Subtotal Row -->
                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-muted">Subtotal (3 items)</span>
                            <span id="subtotalValue" class="fw-bold">$1184.00</span>
                        </div>
                        
                        <!-- Shipping Row -->
                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-muted">Shipping Estimate</span>
                            <span id="shippingValue" class="fw-bold text-success">FREE</span>
                        </div>

                        <!-- Discount/Tax placeholder -->
                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-muted">Taxes & Fees</span>
                            <span id="taxValue" class="fw-bold">$40.00</span>
                        </div>
                        
                        <!-- Grand Total Divider -->
                        <hr class="my-3">
                        
                        <!-- Grand Total Row -->
                        <div class="d-flex justify-content-between mb-4 grand-total-row text-primary">
                            <span>Grand Total</span>
                            <span id="grandTotalValue">$1224.00</span>
                        </div>

                        <!-- Coupon Input (Optional Feature) -->
                        <div class="input-group mb-4">
                            <input type="text" class="form-control rounded-start-pill" placeholder="Enter Coupon Code" aria-label="Coupon Code">
                            <button class="btn btn-outline-secondary rounded-end-pill" type="button">Apply</button>
                        </div>
                        
                        <!-- Proceed to Checkout Button (D) -->
                        <a href="/checkout" class="btn btn-primary btn-lg w-100 fw-bold">
                            <i class="bi bi-credit-card-fill me-2"></i> Proceed to Checkout
                        </a>
                        
                        <p class="text-center small text-muted mt-3">Secure checkout powered by eBazaar</p>
                    </div>
                </div>
                
            </div>
            
        </div>
    </main>
@endsection

    <!-- Load Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Simple client-side calculation logic for demonstration
        const productData = [
            { id: 1, price: 899.00, quantity: 1, totalElement: null },
            { id: 2, price: 120.00, quantity: 2, totalElement: null },
            { id: 3, price: 45.00, quantity: 1, totalElement: null }
        ];

        const TAX_RATE = 0.035; // Example 3.5% tax rate
        const SHIPPING_THRESHOLD = 100.00; 

        // Function to update the cart when quantity changes
        function updateCart(productId, newQuantity) {
            const item = productData.find(p => p.id === productId);
            if (item) {
                item.quantity = parseInt(newQuantity) || 0;
                calculateTotals();
            }
        }

        function calculateTotals() {
            let subtotal = 0;
            
            // 1. Calculate Item Totals and Subtotal
            const rows = document.querySelectorAll('tbody tr');
            productData.forEach((item, index) => {
                const itemTotal = item.price * item.quantity;
                subtotal += itemTotal;

                // Update Item Total display (for desktop/large screens)
                const totalCellDesktop = rows[index].querySelector('td:last-child');
                if (totalCellDesktop) {
                    totalCellDesktop.textContent = `$${itemTotal.toFixed(2)}`;
                }

                // Update Item Total display (for mobile/small screens - assumes a specific structure)
                const totalCellMobile = rows[index].querySelector('.fw-bold.text-end.text-success');
                if (totalCellMobile) {
                    totalCellMobile.textContent = `Item Total: $${itemTotal.toFixed(2)}`;
                }
            });

            // 2. Calculate Tax
            let taxAmount = subtotal * TAX_RATE;
            
            // 3. Determine Shipping
            let shipping = 0.00;
            let shippingText = 'FREE';
            if (subtotal < SHIPPING_THRESHOLD) {
                shipping = 15.00; // Example flat rate
                shippingText = `$${shipping.toFixed(2)}`;
            }

            // 4. Calculate Grand Total
            const grandTotal = subtotal + taxAmount + shipping;

            // 5. Update Order Summary Card (C)
            document.getElementById('subtotalValue').textContent = `$${subtotal.toFixed(2)}`;
            document.getElementById('shippingValue').textContent = shippingText;
            document.getElementById('taxValue').textContent = `$${taxAmount.toFixed(2)}`;
            document.getElementById('grandTotalValue').textContent = `$${grandTotal.toFixed(2)}`;
        }
        
        // Initial calculation on load
        document.addEventListener('DOMContentLoaded', () => {
             // Attach event listeners to all quantity inputs for real-time updates
            document.querySelectorAll('.quantity-input').forEach(input => {
                input.addEventListener('input', (e) => {
                    // Find the product ID dynamically if this were a real app, 
                    // but here we rely on the static index for simplicity.
                    const rowIndex = e.target.closest('tr') ? Array.from(e.target.closest('tbody').children).indexOf(e.target.closest('tr')) : -1;
                    
                    if (rowIndex !== -1 && productData[rowIndex]) {
                         // Use the item ID from our static mock data
                        updateCart(productData[rowIndex].id, e.target.value);
                    }
                });
            });
            calculateTotals();
        });
    </script>
