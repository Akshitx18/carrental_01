<?php
$pageTitle = 'Manage Bookings';
require_once 'admin-header.php';

// Handle status update
if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $action = $_GET['action'];
    $validActions = ['approved' => 'approved', 'completed' => 'completed', 'cancelled' => 'cancelled'];
    if (isset($validActions[$action])) {
        $stmt = $pdo->prepare("UPDATE bookings SET status = ? WHERE id = ?");
        $stmt->execute([$validActions[$action], $id]);

        // ── Send cancellation email when admin cancels a booking ──
        // Notifies the customer via email with booking details and refund info
        if ($action === 'cancelled') {
            sendBookingCancelledEmail($id, $pdo);
        }

        setFlash('success', 'Booking status updated to ' . $action . '.');
        header('Location: bookings.php');
        exit;
    }
}

// Filter
$statusFilter = isset($_GET['status']) ? sanitize($_GET['status']) : '';
$sql = "SELECT b.*, u.full_name, u.email, c.name AS car_name, c.brand FROM bookings b JOIN users u ON b.user_id = u.id JOIN cars c ON b.car_id = c.id";
$params = [];
if ($statusFilter) {
    $sql .= " WHERE b.status = ?";
    $params[] = $statusFilter;
}
$sql .= " ORDER BY b.created_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$bookings = $stmt->fetchAll();
?>

<?php $flash = getFlash('success'); if ($flash): ?>
<div class="flash-message flash-success" style="position:static; margin-bottom:20px; max-width:100%;">
    <i class="fas fa-check-circle"></i> <?php echo $flash; ?>
</div>
<?php endif; ?>

<div class="admin-header">
    <h1>Manage Bookings</h1>
    <div style="display:flex; gap:8px;">
        <a href="bookings.php" class="btn btn-sm <?php echo !$statusFilter ? 'btn-primary' : 'btn-outline'; ?>">All</a>
        <a href="bookings.php?status=pending" class="btn btn-sm <?php echo $statusFilter === 'pending' ? 'btn-primary' : 'btn-outline'; ?>">Pending</a>
        <a href="bookings.php?status=approved" class="btn btn-sm <?php echo $statusFilter === 'approved' ? 'btn-primary' : 'btn-outline'; ?>">Approved</a>
        <a href="bookings.php?status=completed" class="btn btn-sm <?php echo $statusFilter === 'completed' ? 'btn-primary' : 'btn-outline'; ?>">Completed</a>
        <a href="bookings.php?status=cancelled" class="btn btn-sm <?php echo $statusFilter === 'cancelled' ? 'btn-primary' : 'btn-outline'; ?>">Cancelled</a>
    </div>
</div>

<div class="table-wrapper">
    <table class="data-table">
        <thead>
            <tr>
                <th>#</th>
                <th>Customer</th>
                <th>Car</th>
                <th>Dates</th>
                <th>Days</th>
                <th>Amount</th>
                <th>City</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($bookings as $b): ?>
            <tr>
                <td style="color:var(--gray);"><?php echo $b['id']; ?></td>
                <td>
                    <div style="font-weight:500; color:var(--white);"><?php echo sanitize($b['full_name']); ?></div>
                    <div style="font-size:0.78rem; color:var(--gray);"><?php echo sanitize($b['email']); ?></div>
                </td>
                <td>
                    <div style="font-weight:500;"><?php echo sanitize($b['car_name']); ?></div>
                    <div style="font-size:0.78rem; color:var(--gray);"><?php echo sanitize($b['brand']); ?></div>
                </td>
                <td style="white-space:nowrap; font-size:0.85rem;"><?php echo date('M j', strtotime($b['pickup_date'])); ?> – <?php echo date('M j, Y', strtotime($b['return_date'])); ?></td>
                <td><?php echo $b['total_days']; ?></td>
                <td style="font-weight:600; color:var(--gold);"><?php echo formatCurrency($b['total_amount']); ?></td>
                <td style="font-size:0.85rem;"><?php echo sanitize($b['pickup_city']); ?></td>
                <td><span class="badge <?php echo getStatusBadgeClass($b['status']); ?>"><?php echo ucfirst($b['status']); ?></span></td>
                <td>
                    <div style="display:flex; gap:6px; flex-wrap:wrap;">
                        <?php if ($b['status'] === 'pending'): ?>
                            <a href="bookings.php?action=approved&id=<?php echo $b['id']; ?>" class="btn btn-sm btn-success" style="font-size:0.75rem;" onclick="return confirm('Approve?')">Approve</a>
                            <a href="bookings.php?action=cancelled&id=<?php echo $b['id']; ?>" class="btn btn-sm btn-danger" style="font-size:0.75rem;" onclick="return confirm('Cancel?')">Cancel</a>
                        <?php elseif ($b['status'] === 'approved'): ?>
                            <a href="bookings.php?action=completed&id=<?php echo $b['id']; ?>" class="btn btn-sm btn-outline" style="font-size:0.75rem;" onclick="return confirm('Mark completed?')">Complete</a>
                        <?php else: ?>
                            <span style="color:var(--gray); font-size:0.8rem;">—</span>
                        <?php endif; ?>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php if (empty($bookings)): ?>
            <tr><td colspan="9" style="text-align:center; padding:30px; color:var(--gray);">No bookings found.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php require_once 'admin-footer.php'; ?>
