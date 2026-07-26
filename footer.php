    </main>

    <!-- Scroll to Top Button -->
    <button class="scroll-top-btn" id="scrollTopBtn" aria-label="Scroll to top">
        <i class="fas fa-chevron-up"></i>
    </button>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-brand">
                    <h3 class="footer-logo">LUXE<span>DRIVE</span></h3>
                    <p>Experience the pinnacle of automotive luxury. Hand-picked fleet, white-glove service, unforgettable journeys.</p>
                    <div class="footer-socials">
                        <?php $socialLinks = unserialize(SOCIAL_LINKS); ?>
                        <?php if (!empty($socialLinks['instagram'])): ?>
                            <a href="<?php echo $socialLinks['instagram']; ?>" target="_blank" rel="noopener noreferrer" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                        <?php endif; ?>
                        <?php if (!empty($socialLinks['facebook'])): ?>
                            <a href="<?php echo $socialLinks['facebook']; ?>" target="_blank" rel="noopener noreferrer" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                        <?php endif; ?>
                        <?php if (!empty($socialLinks['twitter'])): ?>
                            <a href="<?php echo $socialLinks['twitter']; ?>" target="_blank" rel="noopener noreferrer" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                        <?php endif; ?>
                        <?php if (!empty($socialLinks['linkedin'])): ?>
                            <a href="<?php echo $socialLinks['linkedin']; ?>" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="footer-links">
                    <h4>Quick Links</h4>
                    <ul>
                        <li><a href="index.php">Home</a></li>
                        <li><a href="cars.php">Our Fleet</a></li>
                        <li><a href="about.php">About Us</a></li>
                        <li><a href="contact.php">Contact Us</a></li>
                        <li><a href="login.php">Login</a></li>
                    </ul>
                </div>
                <div class="footer-links">
                    <h4>Car Categories</h4>
                    <ul>
                        <?php foreach (getCarTypes() as $typeVal => $typeLabel): ?>
                            <li><a href="cars.php?type=<?php echo $typeVal; ?>"><?php echo $typeLabel; ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <div class="footer-contact">
                    <h4>Contact Us</h4>
                    <p><i class="fas fa-map-marker-alt"></i> <?php echo CONTACT_ADDRESS; ?></p>
                    <p><i class="fas fa-phone"></i> <?php echo CONTACT_PHONE; ?></p>
                    <p><i class="fas fa-envelope"></i> <?php echo CONTACT_EMAIL; ?></p>
                    <p><i class="fas fa-clock"></i> <?php echo WORKING_HOURS; ?></p>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; <?php echo date('Y'); ?> <?php echo SITE_NAME; ?>. All rights reserved. Crafted with <i class="fas fa-heart" style="color:#d4af37;"></i> for luxury.</p>
            </div>
        </div>
    </footer>

    <!-- GSAP CDN -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>
    <script src="assets/js/main.js"></script>

    <!-- Scroll to Top -->
    <script>
    (function() {
        const btn = document.getElementById('scrollTopBtn');
        if (!btn) return;
        window.addEventListener('scroll', function() {
            if (window.scrollY > 400) {
                btn.classList.add('visible');
            } else {
                btn.classList.remove('visible');
            }
        });
        btn.addEventListener('click', function() {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    })();
    </script>
</body>
</html>
