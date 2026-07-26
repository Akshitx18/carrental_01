<?php
require_once 'includes/db.php';
require_once 'includes/auth.php';
requireLogin();

$userId = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$userId]);
$user = $stmt->fetch();

$errors = [];
$success = '';

// Handle profile update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $full_name = sanitize($_POST['full_name'] ?? '');
    $phone = sanitize($_POST['phone'] ?? '');
    $city = sanitize($_POST['city'] ?? '');

    if (empty($full_name)) {
        $errors[] = 'Full name is required.';
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare("UPDATE users SET full_name=?, phone=?, city=? WHERE id=?");
        $stmt->execute([$full_name, $phone, $city, $userId]);
        $success = 'Profile updated successfully!';
        // Refresh user data
        $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$userId]);
        $user = $stmt->fetch();
        $_SESSION['user_name'] = $user['full_name'];
    }
}

// Handle password change
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['change_password'])) {
    $currentPassword = $_POST['current_password'] ?? '';
    $newPassword = $_POST['new_password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    if (empty($currentPassword) || empty($newPassword) || empty($confirmPassword)) {
        $errors[] = 'All password fields are required.';
    } elseif (!password_verify($currentPassword, $user['password'])) {
        $errors[] = 'Current password is incorrect.';
    } elseif (strlen($newPassword) < 6) {
        $errors[] = 'New password must be at least 6 characters.';
    } elseif ($newPassword !== $confirmPassword) {
        $errors[] = 'New passwords do not match.';
    }

    if (empty($errors)) {
        $hashed = password_hash($newPassword, PASSWORD_DEFAULT);
        $pdo->prepare("UPDATE users SET password=? WHERE id=?")->execute([$hashed, $userId]);
        $success = 'Password changed successfully!';
    }
}

$pageTitle = 'My Profile';
require_once 'includes/header.php';
?>

<div class="page-wrapper">
    <div class="container">
        <div class="page-header">
            <h1>My Profile</h1>
            <p>Manage your account settings and personal information</p>
        </div>

        <?php if (!empty($errors)): ?>
            <div class="flash-message flash-error" style="position:static; margin-bottom:24px; max-width:100%;">
                <i class="fas fa-exclamation-circle"></i>
                <?php echo implode('<br>', $errors); ?>
            </div>
        <?php endif; ?>
        <?php if ($success): ?>
            <div class="flash-message flash-success" style="position:static; margin-bottom:24px; max-width:100%;">
                <i class="fas fa-check-circle"></i> <?php echo $success; ?>
            </div>
        <?php endif; ?>

        <div class="profile-grid">
            <!-- Profile Card -->
            <div class="profile-card">
                <div class="profile-avatar">
                    <?php echo strtoupper(substr($user['full_name'], 0, 1)); ?>
                </div>
                <h2><?php echo sanitize($user['full_name']); ?></h2>
                <p class="profile-email"><?php echo sanitize($user['email']); ?></p>
                <p class="profile-since">
                    <i class="fas fa-calendar-alt"></i> Member since <?php echo date('M Y', strtotime($user['created_at'])); ?>
                </p>
            </div>

            <!-- Edit Forms -->
            <div class="profile-details">
                <h3><i class="fas fa-user-edit text-gold"></i> Account Settings</h3>

                <!-- Personal Info Section -->
                <div class="profile-section">
                    <h4><i class="fas fa-id-card"></i> Personal Information</h4>
                    <form method="POST">
                        <div class="form-row">
                            <div class="form-group form-group-static">
                                <label>Full Name *</label>
                                <input type="text" name="full_name" value="<?php echo sanitize($user['full_name']); ?>" required>
                            </div>
                            <div class="form-group form-group-static">
                                <label>Email Address</label>
                                <input type="email" value="<?php echo sanitize($user['email']); ?>" disabled style="opacity:0.6; cursor:not-allowed;">
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group form-group-static">
                                <label>Phone Number</label>
                                <input type="text" name="phone" value="<?php echo sanitize($user['phone'] ?? ''); ?>" placeholder="Enter your phone number">
                            </div>
                            <div class="form-group form-group-static">
                                <label>City</label>
                                <input type="text" name="city" value="<?php echo sanitize($user['city'] ?? ''); ?>" placeholder="Enter your city">
                            </div>
                        </div>
                        <button type="submit" name="update_profile" class="btn btn-primary"><i class="fas fa-save"></i> Save Changes</button>
                    </form>
                </div>

                <!-- Change Password Section -->
                <div class="profile-section">
                    <h4><i class="fas fa-lock"></i> Change Password</h4>
                    <form method="POST">
                        <div class="form-group form-group-static">
                            <label>Current Password *</label>
                            <input type="password" name="current_password" required placeholder="Enter current password">
                        </div>
                        <div class="form-row">
                            <div class="form-group form-group-static">
                                <label>New Password *</label>
                                <input type="password" name="new_password" required placeholder="Min 6 characters">
                            </div>
                            <div class="form-group form-group-static">
                                <label>Confirm New Password *</label>
                                <input type="password" name="confirm_password" required placeholder="Re-enter new password">
                            </div>
                        </div>
                        <button type="submit" name="change_password" class="btn btn-outline"><i class="fas fa-key"></i> Change Password</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
