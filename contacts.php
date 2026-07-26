<?php
$pageTitle = 'Contact Messages';
require_once 'admin-header.php';

// Mark as read
if (isset($_GET['read'])) {
    $readId = intval($_GET['read']);
    $pdo->prepare("UPDATE contacts SET is_read = 1 WHERE id = ?")->execute([$readId]);
    header('Location: contacts.php');
    exit;
}

// Delete
if (isset($_GET['delete'])) {
    $deleteId = intval($_GET['delete']);
    $pdo->prepare("DELETE FROM contacts WHERE id = ?")->execute([$deleteId]);
    setFlash('success', 'Message deleted.');
    header('Location: contacts.php');
    exit;
}

$contacts = $pdo->query("SELECT * FROM contacts ORDER BY is_read ASC, created_at DESC")->fetchAll();
?>

<?php $flash = getFlash('success'); if ($flash): ?>
<div class="flash-message flash-success" style="position:static; margin-bottom:20px; max-width:100%;">
    <i class="fas fa-check-circle"></i> <?php echo $flash; ?>
</div>
<?php endif; ?>

<div class="admin-header">
    <h1>Contact Messages</h1>
</div>

<div class="table-wrapper">
    <table class="data-table">
        <thead>
            <tr>
                <th></th>
                <th>Name</th>
                <th>Email</th>
                <th>Subject</th>
                <th>Message</th>
                <th>Received</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($contacts as $c): ?>
            <tr style="<?php echo !$c['is_read'] ? 'background:rgba(212,175,55,0.03); border-left:3px solid var(--gold);' : ''; ?>">
                <td>
                    <?php if (!$c['is_read']): ?>
                        <span style="width:8px; height:8px; background:var(--gold); border-radius:50%; display:inline-block;"></span>
                    <?php endif; ?>
                </td>
                <td style="font-weight:<?php echo !$c['is_read'] ? '600' : '400'; ?>; color:var(--white);"><?php echo sanitize($c['name']); ?></td>
                <td style="font-size:0.88rem;"><?php echo sanitize($c['email']); ?></td>
                <td style="font-size:0.88rem; font-weight:500;"><?php echo sanitize($c['subject']); ?></td>
                <td style="font-size:0.85rem; color:var(--white-muted); max-width:300px;">
                    <?php echo substr(sanitize($c['message']), 0, 80); ?><?php echo strlen($c['message']) > 80 ? '...' : ''; ?>
                </td>
                <td style="font-size:0.85rem; color:var(--gray); white-space:nowrap;"><?php echo timeAgo($c['created_at']); ?></td>
                <td>
                    <div style="display:flex; gap:6px;">
                        <?php if (!$c['is_read']): ?>
                            <a href="contacts.php?read=<?php echo $c['id']; ?>" class="btn btn-sm btn-outline" style="font-size:0.75rem;" title="Mark as read"><i class="fas fa-check"></i></a>
                        <?php endif; ?>
                        <a href="contacts.php?delete=<?php echo $c['id']; ?>" class="btn btn-sm btn-danger" style="font-size:0.75rem;" onclick="return confirm('Delete message?')" title="Delete"><i class="fas fa-trash"></i></a>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php if (empty($contacts)): ?>
            <tr><td colspan="7" style="text-align:center; padding:30px; color:var(--gray);">No messages yet.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php require_once 'admin-footer.php'; ?>
