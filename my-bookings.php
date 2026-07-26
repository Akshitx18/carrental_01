<?php
require_once 'includes/db.php';
require_once 'includes/auth.php';
require_once 'includes/functions.php';
require_once 'includes/config.php';
requireLogin();

$userId = getCurrentUserId();

// Handle cancel booking
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cancel_booking'])) {
    $cancelId = intval($_POST['booking_id']);
    $stmt = $pdo->prepare("UPDATE bookings SET status = 'cancelled' WHERE id = ? AND user_id = ? AND status = 'pending'");
    $stmt->execute([$cancelId, $userId]);
    setFlash('success', 'Booking cancelled successfully.');
    redirect('my-bookings.php');
}

// Get all bookings
$stmt = $pdo->prepare("SELECT b.*, c.name AS car_name, c.brand, c.image 
    FROM bookings b JOIN cars c ON b.car_id = c.id 
    WHERE b.user_id = ? ORDER BY b.created_at DESC");
$stmt->execute([$userId]);
$bookings = $stmt->fetchAll();

$pageTitle = 'My Bookings';
require_once 'includes/header.php';
?>

<section class="page-wrapper">
    <div class="page-header">
        <div class="container">
            <h1>My <span class="text-gold">Bookings</span></h1>
            <p>View and manage all your rental bookings.</p>
        </div>
    </div>

    <div class="container" style="padding-bottom:80px;">
        <?php if (empty($bookings)): ?>
            <div class="confirmation-card" style="border-color:rgba(255,255,255,0.06); margin-top:40px;">
                <div class="confirmation-icon"><i class="fas fa-calendar-times"></i></div>
                <h3 style="font-family:var(--font-heading);">No Bookings Yet</h3>
                <p style="color:var(--gray); margin-bottom:20px;">You haven't made any bookings. Browse our fleet and book your first luxury ride!</p>
                <a href="cars.php" class="btn btn-primary"><i class="fas fa-car"></i> Explore Fleet</a>
            </div>
        <?php else: ?>
            <div class="table-wrapper" style="margin-top:24px;">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Car</th>
                            <th>Pickup</th>
                            <th>Return</th>
                            <th>Days</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Booked On</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($bookings as $i => $b): ?>
                        <tr>
                            <td style="color:var(--gray);"><?php echo $b['id']; ?></td>
                            <td>
                                <div style="display:flex; align-items:center; gap:12px;">
                                    <img src="<?php echo getCarImage($b['image']); ?>" alt="" style="width:56px; height:38px; object-fit:cover; border-radius:6px;">
                                    <div>
                                        <div style="font-weight:600; color:var(--white);"><?php echo sanitize($b['car_name']); ?></div>
                                        <div style="font-size:0.78rem; color:var(--gray);"><?php echo sanitize($b['brand']); ?></div>
                                    </div>
                                </div>
                            </td>
                            <td style="white-space:nowrap;"><?php echo date('M j, Y', strtotime($b['pickup_date'])); ?></td>
                            <td style="white-space:nowrap;"><?php echo date('M j, Y', strtotime($b['return_date'])); ?></td>
                            <td><?php echo $b['total_days']; ?></td>
                            <td style="font-weight:600; color:var(--gold);"><?php echo formatCurrency($b['total_amount']); ?></td>
                            <td><span class="badge <?php echo getStatusBadgeClass($b['status']); ?>"><?php echo ucfirst($b['status']); ?></span></td>
                            <td style="white-space:nowrap; font-size:0.85rem; color:var(--gray);"><?php echo date('M j, Y', strtotime($b['created_at'])); ?></td>
                            <td>
                                <div style="display:flex; gap:8px; align-items:center;">
                                    <?php if ($b['status'] === 'pending'): ?>
                                        <a href="payment.php?booking_id=<?php echo $b['id']; ?>" class="btn btn-primary btn-sm">Pay</a>
                                        <form method="POST" style="display:inline;" onsubmit="return confirm('Cancel this booking?');">
                                            <input type="hidden" name="booking_id" value="<?php echo $b['id']; ?>">
                                            <button type="submit" name="cancel_booking" class="btn btn-danger btn-sm">Cancel</button>
                                        </form>
                                    <?php elseif ($b['status'] === 'approved' || $b['status'] === 'completed'): ?>
                                        <a href="booking-confirmation.php?booking_id=<?php echo $b['id']; ?>" class="btn-card" style="font-size:0.8rem;">View</a>
                                    <?php else: ?>
                                        <span style="color:var(--gray); font-size:0.85rem;">—</span>
                                    <?php endif; ?>
                                </div>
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
