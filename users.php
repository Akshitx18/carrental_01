<?php
$pageTitle = 'Manage Users';
require_once 'admin-header.php';

// Handle status toggle
if (isset($_GET['toggle']) && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $newStatus = $_GET['toggle'] === 'activate' ? 'active' : 'inactive';
    $stmt = $pdo->prepare("UPDATE users SET status = ? WHERE id = ?");
    $stmt->execute([$newStatus, $id]);
    setFlash('success', 'User status updated.');
    header('Location: users.php');
    exit;
}

$users = $pdo->query("SELECT u.*, (SELECT COUNT(*) FROM bookings WHERE user_id = u.id) as booking_count FROM users u ORDER BY u.created_at DESC")->fetchAll();
?>

<?php $flash = getFlash('success'); if ($flash): ?>
<div class="flash-message flash-success" style="position:static; margin-bottom:20px; max-width:100%;">
    <i class="fas fa-check-circle"></i> <?php echo $flash; ?>
</div>
<?php endif; ?>

<div class="admin-header">
    <h1>Manage Users</h1>
    <span class="badge badge-primary" style="font-size:0.9rem;"><?php echo count($users); ?> Users</span>
</div>

<div class="table-wrapper">
    <table class="data-table">
        <thead>
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>City</th>
                <th>Bookings</th>
                <th>Status</th>
                <th>Registered</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($users as $u): ?>
            <tr>
                <td style="color:var(--gray);"><?php echo $u['id']; ?></td>
                <td style="font-weight:500; color:var(--white);"><?php echo sanitize($u['full_name']); ?></td>
                <td style="font-size:0.88rem;"><?php echo sanitize($u['email']); ?></td>
                <td style="font-size:0.88rem;"><?php echo sanitize($u['phone']); ?></td>
                <td style="font-size:0.88rem;"><?php echo $u['city'] ? sanitize($u['city']) : '—'; ?></td>
                <td style="text-align:center;"><span class="badge badge-primary"><?php echo $u['booking_count']; ?></span></td>
                <td><span class="badge <?php echo $u['status'] === 'active' ? 'badge-success' : 'badge-danger'; ?>"><?php echo ucfirst($u['status']); ?></span></td>
                <td style="font-size:0.85rem; color:var(--gray); white-space:nowrap;"><?php echo date('M j, Y', strtotime($u['created_at'])); ?></td>
                <td>
                    <?php if ($u['status'] === 'active'): ?>
                        <a href="users.php?toggle=deactivate&id=<?php echo $u['id']; ?>" class="btn btn-sm btn-danger" style="font-size:0.75rem;" onclick="return confirm('Deactivate user?')">Deactivate</a>
                    <?php else: ?>
                        <a href="users.php?toggle=activate&id=<?php echo $u['id']; ?>" class="btn btn-sm btn-success" style="font-size:0.75rem;" onclick="return confirm('Activate user?')">Activate</a>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php if (empty($users)): ?>
            <tr><td colspan="9" style="text-align:center; padding:30px; color:var(--gray);">No users registered yet.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php require_once 'admin-footer.php'; ?>
