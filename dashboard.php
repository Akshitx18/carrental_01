<?php
require_once 'includes/db.php';
require_once 'includes/auth.php';
requireLogin();

$userId = getCurrentUserId();

// Stats
$totalBookings = $pdo->prepare("SELECT COUNT(*) FROM bookings WHERE user_id = ?");
$totalBookings->execute([$userId]);
$totalBookings = $totalBookings->fetchColumn();

$activeBookings = $pdo->prepare("SELECT COUNT(*) FROM bookings WHERE user_id = ? AND status = 'approved'");
$activeBookings->execute([$userId]);
$activeBookings = $activeBookings->fetchColumn();

$completedBookings = $pdo->prepare("SELECT COUNT(*) FROM bookings WHERE user_id = ? AND status = 'completed'");
$completedBookings->execute([$userId]);
$completedBookings = $completedBookings->fetchColumn();

$totalSpent = $pdo->prepare("SELECT COALESCE(SUM(amount), 0) FROM payments WHERE user_id = ? AND status = 'completed'");
$totalSpent->execute([$userId]);
$totalSpent = $totalSpent->fetchColumn();

// Recent bookings
$stmt = $pdo->prepare("SELECT b.*, c.name AS car_name, c.brand, c.image 
    FROM bookings b JOIN cars c ON b.car_id = c.id 
    WHERE b.user_id = ? ORDER BY b.created_at DESC LIMIT 5");
$stmt->execute([$userId]);
$recentBookings = $stmt->fetchAll();

$pageTitle = 'Dashboard';
require_once 'includes/header.php';
?>

<section class="page-wrapper">
    <div class="page-header">
        <div class="container">
            <h1>Welcome, <span class="text-gold"><?php echo getCurrentUserName(); ?></span></h1>
            <p>Manage your bookings and explore your rental history.</p>
        </div>
    </div>

    <div class="container" style="padding-bottom:80px;">
        <!-- Stats Cards -->
        <div class="dash-stats">
            <div class="dash-stat-card">
                <div class="stat-icon gold"><i class="fas fa-calendar-alt"></i></div>
                <h3><?php echo $totalBookings; ?></h3>
                <p>Total Bookings</p>
            </div>
            <div class="dash-stat-card">
                <div class="stat-icon green"><i class="fas fa-check-circle"></i></div>
                <h3><?php echo $activeBookings; ?></h3>
                <p>Active Bookings</p>
            </div>
            <div class="dash-stat-card">
                <div class="stat-icon blue"><i class="fas fa-flag-checkered"></i></div>
                <h3><?php echo $completedBookings; ?></h3>
                <p>Completed</p>
            </div>
            <div class="dash-stat-card">
                <div class="stat-icon red"><i class="fas fa-wallet"></i></div>
                <h3><?php echo formatCurrency($totalSpent); ?></h3>
                <p>Total Spent</p>
            </div>
        </div>

        <!-- Quick Actions -->
        <div style="display:flex; gap:16px; margin-bottom:40px; flex-wrap:wrap;">
            <a href="cars.php" class="btn btn-primary"><i class="fas fa-car"></i> Book a Car</a>
            <a href="my-bookings.php" class="btn btn-outline"><i class="fas fa-list"></i> All Bookings</a>
        </div>

        <!-- Recent Bookings -->
        <h2 style="font-family:var(--font-heading); font-size:1.5rem; margin-bottom:20px;">Recent Bookings</h2>

        <?php if (empty($recentBookings)): ?>
            <div style="background:var(--black-card); border:1px solid rgba(255,255,255,0.06); border-radius:var(--radius); padding:40px; text-align:center;">
                <i class="fas fa-car-side" style="font-size:2rem; color:var(--gray); margin-bottom:16px;"></i>
                <p style="color:var(--gray);">No bookings yet. <a href="cars.php">Browse our fleet</a> to get started!</p>
            </div>
        <?php else: ?>
            <div class="table-wrapper">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Car</th>
                            <th>Dates</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recentBookings as $b): ?>
                        <tr>
                            <td>
                                <div style="display:flex; align-items:center; gap:12px;">
                                    <img src="<?php echo getCarImage($b['image']); ?>" alt="" style="width:60px; height:40px; object-fit:cover; border-radius:6px;">
                                    <div>
                                        <div style="font-weight:600; color:var(--white);"><?php echo sanitize($b['car_name']); ?></div>
                                        <div style="font-size:0.8rem; color:var(--gray);"><?php echo sanitize($b['brand']); ?></div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div style="font-size:0.85rem;"><?php echo date('M j', strtotime($b['pickup_date'])); ?> – <?php echo date('M j, Y', strtotime($b['return_date'])); ?></div>
                                <div style="font-size:0.8rem; color:var(--gray);"><?php echo $b['total_days']; ?> days</div>
                            </td>
                            <td style="font-weight:600; color:var(--gold);"><?php echo formatCurrency($b['total_amount']); ?></td>
                            <td><span class="badge <?php echo getStatusBadgeClass($b['status']); ?>"><?php echo ucfirst($b['status']); ?></span></td>
                            <td>
                                <?php if ($b['status'] === 'pending'): ?>
                                    <a href="payment.php?booking_id=<?php echo $b['id']; ?>" class="btn btn-primary btn-sm">Pay Now</a>
                                <?php else: ?>
                                    <a href="booking-confirmation.php?booking_id=<?php echo $b['id']; ?>" class="btn-card" style="font-size:0.8rem;">View</a>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
