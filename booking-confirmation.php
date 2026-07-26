<?php
/**
 * ============================================================
 * LuxeDrive — Booking Confirmation Page
 * ============================================================
 * 
 * Displays a complete booking receipt after successful payment.
 * Shows: success icon, transaction ID, car image, full car specs,
 * trip details, payment summary, and action buttons.
 * 
 * Also handles sending the booking confirmation email (deduplicated
 * using a session flag so it's only sent once per booking).
 * 
 * DATABASE TABLES USED:
 *  - bookings: Fetch booking record (via getBookingWithDetails helper)
 *  - cars: JOINed for car name, brand, image, specs
 *  - payments: JOINed for transaction ID, card details
 *  - email_logs: Logged automatically by sendEmail()
 * ============================================================
 */

require_once 'includes/db.php';
require_once 'includes/auth.php';
require_once 'includes/functions.php';
require_once 'includes/config.php';
requireLogin();

$bookingId = intval($_GET['booking_id'] ?? 0);
if (!$bookingId) { redirect('dashboard.php'); }

// ── Fetch booking with COMPLETE car and payment info ──
// Uses getBookingWithDetails() helper which JOINs all three tables
$booking = getBookingWithDetails($bookingId, getCurrentUserId(), $pdo);

if (!$booking) {
    setFlash('error', 'Booking not found.');
    redirect('dashboard.php');
}

// ── Send confirmation email (only once per booking) ──
// Uses a session flag to prevent duplicate emails on page refresh
if ($booking['status'] === 'approved' && !isset($_SESSION['email_sent_' . $bookingId])) {
    sendBookingConfirmationEmail($bookingId, $pdo);
    $_SESSION['email_sent_' . $bookingId] = true;
}

$pageTitle = 'Booking Confirmed';
require_once 'includes/header.php';
?>

