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
        

        /* Checkout Card Styling */
        .checkout-card {
            background-color: #fff;
            border-radius: 1rem;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            padding: 2rem;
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

        /* Stepper/Progress Bar Styling */
        .checkout-stepper {
            display: flex;
            justify-content: space-between;
            margin-bottom: 2rem;
            padding: 0 10%;
        }
        .step {
            display: flex;
            flex-direction: column;
            align-items: center;
            flex: 1;
            text-align: center;
            position: relative;
        }
        .step-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: #e0e0e0;
            color: #757575;
            display: flex;
            justify-content: center;
            align-items: center;
            font-weight: 700;
            margin-bottom: 0.5rem;
            transition: all 0.3s ease;
            z-index: 10;
        }
        .step-label {
            font-size: 0.8rem;
            font-weight: 600;
            color: #757575;
            transition: color 0.3s ease;
        }
        
        /* Line between steps */
        .step:not(:last-child)::after {
            content: '';
            position: absolute;
            top: 20px; 
            left: -52%;
            width: 98%;
            height: 2px;
            background-color: #e0e0e0;
            z-index: -5;
            transform: translateX(calc(100% - 20px));
            transition: background-color 0.3s ease;
        }
        
        /* Active Step Styles */
        .step.active .step-icon {
            background-color: var(--ebazaar-primary);
            color: white;
            box-shadow: 0 4px 8px rgba(0, 191, 165, 0.5);
        }
        .step.active .step-label {
            color: var(--ebazaar-primary);
        }
        
        /* Completed Step Styles */
        .step.completed .step-icon {
            background-color: var(--ebazaar-primary);
            color: white;
        }
        .step.completed::after {
            background-color: var(--ebazaar-primary) !important;
        }

        /* Final Success Style */
        .checkout-success-container {
            text-align: center;
            padding: 4rem 2rem;
        }
        .success-icon {
            font-size: 5rem;
            color: var(--ebazaar-primary);
            margin-bottom: 1.5rem;
            animation: pulse 1s infinite alternate;
        }
        @keyframes pulse {
            from { transform: scale(1); opacity: 0.8; }
            to { transform: scale(1.1); opacity: 1; }
        }

        /* Mobile Adjustments for Stepper */
        @media (max-width: 767px) {
            .checkout-stepper {
                padding: 0;
            }
            .step-label {
                font-size: 0.7rem;
                white-space: nowrap;
            }
            .step:not(:last-child)::after {
                width: 98%;
                transform: translateX(calc(100% - 12px));
            }
        }
    </style>

    <!-- 
    ======================================
    2. Main Content (CHECKOUT)
    ====================================== 
    -->
    @extends('layout')
    @section('content')
    <main class="py-5">
        <div class="container-lg">
            
            <h1 class="fw-bolder mb-4 text-dark">Secure Checkout</h1>
            
            <!-- CHECKOUT PROGRESS STEPPER -->
            <div class="checkout-stepper" id="checkoutStepper">
                <div class="step completed" id="stepShipping">
                    <div class="step-content">
                        <div class="step-icon"><i class="bi bi-truck"></i></div>
                        <div class="step-label">Shipping</div>
                    </div>
                </div>
                <div class="step active" id="stepPayment">
                    <div class="step-content">
                        <div class="step-icon"><i class="bi bi-credit-card"></i></div>
                        <div class="step-label">Payment</div>
                    </div>
                </div>
                <div class="step" id="stepReview">
                    <div class="step-content">
                        <div class="step-icon"><i class="bi bi-check-circle"></i></div>
                        <div class="step-label">Review & Place Order</div>
                    </div>
                </div>
            </div>

            <div class="row g-4">
                
                <!-- LEFT COLUMN (col-lg-8): STEP CONTENT CONTAINER -->
                <div class="col-lg-8">
                    <div class="checkout-card p-lg-5 p-4" id="checkoutContent">
                        
                        <div class="tab-content">
                            
                            <!-- STEP 1: SHIPPING INFORMATION -->
                            <div class="tab-pane fade" id="tabShipping" role="tabpanel" aria-labelledby="shipping-tab">
                                <h2 class="fw-bold mb-4">1. Shipping Information</h2>
                                
                                <form id="shippingForm" onsubmit="event.preventDefault(); proceedToPayment();" novalidate>
                                    
                                    <!-- Name and Email Row -->
                                    <div class="row g-3 mb-3">
                                        <div class="col-md-6">
                                            <label for="fullName" class="form-label fw-bold">Full Name</label>
                                            <input type="text" class="form-control rounded-pill" id="fullName" value="John Doe" required>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="email" class="form-label fw-bold">Email Address</label>
                                            <input type="email" class="form-control rounded-pill" id="email" value="user@example.com" readonly>
                                        </div>
                                    </div>
                                    
                                    <!-- Address Lines -->
                                    <div class="mb-3">
                                        <label for="address1" class="form-label fw-bold">Address Line 1</label>
                                        <input type="text" class="form-control rounded-pill" id="address1" value="123 Commerce St" required>
                                    </div>

                                    <!-- City, State, Zip Row -->
                                    <div class="row g-3 mb-4">
                                        <div class="col-md-5">
                                            <label for="city" class="form-label fw-bold">City</label>
                                            <input type="text" class="form-control rounded-pill" id="city" value="Metroville" required>
                                        </div>
                                        <div class="col-md-4">
                                            <label for="state" class="form-label fw-bold">State / Province</label>
                                            <input type="text" class="form-control rounded-pill" id="state" value="CA" required>
                                        </div>
                                        <div class="col-md-3">
                                            <label for="zip" class="form-label fw-bold">Zip / Postal Code</label>
                                            <input type="text" class="form-control rounded-pill" id="zip" value="90210" required>
                                        </div>
                                    </div>
                                    
                                    <hr class="my-4">

                                    <!-- Action Button -->
                                    <button type="submit" class="btn btn-primary btn-lg w-100 fw-bold">
                                        Continue to Payment <i class="bi bi-arrow-right-circle-fill ms-2"></i>
                                    </button>
                                    
                                </form>
                            </div>
                            
                            <!-- STEP 2: PAYMENT METHOD -->
                            <div class="tab-pane fade" id="tabPayment" role="tabpanel" aria-labelledby="payment-tab">
                                <h2 class="fw-bold mb-4">2. Payment Method</h2>

                                <div class="payment-card-logos mb-4 text-muted">
                                    <i class="bi bi-credit-card-fill me-2 text-primary"></i> 
                                    <i class="bi bi-cc-visa me-2 text-info"></i> 
                                    <i class="bi bi-cc-mastercard me-2 text-danger"></i> 
                                    <i class="bi bi-cc-amex me-2 text-success"></i> 
                                </div>
                                
                                <form id="paymentForm" onsubmit="event.preventDefault(); proceedToReview();" novalidate>
                                    
                                    <div class="mb-3">
                                        <label for="cardNumber" class="form-label fw-bold">Card Number</label>
                                        <div class="input-group">
                                            <input type="text" class="form-control rounded-start-pill" id="cardNumber" value="4111 11** **** 1234" required>
                                            <span class="input-group-text rounded-end-pill text-primary"><i class="bi bi-credit-card-2-front"></i></span>
                                        </div>
                                    </div>
                                    
                                    <div class="row g-3 mb-4">
                                        <div class="col-md-6">
                                            <label for="cardName" class="form-label fw-bold">Name on Card</label>
                                            <input type="text" class="form-control rounded-pill" id="cardName" value="John Doe" required>
                                        </div>
                                        <div class="col-md-4">
                                            <label for="expiryDate" class="form-label fw-bold">Expiration (MM/YY)</label>
                                            <input type="text" class="form-control rounded-pill" id="expiryDate" value="12/26" required>
                                        </div>
                                        <div class="col-md-2">
                                            <label for="cvv" class="form-label fw-bold">CVV</label>
                                            <input type="text" class="form-control rounded-pill" id="cvv" value="987" required>
                                        </div>
                                    </div>
                                    
                                    <div class="form-check mb-4">
                                        <input class="form-check-input" type="checkbox" value="" id="sameAsShipping" checked>
                                        <label class="form-check-label text-muted" for="sameAsShipping">
                                            Billing address is the same as my shipping address
                                        </label>
                                    </div>
                                    
                                    <hr class="my-4">

                                    <div class="d-flex justify-content-between">
                                        <button type="button" class="btn btn-outline-secondary fw-bold rounded-pill px-4" onclick="returnToShipping()">
                                            <i class="bi bi-arrow-left me-2"></i> Back to Shipping
                                        </button>
                                        <button type="submit" class="btn btn-primary btn-lg fw-bold rounded-pill px-5">
                                            Review Order <i class="bi bi-arrow-right-circle-fill ms-2"></i>
                                        </button>
                                    </div>

                                </form>
                            </div>
                            
                            <!-- STEP 3: REVIEW AND PLACE ORDER -->
                            <div class="tab-pane fade" id="tabReview" role="tabpanel" aria-labelledby="review-tab">
                                <h2 class="fw-bold mb-4">3. Review and Place Order</h2>
                                
                                <div class="row g-4">
                                    <!-- Shipping Summary -->
                                    <div class="col-md-6">
                                        <div class="p-4 border rounded-3 bg-light h-100">
                                            <h5 class="fw-bold text-dark mb-3"><i class="bi bi-geo-alt-fill text-primary me-2"></i> Shipping Address</h5>
                                            <p class="mb-1 fw-bold" id="reviewFullName">John Doe</p>
                                            <p class="mb-1" id="reviewAddress1">123 Commerce St</p>
                                            <p class="mb-1" id="reviewCityStateZip">Metroville, CA 90210</p>
                                            <p class="mb-0 text-muted small" id="reviewEmail">user@example.com</p>
                                        </div>
                                    </div>
                                    
                                    <!-- Payment Summary -->
                                    <div class="col-md-6">
                                        <div class="p-4 border rounded-3 bg-light h-100">
                                            <h5 class="fw-bold text-dark mb-3"><i class="bi bi-credit-card-2-front-fill text-primary me-2"></i> Payment Method</h5>
                                            <p class="mb-1 fw-bold" id="reviewCardType">Visa ending in 1234</p>
                                            <p class="mb-1" id="reviewCardName">Name: John Doe</p>
                                            <p class="mb-1" id="reviewExpiry">Expires: 12/26</p>
                                            <p class="mb-0 text-muted small">Billing Address: Same as Shipping</p>
                                        </div>
                                    </div>
                                </div>
                                
                                <hr class="my-4">
                                
                                <h4 class="h5 fw-bold mb-3 text-dark">Order Confirmation</h4>
                                <p class="text-muted small">
                                    Please confirm that all details above and in the Order Summary (right side) are correct before placing your final order. Once placed, your order cannot be modified.
                                </p>

                                <hr class="my-4">

                                <div class="d-flex justify-content-between">
                                    <button type="button" class="btn btn-outline-secondary fw-bold rounded-pill px-4" onclick="returnToPayment()">
                                        <i class="bi bi-arrow-left me-2"></i> Back to Payment
                                    </button>
                                    <button type="button" class="btn btn-success btn-lg fw-bold rounded-pill px-5" onclick="placeOrder()">
                                        <i class="bi bi-bag-check-fill me-2"></i> Place Order
                                    </button>
                                </div>
                            </div>
                            
                            <!-- ORDER SUCCESS SCREEN -->
                            <div class="tab-pane fade" id="tabSuccess" role="tabpanel">
                                <!-- Content will be generated by placeOrder() -->
                            </div>

                        </div>
                    </div>
                </div>
                
                <!-- RIGHT COLUMN (col-lg-4): ORDER SUMMARY CARD -->
                <div class="col-lg-4">
                    <div class="summary-card p-4">
                        <h4 class="fw-bolder mb-4 border-bottom pb-3">Order Summary</h4>
                        
                        <!-- Item List Preview -->
                        <div class="small mb-3 border-bottom pb-2">
                            <p class="mb-1 text-dark fw-bold">4 Items in Order:</p>
                            <ul class="list-unstyled text-muted small">
                                <li>1x Ultra Slim Laptop ($899.00)</li>
                                <li>2x Running Shoes ($240.00)</li>
                                <li>1x Coffee Maker ($45.00)</li>
                                <li class="text-xs text-muted">*(Mock data for 4 total items)</li>
                            </ul>
                        </div>

                        <!-- Totals -->
                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-muted">Subtotal (4 items)</span>
                            <span id="subtotalValue" class="fw-bold">--</span>
                        </div>
                        
                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-muted">Shipping</span>
                            <span id="shippingValue" class="fw-bold">--</span>
                        </div>

                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-muted">Taxes & Fees</span>
                            <span id="taxValue" class="fw-bold">--</span>
                        </div>
                        
                        <hr class="my-3">
                        
                        <!-- Grand Total Row -->
                        <div class="d-flex justify-content-between mb-2 grand-total-row text-primary">
                            <span>Grand Total</span>
                            <span id="grandTotalValue">--</span>
                        </div>
                        
                        <p class="text-center small text-muted mt-4">Protected by SSL Security. Your information is safe.</p>
                    </div>
                </div>
                
            </div>
            
        </div>
    </main>


     <script>
        // Mock Data for Order Summary (Total should be $1224.00)
        const productData = [
            { id: 1, price: 899.00, quantity: 1 },
            { id: 2, price: 120.00, quantity: 2 }, // Two shoes at $120 each = $240
            { id: 3, price: 45.00, quantity: 1 }
        ];

        const TAX_RATE = 0.035; 
        const SHIPPING_THRESHOLD = 500.00; // Raised threshold to make shipping $15

        // State variables to hold form data (mocked)
        let shippingDetails = {};
        let paymentDetails = {};
        
        // References to the UI elements
        const stepShipping = document.getElementById('stepShipping');
        const stepPayment = document.getElementById('stepPayment');
        const stepReview = document.getElementById('stepReview');

        const tabShipping = document.getElementById('tabShipping');
        const tabPayment = document.getElementById('tabPayment');
        const tabReview = document.getElementById('tabReview');
        const tabSuccess = document.getElementById('tabSuccess');


        /**
         * Calculates the total price and updates the summary card.
         */
        function calculateTotals() {
            let subtotal = 0;
            
            productData.forEach(item => {
                subtotal += item.price * item.quantity;
            });

            let taxAmount = subtotal * TAX_RATE;
            
            let shipping = 0.00;
            let shippingText = 'FREE';
            if (subtotal < SHIPPING_THRESHOLD) {
                shipping = 15.00; // Example flat rate for orders under threshold
                shippingText = `$${shipping.toFixed(2)}`;
            }

            const grandTotal = subtotal + taxAmount + shipping;

            // Update Order Summary Card
            document.getElementById('subtotalValue').textContent = `$${subtotal.toFixed(2)}`;
            document.getElementById('shippingValue').textContent = shipping > 0 ? `$${shipping.toFixed(2)}` : shippingText;
            document.getElementById('shippingValue').classList.toggle('text-success', shipping === 0);
            document.getElementById('taxValue').textContent = `$${taxAmount.toFixed(2)}`;
            document.getElementById('grandTotalValue').textContent = `$${grandTotal.toFixed(2)}`;
        }

        /**
         * Collects form data from the current step (Shipping) and stores it.
         */
        function collectShippingData() {
            const form = document.getElementById('shippingForm');
            shippingDetails.fullName = form.fullName.value;
            shippingDetails.email = form.email.value;
            shippingDetails.address1 = form.address1.value;
            shippingDetails.city = form.city.value;
            shippingDetails.state = form.state.value;
            shippingDetails.zip = form.zip.value;
            
            // Update Review Tab with the collected data
            document.getElementById('reviewFullName').textContent = shippingDetails.fullName;
            document.getElementById('reviewAddress1').textContent = shippingDetails.address1;
            document.getElementById('reviewCityStateZip').textContent = `${shippingDetails.city}, ${shippingDetails.state} ${shippingDetails.zip}`;
            document.getElementById('reviewEmail').textContent = shippingDetails.email;
        }

        /**
         * Collects form data from the current step (Payment) and stores it.
         */
        function collectPaymentData() {
            const form = document.getElementById('paymentForm');
            paymentDetails.cardNumber = form.cardNumber.value;
            paymentDetails.cardName = form.cardName.value;
            paymentDetails.expiryDate = form.expiryDate.value;

            // Mock card type detection
            const lastFour = paymentDetails.cardNumber.slice(-4);
            const cardType = paymentDetails.cardNumber.startsWith('4') ? 'Visa' : 'Card';

            // Update Review Tab with the collected data
            document.getElementById('reviewCardType').textContent = `${cardType} ending in ${lastFour}`;
            document.getElementById('reviewCardName').textContent = `Name: ${paymentDetails.cardName}`;
            document.getElementById('reviewExpiry').textContent = `Expires: ${paymentDetails.expiryDate}`;
        }
        
        /**
         * Transitions from the Shipping tab to the Payment tab.
         */
        function proceedToPayment() {
            const shippingForm = document.getElementById('shippingForm');
            
            if (!shippingForm.checkValidity()) {
                shippingForm.classList.add('was-validated');
                return;
            }
            
            collectShippingData(); // Save data before moving
            
            // 1. Update Stepper (Visual)
            stepShipping.classList.add('completed');
            stepShipping.classList.remove('active');
            stepPayment.classList.add('active');
            stepPayment.classList.remove('completed');
            stepReview.classList.remove('active', 'completed');

            // 2. Switch Tab Content (Functional)
            tabShipping.classList.remove('show', 'active');
            tabPayment.classList.add('show', 'active');
            
            document.title = "eBazaar - Secure Checkout | Step 2: Payment";
            console.log("Shipping details submitted. Proceeding to Payment step.");
        }
        
        /**
         * Transitions from the Payment tab to the Review tab.
         */
        function proceedToReview() {
            const paymentForm = document.getElementById('paymentForm');
            
            if (!paymentForm.checkValidity()) {
                paymentForm.classList.add('was-validated');
                return;
            }

            collectPaymentData(); // Save data before moving

            // 1. Update Stepper (Visual)
            stepPayment.classList.add('completed');
            stepPayment.classList.remove('active');
            stepReview.classList.add('active');
            
            // 2. Switch Tab Content (Functional)
            tabPayment.classList.remove('show', 'active');
            tabReview.classList.add('show', 'active');

            document.title = "eBazaar - Secure Checkout | Step 3: Review";
            console.log("Payment details submitted. Proceeding to Review step.");
        }

        /**
         * Simulates the final order submission and displays a success screen.
         */
        function placeOrder() {
            // Simulate API call delay
            const placeOrderButton = document.querySelector('#tabReview .btn-success');
            placeOrderButton.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span> Placing Order...';
            placeOrderButton.disabled = true;

            setTimeout(() => {
                // 1. Update Stepper (Visual: Mark Review as completed)
                stepReview.classList.add('completed');
                stepReview.classList.remove('active');

                // 2. Switch to Success Tab Content
                tabReview.classList.remove('show', 'active');
                tabSuccess.classList.add('show', 'active');
                
                // 3. Render Success Message
                renderSuccessScreen();

                document.title = "eBazaar - Order Placed Successfully!";
                console.log("Order placed successfully!");
            }, 2000); // 2 second mock delay
        }

        /**
         * Generates the HTML content for the Order Success screen.
         */
        function renderSuccessScreen() {
            tabSuccess.innerHTML = `
                <div class="checkout-success-container">
                    <i class="bi bi-patch-check-fill success-icon"></i>
                    <h2 class="fw-bolder text-success mb-3">Order Placed Successfully!</h2>
                    <p class="lead text-muted">Your order confirmation number is <span class="fw-bold text-dark">#EBZA-${Math.floor(Math.random() * 900000 + 100000)}</span>.</p>
                    
                    <p class="mb-5">
                        A detailed receipt has been sent to **${shippingDetails.email || 'user@example.com'}**. 
                        Your items will ship to **${shippingDetails.address1 || '123 Commerce St'}** shortly.
                    </p>

                    <a href="#" class="btn btn-primary btn-lg fw-bold rounded-pill px-5">Continue Shopping</a>
                </div>
            `;
        }
        
        /**
         * Transitions back to the Payment tab.
         */
        function returnToPayment() {
             // 1. Update Stepper (Visual)
            stepPayment.classList.add('active');
            stepPayment.classList.remove('completed');
            stepReview.classList.remove('active');
            
            // 2. Switch Tab Content (Functional)
            tabReview.classList.remove('show', 'active');
            tabPayment.classList.add('show', 'active');

            document.title = "eBazaar - Secure Checkout | Step 2: Payment";
            console.log("Returned to Payment step.");
        }

        /**
         * Transitions back to the Shipping tab.
         */
        function returnToShipping() {
             // 1. Update Stepper (Visual)
            stepShipping.classList.add('active');
            stepShipping.classList.remove('completed');
            stepPayment.classList.remove('active');
            
            // 2. Switch Tab Content (Functional)
            tabPayment.classList.remove('show', 'active');
            tabShipping.classList.add('show', 'active');

            document.title = "eBazaar - Secure Checkout | Step 1: Shipping";
            console.log("Returned to Shipping step.");
        }

        // Initial setup and calculation on load
        document.addEventListener('DOMContentLoaded', () => {
            calculateTotals();
            // Collect initial mock data to populate the Review tab on start
            collectShippingData();
            collectPaymentData();
            
            // Manually force the start state to Shipping
            returnToShipping(); 
        });
    </script>
@endsection
