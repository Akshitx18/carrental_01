<?php
/**
 * ============================================================
 * LuxeDrive — User Registration Page
 * ============================================================
 * 
 * Handles new user account creation with:
 *  - Form validation (name, email, phone, password, license, city)
 *  - ALL fields are MANDATORY (no optional fields)
 *  - Duplicate email checking
 *  - Secure password hashing (bcrypt)
 *  - Automated welcome email on successful registration
 *  - Session flash message and redirect to login
 * 
 * POST fields: full_name, email, phone, password, confirm_password,
 *              license_number (required), city (required)
 * ============================================================
 */

$pageTitle = 'Register';
require_once 'includes/db.php';
require_once 'includes/header.php';

// Redirect if already logged in — no need to register again
if (isLoggedIn()) {
    redirect('dashboard.php');
}

// ── Handle Registration Form Submission ──
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitize all user inputs to prevent XSS attacks
    $full_name = sanitize($_POST['full_name'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $phone = sanitize($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $license_number = sanitize($_POST['license_number'] ?? '');
    $city = sanitize($_POST['city'] ?? '');
    $errors = [];

    // ── Validation Rules ──
    // Each rule checks a specific field and adds an error message if invalid
    if (empty($full_name)) $errors[] = 'Full name is required.';
    if (empty($email) || !isValidEmail($email)) $errors[] = 'A valid email is required.';
    if (empty($phone)) $errors[] = 'Phone number is required.';
    if (strlen($password) < 6) $errors[] = 'Password must be at least 6 characters.';
    if ($password !== $confirm_password) $errors[] = 'Passwords do not match.';
    if (empty($license_number)) $errors[] = 'License number is required.';
    if (empty($city)) $errors[] = 'City is required.';

    // ── Check for duplicate email ──
    // Prevents multiple accounts with the same email address
    if (empty($errors)) {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $errors[] = 'An account with this email already exists.';
        }
    }

    // ── Insert new user into database ──
    if (empty($errors)) {
        // password_hash() uses bcrypt (PASSWORD_DEFAULT) which auto-generates a unique salt
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        
        $stmt = $pdo->prepare(
            "INSERT INTO users (full_name, email, phone, password, license_number, city) 
             VALUES (?, ?, ?, ?, ?, ?)"
        );
        $stmt->execute([
            $full_name, 
            $email, 
            $phone, 
            $hashedPassword, 
            $license_number, 
            $city
        ]);

        // Get the new user's ID for email logging
        $newUserId = $pdo->lastInsertId();

        // ── Send automated welcome email ──
        // This triggers an HTML email with getting-started steps
        // and logs the result in the email_logs table
        sendRegistrationEmail($full_name, $email, $newUserId, $pdo);

        // ── Log registration activity for audit trail ──
        logActivity($pdo, 'register', 'New user registered: ' . $full_name, 'user', $newUserId);

        setFlash('success', 'Registration successful! A welcome email has been sent. Please login to continue.');
        redirect('login.php');
    }
}
?>

<div class="auth-wrapper">
    <div class="auth-card" style="max-width: 540px;">
        <div class="text-center mb-4">
            <i class="fas fa-user-plus" style="font-size: 3rem; color: var(--gold); margin-bottom: 16px;"></i>
        </div>
        <h2>Create Account</h2>
        <p class="auth-subtitle">Join <?php echo SITE_NAME; ?> and experience luxury on the road</p>

        <?php if (!empty($errors)): ?>
            <div class="flash-message flash-error" style="position: static; margin-bottom: 20px; max-width: 100%;">
                <i class="fas fa-exclamation-circle"></i>
                <?php echo implode('<br>', $errors); ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="register.php" id="registerForm" novalidate>
            <div class="form-group">
                <input type="text" name="full_name" id="regName" placeholder=" " value="<?php echo isset($full_name) ? $full_name : ''; ?>" required minlength="2">
                <label for="regName">Full Name <span style="color:var(--danger);">*</span></label>
                <div class="form-error" id="err-name"></div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <input type="email" name="email" id="regEmail" placeholder=" " value="<?php echo isset($email) ? $email : ''; ?>" required>
                    <label for="regEmail">Email Address <span style="color:var(--danger);">*</span></label>
                    <div class="form-error" id="err-email"></div>
                </div>
                <div class="form-group">
                    <input type="tel" name="phone" id="regPhone" placeholder=" " value="<?php echo isset($phone) ? $phone : ''; ?>" required pattern="[0-9+\-\s]{7,15}">
                    <label for="regPhone">Phone Number <span style="color:var(--danger);">*</span></label>
                    <div class="form-error" id="err-phone"></div>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <input type="password" name="password" id="regPassword" placeholder=" " required minlength="6">
                    <label for="regPassword">Password <span style="color:var(--danger);">*</span></label>
                    <div class="form-error" id="err-pass"></div>
                </div>
                <div class="form-group">
                    <input type="password" name="confirm_password" id="regConfirm" placeholder=" " required minlength="6">
                    <label for="regConfirm">Confirm Password <span style="color:var(--danger);">*</span></label>
                    <div class="form-error" id="err-confirm"></div>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <input type="text" name="license_number" id="regLicense" placeholder=" " value="<?php echo isset($license_number) ? $license_number : ''; ?>" required minlength="3">
                    <label for="regLicense">License Number <span style="color:var(--danger);">*</span></label>
                    <div class="form-error" id="err-license"></div>
                </div>
                <div class="form-group">
                    <input type="text" name="city" id="regCity" placeholder=" " value="<?php echo isset($city) ? $city : ''; ?>" required minlength="2">
                    <label for="regCity">City <span style="color:var(--danger);">*</span></label>
                    <div class="form-error" id="err-city"></div>
                </div>
            </div>

            <!-- All fields required notice -->
            <p style="color:var(--gray); font-size:0.82rem; margin-bottom:16px; text-align:center;">
                <i class="fas fa-info-circle" style="color:var(--gold); margin-right:4px;"></i>
                All fields marked with <span style="color:var(--danger);">*</span> are mandatory
            </p>

            <button type="submit" class="btn btn-primary btn-block" style="margin-top: 8px;">
                <i class="fas fa-user-plus"></i> Create Account
            </button>
        </form>

        <p class="auth-footer">
            Already have an account? <a href="login.php">Sign in here</a>
        </p>
    </div>
</div>

<!-- Client-side validation -->
<script>
document.getElementById('registerForm').addEventListener('submit', function(e) {
    let valid = true;
    const fields = [
        { id: 'regName',     errId: 'err-name',    msg: 'Full name is required (at least 2 characters).',   minLen: 2 },
        { id: 'regEmail',    errId: 'err-email',   msg: 'A valid email address is required.',               type: 'email' },
        { id: 'regPhone',    errId: 'err-phone',   msg: 'Phone number is required.',                        minLen: 7 },
        { id: 'regPassword', errId: 'err-pass',    msg: 'Password must be at least 6 characters.',          minLen: 6 },
        { id: 'regConfirm',  errId: 'err-confirm', msg: 'Please confirm your password.',                    minLen: 6 },
        { id: 'regLicense',  errId: 'err-license', msg: 'License number is required.',                      minLen: 3 },
        { id: 'regCity',     errId: 'err-city',    msg: 'City is required.',                                minLen: 2 },
    ];

    // Clear all previous errors
    fields.forEach(f => {
        document.getElementById(f.errId).textContent = '';
        document.getElementById(f.id).style.borderColor = '';
    });

    fields.forEach(f => {
        const input = document.getElementById(f.id);
        const val = input.value.trim();
        let fieldValid = true;

        if (!val) {
            fieldValid = false;
        } else if (f.minLen && val.length < f.minLen) {
            fieldValid = false;
        } else if (f.type === 'email' && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(val)) {
            fieldValid = false;
        }

        if (!fieldValid) {
            document.getElementById(f.errId).textContent = f.msg;
            input.style.borderColor = 'var(--danger)';
            valid = false;
        }
    });

    // Check password match
    const pass = document.getElementById('regPassword').value;
    const confirm = document.getElementById('regConfirm').value;
    if (pass && confirm && pass !== confirm) {
        document.getElementById('err-confirm').textContent = 'Passwords do not match.';
        document.getElementById('regConfirm').style.borderColor = 'var(--danger)';
        valid = false;
    }

    if (!valid) {
        e.preventDefault();
        // Scroll to first error
        const firstErr = document.querySelector('.form-error:not(:empty)');
        if (firstErr) firstErr.closest('.form-group').scrollIntoView({ behavior: 'smooth', block: 'center' });
    }
});

// Live validation — remove error styling on input
document.querySelectorAll('#registerForm input').forEach(input => {
    input.addEventListener('input', function() {
        this.style.borderColor = '';
        const errEl = this.parentElement.querySelector('.form-error');
        if (errEl) errEl.textContent = '';
    });
});
</script>

<?php require_once 'includes/footer.php'; ?>
