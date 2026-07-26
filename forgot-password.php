<?php
/**
 * ============================================================
 * LuxeDrive — Admin Forgot Password
 * ============================================================
 * 
 * Multi-step forgot password flow:
 *  Step 1: Enter registered admin email
 *  Step 2: System generates a temporary password, emails it, stores hash
 *  Step 3: Admin logs in with temp password
 *  Step 4: Force password change on next login
 *  
 * Temp password expires in 30 minutes.
 * ============================================================
 */

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/db.php';

$step = 'email'; // email, sent, error
$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize($_POST['email'] ?? '');
    
    if (empty($email)) {
        $step = 'email';
        $message = 'Please enter your registered email address.';
        $messageType = 'error';
    } else {
        // Find admin by email
        $stmt = $pdo->prepare("SELECT * FROM admin WHERE email = ?");
        $stmt->execute([$email]);
        $admin = $stmt->fetch();
        
        if ($admin) {
            // Generate a random temporary password (8 chars, alphanumeric)
            $tempPassword = substr(str_shuffle('ABCDEFGHJKLMNPQRSTUVWXYZabcdefghjkmnpqrstuvwxyz23456789'), 0, 8);
            $tempPasswordHash = password_hash($tempPassword, PASSWORD_DEFAULT);
            $expiresAt = date('Y-m-d H:i:s', strtotime('+30 minutes'));
            
            // Store temp password hash and expiry in database
            $stmt = $pdo->prepare(
                "UPDATE admin SET temp_password = ?, temp_password_expiry = ?, force_password_change = 1 WHERE id = ?"
            );
            $stmt->execute([$tempPasswordHash, $expiresAt, $admin['id']]);
            
            // Build and send email with temp password
            $subject = "Password Reset — " . SITE_NAME . " Admin";
            $htmlBody = buildEmailTemplate('Password Reset — ' . SITE_NAME, '
                <div style="text-align:center; margin-bottom:28px;">
                    <div style="width:64px; height:64px; background:rgba(212,175,55,0.15); border-radius:50%; display:inline-flex; align-items:center; justify-content:center; font-size:32px;">🔐</div>
                    <h2 style="margin:16px 0 4px; font-size:22px; color:#ffffff;">Password Reset Request</h2>
                    <p style="margin:0; color:#888; font-size:14px;">You requested a password reset for your admin account.</p>
                </div>
                <table width="100%" cellpadding="0" cellspacing="0" style="background:#1a1a1a; border-radius:10px; margin-bottom:20px;">
                    <tr>
                        <td style="padding:20px; text-align:center;">
                            <span style="color:#888; font-size:12px; text-transform:uppercase; letter-spacing:2px;">Your Temporary Password</span><br>
                            <span style="color:#d4af37; font-weight:bold; font-size:28px; letter-spacing:4px; font-family:monospace;">' . $tempPassword . '</span>
                        </td>
                    </tr>
                </table>
                <div style="background:rgba(231,76,60,0.1); border:1px solid rgba(231,76,60,0.3); border-radius:8px; padding:12px 16px; margin-bottom:20px;">
                    <p style="margin:0; color:#e74c3c; font-size:13px;">⚠️ This password expires in <strong>30 minutes</strong>. After that, you will need to request a new one.</p>
                </div>
                <p style="color:#888; font-size:13px; text-align:center;">
                    Use this temporary password to log in, then you will be prompted to set a new permanent password.
                </p>
                <table width="100%" cellpadding="0" cellspacing="0">
                    <tr><td align="center" style="padding-top:16px;">
                        <a href="' . SITE_URL . '/admin/login.php" style="display:inline-block; padding:12px 32px; background:linear-gradient(135deg, #d4af37, #b8962e); color:#000; text-decoration:none; font-weight:bold; border-radius:8px;">GO TO ADMIN LOGIN</a>
                    </td></tr>
                </table>
            ');
            
            sendEmail($email, $admin['full_name'], $subject, $htmlBody, 'registration', $admin['id'], $pdo);
            
            // Log the activity
            logActivity($pdo, 'password_reset', 'Admin password reset requested for: ' . $admin['username'], 'admin', $admin['id']);
            
            $step = 'sent';
            $message = 'A temporary password has been sent to your email address. It expires in 30 minutes.';
            $messageType = 'success';
        } else {
            $step = 'email';
            $message = 'No admin account found with that email address.';
            $messageType = 'error';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password — <?php echo SITE_NAME; ?> Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Inter:wght@300;400;500;600;700&family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="auth-wrapper">
        <div class="auth-card">
            <div class="text-center mb-4">
                <i class="fas fa-key" style="font-size:3rem; color:var(--gold); margin-bottom:16px;"></i>
            </div>

            <?php if ($step === 'email'): ?>
                <!-- ══════════ Step 1: Enter Email ══════════ -->
                <h2>Forgot Password</h2>
                <p class="auth-subtitle">Enter your registered admin email to receive a temporary password.</p>

                <?php if ($message && $messageType === 'error'): ?>
                    <div class="flash-message flash-error" style="position:static; margin-bottom:20px; max-width:100%;">
                        <i class="fas fa-exclamation-circle"></i> <?php echo $message; ?>
                    </div>
                <?php endif; ?>

                <form method="POST">
                    <div class="form-group">
                        <input type="email" name="email" id="forgotEmail" placeholder=" " required autofocus>
                        <label for="forgotEmail">Admin Email Address</label>
                    </div>
                    <button type="submit" class="btn btn-primary btn-block" style="margin-top:8px;">
                        <i class="fas fa-paper-plane"></i> Send Temporary Password
                    </button>
                </form>

            <?php elseif ($step === 'sent'): ?>
                <!-- ══════════ Step 2: Email Sent Confirmation ══════════ -->
                <h2>Email Sent!</h2>
                <p class="auth-subtitle">Check your inbox for the temporary password.</p>

                <div class="flash-message flash-success" style="position:static; margin-bottom:20px; max-width:100%;">
                    <i class="fas fa-check-circle"></i> <?php echo $message; ?>
                </div>

                <div style="background:var(--black-surface); border-radius:var(--radius); padding:20px; margin-bottom:20px;">
                    <h4 style="font-size:0.9rem; color:var(--gold); margin-bottom:12px;"><i class="fas fa-list-ol"></i> Next Steps:</h4>
                    <ol style="color:var(--white-muted); font-size:0.88rem; padding-left:20px; line-height:2;">
                        <li>Check your email for the temporary password</li>
                        <li>Go to Admin Login and enter your temporary password</li>
                        <li>You'll be prompted to set a new permanent password</li>
                    </ol>
                </div>

                <div style="text-align:center; padding:12px; background:rgba(231,76,60,0.08); border-radius:8px; margin-bottom:20px;">
                    <i class="fas fa-clock" style="color:var(--danger);"></i>
                    <span style="color:var(--danger); font-size:0.85rem; margin-left:6px;">Temporary password expires in 30 minutes</span>
                </div>

                <a href="login.php" class="btn btn-primary btn-block">
                    <i class="fas fa-sign-in-alt"></i> Go to Admin Login
                </a>
            <?php endif; ?>

            <div class="text-center" style="margin-top:20px;">
                <a href="login.php" style="color:var(--gray); font-size:0.9rem;">
                    <i class="fas fa-arrow-left"></i> Back to Login
                </a>
            </div>
        </div>
    </div>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
    <script src="../assets/js/main.js"></script>
</body>
</html>
