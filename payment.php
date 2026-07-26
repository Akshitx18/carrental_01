<?php
/**
 * ============================================================
 * LuxeDrive — Payment Gateway Page
 * ============================================================
 * 
 * Handles the secure payment flow for a car booking:
 *  1. Validates the booking belongs to the current user and is pending
 *  2. Displays COMPLETE car details (type, fuel, transmission, seats, year, description)
 *  3. Shows a detailed price breakdown (rate × days = total)
 *  4. Processes credit card payment (simulated)
 *  5. Inserts a payment record and updates booking status
 *  6. Sends automated booking confirmation + payment receipt emails
 *  7. Logs the payment activity for audit trails
 *  8. Redirects to confirmation page
 * 
 * Security: Requires login, validates booking ownership, sanitizes inputs.
 * 
 * DATABASE TABLES USED:
 *  - bookings: Fetch booking details, update status to 'approved'
 *  - cars: JOIN to get complete car specifications
 *  - payments: INSERT payment record with transaction ID
 *  - email_logs: Automatically logged by sendEmail() function
 *  - activity_logs: Logged via logActivity() function
 * ============================================================
 */

require_once 'includes/db.php';
require_once 'includes/auth.php';
require_once 'includes/functions.php';
require_once 'includes/config.php';
requireLogin();

// ── Validate Booking ID ──
// intval() converts the GET parameter to an integer, preventing SQL injection
// and ensuring we only work with numeric IDs.
$bookingId = intval($_GET['booking_id'] ?? 0);
if (!$bookingId) { redirect('dashboard.php'); }

// ── Fetch booking with COMPLETE car details ──
// Uses a JOIN across bookings and cars tables to get all car specifications
// in a single query (avoids multiple separate queries).
// The WHERE clause ensures: correct booking ID, belongs to current user, and is still pending.
$stmt = $pdo->prepare("SELECT b.*, c.name AS car_name, c.brand, c.image, c.price_per_day,
                               c.car_type, c.seats, c.fuel_type, c.transmission, c.model_year, c.description AS car_description
    FROM bookings b JOIN cars c ON b.car_id = c.id 
    WHERE b.id = ? AND b.user_id = ? AND b.status = 'pending'");
$stmt->execute([$bookingId, getCurrentUserId()]);
$booking = $stmt->fetch();

// ── Guard: Redirect if booking not found or already paid ──
if (!$booking) {
    setFlash('error', 'Booking not found or already paid.');
    redirect('dashboard.php');
}

$pageTitle = 'Payment';
require_once 'includes/header.php';

// ── Handle Payment Form Submission ──
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $card_number = sanitize($_POST['card_number'] ?? '');
    $card_holder = sanitize($_POST['card_holder'] ?? '');
    $card_expiry = sanitize($_POST['card_expiry'] ?? '');
    $card_cvv = $_POST['card_cvv'] ?? '';
    $payment_method = sanitize($_POST['payment_method'] ?? 'credit_card');
    $errors = [];

    // Validate card details (only for card payments)
    if ($payment_method === 'credit_card') {
        if (empty($card_number) || strlen(preg_replace('/\s/', '', $card_number)) < 16) $errors[] = 'Valid card number is required.';
        if (empty($card_holder)) $errors[] = 'Cardholder name is required.';
        if (empty($card_expiry)) $errors[] = 'Expiry date is required.';
        if (empty($card_cvv) || strlen($card_cvv) < 3) $errors[] = 'Valid CVV is required.';
    }

    if (empty($errors)) {
        // Generate a unique transaction ID (e.g., 'TXN3A7F9B2C1D4E8F0A')
        $transactionId = generateTransactionId();
        $cardLastFour = ($payment_method === 'credit_card') 
            ? substr(preg_replace('/\s/', '', $card_number), -4) 
            : '0000';

        // ── Insert payment record into payments table ──
        // Records the payment method, last four digits of card, unique TXN ID,
        // and marks status as 'completed' (simulated — real gateways would be 'processing' first)
        $stmt = $pdo->prepare("INSERT INTO payments (booking_id, user_id, amount, payment_method, card_last_four, transaction_id, status) VALUES (?, ?, ?, ?, ?, ?, 'completed')");
        $stmt->execute([$booking['id'], getCurrentUserId(), $booking['total_amount'], $payment_method, $cardLastFour, $transactionId]);

        // ── Update booking status from 'pending' to 'approved' ──
        // This makes the booking official and visible in the admin panel
        $stmt = $pdo->prepare("UPDATE bookings SET status = 'approved' WHERE id = ?");
        $stmt->execute([$booking['id']]);

        // ── Send automated emails ──
        // 1. Booking confirmation: full car specs, trip details, payment breakdown
        sendBookingConfirmationEmail($booking['id'], $pdo);
        // 2. Payment receipt: transaction-focused email with TXN ID and amount
        sendPaymentReceiptEmail($booking['id'], $pdo);

        // ── Log the payment activity for audit trail ──
        logActivity(
            $pdo,
            'payment_completed',
            'Payment of ' . formatCurrency($booking['total_amount']) . ' for ' . $booking['car_name'],
            'user',
            getCurrentUserId(),
            json_encode(['booking_id' => $booking['id'], 'txn_id' => $transactionId, 'method' => $payment_method])
        );

        setFlash('success', 'Payment successful! Your booking is confirmed. Confirmation and receipt emails have been sent.');
        redirect('booking-confirmation.php?booking_id=' . $booking['id']);
    }
}
?>

