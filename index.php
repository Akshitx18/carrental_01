<?php
$pageTitle = 'Home';
require_once 'includes/db.php';
require_once 'includes/header.php';

// Fetch featured cars
$stmt = $pdo->query("SELECT * FROM cars WHERE featured = 1 AND status = 'active' ORDER BY created_at DESC LIMIT 6");
$featuredCars = $stmt->fetchAll();

// Handle contact form
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['contact_submit'])) {
    $name = sanitize($_POST['name']);
    $email = sanitize($_POST['email']);
    $phone = sanitize($_POST['phone'] ?? '');
    $subject = sanitize($_POST['subject'] ?? '');
    $message = sanitize($_POST['message']);
    
    $stmt = $pdo->prepare("INSERT INTO contacts (name, email, phone, subject, message) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$name, $email, $phone, $subject, $message]);
    setFlash('success', 'Thank you for your message! We will get back to you soon.');
    redirect('index.php#contact');
}
?>

<!-- Hero Section -->
<section class="hero" id="hero">
    <div class="container">
        <div class="hero-content">
            <div class="hero-badge">
                <i class="fas fa-crown"></i> Premium Luxury Rentals
            </div>
            <h1>Experience the Art of <span>Luxury Driving</span></h1>
            <p>Indulge in the world's finest automobiles. From timeless Rolls-Royces to exhilarating Porsches, every journey becomes an unforgettable experience.</p>
            <div class="hero-buttons">
                <a href="cars.php" class="btn btn-primary"><i class="fas fa-car"></i> Explore Fleet</a>
                <a href="#featured" class="btn btn-outline"><i class="fas fa-play"></i> View Collection</a>
            </div>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="section stats-section">
    <div class="container">
        <div class="stats-grid">
            <div class="stat-item">
                <div class="stat-number" data-counter="150" data-suffix="+">0</div>
                <div class="stat-label">Luxury Cars</div>
            </div>
            <div class="stat-item">
                <div class="stat-number" data-counter="5000" data-suffix="+">0</div>
                <div class="stat-label">Happy Clients</div>
            </div>
            <div class="stat-item">
                <div class="stat-number" data-counter="25" data-suffix="+">0</div>
                <div class="stat-label">Cities Covered</div>
            </div>
            <div class="stat-item">
                <div class="stat-number" data-counter="99" data-suffix="%">0</div>
                <div class="stat-label">Satisfaction</div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Cars -->
<section class="section" id="featured">
    <div class="container">
        <div class="section-header">
            <span class="label">Our Collection</span>
            <h2>Featured Luxury Vehicles</h2>
            <p>Hand-selected masterpieces of automotive engineering, each promising an unparalleled driving experience.</p>
        </div>
        <div class="car-grid">
            <?php foreach ($featuredCars as $car): ?>
            <div class="car-card reveal">
                <div class="car-card-image">
                    <img src="<?php echo getCarImageByName($car['brand'], $car['name'], $car['image']); ?>" alt="<?php echo sanitize($car['name']); ?>" onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?w=800&h=500&fit=crop&auto=format';">
                    <span class="car-card-badge"><?php echo ucfirst($car['car_type']); ?></span>
                    <div class="car-card-hover-overlay">
                        <div class="hover-specs">
                            <div class="hover-spec-item"><i class="fas fa-car"></i> <span class="hover-spec-label">Type</span> <span class="hover-spec-value"><?php echo ucfirst($car['car_type']); ?></span></div>
                            <div class="hover-spec-item"><i class="fas fa-users"></i> <span class="hover-spec-label">Seats</span> <span class="hover-spec-value"><?php echo $car['seats']; ?></span></div>
                            <div class="hover-spec-item"><i class="fas fa-gas-pump"></i> <span class="hover-spec-label">Fuel</span> <span class="hover-spec-value"><?php echo ucfirst($car['fuel_type']); ?></span></div>
                            <div class="hover-spec-item"><i class="fas fa-cog"></i> <span class="hover-spec-label">Trans</span> <span class="hover-spec-value"><?php echo ucfirst($car['transmission']); ?></span></div>
                            <div class="hover-spec-item"><i class="fas fa-calendar"></i> <span class="hover-spec-label">Year</span> <span class="hover-spec-value"><?php echo $car['model_year']; ?></span></div>
                            <div class="hover-spec-item"><i class="fas fa-tag"></i> <span class="hover-spec-label">Rate</span> <span class="hover-spec-value"><?php echo formatCurrency($car['price_per_day']); ?>/day</span></div>
                        </div>
                    </div>
                </div>
                <div class="car-card-body">
                    <div class="car-card-brand"><?php echo sanitize($car['brand']); ?></div>
                    <h3 class="car-card-name"><?php echo sanitize($car['name']); ?></h3>
                    <div class="car-card-specs">
                        <span class="car-card-spec"><i class="fas fa-gas-pump"></i> <?php echo ucfirst($car['fuel_type']); ?></span>
                        <span class="car-card-spec"><i class="fas fa-cog"></i> <?php echo ucfirst($car['transmission']); ?></span>
                        <span class="car-card-spec"><i class="fas fa-users"></i> <?php echo $car['seats']; ?> Seats</span>
                        <span class="car-card-spec"><i class="fas fa-calendar"></i> <?php echo $car['model_year']; ?></span>
                    </div>
                    <div class="car-card-footer">
                        <div class="car-card-price">
                            <?php echo formatCurrency($car['price_per_day']); ?> <small>/day</small>
                        </div>
                        <a href="car-details.php?id=<?php echo $car['id']; ?>" class="btn-card">View Details</a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <div class="text-center mt-4">
            <a href="cars.php" class="btn btn-outline"><i class="fas fa-th"></i> View All Cars</a>
        </div>
    </div>
</section>

<!-- Parallax CTA -->
<section class="parallax-section">
    <div class="parallax-bg"></div>
    <div class="parallax-overlay"></div>
    <div class="parallax-content">
        <h2>Ready for an <span class="text-gold">Extraordinary</span> Drive?</h2>
        <p>Book your dream car today and experience the luxury lifestyle you deserve. White-glove service, impeccable fleet, unforgettable memories.</p>
        <a href="cars.php" class="btn btn-primary"><i class="fas fa-key"></i> Book Your Ride</a>
    </div>
</section>

<!-- Testimonials -->
<section class="section section-dark">
    <div class="container">
        <div class="section-header">
            <span class="label">Client Reviews</span>
            <h2>What Our Clients Say</h2>
            <p>Hear from those who have experienced the LuxeDrive difference.</p>
        </div>
        <div class="testimonial-grid">
            <div class="testimonial-card">
                <div class="testimonial-stars">★★★★★</div>
                <p class="testimonial-text">"The Rolls Royce Phantom was absolutely breathtaking. LuxeDrive made our anniversary unforgettable. Every detail was perfect, from pickup to return."</p>
                <div class="testimonial-author">
                    <div class="testimonial-avatar">RK</div>
                    <div>
                        <div class="testimonial-name">Rahul Kapoor</div>
                        <div class="testimonial-role">Business Executive</div>
                    </div>
                </div>
            </div>
            <div class="testimonial-card">
                <div class="testimonial-stars">★★★★★</div>
                <p class="testimonial-text">"Booked the Porsche 911 for a weekend getaway. The car was in pristine condition and the service was exceptional. Will definitely book again!"</p>
                <div class="testimonial-author">
                    <div class="testimonial-avatar">PM</div>
                    <div>
                        <div class="testimonial-name">Priya Mehta</div>
                        <div class="testimonial-role">Tech Entrepreneur</div>
                    </div>
                </div>
            </div>
            <div class="testimonial-card">
                <div class="testimonial-stars">★★★★★</div>
                <p class="testimonial-text">"Outstanding fleet and professional service. The Bentley Continental GT exceeded all expectations. LuxeDrive is truly in a league of its own."</p>
                <div class="testimonial-author">
                    <div class="testimonial-avatar">AS</div>
                    <div>
                        <div class="testimonial-name">Arjun Singh</div>
                        <div class="testimonial-role">Film Director</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Contact Section -->
<section class="section" id="contact">
    <div class="container">
        <div class="section-header">
            <span class="label">Get In Touch</span>
            <h2>Contact Us</h2>
            <p>Have questions or special requests? We're here to make your luxury experience seamless.</p>
        </div>
        <div class="contact-grid">
            <form method="POST" action="index.php#contact">
                <div class="form-group">
                    <input type="text" name="name" id="contactName" placeholder=" " required>
                    <label for="contactName">Your Name</label>
                </div>
                <div class="form-group">
                    <input type="email" name="email" id="contactEmail" placeholder=" " required>
                    <label for="contactEmail">Email Address</label>
                </div>
                <div class="form-group">
                    <input type="tel" name="phone" id="contactPhone" placeholder=" ">
                    <label for="contactPhone">Phone Number</label>
                </div>
                <div class="form-group">
                    <input type="text" name="subject" id="contactSubject" placeholder=" ">
                    <label for="contactSubject">Subject</label>
                </div>
                <div class="form-group">
                    <textarea name="message" id="contactMessage" placeholder=" " required></textarea>
                    <label for="contactMessage">Your Message</label>
                </div>
                <button type="submit" name="contact_submit" class="btn btn-primary btn-block">
                    <i class="fas fa-paper-plane"></i> Send Message
                </button>
            </form>
            <div>
                <div class="contact-info-item">
                    <div class="contact-info-icon"><i class="fas fa-map-marker-alt"></i></div>
                    <div>
                        <h4>Our Location</h4>
                        <p><?php echo CONTACT_ADDRESS; ?></p>
                    </div>
                </div>
                <div class="contact-info-item">
                    <div class="contact-info-icon"><i class="fas fa-phone"></i></div>
                    <div>
                        <h4>Phone</h4>
                        <p><?php echo CONTACT_PHONE; ?></p>
                    </div>
                </div>
                <div class="contact-info-item">
                    <div class="contact-info-icon"><i class="fas fa-envelope"></i></div>
                    <div>
                        <h4>Email</h4>
                        <p><?php echo CONTACT_EMAIL; ?></p>
                    </div>
                </div>
                <div class="contact-info-item">
                    <div class="contact-info-icon"><i class="fas fa-clock"></i></div>
                    <div>
                        <h4>Working Hours</h4>
                        <p><?php echo WORKING_HOURS; ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
