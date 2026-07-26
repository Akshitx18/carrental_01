<?php
$pageTitle = 'Contact Us';
require_once 'includes/db.php';
require_once 'includes/header.php';

// Handle contact form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['contact_submit'])) {
    $name = sanitize($_POST['name'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $phone = sanitize($_POST['phone'] ?? '');
    $subject = sanitize($_POST['subject'] ?? '');
    $message = sanitize($_POST['message'] ?? '');
    $errors = [];

    if (empty($name)) $errors[] = 'Name is required.';
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'A valid email is required.';
    if (empty($message)) $errors[] = 'Message is required.';

    if (empty($errors)) {
        $stmt = $pdo->prepare("INSERT INTO contacts (name, email, phone, subject, message) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$name, $email, $phone, $subject, $message]);
        setFlash('success', 'Thank you for your message! We will get back to you within 24 hours.');
        redirect('contact.php');
    }
}
?>

<!-- Page Header -->
<section class="page-wrapper">
    <div class="page-header">
        <div class="container">
            <span class="label" style="display:inline-block; color:var(--gold); font-size:0.85rem; font-weight:600; letter-spacing:3px; text-transform:uppercase; margin-bottom:12px;">Get In Touch</span>
            <h1>Contact <span class="text-gold">Us</span></h1>
            <p>Have a question or special request? Our concierge team is here to help.</p>
        </div>
    </div>

    <div class="container">
        <section class="section" style="padding-top:40px;">

            <!-- Contact Info Cards -->
            <div class="stats-grid" style="grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap:24px; margin-bottom:60px;">
                <div class="reveal" style="background:var(--black-card); border:1px solid rgba(255,255,255,0.06); border-radius:var(--radius-lg); padding:32px; text-align:center; transition:var(--transition);">
                    <div style="width:56px; height:56px; background:rgba(212,175,55,0.12); border-radius:14px; display:flex; align-items:center; justify-content:center; margin:0 auto 16px;">
                        <i class="fas fa-map-marker-alt" style="font-size:1.3rem; color:var(--gold);"></i>
                    </div>
                    <h4 style="font-family:var(--font-heading); margin-bottom:8px;">Our Office</h4>
                    <p style="color:var(--gray); font-size:0.9rem; line-height:1.7;"><?php echo CONTACT_ADDRESS; ?></p>
                </div>
                <div class="reveal" style="background:var(--black-card); border:1px solid rgba(255,255,255,0.06); border-radius:var(--radius-lg); padding:32px; text-align:center; transition:var(--transition);">
                    <div style="width:56px; height:56px; background:rgba(46,204,113,0.12); border-radius:14px; display:flex; align-items:center; justify-content:center; margin:0 auto 16px;">
                        <i class="fas fa-phone" style="font-size:1.3rem; color:var(--success);"></i>
                    </div>
                    <h4 style="font-family:var(--font-heading); margin-bottom:8px;">Phone</h4>
                    <p style="color:var(--gray); font-size:0.9rem; line-height:1.7;"><?php echo CONTACT_PHONE; ?></p>
                </div>
                <div class="reveal" style="background:var(--black-card); border:1px solid rgba(255,255,255,0.06); border-radius:var(--radius-lg); padding:32px; text-align:center; transition:var(--transition);">
                    <div style="width:56px; height:56px; background:rgba(52,152,219,0.12); border-radius:14px; display:flex; align-items:center; justify-content:center; margin:0 auto 16px;">
                        <i class="fas fa-envelope" style="font-size:1.3rem; color:var(--info);"></i>
                    </div>
                    <h4 style="font-family:var(--font-heading); margin-bottom:8px;">Email</h4>
                    <p style="color:var(--gray); font-size:0.9rem; line-height:1.7;"><?php echo CONTACT_EMAIL; ?></p>
                </div>
                <div class="reveal" style="background:var(--black-card); border:1px solid rgba(255,255,255,0.06); border-radius:var(--radius-lg); padding:32px; text-align:center; transition:var(--transition);">
                    <div style="width:56px; height:56px; background:rgba(243,156,18,0.12); border-radius:14px; display:flex; align-items:center; justify-content:center; margin:0 auto 16px;">
                        <i class="fas fa-clock" style="font-size:1.3rem; color:var(--warning);"></i>
                    </div>
                    <h4 style="font-family:var(--font-heading); margin-bottom:8px;">Working Hours</h4>
                    <p style="color:var(--gray); font-size:0.9rem; line-height:1.7;">Mon–Sat: 9AM – 8PM<br>Sunday: 10AM – 6PM</p>
                </div>
            </div>

            <!-- Contact Form + Map -->
            <div class="contact-grid">
                <div class="reveal">
                    <h2 style="font-family:var(--font-heading); font-size:1.8rem; margin-bottom:8px;">Send Us a Message</h2>
                    <p style="color:var(--gray); margin-bottom:32px;">Fill out the form below and our team will respond within 24 hours.</p>

                    <?php if (!empty($errors)): ?>
                        <div class="flash-message flash-error" style="position:static; margin-bottom:20px; max-width:100%;">
                            <i class="fas fa-exclamation-circle"></i>
                            <?php echo implode('<br>', $errors); ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="contact.php">
                        <div class="form-row">
                            <div class="form-group">
                                <input type="text" name="name" id="contactName" placeholder=" " value="<?php echo isset($name) ? $name : ''; ?>" required>
                                <label for="contactName">Your Name</label>
                            </div>
                            <div class="form-group">
                                <input type="email" name="email" id="contactEmail" placeholder=" " value="<?php echo isset($email) ? $email : ''; ?>" required>
                                <label for="contactEmail">Email Address</label>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <input type="tel" name="phone" id="contactPhone" placeholder=" " value="<?php echo isset($phone) ? $phone : ''; ?>">
                                <label for="contactPhone">Phone Number</label>
                            </div>
                            <div class="form-group">
                                <input type="text" name="subject" id="contactSubject" placeholder=" " value="<?php echo isset($subject) ? $subject : ''; ?>">
                                <label for="contactSubject">Subject</label>
                            </div>
                        </div>
                        <div class="form-group">
                            <textarea name="message" id="contactMessage" placeholder=" " rows="5" required><?php echo isset($message) ? $message : ''; ?></textarea>
                            <label for="contactMessage">Your Message</label>
                        </div>
                        <button type="submit" name="contact_submit" class="btn btn-primary btn-block">
                            <i class="fas fa-paper-plane"></i> Send Message
                        </button>
                    </form>
                </div>

                <!-- Map / Side Info -->
                <div class="reveal">
                    <div style="background:var(--black-card); border:1px solid rgba(255,255,255,0.06); border-radius:var(--radius-lg); overflow:hidden; margin-bottom:24px;">
                        <iframe 
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3430.0!2d76.7794!3d30.7333!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x390fed0be66ec96b%3A0xa5ff67f9527319fe!2sSector%2017%2C%20Chandigarh!5e0!3m2!1sen!2sin!4v1" 
                            width="100%" 
                            height="300" 
                            style="border:0; display:block;" 
                            allowfullscreen="" 
                            loading="lazy">
                        </iframe>
                    </div>

                    <div style="background:var(--black-card); border:1px solid rgba(255,255,255,0.06); border-radius:var(--radius-lg); padding:32px;">
                        <h3 style="font-family:var(--font-heading); font-size:1.3rem; margin-bottom:20px;">
                            <i class="fas fa-concierge-bell text-gold"></i> VIP Concierge
                        </h3>
                        <p style="color:var(--gray); font-size:0.92rem; line-height:1.8; margin-bottom:20px;">
                            Need immediate assistance or wish to arrange a bespoke luxury experience? Our VIP concierge line is available 24/7 for premium requests.
                        </p>
                        <div style="display:flex; align-items:center; gap:12px; margin-bottom:16px;">
                            <div style="width:40px; height:40px; background:rgba(212,175,55,0.12); border-radius:10px; display:flex; align-items:center; justify-content:center;">
                                <i class="fas fa-phone-alt" style="color:var(--gold);"></i>
                            </div>
                            <div>
                                <div style="font-size:0.8rem; color:var(--gray); text-transform:uppercase; letter-spacing:1px;">VIP Hotline</div>
                                <div style="font-weight:600; color:var(--gold);">+91 98765 00000</div>
                            </div>
                        </div>
                        <div style="display:flex; align-items:center; gap:12px;">
                            <div style="width:40px; height:40px; background:rgba(212,175,55,0.12); border-radius:10px; display:flex; align-items:center; justify-content:center;">
                                <i class="fab fa-whatsapp" style="color:var(--gold);"></i>
                            </div>
                            <div>
                                <div style="font-size:0.8rem; color:var(--gray); text-transform:uppercase; letter-spacing:1px;">WhatsApp</div>
                                <div style="font-weight:600; color:var(--gold);">+91 98765 00000</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- FAQ Section -->
        <section class="section" style="padding-bottom:80px;">
            <div class="section-header">
                <span class="label">FAQ</span>
                <h2>Frequently Asked Questions</h2>
                <p>Quick answers to the most common queries about our service.</p>
            </div>
            <div style="max-width:800px; margin:0 auto;">
                <div class="reveal" style="background:var(--black-card); border:1px solid rgba(255,255,255,0.06); border-radius:var(--radius); padding:24px; margin-bottom:16px;">
                    <h4 style="font-family:var(--font-heading); margin-bottom:10px; display:flex; align-items:center; gap:10px;">
                        <i class="fas fa-chevron-right" style="color:var(--gold); font-size:0.75rem;"></i> What documents do I need to rent a car?
                    </h4>
                    <p style="color:var(--gray); font-size:0.92rem; line-height:1.8; padding-left:24px;">A valid driving license, government-issued ID (Aadhaar/Passport), and a security deposit via credit card are required for all rentals.</p>
                </div>
                <div class="reveal" style="background:var(--black-card); border:1px solid rgba(255,255,255,0.06); border-radius:var(--radius); padding:24px; margin-bottom:16px;">
                    <h4 style="font-family:var(--font-heading); margin-bottom:10px; display:flex; align-items:center; gap:10px;">
                        <i class="fas fa-chevron-right" style="color:var(--gold); font-size:0.75rem;"></i> Is insurance included in the rental?
                    </h4>
                    <p style="color:var(--gray); font-size:0.92rem; line-height:1.8; padding-left:24px;">Yes, comprehensive insurance is included with every rental. You drive worry-free with our full coverage protection.</p>
                </div>
                <div class="reveal" style="background:var(--black-card); border:1px solid rgba(255,255,255,0.06); border-radius:var(--radius); padding:24px; margin-bottom:16px;">
                    <h4 style="font-family:var(--font-heading); margin-bottom:10px; display:flex; align-items:center; gap:10px;">
                        <i class="fas fa-chevron-right" style="color:var(--gold); font-size:0.75rem;"></i> Can I cancel or modify my booking?
                    </h4>
                    <p style="color:var(--gray); font-size:0.92rem; line-height:1.8; padding-left:24px;">Yes, bookings can be cancelled or modified up to 24 hours before the pickup time. Pending bookings can be cancelled from your dashboard at any time.</p>
                </div>
                <div class="reveal" style="background:var(--black-card); border:1px solid rgba(255,255,255,0.06); border-radius:var(--radius); padding:24px; margin-bottom:16px;">
                    <h4 style="font-family:var(--font-heading); margin-bottom:10px; display:flex; align-items:center; gap:10px;">
                        <i class="fas fa-chevron-right" style="color:var(--gold); font-size:0.75rem;"></i> Do you offer chauffeur services?
                    </h4>
                    <p style="color:var(--gray); font-size:0.92rem; line-height:1.8; padding-left:24px;">Absolutely! Professional chauffeur service is available for an additional fee. Contact our concierge team to arrange a chauffeur-driven experience.</p>
                </div>
            </div>
        </section>

    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
