<?php
$pageTitle = 'About Us';
require_once 'includes/db.php';
require_once 'includes/header.php';
?>

<!-- Page Header -->
<section class="page-wrapper">
    <div class="page-header">
        <div class="container">
            <span class="label" style="display:inline-block; color:var(--gold); font-size:0.85rem; font-weight:600; letter-spacing:3px; text-transform:uppercase; margin-bottom:12px;">Who We Are</span>
            <h1>About <span class="text-gold">LuxeDrive</span></h1>
            <p>Where passion for luxury automobiles meets unparalleled service excellence.</p>
        </div>
    </div>

    <div class="container">

        <!-- Story Section -->
        <section class="section" style="padding-top: 60px;">
            <div class="contact-grid" style="align-items:center;">
                <div class="reveal">
                    <span class="label" style="display:inline-block; color:var(--gold); font-size:0.85rem; font-weight:600; letter-spacing:3px; text-transform:uppercase; margin-bottom:16px;">Our Story</span>
                    <h2 style="font-family:var(--font-heading); font-size:2.2rem; margin-bottom:20px;">Redefining the Art of <span class="text-gold">Car Rental</span></h2>
                    <p style="color:var(--white-muted); line-height:1.9; margin-bottom:16px;">
                        Founded with a singular vision — to provide an experience, not just a vehicle — LuxeDrive has grown to become India's premier luxury car rental service. We believe every journey should feel extraordinary, whether it's a corporate event, a wedding celebration, or a weekend escape.
                    </p>
                    <p style="color:var(--white-muted); line-height:1.9;">
                        Our curated fleet includes the world's most prestigious marques: Rolls-Royce, Bentley, Porsche, Lamborghini, and more. Each vehicle is meticulously maintained and delivered with white-glove service that sets us apart.
                    </p>
                </div>
                <div class="reveal" style="text-align:center;">
                    <div style="background:var(--black-card); border:1px solid rgba(255,255,255,0.06); border-radius:var(--radius-lg); padding:48px 32px; text-align:center;">
                        <i class="fas fa-gem" style="font-size:3rem; color:var(--gold); margin-bottom:20px;"></i>
                        <h3 style="font-family:var(--font-heading); font-size:1.6rem; margin-bottom:12px;">Est. 2020</h3>
                        <p style="color:var(--gray); font-size:0.95rem;">Serving discerning clients across 25+ cities in India with unmatched luxury and reliability.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Why Choose Us -->
        <section class="section section-dark" style="margin: 0 -24px; padding-left:24px; padding-right:24px; border-radius:var(--radius-lg);">
            <div class="section-header">
                <span class="label">Why Choose Us</span>
                <h2>The LuxeDrive Difference</h2>
                <p>Every detail is crafted to deliver an experience beyond compare.</p>
            </div>
            <div class="stats-grid" style="grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap:30px;">
                <div class="reveal" style="background:var(--black-card); border:1px solid rgba(255,255,255,0.06); border-radius:var(--radius-lg); padding:36px; text-align:center; transition:var(--transition);">
                    <div style="width:64px; height:64px; background:rgba(212,175,55,0.12); border-radius:16px; display:flex; align-items:center; justify-content:center; margin:0 auto 20px;">
                        <i class="fas fa-car" style="font-size:1.5rem; color:var(--gold);"></i>
                    </div>
                    <h3 style="font-family:var(--font-heading); font-size:1.2rem; margin-bottom:10px;">Premium Fleet</h3>
                    <p style="color:var(--gray); font-size:0.9rem; line-height:1.7;">Hand-picked collection of 150+ luxury, sports, and super cars from the world's finest automakers.</p>
                </div>
                <div class="reveal" style="background:var(--black-card); border:1px solid rgba(255,255,255,0.06); border-radius:var(--radius-lg); padding:36px; text-align:center; transition:var(--transition);">
                    <div style="width:64px; height:64px; background:rgba(46,204,113,0.12); border-radius:16px; display:flex; align-items:center; justify-content:center; margin:0 auto 20px;">
                        <i class="fas fa-shield-alt" style="font-size:1.5rem; color:var(--success);"></i>
                    </div>
                    <h3 style="font-family:var(--font-heading); font-size:1.2rem; margin-bottom:10px;">Fully Insured</h3>
                    <p style="color:var(--gray); font-size:0.9rem; line-height:1.7;">Comprehensive insurance coverage on every vehicle, so you can drive with complete peace of mind.</p>
                </div>
                <div class="reveal" style="background:var(--black-card); border:1px solid rgba(255,255,255,0.06); border-radius:var(--radius-lg); padding:36px; text-align:center; transition:var(--transition);">
                    <div style="width:64px; height:64px; background:rgba(52,152,219,0.12); border-radius:16px; display:flex; align-items:center; justify-content:center; margin:0 auto 20px;">
                        <i class="fas fa-headset" style="font-size:1.5rem; color:var(--info);"></i>
                    </div>
                    <h3 style="font-family:var(--font-heading); font-size:1.2rem; margin-bottom:10px;">24/7 Concierge</h3>
                    <p style="color:var(--gray); font-size:0.9rem; line-height:1.7;">Round-the-clock dedicated support team to assist with bookings, changes, and roadside queries.</p>
                </div>
                <div class="reveal" style="background:var(--black-card); border:1px solid rgba(255,255,255,0.06); border-radius:var(--radius-lg); padding:36px; text-align:center; transition:var(--transition);">
                    <div style="width:64px; height:64px; background:rgba(243,156,18,0.12); border-radius:16px; display:flex; align-items:center; justify-content:center; margin:0 auto 20px;">
                        <i class="fas fa-map-marked-alt" style="font-size:1.5rem; color:var(--warning);"></i>
                    </div>
                    <h3 style="font-family:var(--font-heading); font-size:1.2rem; margin-bottom:10px;">Doorstep Delivery</h3>
                    <p style="color:var(--gray); font-size:0.9rem; line-height:1.7;">We deliver your chosen vehicle right to your doorstep — airport, hotel, residence, or office.</p>
                </div>
            </div>
        </section>

        <!-- Stats -->
        <section class="section stats-section" style="margin: 0 -24px; padding-left:24px; padding-right:24px;">
            <div class="stats-grid">
                <div class="stat-item reveal">
                    <div class="stat-number" data-counter="150" data-suffix="+">0</div>
                    <div class="stat-label">Luxury Cars</div>
                </div>
                <div class="stat-item reveal">
                    <div class="stat-number" data-counter="5000" data-suffix="+">0</div>
                    <div class="stat-label">Happy Clients</div>
                </div>
                <div class="stat-item reveal">
                    <div class="stat-number" data-counter="25" data-suffix="+">0</div>
                    <div class="stat-label">Cities Covered</div>
                </div>
                <div class="stat-item reveal">
                    <div class="stat-number" data-counter="99" data-suffix="%">0</div>
                    <div class="stat-label">Satisfaction Rate</div>
                </div>
            </div>
        </section>

        <!-- Team Section -->
        <section class="section">
            <div class="section-header">
                <span class="label">Our Leadership</span>
                <h2>Meet the Team</h2>
                <p>The visionaries behind India's most exclusive car rental experience.</p>
            </div>
            <div class="testimonial-grid">
                <div class="testimonial-card reveal" style="text-align:center; padding:40px;">
                    <div class="testimonial-avatar" style="width:72px; height:72px; font-size:1.4rem; margin:0 auto 16px;">AK</div>
                    <h3 style="font-family:var(--font-heading); font-size:1.2rem; margin-bottom:4px;">Akshit Kumar</h3>
                    <p style="color:var(--gold); font-size:0.85rem; text-transform:uppercase; letter-spacing:2px; margin-bottom:12px;">Founder &amp; CEO</p>
                    <p style="color:var(--gray); font-size:0.9rem; line-height:1.7;">A passionate automotive enthusiast with 15+ years in luxury hospitality, Akshit envisioned a rental experience that rivals ownership.</p>
                </div>
                <div class="testimonial-card reveal" style="text-align:center; padding:40px;">
                    <div class="testimonial-avatar" style="width:72px; height:72px; font-size:1.4rem; margin:0 auto 16px;">AV</div>
                    <h3 style="font-family:var(--font-heading); font-size:1.2rem; margin-bottom:4px;">Ashish Varghese</h3>
                    <p style="color:var(--gold); font-size:0.85rem; text-transform:uppercase; letter-spacing:2px; margin-bottom:12px;">Head of Operations</p>
                    <p style="color:var(--gray); font-size:0.9rem; line-height:1.7;">Ashish ensures every booking runs flawlessly, orchestrating logistics across 25+ cities with precision and grace.</p>
                </div>
                <div class="testimonial-card reveal" style="text-align:center; padding:40px;">
                    <div class="testimonial-avatar" style="width:72px; height:72px; font-size:1.4rem; margin:0 auto 16px;">BB</div>
                    <h3 style="font-family:var(--font-heading); font-size:1.2rem; margin-bottom:4px;">Bhawin Bhalla</h3>
                    <p style="color:var(--gold); font-size:0.85rem; text-transform:uppercase; letter-spacing:2px; margin-bottom:12px;">Fleet Director</p>
                    <p style="color:var(--gray); font-size:0.9rem; line-height:1.7;">A certified mechanic turned fleet curator, Bhawin personally inspects every vehicle to guarantee showroom-quality standards.</p>
                </div>
                <div class="testimonial-card reveal" style="text-align:center; padding:40px;">
                    <div class="testimonial-avatar" style="width:72px; height:72px; font-size:1.4rem; margin:0 auto 16px;">AR</div>
                    <h3 style="font-family:var(--font-heading); font-size:1.2rem; margin-bottom:4px;">Akshat Rajput</h3>
                    <p style="color:var(--gold); font-size:0.85rem; text-transform:uppercase; letter-spacing:2px; margin-bottom:12px;">Chief Technology Officer</p>
                    <p style="color:var(--gray); font-size:0.9rem; line-height:1.7;">A visionary technologist driving digital innovation, Akshat architects the seamless platform experience that connects clients with their dream rides.</p>
                </div>
            </div>
        </section>

        <!-- CTA -->
        <section class="section" style="padding-bottom:80px;">
            <div class="confirmation-card reveal" style="border-color:rgba(212,175,55,0.2);">
                <div class="confirmation-icon">
                    <i class="fas fa-crown"></i>
                </div>
                <h2 style="font-family:var(--font-heading); font-size:2rem; margin-bottom:12px;">Ready to Experience Luxury?</h2>
                <p style="color:var(--gray); margin-bottom:28px; max-width:500px; margin-left:auto; margin-right:auto;">Browse our exclusive fleet and book your dream car today. Every journey should be extraordinary.</p>
                <div style="display:flex; gap:16px; justify-content:center; flex-wrap:wrap;">
                    <a href="cars.php" class="btn btn-primary"><i class="fas fa-car"></i> Explore Our Fleet</a>
                    <a href="contact.php" class="btn btn-outline"><i class="fas fa-envelope"></i> Get In Touch</a>
                </div>
            </div>
        </section>

    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