<section class="page-wrapper">
    <div class="page-header">
        <div class="container">
            <span class="label" style="display:inline-block; color:var(--gold); font-size:0.85rem; font-weight:600; letter-spacing:3px; text-transform:uppercase; margin-bottom:12px;">Secure Checkout</span>
            <h1>Complete <span class="text-gold">Payment</span></h1>
            <p>Your booking is reserved. Complete payment to confirm.</p>
        </div>
    </div>

    <div class="container">
        <div class="payment-wrapper" style="padding:40px 0 80px;">

            <!-- ═══════════════════════════════════════════ -->
            <!-- COMPLETE CAR DETAILS & BOOKING SUMMARY     -->
            <!-- Shows all car specifications + price breakdown -->
            <!-- ═══════════════════════════════════════════ -->
            <div style="background:var(--black-card); border:1px solid rgba(255,255,255,0.06); border-radius:var(--radius-lg); padding:0; margin-bottom:32px; overflow:hidden;">
                
                <!-- Car Header: Image + Name -->
                <div style="display:flex; gap:24px; align-items:center; flex-wrap:wrap; padding:24px 28px; border-bottom:1px solid rgba(255,255,255,0.06);">
                    <img src="<?php echo getCarImage($booking['image']); ?>" alt="<?php echo sanitize($booking['car_name']); ?>" style="width:200px; height:130px; object-fit:cover; border-radius:var(--radius); box-shadow:0 4px 20px rgba(0,0,0,0.3);">
                    <div style="flex:1;">
                        <div class="car-card-brand"><?php echo sanitize($booking['brand']); ?></div>
                        <h3 style="font-family:var(--font-heading); font-size:1.5rem; margin-bottom:6px;"><?php echo sanitize($booking['car_name']); ?></h3>
                        <span class="badge badge-success" style="font-size:0.75rem;"><i class="fas fa-check-circle"></i> Available</span>
                        <span class="badge badge-warning" style="font-size:0.75rem; margin-left:6px;"><i class="fas fa-clock"></i> Awaiting Payment</span>
                    </div>
                </div>

                <!-- Car Specifications Grid — Shows ALL car details -->
                <div style="display:grid; grid-template-columns:repeat(3, 1fr); gap:0; border-bottom:1px solid rgba(255,255,255,0.06);">
                    <div style="padding:16px 20px; border-right:1px solid rgba(255,255,255,0.06); text-align:center;">
                        <div style="font-size:0.75rem; color:var(--gray); text-transform:uppercase; letter-spacing:1px; margin-bottom:4px;">Type</div>
                        <div style="font-weight:600; color:var(--white); font-size:0.95rem;"><i class="fas fa-car text-gold" style="margin-right:4px;"></i> <?php echo ucfirst($booking['car_type']); ?></div>
                    </div>
                    <div style="padding:16px 20px; border-right:1px solid rgba(255,255,255,0.06); text-align:center;">
                        <div style="font-size:0.75rem; color:var(--gray); text-transform:uppercase; letter-spacing:1px; margin-bottom:4px;">Seats</div>
                        <div style="font-weight:600; color:var(--white); font-size:0.95rem;"><i class="fas fa-users text-gold" style="margin-right:4px;"></i> <?php echo $booking['seats']; ?> Passengers</div>
                    </div>
                    <div style="padding:16px 20px; text-align:center;">
                        <div style="font-size:0.75rem; color:var(--gray); text-transform:uppercase; letter-spacing:1px; margin-bottom:4px;">Year</div>
                        <div style="font-weight:600; color:var(--white); font-size:0.95rem;"><i class="fas fa-calendar text-gold" style="margin-right:4px;"></i> <?php echo $booking['model_year']; ?></div>
                    </div>
                </div>
                <div style="display:grid; grid-template-columns:repeat(3, 1fr); gap:0; border-bottom:1px solid rgba(255,255,255,0.06);">
                    <div style="padding:16px 20px; border-right:1px solid rgba(255,255,255,0.06); text-align:center;">
                        <div style="font-size:0.75rem; color:var(--gray); text-transform:uppercase; letter-spacing:1px; margin-bottom:4px;">Fuel</div>
                        <div style="font-weight:600; color:var(--white); font-size:0.95rem;"><i class="fas fa-gas-pump text-gold" style="margin-right:4px;"></i> <?php echo ucfirst($booking['fuel_type']); ?></div>
                    </div>
                    <div style="padding:16px 20px; border-right:1px solid rgba(255,255,255,0.06); text-align:center;">
                        <div style="font-size:0.75rem; color:var(--gray); text-transform:uppercase; letter-spacing:1px; margin-bottom:4px;">Transmission</div>
                        <div style="font-weight:600; color:var(--white); font-size:0.95rem;"><i class="fas fa-cog text-gold" style="margin-right:4px;"></i> <?php echo ucfirst($booking['transmission']); ?></div>
                    </div>
                    <div style="padding:16px 20px; text-align:center;">
                        <div style="font-size:0.75rem; color:var(--gray); text-transform:uppercase; letter-spacing:1px; margin-bottom:4px;">Daily Rate</div>
                        <div style="font-weight:600; color:var(--gold); font-size:0.95rem;"><i class="fas fa-tag" style="margin-right:4px;"></i> <?php echo formatCurrency($booking['price_per_day']); ?></div>
                    </div>
                </div>

                <!-- Car Description -->
                <?php if (!empty($booking['car_description'])): ?>
                <div style="padding:18px 28px; border-bottom:1px solid rgba(255,255,255,0.06);">
                    <div style="font-size:0.75rem; color:var(--gold); text-transform:uppercase; letter-spacing:2px; margin-bottom:8px;"><i class="fas fa-info-circle"></i> About This Vehicle</div>
                    <p style="color:var(--white-muted); font-size:0.9rem; line-height:1.7; margin:0;"><?php echo sanitize($booking['car_description']); ?></p>
                </div>
                <?php endif; ?>

                <!-- Trip Details Row -->
                <div style="display:flex; gap:24px; padding:18px 28px; flex-wrap:wrap; border-bottom:1px solid rgba(255,255,255,0.06);">
                    <span style="font-size:0.88rem; color:var(--white-muted);"><i class="fas fa-calendar text-gold" style="margin-right:6px;"></i> <?php echo date('D, M j, Y', strtotime($booking['pickup_date'])); ?> — <?php echo date('D, M j, Y', strtotime($booking['return_date'])); ?></span>
                    <span style="font-size:0.88rem; color:var(--white-muted);"><i class="fas fa-map-marker-alt text-gold" style="margin-right:6px;"></i> <?php echo sanitize($booking['pickup_city']); ?></span>
                    <span style="font-size:0.88rem; color:var(--white-muted);"><i class="fas fa-id-card text-gold" style="margin-right:6px;"></i> License: <?php echo sanitize($booking['license_number']); ?></span>
                </div>

                <!-- Estimated Pickup Info -->
                <div style="padding:14px 28px; border-bottom:1px solid rgba(255,255,255,0.06); background:rgba(212,175,55,0.04);">
                    <div style="display:flex; align-items:center; gap:12px; flex-wrap:wrap;">
                        <i class="fas fa-truck text-gold" style="font-size:1.1rem;"></i>
                        <span style="font-size:0.88rem; color:var(--white-muted);">Doorstep delivery on <strong style="color:var(--white);"><?php echo date('D, M j, Y', strtotime($booking['pickup_date'])); ?></strong> · Free pickup & drop</span>
                    </div>
                </div>

                <!-- Price Breakdown -->
                <div style="padding:20px 28px;">
                    <div style="display:flex; justify-content:space-between; margin-bottom:10px;">
                        <span style="color:var(--gray); font-size:0.9rem;">Daily Rate</span>
                        <span style="color:var(--white-muted); font-size:0.9rem;"><?php echo formatCurrency($booking['price_per_day']); ?></span>
                    </div>
                    <div style="display:flex; justify-content:space-between; margin-bottom:10px;">
                        <span style="color:var(--gray); font-size:0.9rem;">Duration</span>
                        <span style="color:var(--white-muted); font-size:0.9rem;"><?php echo $booking['total_days']; ?> day<?php echo $booking['total_days'] > 1 ? 's' : ''; ?></span>
                    </div>
                    <div style="display:flex; justify-content:space-between; margin-bottom:10px;">
                        <span style="color:var(--gray); font-size:0.9rem;">Subtotal (<?php echo formatCurrency($booking['price_per_day']); ?> × <?php echo $booking['total_days']; ?>)</span>
                        <span style="color:var(--white-muted); font-size:0.9rem;"><?php echo formatCurrency($booking['total_amount']); ?></span>
                    </div>
                    <div style="display:flex; justify-content:space-between; margin-bottom:10px;">
                        <span style="color:var(--gray); font-size:0.9rem;">Insurance & GST</span>
                        <span style="color:var(--success); font-size:0.9rem;">Included</span>
                    </div>
                    <div style="display:flex; justify-content:space-between; margin-bottom:10px;">
                        <span style="color:var(--gray); font-size:0.9rem;">Doorstep Delivery</span>
                        <span style="color:var(--success); font-size:0.9rem;">Free</span>
                    </div>
                    <div style="display:flex; justify-content:space-between; padding-top:14px; border-top:2px solid var(--gold); margin-top:8px;">
                        <span style="font-size:1.15rem; font-weight:700; color:var(--white);">Total Amount</span>
                        <span style="font-size:1.3rem; font-weight:700; color:var(--gold);"><?php echo formatCurrency($booking['total_amount']); ?></span>
                    </div>
                </div>
            </div>

            <?php if (!empty($errors)): ?>
                <div class="flash-message flash-error" style="position:static; margin-bottom:24px; max-width:100%;">
                    <i class="fas fa-exclamation-circle"></i>
                    <?php echo implode('<br>', $errors); ?>
                </div>
            <?php endif; ?>

            <!-- Payment Method Selection -->
            <div style="margin-bottom:24px;">
                <h3 style="font-family:var(--font-heading); font-size:1.1rem; margin-bottom:16px; color:var(--white);"><i class="fas fa-wallet text-gold" style="margin-right:8px;"></i>Select Payment Method</h3>
                <div style="display:grid; grid-template-columns:repeat(3, 1fr); gap:12px;" id="paymentMethods">
                    <label style="background:var(--black-card); border:2px solid var(--gold); border-radius:var(--radius); padding:16px; text-align:center; cursor:pointer; transition:all 0.3s;" class="payment-method-card active" data-method="credit_card">
                        <input type="radio" name="payment_method_select" value="credit_card" checked style="display:none;">
                        <i class="fas fa-credit-card" style="font-size:1.5rem; color:var(--gold); display:block; margin-bottom:8px;"></i>
                        <span style="font-size:0.85rem; font-weight:600; color:var(--white);">Credit/Debit Card</span>
                    </label>
                    <label style="background:var(--black-card); border:2px solid rgba(255,255,255,0.1); border-radius:var(--radius); padding:16px; text-align:center; cursor:pointer; transition:all 0.3s;" class="payment-method-card" data-method="upi">
                        <input type="radio" name="payment_method_select" value="upi" style="display:none;">
                        <i class="fas fa-mobile-alt" style="font-size:1.5rem; color:var(--gray); display:block; margin-bottom:8px;"></i>
                        <span style="font-size:0.85rem; font-weight:600; color:var(--white);">UPI</span>
                    </label>
                    <label style="background:var(--black-card); border:2px solid rgba(255,255,255,0.1); border-radius:var(--radius); padding:16px; text-align:center; cursor:pointer; transition:all 0.3s;" class="payment-method-card" data-method="net_banking">
                        <input type="radio" name="payment_method_select" value="net_banking" style="display:none;">
                        <i class="fas fa-university" style="font-size:1.5rem; color:var(--gray); display:block; margin-bottom:8px;"></i>
                        <span style="font-size:0.85rem; font-weight:600; color:var(--white);">Net Banking</span>
                    </label>
                </div>
            </div>

            <!-- Credit Card Visual -->
            <div class="payment-card-visual" id="cardVisual">
                <div class="card-chip"></div>
                <div class="card-number" id="displayCardNum">•••• •••• •••• ••••</div>
                <div class="card-bottom">
                    <div class="card-holder">
                        CARD HOLDER
                        <span id="displayHolder"><?php echo getCurrentUserName(); ?></span>
                    </div>
                    <div class="card-expiry">
                        EXPIRES
                        <span id="displayExpiry">MM/YY</span>
                    </div>
                </div>
            </div>

            <!-- Payment Form -->
            <form method="POST" id="paymentForm">
                <input type="hidden" name="payment_method" id="paymentMethodInput" value="credit_card">
                
                <!-- Card Payment Fields -->
                <div id="cardFields">
                    <div class="form-group">
                        <input type="text" name="card_number" id="cardNumber" placeholder=" " maxlength="19" required autocomplete="off">
                        <label for="cardNumber">Card Number</label>
                    </div>
                    <div class="form-group">
                        <input type="text" name="card_holder" id="cardHolder" placeholder=" " value="<?php echo getCurrentUserName(); ?>" required>
                        <label for="cardHolder">Cardholder Name</label>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <input type="text" name="card_expiry" id="cardExpiry" placeholder=" " maxlength="5" required>
                            <label for="cardExpiry">Expiry (MM/YY)</label>
                        </div>
                        <div class="form-group">
                            <input type="password" name="card_cvv" id="cardCvv" placeholder=" " maxlength="4" required>
                            <label for="cardCvv">CVV</label>
                        </div>
                    </div>
                </div>

                <!-- UPI Fields (hidden by default) -->
                <div id="upiFields" style="display:none;">
                    <div class="form-group">
                        <input type="text" name="upi_id" id="upiId" placeholder=" " autocomplete="off">
                        <label for="upiId">UPI ID (e.g., name@upi)</label>
                    </div>
                    <div style="text-align:center; padding:20px; color:var(--gray); font-size:0.9rem;">
                        <i class="fas fa-qrcode" style="font-size:3rem; color:var(--gold); display:block; margin-bottom:12px;"></i>
                        Or scan QR code on your UPI app
                    </div>
                </div>

                <!-- Net Banking Fields (hidden by default) -->
                <div id="netBankingFields" style="display:none;">
                    <div class="form-group form-group-static">
                        <label for="bankSelect">Select Your Bank</label>
                        <select name="bank_name" id="bankSelect" style="width:100%; padding:14px 16px; background:var(--black-surface); border:1px solid rgba(255,255,255,0.1); border-radius:var(--radius); color:var(--white); font-size:0.95rem;">
                            <option value="">Choose a bank...</option>
                            <option value="sbi">State Bank of India</option>
                            <option value="hdfc">HDFC Bank</option>
                            <option value="icici">ICICI Bank</option>
                            <option value="axis">Axis Bank</option>
                            <option value="kotak">Kotak Mahindra Bank</option>
                            <option value="pnb">Punjab National Bank</option>
                            <option value="bob">Bank of Baroda</option>
                            <option value="canara">Canara Bank</option>
                        </select>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary btn-block" style="margin-top:8px;">
                    <i class="fas fa-lock"></i> Pay <?php echo formatCurrency($booking['total_amount']); ?>
                </button>
            </form>

            <!-- Security Badges -->
            <div style="margin-top:24px; display:flex; flex-direction:column; align-items:center; gap:16px;">
                <div style="display:flex; justify-content:center; gap:16px;">
                    <i class="fab fa-cc-visa" style="font-size:2rem; color:var(--gray);"></i>
                    <i class="fab fa-cc-mastercard" style="font-size:2rem; color:var(--gray);"></i>
                    <i class="fab fa-cc-amex" style="font-size:2rem; color:var(--gray);"></i>
                    <i class="fab fa-cc-discover" style="font-size:2rem; color:var(--gray);"></i>
                    <i class="fab fa-google-pay" style="font-size:2rem; color:var(--gray);"></i>
                </div>
                <div style="display:flex; gap:20px; justify-content:center; flex-wrap:wrap;">
                    <span style="font-size:0.8rem; color:var(--gray);"><i class="fas fa-shield-alt" style="color:var(--success); margin-right:4px;"></i> SSL Encrypted</span>
                    <span style="font-size:0.8rem; color:var(--gray);"><i class="fas fa-lock" style="color:var(--success); margin-right:4px;"></i> PCI Compliant</span>
                    <span style="font-size:0.8rem; color:var(--gray);"><i class="fas fa-undo" style="color:var(--info); margin-right:4px;"></i> Free Cancellation</span>
                    <span style="font-size:0.8rem; color:var(--gray);"><i class="fas fa-envelope" style="color:var(--gold); margin-right:4px;"></i> Email Confirmation</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Payment Processing Overlay -->