<section class="page-wrapper">
    <div class="container" style="padding:60px 24px 80px;">
        <div class="confirmation-card">
            <!-- Success Icon -->
            <div class="confirmation-icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <h2 style="font-family:var(--font-heading); font-size:2rem; margin-bottom:8px;">Booking Confirmed!</h2>
            <p style="color:var(--gray); margin-bottom:32px;">Your luxury ride has been successfully reserved. Details are below.</p>

            <!-- Transaction ID Badge -->
            <?php if ($booking['transaction_id']): ?>
            <div style="display:inline-block; background:rgba(212,175,55,0.1); border:1px solid rgba(212,175,55,0.3); border-radius:8px; padding:10px 20px; margin-bottom:28px;">
                <span style="color:var(--gray); font-size:0.85rem;">Transaction ID:</span>
                <span style="color:var(--gold); font-weight:700; letter-spacing:1px;"><?php echo $booking['transaction_id']; ?></span>
            </div>
            <?php endif; ?>

            <!-- ═══════════════════════════════════════════ -->
            <!-- CAR IMAGE + COMPLETE SPECIFICATIONS        -->
            <!-- ═══════════════════════════════════════════ -->
            <div style="background:var(--black-surface); border:1px solid rgba(255,255,255,0.06); border-radius:var(--radius); overflow:hidden; margin-bottom:24px; text-align:left;">
                
                <!-- Car Image -->
                <div style="position:relative; overflow:hidden;">
                    <img src="<?php echo getCarImage($booking['image']); ?>" alt="<?php echo sanitize($booking['car_name']); ?>" 
                         style="width:100%; height:220px; object-fit:cover; display:block;">
                    <div style="position:absolute; bottom:0; left:0; right:0; padding:16px 24px; background:linear-gradient(transparent, rgba(0,0,0,0.85));">
                        <div style="font-size:0.75rem; color:var(--gold); text-transform:uppercase; letter-spacing:2px;"><?php echo sanitize($booking['brand']); ?></div>
                        <div style="font-family:var(--font-heading); font-size:1.3rem; color:var(--white); font-weight:600;"><?php echo sanitize($booking['car_name']); ?></div>
                    </div>
                </div>

                <!-- Car Specs Grid -->
                <div style="padding:20px 24px;">
                    <h4 style="font-family:var(--font-heading); font-size:0.85rem; margin-bottom:14px; color:var(--gold); text-transform:uppercase; letter-spacing:2px;"><i class="fas fa-car"></i> Vehicle Specifications</h4>
                    <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(140px, 1fr)); gap:14px;">
                        <div>
                            <div style="font-size:0.7rem; color:var(--gray); text-transform:uppercase; letter-spacing:1px;">Type</div>
                            <div style="font-weight:600; color:var(--white); font-size:0.95rem;"><i class="fas fa-car text-gold" style="margin-right:4px; font-size:0.8rem;"></i> <?php echo ucfirst($booking['car_type']); ?></div>
                        </div>
                        <div>
                            <div style="font-size:0.7rem; color:var(--gray); text-transform:uppercase; letter-spacing:1px;">Fuel</div>
                            <div style="font-weight:600; color:var(--white); font-size:0.95rem;"><i class="fas fa-gas-pump text-gold" style="margin-right:4px; font-size:0.8rem;"></i> <?php echo ucfirst($booking['fuel_type']); ?></div>
                        </div>
                        <div>
                            <div style="font-size:0.7rem; color:var(--gray); text-transform:uppercase; letter-spacing:1px;">Transmission</div>
                            <div style="font-weight:600; color:var(--white); font-size:0.95rem;"><i class="fas fa-cog text-gold" style="margin-right:4px; font-size:0.8rem;"></i> <?php echo ucfirst($booking['transmission']); ?></div>
                        </div>
                        <div>
                            <div style="font-size:0.7rem; color:var(--gray); text-transform:uppercase; letter-spacing:1px;">Seats</div>
                            <div style="font-weight:600; color:var(--white); font-size:0.95rem;"><i class="fas fa-users text-gold" style="margin-right:4px; font-size:0.8rem;"></i> <?php echo $booking['seats']; ?> Passengers</div>
                        </div>
                        <div>
                            <div style="font-size:0.7rem; color:var(--gray); text-transform:uppercase; letter-spacing:1px;">Model Year</div>
                            <div style="font-weight:600; color:var(--white); font-size:0.95rem;"><i class="fas fa-calendar text-gold" style="margin-right:4px; font-size:0.8rem;"></i> <?php echo $booking['model_year']; ?></div>
                        </div>
                        <div>
                            <div style="font-size:0.7rem; color:var(--gray); text-transform:uppercase; letter-spacing:1px;">Daily Rate</div>
                            <div style="font-weight:600; color:var(--gold); font-size:0.95rem;"><i class="fas fa-tag" style="margin-right:4px; font-size:0.8rem;"></i> <?php echo formatCurrency($booking['price_per_day']); ?></div>
                        </div>
                    </div>
                </div>

                <!-- Car Description -->
                <?php if (!empty($booking['car_description'])): ?>
                <div style="padding:0 24px 20px;">
                    <p style="color:var(--white-muted); font-size:0.88rem; line-height:1.7; margin:0; padding-top:14px; border-top:1px solid rgba(255,255,255,0.06);">
                        <?php echo sanitize($booking['car_description']); ?>
                    </p>
                </div>
                <?php endif; ?>
            </div>

            <!-- Trip & Booking Details -->
            <div class="confirmation-details">
                <div class="detail-row">
                    <span class="label"><i class="fas fa-calendar-alt text-gold" style="margin-right:6px;"></i> Pickup Date</span>
                    <span class="value"><?php echo date('D, M j, Y', strtotime($booking['pickup_date'])); ?></span>
                </div>
                <div class="detail-row">
                    <span class="label"><i class="fas fa-calendar-check text-gold" style="margin-right:6px;"></i> Return Date</span>
                    <span class="value"><?php echo date('D, M j, Y', strtotime($booking['return_date'])); ?></span>
                </div>
                <div class="detail-row">
                    <span class="label"><i class="fas fa-clock text-gold" style="margin-right:6px;"></i> Duration</span>
                    <span class="value"><?php echo $booking['total_days']; ?> day<?php echo $booking['total_days'] > 1 ? 's' : ''; ?></span>
                </div>
                <div class="detail-row">
                    <span class="label"><i class="fas fa-map-marker-alt text-gold" style="margin-right:6px;"></i> Pickup City</span>
                    <span class="value"><?php echo sanitize($booking['pickup_city']); ?></span>
                </div>
                <div class="detail-row">
                    <span class="label"><i class="fas fa-id-card text-gold" style="margin-right:6px;"></i> License</span>
                    <span class="value"><?php echo sanitize($booking['license_number']); ?></span>
                </div>
                <div class="detail-row">
                    <span class="label"><i class="fas fa-info-circle text-gold" style="margin-right:6px;"></i> Status</span>
                    <span class="badge <?php echo getStatusBadgeClass($booking['status']); ?>"><?php echo ucfirst($booking['status']); ?></span>
                </div>
                <?php if ($booking['card_last_four']): ?>
                <div class="detail-row">
                    <span class="label"><i class="fas fa-credit-card text-gold" style="margin-right:6px;"></i> Payment</span>
                    <span class="value">•••• <?php echo $booking['card_last_four']; ?></span>
                </div>
                <?php endif; ?>
            </div>

            <!-- Payment Summary -->
            <div style="background:var(--black-surface); border:1px solid rgba(255,255,255,0.06); border-radius:var(--radius); padding:20px 24px; margin-top:20px; text-align:left;">
                <div style="display:flex; justify-content:space-between; margin-bottom:8px;">
                    <span style="color:var(--gray); font-size:0.9rem;">Daily Rate</span>
                    <span style="color:var(--white-muted);"><?php echo formatCurrency($booking['price_per_day']); ?></span>
                </div>
                <div style="display:flex; justify-content:space-between; margin-bottom:8px;">
                    <span style="color:var(--gray); font-size:0.9rem;">Duration</span>
                    <span style="color:var(--white-muted);"><?php echo $booking['total_days']; ?> day<?php echo $booking['total_days'] > 1 ? 's' : ''; ?></span>
                </div>
                <div style="display:flex; justify-content:space-between; margin-bottom:8px;">
                    <span style="color:var(--gray); font-size:0.9rem;">Insurance & GST</span>
                    <span style="color:var(--success);">Included</span>
                </div>
            </div>

            <div class="confirmation-total">
                <span>Total Paid</span>
                <span class="value"><?php echo formatCurrency($booking['total_amount']); ?></span>
            </div>

            <!-- Email Confirmation Notice -->
            <div style="background:rgba(46,204,113,0.08); border:1px solid rgba(46,204,113,0.2); border-radius:8px; padding:12px 20px; margin-top:20px; text-align:center;">
                <i class="fas fa-envelope" style="color:var(--success); margin-right:6px;"></i>
                <span style="color:var(--success); font-size:0.9rem;">A confirmation email and payment receipt have been sent to your registered email address.</span>
            </div>

            <!-- Delivery Notice -->
            <div style="background:rgba(212,175,55,0.06); border:1px solid rgba(212,175,55,0.15); border-radius:8px; padding:12px 20px; margin-top:12px; text-align:center;">
                <i class="fas fa-truck" style="color:var(--gold); margin-right:6px;"></i>
                <span style="color:var(--gold); font-size:0.9rem;">Your car will be delivered to your doorstep on <?php echo date('D, M j, Y', strtotime($booking['pickup_date'])); ?>.</span>
            </div>

            <div style="display:flex; gap:16px; justify-content:center; flex-wrap:wrap; margin-top:32px;">
                <a href="my-bookings.php" class="btn btn-primary"><i class="fas fa-list"></i> My Bookings</a>
                <?php if (in_array($booking['status'], ['pending', 'approved'])): ?>
                    <button type="button" class="btn btn-danger" onclick="document.getElementById('cancelModal').classList.add('active');">
                        <i class="fas fa-times-circle"></i> Cancel Booking
                    </button>
                <?php endif; ?>
                <a href="cars.php" class="btn btn-outline"><i class="fas fa-car"></i> Book Another</a>
            </div>
        </div>
    </div>
