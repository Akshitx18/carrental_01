-- ============================================================
-- Car Rental Management System — Complete Database Schema
-- ============================================================
-- Import this file via phpMyAdmin on XAMPP.
-- This creates the database, all tables, indexes, and seed data.
-- ============================================================

CREATE DATABASE IF NOT EXISTS car_rental;
USE car_rental;

-- =============================================
-- USERS TABLE
-- Stores registered customer accounts.
-- Passwords are hashed using bcrypt via PHP's password_hash().
-- =============================================
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    phone VARCHAR(20) NOT NULL,
    password VARCHAR(255) NOT NULL,
    license_number VARCHAR(50) NOT NULL,
    city VARCHAR(100) NOT NULL,
    status ENUM('active','inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =============================================
-- ADMIN TABLE
-- Stores administrator accounts (separate from regular users).
-- =============================================
CREATE TABLE IF NOT EXISTS admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) DEFAULT NULL,
    temp_password VARCHAR(255) DEFAULT NULL,
    temp_password_expiry DATETIME DEFAULT NULL,
    force_password_change TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert default admin: admin / admin123
INSERT INTO admin (username, password, full_name, email) VALUES
('admin', '$2y$10$ldDTcB8Wr5m3B9ew9Opu3Ox/oQ/tvtWHQyi51ixHbAcDfQtyDYrOO', 'System Administrator', 'admin@luxurycars.com');