<div class="payment-processing" id="processingOverlay">
    <div id="processingSpinnerBlock">
        <div class="processing-spinner"></div>
        <div class="processing-text">Processing Payment...</div>
        <div class="processing-sub">Please do not close this window</div>
    </div>
</div>

<script>
// ── Payment Method Switching ──
// Toggles between card, UPI, and net banking form fields
document.querySelectorAll('.payment-method-card').forEach(card => {
    card.addEventListener('click', function() {
        // Remove active state from all cards
        document.querySelectorAll('.payment-method-card').forEach(c => {
            c.style.borderColor = 'rgba(255,255,255,0.1)';
            c.querySelector('i').style.color = 'var(--gray)';
            c.classList.remove('active');
        });
        // Activate selected card
        this.style.borderColor = 'var(--gold)';
        this.querySelector('i').style.color = 'var(--gold)';
        this.classList.add('active');
        
        const method = this.dataset.method;
        document.getElementById('paymentMethodInput').value = method;
        
        // Toggle form fields
        document.getElementById('cardFields').style.display = method === 'credit_card' ? 'block' : 'none';
        document.getElementById('cardVisual').style.display = method === 'credit_card' ? 'block' : 'none';
        document.getElementById('upiFields').style.display = method === 'upi' ? 'block' : 'none';
        document.getElementById('netBankingFields').style.display = method === 'net_banking' ? 'block' : 'none';
        
        // Update required fields
        const cardInputs = document.querySelectorAll('#cardFields input');
        cardInputs.forEach(input => input.required = (method === 'credit_card'));
    });
});

// ── Card number formatting — formats as groups of 4 digits ──
document.getElementById('cardNumber').addEventListener('input', function(e) {
    let val = this.value.replace(/\s/g, '').replace(/\D/g, '');
    let formatted = val.match(/.{1,4}/g)?.join(' ') || '';
    this.value = formatted;
    document.getElementById('displayCardNum').textContent = formatted || '•••• •••• •••• ••••';
});

// ── Mirror cardholder name to the card visual ──
document.getElementById('cardHolder').addEventListener('input', function() {
    document.getElementById('displayHolder').textContent = this.value || 'YOUR NAME';
});

// ── Auto-format expiry as MM/YY ──
document.getElementById('cardExpiry').addEventListener('input', function() {
    let val = this.value.replace(/\D/g, '');
    if (val.length >= 2) val = val.substring(0,2) + '/' + val.substring(2);
    this.value = val;
    document.getElementById('displayExpiry').textContent = val || 'MM/YY';
});

// ── Show processing overlay on form submit ──
document.getElementById('paymentForm').addEventListener('submit', function() {
    document.getElementById('processingOverlay').classList.add('active');
});
</script>

<?php require_once 'includes/footer.php'; ?>
