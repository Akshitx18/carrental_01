<?php
require_once 'includes/db.php';
require_once 'includes/auth.php';
require_once 'includes/functions.php';
requireLogin();

$carId = intval($_GET['car_id'] ?? 0);
if (!$carId) { redirect('cars.php'); }

$stmt = $pdo->prepare("SELECT * FROM cars WHERE id = ? AND status = 'active' AND is_available = 1");
$stmt->execute([$carId]);
$car = $stmt->fetch();

if (!$car) {
    setFlash('error', 'Car not available for booking.');
    redirect('cars.php');
}

$pageTitle = 'Book ' . $car['name'];
require_once 'includes/header.php';

// Handle booking
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pickup_date = sanitize($_POST['pickup_date'] ?? '');
    $return_date = sanitize($_POST['return_date'] ?? '');
    $pickup_city = sanitize($_POST['pickup_city'] ?? '');
    $license_number = sanitize($_POST['license_number'] ?? '');
    $errors = [];

    if (empty($pickup_date)) $errors[] = 'Pickup date is required.';
    if (empty($return_date)) $errors[] = 'Return date is required.';
    if (empty($pickup_city)) $errors[] = 'Pickup city is required.';
    if (empty($license_number)) $errors[] = 'License number is required.';

    if ($pickup_date && $return_date) {
        $pickupTs = strtotime($pickup_date);
        $returnTs = strtotime($return_date);
        $today = strtotime('today');

        if ($pickupTs < $today) $errors[] = 'Pickup date cannot be in the past.';
        if ($returnTs <= $pickupTs) $errors[] = 'Return date must be after pickup date.';

        // ── Check car availability for the requested date range ──
        // Prevents double-bookings by checking if any existing booking
        // overlaps with the requested pickup/return dates
        if (empty($errors) && !isCarAvailableForDates($car['id'], $pickup_date, $return_date, $pdo)) {
            $errors[] = 'Sorry, this car is already booked for the selected dates. Please choose different dates.';
        }
    }

    if (empty($errors)) {
        $total_days = (int)ceil(($returnTs - $pickupTs) / 86400);
        $total_amount = $total_days * $car['price_per_day'];

        $stmt = $pdo->prepare("INSERT INTO bookings (user_id, car_id, pickup_date, return_date, pickup_city, license_number, total_days, total_amount) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            getCurrentUserId(),
            $car['id'],
            $pickup_date,
            $return_date,
            $pickup_city,
            $license_number,
            $total_days,
            $total_amount
        ]);

        $bookingId = $pdo->lastInsertId();

        // ── Log booking creation activity ──
        logActivity(
            $pdo,
            'booking_created',
            'Booked ' . $car['brand'] . ' ' . $car['name'] . ' for ' . $total_days . ' days',
            'user',
            getCurrentUserId(),
            json_encode(['car_id' => $car['id'], 'booking_id' => $bookingId, 'amount' => $total_amount])
        );

        redirect('payment.php?booking_id=' . $bookingId);
    }
}
?>