</section>

<!-- Cancel Booking Modal -->
<?php if (in_array($booking['status'], ['pending', 'approved'])): ?>
<div class="cancel-modal-overlay" id="cancelModal">
    <div class="cancel-modal">
        <h3><i class="fas fa-exclamation-triangle text-gold"></i> Cancel Booking</h3>
        <p class="cancel-subtitle">Please select a reason for cancelling your booking.</p>
        
        <form method="POST" action="cancel-booking.php" id="cancelForm">
            <input type="hidden" name="booking_id" value="<?php echo $booking['id']; ?>">
            
            <label class="cancel-reason-option" onclick="selectReason(this)">
                <input type="radio" name="cancel_reason" value="Change of travel plans" required> Change of travel plans
            </label>
            <label class="cancel-reason-option" onclick="selectReason(this)">
                <input type="radio" name="cancel_reason" value="Found a better price"> Found a better price
            </label>
            <label class="cancel-reason-option" onclick="selectReason(this)">
                <input type="radio" name="cancel_reason" value="Booking made by mistake"> Booking made by mistake
            </label>
            <label class="cancel-reason-option" onclick="selectReason(this)">
                <input type="radio" name="cancel_reason" value="Vehicle not needed anymore"> Vehicle not needed anymore
            </label>
            <label class="cancel-reason-option" onclick="selectReason(this)">
                <input type="radio" name="cancel_reason" value="Delay in schedule"> Delay in schedule
            </label>
            <label class="cancel-reason-option" onclick="selectReason(this)">
                <input type="radio" name="cancel_reason" value="Unable to provide required documents"> Unable to provide required documents
            </label>
            <label class="cancel-reason-option" onclick="selectReason(this)">
                <input type="radio" name="cancel_reason" value="Other (Specify)" id="otherRadio"> Other (Specify)
            </label>
            <textarea class="cancel-other-text" name="cancel_reason_other" id="otherText" placeholder="Please describe your reason..."></textarea>
            
            <div class="cancel-modal-actions">
                <button type="button" class="btn btn-outline" onclick="document.getElementById('cancelModal').classList.remove('active');">
                    <i class="fas fa-arrow-left"></i> Go Back
                </button>
                <button type="submit" class="btn btn-danger">
                    <i class="fas fa-times-circle"></i> Confirm Cancel
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function selectReason(el) {
    // Remove selected class from all options
    document.querySelectorAll('.cancel-reason-option').forEach(opt => opt.classList.remove('selected'));
    el.classList.add('selected');
    
    // Show/hide "Other" text field
    const otherText = document.getElementById('otherText');
    const isOther = el.querySelector('input').value === 'Other (Specify)';
    otherText.style.display = isOther ? 'block' : 'none';
    if (isOther) otherText.focus();
}

// Close modal on overlay click (outside the card)
document.getElementById('cancelModal').addEventListener('click', function(e) {
    if (e.target === this) this.classList.remove('active');
});
</script>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>