-- =============================================
-- CARS TABLE
-- Stores all vehicle listings.
-- car_type ENUM expanded: sedan, suv, sports, luxury, convertible, coupe, hatchback, minivan, electric
-- =============================================
CREATE TABLE IF NOT EXISTS cars (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    brand VARCHAR(50) NOT NULL,
    model_year INT NOT NULL,
    car_type ENUM('sedan','suv','sports','luxury','convertible','coupe','hatchback','minivan','electric') NOT NULL DEFAULT 'sedan',
    seats INT NOT NULL DEFAULT 4,
    fuel_type ENUM('petrol','diesel','electric','hybrid') NOT NULL DEFAULT 'petrol',
    transmission ENUM('automatic','manual') NOT NULL DEFAULT 'automatic',
    price_per_day DECIMAL(10,2) NOT NULL,
    description TEXT,
    image VARCHAR(255) DEFAULT 'default-car.jpg',
    gallery TEXT DEFAULT NULL,
    is_available TINYINT(1) DEFAULT 1,
    featured TINYINT(1) DEFAULT 0,
    status ENUM('active','inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Seed sample cars (original 12 + 6 new covering expanded types)
INSERT INTO cars (name, brand, model_year, car_type, seats, fuel_type, transmission, price_per_day, description, image, featured) VALUES
('Phantom VIII', 'Rolls Royce', 2024, 'luxury', 4, 'petrol', 'automatic', 15000.00, 'The pinnacle of luxury motoring. Hand-crafted interior with starlight headliner, whisper-quiet ride, and presence that commands attention on every road.', 'rolls-royce-phantom.jpg', 1),
('Continental GT', 'Bentley', 2024, 'coupe', 4, 'petrol', 'automatic', 12000.00, 'A grand tourer of exceptional refinement. Twin-turbocharged W12 engine delivers effortless performance wrapped in handcrafted British luxury.', 'bentley-continental.jpg', 1),
('S-Class S580', 'Mercedes-Benz', 2024, 'luxury', 5, 'hybrid', 'automatic', 8000.00, 'The benchmark for automotive luxury. Featuring MBUX infotainment, active ambient lighting, and rear-seat executive comfort.', 'mercedes-s-class.jpg', 1),
('BMW 7 Series', 'BMW', 2024, 'luxury', 5, 'petrol', 'automatic', 7500.00, 'Dynamic luxury reimagined. Theatre Screen entertainment, Executive Lounge seating, and iDrive 8 technology make every journey extraordinary.', 'bmw-7-series.jpg', 1),
('Range Rover Autobiography', 'Land Rover', 2024, 'suv', 5, 'diesel', 'automatic', 9000.00, 'Commanding presence meets refined capability. Premium leather, pixel-laser LED headlights, and peerless off-road ability.', 'range-rover-autobiography.jpg', 1),
('Porsche 911 Turbo S', 'Porsche', 2024, 'sports', 2, 'petrol', 'automatic', 11000.00, 'The definitive sports car. 640hp flat-six engine, lightning-fast PDK transmission, and race-bred handling for the ultimate driving experience.', 'porsche-911.jpg', 1),
('Audi A8 L', 'Audi', 2024, 'luxury', 5, 'petrol', 'automatic', 6500.00, 'Sophisticated technology meets understated elegance. Quattro all-wheel drive, predictive active suspension, and Bang & Olufsen 3D sound.', 'audi-a8.jpg', 0),
('Jaguar F-Type R', 'Jaguar', 2024, 'convertible', 2, 'petrol', 'automatic', 8500.00, 'Pure automotive desire. Supercharged V8 performance, active exhaust, and drop-top thrills in the most beautiful sports car on the road.', 'jaguar-f-type-r.jpg', 0),
('Lexus LC 500', 'Lexus', 2024, 'coupe', 4, 'petrol', 'automatic', 7000.00, 'Art meets engineering. Naturally aspirated V8, hand-pleated door trim, and a 10-speed transmission deliver sublime performance.', 'lexus-lc500.jpg', 0),
('Tesla Model S Plaid', 'Tesla', 2024, 'sedan', 5, 'electric', 'automatic', 6000.00, 'The fastest production sedan ever made. Tri-motor powertrain, 0-60 in under 2 seconds, and over 390 miles of electric range.', 'tesla-model-s.jpg', 0),
('Maserati Quattroporte', 'Maserati', 2024, 'luxury', 5, 'petrol', 'automatic', 7500.00, 'Italian passion meets grand touring excellence. Twin-turbo V6, Ermenegildo Zegna silk interior, and unmistakable Maserati exhaust note.', 'maserati-quattroporte.jpg', 0),
('Lamborghini Urus', 'Lamborghini', 2024, 'suv', 5, 'petrol', 'automatic', 13000.00, 'The worlds first Super Sport Utility Vehicle. 650hp twin-turbo V8 and Lamborghini DNA in a versatile, everyday package.', 'lamborghini-urus.jpg', 1),
('Swift ZXi+', 'Maruti Suzuki', 2024, 'hatchback', 5, 'petrol', 'manual', 1500.00, 'India''s favorite premium hatchback. Sporty design, SmartPlay Studio infotainment, dual airbags, and an efficient 1.2L DualJet engine for city driving perfection.', 'maruti-swift.jpg', 0),
('Innova Crysta', 'Toyota', 2024, 'minivan', 7, 'diesel', 'automatic', 3500.00, 'The undisputed king of MPVs. Spacious captain seats, powerful 2.4L diesel engine, advanced safety features, and legendary Toyota reliability for family road trips.', 'toyota-innova.jpg', 0),
('Ioniq 5', 'Hyundai', 2024, 'electric', 5, 'electric', 'automatic', 5000.00, 'A retro-futuristic electric crossover. 800V ultra-fast charging (10-80% in 18 min), 481km range, Vehicle-to-Load capability, and a stunning pixel-design exterior.', 'hyundai-ioniq5.jpg', 0),
('X5 xDrive40i', 'BMW', 2024, 'suv', 5, 'diesel', 'automatic', 8500.00, 'The benchmark luxury SUV. Turbocharged inline-6 engine, xDrive intelligent AWD, panoramic glass roof, and a driver-focused cockpit with Live Cockpit Professional.', 'bmw-x5.jpg', 0),
('RS5 Sportback', 'Audi', 2024, 'sports', 4, 'petrol', 'automatic', 9500.00, 'Performance meets practicality. 2.9L twin-turbo V6 producing 450hp, Quattro sport differential, RS adaptive air suspension, and a sleek five-door coupe silhouette.', 'audi-rs5.jpg', 0),
('GLA 250 4MATIC', 'Mercedes-Benz', 2024, 'hatchback', 5, 'petrol', 'automatic', 4500.00, 'Compact luxury at its finest. Turbocharged 2.0L engine, 4MATIC all-wheel drive, MBUX with augmented reality navigation, and AMG-inspired styling cues.', 'mercedes-gla.jpg', 0),
('E-Class E350d', 'Mercedes-Benz', 2024, 'sedan', 5, 'diesel', 'automatic', 7000.00, 'The quintessential executive sedan. 3.0L inline-6 diesel delivers effortless torque, paired with MBUX infotainment, ambient lighting, and unmatched refinement for business or pleasure.', 'mercedes-e-class.jpg', 0),
('Civic Type R', 'Honda', 2024, 'sedan', 5, 'petrol', 'manual', 3000.00, 'The ultimate hot sedan. A track-bred 2.0L turbocharged VTEC engine producing 316hp, limited-slip differential, adaptive dampers, and aggressive aero — all wrapped in a surprisingly practical four-door body.', 'honda-civic-typer.jpg', 0),
('Camry Hybrid', 'Toyota', 2024, 'sedan', 5, 'hybrid', 'automatic', 3500.00, 'The gold standard in hybrid sedans. Toyota Safety Sense 2.5+, 51 MPG combined, a spacious cabin with premium JBL audio, and legendary Toyota reliability make this the smart executive choice.', 'toyota-camry.jpg', 0),
('3 Series 320d', 'BMW', 2024, 'sedan', 5, 'diesel', 'manual', 4000.00, 'The ultimate driving machine in its most efficient form. A 2.0L diesel delivering 190hp with 400Nm of torque, mated to a slick 6-speed manual for pure driving engagement.', 'bmw-3-series.jpg', 0),
('Fortuner 4x4', 'Toyota', 2024, 'suv', 7, 'diesel', 'manual', 4500.00, 'The king of body-on-frame SUVs. Bulletproof 2.8L diesel engine, part-time 4WD with locking rear diff, and rugged capability that handles both city traffic and off-road trails with equal confidence.', 'toyota-fortuner.jpg', 0),
('Model Y Long Range', 'Tesla', 2024, 'suv', 5, 'electric', 'automatic', 5500.00, 'The world\'s best-selling electric SUV. Dual-motor AWD, 330-mile range, panoramic glass roof, Autopilot, and a cavernous interior with 76 cubic feet of cargo space. Zero emissions, maximum thrills.', 'tesla-model-y.jpg', 0),
('Tucson Hybrid', 'Hyundai', 2024, 'suv', 5, 'hybrid', 'automatic', 3500.00, 'A strikingly designed hybrid SUV. 1.6L turbocharged hybrid powertrain, parametric jewel grille, dual 10.25-inch displays, and Hyundai SmartSense safety suite for eco-conscious adventurers.', 'hyundai-tucson.jpg', 0),
('Defender V8', 'Land Rover', 2024, 'suv', 5, 'petrol', 'automatic', 11000.00, 'Raw capability meets supercharged power. A 5.0L supercharged V8 producing 518hp in the most capable off-road vehicle ever made. Dynamic air suspension, terrain response system, and unstoppable presence.', 'land-rover-defender.jpg', 0),
('Supra GR', 'Toyota', 2024, 'sports', 2, 'petrol', 'manual', 6000.00, 'The legendary nameplate reborn with a manual gearbox. BMW-sourced 3.0L inline-6 turbo producing 382hp, rear-wheel drive, and a perfectly balanced 50:50 weight distribution for pure driving nirvana.', 'toyota-supra.jpg', 0),
('AMG GT 63 S', 'Mercedes-Benz', 2024, 'sports', 4, 'petrol', 'automatic', 14000.00, 'The four-door supercar. A hand-built 4.0L twin-turbo V8 producing 630hp, AMG SPEEDSHIFT 9-speed, active aerodynamics, and a drift mode for those who demand the impossible from Mercedes-Benz.', 'mercedes-amg-gt.jpg', 0),
('F8 Tributo', 'Ferrari', 2024, 'sports', 2, 'petrol', 'automatic', 25000.00, 'The most powerful V8 in Ferrari history. 710hp twin-turbo engine, 0-100 km/h in 2.9 seconds, active aerodynamics, and a screaming exhaust note that defines the Italian thoroughbred experience.', 'ferrari-f8.jpg', 0),
('Flying Spur', 'Bentley', 2024, 'luxury', 5, 'hybrid', 'automatic', 14000.00, 'Grand touring luxury redefined. A 2.9L V6 hybrid producing 536hp, hand-stitched leather interior by Mulliner, rotating display screen, and the silent electric mode for zero-emission city cruising.', 'bentley-flying-spur.jpg', 0),
('Ghost', 'Rolls Royce', 2024, 'luxury', 5, 'petrol', 'automatic', 18000.00, 'Post Opulence redefined. A 6.75L twin-turbo V12 delivering 563hp through an 8-speed gearbox, planar suspension system, illuminated fascia with 850+ stars, and bespoke audio by Rolls-Royce.', 'rolls-royce-ghost.jpg', 0),
('LS 500h', 'Lexus', 2024, 'luxury', 5, 'hybrid', 'automatic', 8500.00, 'Japanese luxury at its absolute finest. A 3.5L v6 twin-turbo hybrid, hand-pleated door panels, 28-way power seats, Mark Levinson Reference surround sound, and Lexus Safety System+ 3.0.', 'lexus-ls500.jpg', 0),
('911 Cabriolet', 'Porsche', 2024, 'convertible', 2, 'petrol', 'manual', 10000.00, 'Open-top motoring perfection. The iconic flat-six in convertible form with a manual gearbox, sport exhaust, rear-wheel steering, and the timeless Porsche silhouette under open skies.', 'porsche-911-cab.jpg', 0),
('DB11 Volante', 'Aston Martin', 2024, 'convertible', 2, 'petrol', 'automatic', 16000.00, 'British elegance meets open-air exhilaration. A 4.0L twin-turbo V8 producing 528hp, hand-crafted Bridge of Weir leather, and a fabric roof that deploys in just 14 seconds at speeds up to 31mph.', 'aston-martin-db11.jpg', 0),
('M4 Competition', 'BMW', 2024, 'coupe', 4, 'petrol', 'manual', 7500.00, 'The pinnacle of the M division. A 3.0L twin-turbo inline-6 producing 503hp, carbon fiber roof, adaptive M suspension, and available in a pure 6-speed manual for the driving purists.', 'bmw-m4.jpg', 0),
('RC F', 'Lexus', 2024, 'coupe', 4, 'petrol', 'automatic', 6500.00, 'Japanese muscle meets luxury craftsmanship. A naturally aspirated 5.0L V8 producing 472hp, torque vectoring differential, carbon fiber aero package, and the unmistakable Lexus spindle grille.', 'lexus-rcf.jpg', 0),
('Golf GTI', 'Volkswagen', 2024, 'hatchback', 5, 'petrol', 'automatic', 2800.00, 'The original hot hatchback pioneer. A 2.0L TSI turbo producing 241hp, XDS electronic limited-slip differential, digital cockpit, and 50 years of GTI heritage packed into a practical five-door body.', 'vw-golf-gti.jpg', 0),
('i20 N', 'Hyundai', 2024, 'hatchback', 5, 'petrol', 'manual', 1800.00, 'A rally-inspired pocket rocket. A 1.6L turbocharged GDi producing 204hp, mechanical limited-slip diff, rev-matching, launch control, and N Corner Carving Differential for pure driving fun.', 'hyundai-i20n.jpg', 0),
('A-Class A250e', 'Mercedes-Benz', 2024, 'hatchback', 5, 'hybrid', 'automatic', 3500.00, 'Compact luxury goes plug-in. A 1.3L turbo plus electric motor producing 218hp combined, 42-mile electric range, MBUX voice assistant, and the sleekest hatchback design in its class.', 'mercedes-a-class.jpg', 0),
('Carnival', 'Kia', 2024, 'minivan', 7, 'diesel', 'automatic', 4000.00, 'The luxury people mover. A 2.2L CRDi diesel, VIP lounge second-row seats with leg rests, dual sunroofs, 12.3-inch dual displays, and Smart Power Sliding Doors for effortless family adventures.', 'kia-carnival.jpg', 0),
('Vellfire', 'Toyota', 2024, 'minivan', 7, 'hybrid', 'automatic', 6000.00, 'The ultimate luxury MPV. A 2.5L hybrid powertrain, ottomans-style captain seats with heating, dual power sliding doors, JBL premium audio, and a whisper-quiet cabin for VIP travel.', 'toyota-vellfire.jpg', 0),
('EQS 580', 'Mercedes-Benz', 2024, 'electric', 5, 'electric', 'automatic', 9000.00, 'The pinnacle of electric luxury. A 516hp dual-motor powertrain, 350-mile range, the mesmerizing 56-inch MBUX Hyperscreen, and a world-record 0.20 Cd drag coefficient for effortless efficiency.', 'mercedes-eqs.jpg', 0),
('Taycan Turbo S', 'Porsche', 2024, 'electric', 4, 'electric', 'automatic', 12000.00, 'Electric performance redefined. A 750hp dual-motor powertrain with overboost, 0-100 km/h in 2.8 seconds, 800V architecture for ultrafast charging, and unmistakable Porsche driving dynamics.', 'porsche-taycan.jpg', 0),
('iX M60', 'BMW', 2024, 'electric', 5, 'electric', 'automatic', 8500.00, 'The electric future of BMW M. A 610hp dual-motor setup, 0-100 km/h in 3.8 seconds, 357-mile range, sustainability-focused interior with recycled materials, and BMW Curved Display.', 'bmw-ix.jpg', 0);

-- =============================================
-- BOOKINGS TABLE
-- Stores car rental reservations linked to users and cars.
-- =============================================
CREATE TABLE IF NOT EXISTS bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    car_id INT NOT NULL,
    pickup_date DATE NOT NULL,
    return_date DATE NOT NULL,
    pickup_city VARCHAR(100) NOT NULL,
    license_number VARCHAR(50) NOT NULL,
    total_days INT NOT NULL,
    total_amount DECIMAL(10,2) NOT NULL,
    status ENUM('pending','approved','rejected','completed','cancelled') DEFAULT 'pending',
    cancellation_reason VARCHAR(255) DEFAULT NULL,
    admin_notes TEXT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (car_id) REFERENCES cars(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =============================================
-- PAYMENTS TABLE
-- Records payment transactions linked to bookings.
-- =============================================
CREATE TABLE IF NOT EXISTS payments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    booking_id INT NOT NULL,
    user_id INT NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    payment_method VARCHAR(50) DEFAULT 'credit_card',
    card_last_four VARCHAR(4) DEFAULT NULL,
    transaction_id VARCHAR(100) DEFAULT NULL,
    status ENUM('pending','processing','completed','failed','refunded') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =============================================
-- CONTACTS TABLE
-- Stores messages submitted via the contact form.
-- =============================================
CREATE TABLE IF NOT EXISTS contacts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20) DEFAULT NULL,
    subject VARCHAR(200) DEFAULT NULL,
    message TEXT NOT NULL,
    is_read TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =============================================
-- EMAIL LOGS TABLE (NEW)
-- Tracks every automated email sent by the system.
-- Used for auditing and debugging email delivery.
-- =============================================
CREATE TABLE IF NOT EXISTS email_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    recipient_email VARCHAR(100) NOT NULL,
    recipient_name VARCHAR(100) DEFAULT NULL,
    email_type ENUM('registration','booking_confirmation','payment_receipt','booking_cancelled') NOT NULL,
    subject VARCHAR(255) NOT NULL,
    body TEXT NOT NULL,
    reference_id INT DEFAULT NULL,
    status ENUM('sent','failed') DEFAULT 'sent',
    error_message TEXT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =============================================
-- REVIEWS TABLE (NEW)
-- Stores customer reviews/ratings for cars they have rented.
-- A user can only review a car they have an approved/completed booking for.
-- rating: 1-5 integer scale (validated in PHP before INSERT).
-- review_text: optional written feedback.
-- is_approved: admin can moderate reviews before they appear publicly.
-- =============================================
CREATE TABLE IF NOT EXISTS reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    car_id INT NOT NULL,
    booking_id INT NOT NULL,
    rating TINYINT NOT NULL CHECK (rating BETWEEN 1 AND 5),
    review_text TEXT DEFAULT NULL,
    is_approved TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (car_id) REFERENCES cars(id) ON DELETE CASCADE,
    FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =============================================
-- ACTIVITY LOGS TABLE (NEW)
-- Tracks all significant actions performed in the system.
-- Used for auditing, debugging, and security monitoring.
-- 
-- action_type examples: 'login', 'register', 'booking_created',
--   'payment_completed', 'booking_cancelled', 'car_added', 'car_updated'
-- 
-- user_type: differentiates between 'user' and 'admin' actions.
-- ip_address: stores the client IP for security audit trails.
-- details: JSON or free-text field for additional context.
-- =============================================
CREATE TABLE IF NOT EXISTS activity_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_type ENUM('user','admin') NOT NULL DEFAULT 'user',
    user_id INT DEFAULT NULL,
    action_type VARCHAR(50) NOT NULL,
    description VARCHAR(255) NOT NULL,
    details TEXT DEFAULT NULL,
    ip_address VARCHAR(45) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =============================================
-- PERFORMANCE INDEXES
-- Speed up frequently used queries.
-- 
-- WHY indexes matter:
--   Without indexes, MySQL scans every row (full table scan).
--   These composite indexes cover the most common WHERE + ORDER BY
--   combinations, allowing MySQL to find rows without scanning.
--
-- Composite index rule: put the most selective column FIRST,
-- followed by columns used in WHERE, then ORDER BY.
-- =============================================

-- Bookings: frequently filtered by user + status (dashboard, my-bookings)
CREATE INDEX idx_bookings_user_status ON bookings(user_id, status);

-- Bookings: admin filters by car + status
CREATE INDEX idx_bookings_car_status ON bookings(car_id, status);

-- Payments: looked up by booking_id when showing payment details
CREATE INDEX idx_payments_booking ON payments(booking_id, status);

-- Cars: homepage featured query, fleet page listing
CREATE INDEX idx_cars_active ON cars(status, is_available, featured);

-- Email logs: admin views filtered by type and sorted by date
CREATE INDEX idx_email_logs_type ON email_logs(email_type, created_at);

-- Contacts: admin inbox — unread first, newest first
CREATE INDEX idx_contacts_read ON contacts(is_read, created_at);

-- Reviews: fetch reviews for a specific car, ordered by newest
CREATE INDEX idx_reviews_car ON reviews(car_id, is_approved, created_at);

-- Activity logs: filter by action type and date for audit reports
CREATE INDEX idx_activity_user ON activity_logs(user_type, user_id, created_at);
CREATE INDEX idx_activity_action ON activity_logs(action_type, created_at);