<section class="page-wrapper">
    <div class="page-header">
        <div class="container">
            <span class="label" style="display:inline-block; color:var(--gold); font-size:0.85rem; font-weight:600; letter-spacing:3px; text-transform:uppercase; margin-bottom:12px;">Booking</span>
            <h1>Book <span class="text-gold"><?php echo sanitize($car['name']); ?></span></h1>
            <p>Complete the form below to reserve your luxury ride.</p>
        </div>
    </div>

    <div class="container">
        <div class="car-detail-grid" style="padding:40px 0 80px;">
            <!-- Booking Form -->
            <div>
                <?php if (!empty($errors)): ?>
                    <div class="flash-message flash-error" style="position:static; margin-bottom:24px; max-width:100%;">
                        <i class="fas fa-exclamation-circle"></i>
                        <?php echo implode('<br>', $errors); ?>
                    </div>
                <?php endif; ?>

                <div class="form-card" style="max-width:100%;">
                    <h3><i class="fas fa-calendar-plus text-gold"></i> Reservation Details</h3>
                    <form method="POST">
                        <div class="form-row">
                            <div class="form-group form-group-static">
                                <label for="pickup_date">Pickup Date</label>
                                <input type="date" name="pickup_date" id="pickup_date" min="<?php echo date('Y-m-d'); ?>" value="<?php echo isset($pickup_date) ? $pickup_date : ''; ?>" required>
                            </div>
                            <div class="form-group form-group-static">
                                <label for="return_date">Return Date</label>
                                <input type="date" name="return_date" id="return_date" min="<?php echo date('Y-m-d', strtotime('+1 day')); ?>" value="<?php echo isset($return_date) ? $return_date : ''; ?>" required>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <input type="text" name="pickup_city" id="pickup_city" placeholder=" " value="<?php echo isset($pickup_city) ? $pickup_city : ''; ?>" required>
                                <label for="pickup_city">Pickup City</label>
                            </div>
                            <div class="form-group">
                                <input type="text" name="license_number" id="license_number" placeholder=" " value="<?php echo isset($license_number) ? $license_number : ''; ?>" required>
                                <label for="license_number">Driving License Number</label>
                            </div>
                        </div>

                        <!-- Cost Calculator -->
                        <div id="costSummary" style="background:var(--black-surface); border:1px solid rgba(212,175,55,0.15); border-radius:var(--radius); padding:24px; margin:8px 0 24px; display:none;">
                            <div style="display:flex; justify-content:space-between; margin-bottom:10px;">
                                <span style="color:var(--gray);">Daily Rate</span>
                                <span><?php echo formatCurrency($car['price_per_day']); ?></span>
                            </div>
                            <div style="display:flex; justify-content:space-between; margin-bottom:10px;">
                                <span style="color:var(--gray);">Number of Days</span>
                                <span id="numDays">0</span>
                            </div>
                            <div style="display:flex; justify-content:space-between; padding-top:14px; border-top:2px solid var(--gold); font-size:1.2rem; font-weight:700;">
                                <span>Total Amount</span>
                                <span id="totalAmount" style="color:var(--gold);"><?php echo CURRENCY_SYMBOL; ?>0.00</span>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary btn-block">
                            <i class="fas fa-arrow-right"></i> Proceed to Payment
                        </button>
                    </form>
                </div>
            </div>

            <!-- Car Summary Sidebar -->
            <div class="booking-sidebar">
                <div style="margin-bottom:20px;">
                    <img src="<?php echo getCarImage($car['image']); ?>" alt="<?php echo sanitize($car['name']); ?>" style="width:100%; height:180px; object-fit:cover; border-radius:var(--radius);">
                </div>
                <div class="car-card-brand"><?php echo sanitize($car['brand']); ?></div>
                <h3 style="font-family:var(--font-heading); margin-bottom:16px;"><?php echo sanitize($car['name']); ?></h3>
                <div style="display:flex; flex-direction:column; gap:10px;">
                    <div style="display:flex; align-items:center; gap:10px; font-size:0.9rem; color:var(--white-muted);">
                        <i class="fas fa-car" style="color:var(--gold); width:18px;"></i> <?php echo ucfirst($car['car_type']); ?>
                    </div>
                    <div style="display:flex; align-items:center; gap:10px; font-size:0.9rem; color:var(--white-muted);">
                        <i class="fas fa-gas-pump" style="color:var(--gold); width:18px;"></i> <?php echo ucfirst($car['fuel_type']); ?>
                    </div>
                    <div style="display:flex; align-items:center; gap:10px; font-size:0.9rem; color:var(--white-muted);">
                        <i class="fas fa-cog" style="color:var(--gold); width:18px;"></i> <?php echo ucfirst($car['transmission']); ?>
                    </div>
                    <div style="display:flex; align-items:center; gap:10px; font-size:0.9rem; color:var(--white-muted);">
                        <i class="fas fa-users" style="color:var(--gold); width:18px;"></i> <?php echo $car['seats']; ?> Seats
                    </div>
                </div>
                <div class="booking-price-tag" style="margin-top:20px;">
                    <?php echo formatCurrency($car['price_per_day']); ?> <small>/ day</small>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
// Dynamic cost calculator
const pickupInput = document.getElementById('pickup_date');
const returnInput = document.getElementById('return_date');
const costSummary = document.getElementById('costSummary');
const numDaysEl = document.getElementById('numDays');
const totalAmountEl = document.getElementById('totalAmount');
const pricePerDay = <?php echo $car['price_per_day']; ?>;

function calculateCost() {
    const pickup = new Date(pickupInput.value);
    const returnDate = new Date(returnInput.value);
    if (pickupInput.value && returnInput.value && returnDate > pickup) {
        const days = Math.ceil((returnDate - pickup) / (1000 * 60 * 60 * 24));
        const total = days * pricePerDay;
        numDaysEl.textContent = days + ' day' + (days > 1 ? 's' : '');
        totalAmountEl.textContent = '<?php echo CURRENCY_SYMBOL; ?>' + total.toLocaleString('en-IN', {minimumFractionDigits: 2});
        costSummary.style.display = 'block';
    } else {
        costSummary.style.display = 'none';
    }
}

pickupInput.addEventListener('change', () => {
    const minReturn = new Date(pickupInput.value);
    minReturn.setDate(minReturn.getDate() + 1);
    returnInput.min = minReturn.toISOString().split('T')[0];
    calculateCost();
});
returnInput.addEventListener('change', calculateCost);
</script>

<?php require_once 'includes/footer.php'; ?>
