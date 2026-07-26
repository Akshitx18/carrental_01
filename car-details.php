<?php
require_once 'includes/db.php';

// Get car
$carId = intval($_GET['id'] ?? 0);
if (!$carId) { header('Location: cars.php'); exit; }

$stmt = $pdo->prepare("SELECT * FROM cars WHERE id = ? AND status = 'active'");
$stmt->execute([$carId]);
$car = $stmt->fetch();

if (!$car) {
    header('Location: cars.php');
    exit;
}

$pageTitle = $car['name'];
require_once 'includes/header.php';
?>

<!-- Car Detail Hero -->
<div class="car-detail-hero">
    <img src="<?php echo getCarImageByName($car['brand'], $car['name'], $car['image']); ?>" alt="<?php echo sanitize($car['name']); ?>" onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?w=800&h=500&fit=crop&auto=format';">
    <div class="car-detail-hero-content">
        <div class="container">
            <div class="brand-label"><?php echo sanitize($car['brand']); ?></div>
            <h1><?php echo sanitize($car['name']); ?></h1>
            <div style="display:flex; gap:20px; flex-wrap:wrap; margin-top:12px;">
                <span class="car-card-spec" style="color:var(--white-muted);"><i class="fas fa-car" style="color:var(--gold);"></i> <?php echo ucfirst($car['car_type']); ?></span>
                <span class="car-card-spec" style="color:var(--white-muted);"><i class="fas fa-calendar" style="color:var(--gold);"></i> <?php echo $car['model_year']; ?></span>
                <span class="badge badge-success" style="font-size:0.8rem;"><?php echo $car['is_available'] ? 'Available' : 'Booked'; ?></span>
            </div>
        </div>
    </div>
</div>

<!-- Car Detail Body -->
<div class="car-detail-body">
    <div class="container">
        <div class="car-detail-grid">
            <!-- Left: Details -->
            <div>
                <!-- Specs Grid -->
                <div class="car-specs-grid">
                    <div class="spec-item reveal">
                        <i class="fas fa-car"></i>
                        <h4>Type</h4>
                        <p><?php echo ucfirst($car['car_type']); ?></p>
                    </div>
                    <div class="spec-item reveal">
                        <i class="fas fa-users"></i>
                        <h4>Seats</h4>
                        <p><?php echo $car['seats']; ?> Passengers</p>
                    </div>
                    <div class="spec-item reveal">
                        <i class="fas fa-gas-pump"></i>
                        <h4>Fuel</h4>
                        <p><?php echo ucfirst($car['fuel_type']); ?></p>
                    </div>
                    <div class="spec-item reveal">
                        <i class="fas fa-cog"></i>
                        <h4>Transmission</h4>
                        <p><?php echo ucfirst($car['transmission']); ?></p>
                    </div>
                    <div class="spec-item reveal">
                        <i class="fas fa-calendar-alt"></i>
                        <h4>Model Year</h4>
                        <p><?php echo $car['model_year']; ?></p>
                    </div>
                    <div class="spec-item reveal">
                        <i class="fas fa-tag"></i>
                        <h4>Daily Rate</h4>
                        <p><?php echo formatCurrency($car['price_per_day']); ?></p>
                    </div>
                </div>

                <!-- Description -->
                <div class="reveal" style="margin-top:40px;">
                    <h3 style="font-family:var(--font-heading); font-size:1.5rem; margin-bottom:16px;">About This Vehicle</h3>
                    <p style="color:var(--white-muted); line-height:1.9; font-size:1.05rem;">
                        <?php echo nl2br(sanitize($car['description'])); ?>
                    </p>
                </div>

                <!-- Features -->
                <div class="reveal" style="margin-top:40px;">
                    <h3 style="font-family:var(--font-heading); font-size:1.5rem; margin-bottom:20px;">Included Features</h3>
                    <div style="display:grid; grid-template-columns:1fr 1fr; gap:14px;">
                        <div style="display:flex; align-items:center; gap:10px; color:var(--white-muted);">
                            <i class="fas fa-check-circle" style="color:var(--gold);"></i> Full Insurance Coverage
                        </div>
                        <div style="display:flex; align-items:center; gap:10px; color:var(--white-muted);">
                            <i class="fas fa-check-circle" style="color:var(--gold);"></i> 24/7 Roadside Assistance
                        </div>
                        <div style="display:flex; align-items:center; gap:10px; color:var(--white-muted);">
                            <i class="fas fa-check-circle" style="color:var(--gold);"></i> GPS Navigation
                        </div>
                        <div style="display:flex; align-items:center; gap:10px; color:var(--white-muted);">
                            <i class="fas fa-check-circle" style="color:var(--gold);"></i> Free Cancellation (24h)
                        </div>
                        <div style="display:flex; align-items:center; gap:10px; color:var(--white-muted);">
                            <i class="fas fa-check-circle" style="color:var(--gold);"></i> Doorstep Delivery
                        </div>
                        <div style="display:flex; align-items:center; gap:10px; color:var(--white-muted);">
                            <i class="fas fa-check-circle" style="color:var(--gold);"></i> Sanitized Vehicle
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right: Booking Sidebar -->
            <div class="booking-sidebar reveal">
                <h3><i class="fas fa-calendar-check text-gold"></i> Book This Car</h3>
                <div class="booking-price-tag">
                    <?php echo formatCurrency($car['price_per_day']); ?> <small>/ day</small>
                </div>
                <p style="color:var(--gray); font-size:0.9rem; margin-bottom:28px;">Inclusive of insurance & GST</p>

                <?php if ($car['is_available']): ?>
                    <?php if (isLoggedIn()): ?>
                        <a href="book-car.php?car_id=<?php echo $car['id']; ?>" class="btn btn-primary btn-block">
                            <i class="fas fa-key"></i> Book Now
                        </a>
                    <?php else: ?>
                        <a href="login.php" class="btn btn-primary btn-block">
                            <i class="fas fa-sign-in-alt"></i> Login to Book
                        </a>
                        <p style="text-align:center; margin-top:12px; font-size:0.85rem; color:var(--gray);">
                            Don't have an account? <a href="register.php">Register</a>
                        </p>
                    <?php endif; ?>
                <?php else: ?>
                    <button class="btn btn-outline btn-block" disabled style="opacity:0.5; cursor:not-allowed;">
                        <i class="fas fa-ban"></i> Currently Unavailable
                    </button>
                <?php endif; ?>

                <div style="margin-top:28px; padding-top:24px; border-top:1px solid rgba(255,255,255,0.06);">
                    <div style="display:flex; align-items:center; gap:10px; margin-bottom:14px;">
                        <i class="fas fa-shield-alt" style="color:var(--success);"></i>
                        <span style="font-size:0.9rem; color:var(--white-muted);">Secure Payment</span>
                    </div>
                    <div style="display:flex; align-items:center; gap:10px; margin-bottom:14px;">
                        <i class="fas fa-undo" style="color:var(--info);"></i>
                        <span style="font-size:0.9rem; color:var(--white-muted);">Free Cancellation</span>
                    </div>
                    <div style="display:flex; align-items:center; gap:10px;">
                        <i class="fas fa-headset" style="color:var(--gold);"></i>
                        <span style="font-size:0.9rem; color:var(--white-muted);">24/7 Support</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
