<?php
/**
 * ============================================================
 * LuxeDrive — Global Configuration File
 * ============================================================
 * 
 * This file centralizes ALL site-wide settings including database
 * credentials, brand details, email settings, and file paths.
 * Changing values here automatically updates the entire website.
 * 
 * SECURITY NOTE: In production, move DB credentials to environment
 * variables or a file outside the web root.
 * ============================================================
 */

// ─── Database Configuration ─────────────────────────────────
// These constants are used by db.php to establish the PDO connection.
define('DB_HOST', '127.0.0.1');       // Database server hostname
define('DB_PORT', '3306');            // XAMPP MySQL port
define('DB_NAME', 'car_rental');     // Database name (must exist in MySQL)
define('DB_USER', 'root');           // MySQL username (default for XAMPP)
define('DB_PASS', '');               // MySQL password (empty for XAMPP default)

// ─── Site / Brand Configuration ─────────────────────────────
// Update these to change the brand identity across all pages.
define('SITE_NAME', 'LuxeDrive');                          // Brand name shown in navbar, footer, emails
define('SITE_URL', 'http://localhost/car-rental');          // Base URL of the website
define('SITE_TAGLINE', 'Premium Luxury Car Rentals');       // Tagline used in meta tags & emails
define('UPLOAD_DIR', __DIR__ . '/../assets/uploads/');      // Absolute path for car image uploads
define('CURRENCY_SYMBOL', '₹');                             // Currency symbol for price formatting

// ─── Contact / Brand Details ────────────────────────────────
// Used in header, footer, about page, contact page, and email templates.
define('CONTACT_EMAIL', 'bookings@luxedrive.com');          // Public-facing contact email
define('CONTACT_PHONE', '+91 7814770511');                  // Contact phone number
define('CONTACT_ADDRESS', 'Sector 17, Chandigarh, Punjab 160017'); // Physical address

// ─── Email Configuration ────────────────────────────────────
// Controls automated email sending for registration & booking confirmations.
// MAIL_METHOD: 'php_mail' uses PHP's built-in mail() function (XAMPP/sendmail),
//              'smtp' would use an external SMTP server (not implemented here).
define('MAIL_FROM_EMAIL', 'noreply@luxedrive.com');         // "From" address on all outgoing emails
define('MAIL_FROM_NAME', 'LuxeDrive');                      // "From" display name
define('MAIL_METHOD', 'php_mail');                           // Email sending method

// ─── Available Car Types ────────────────────────────────────
// This array is used by the frontend filter and admin forms.
// Must match the ENUM values in the cars.car_type database column.
define('CAR_TYPES', serialize([
    'sedan'       => 'Sedan',
    'suv'         => 'SUV',
    'sports'      => 'Sports',
    'luxury'      => 'Luxury',
    'convertible' => 'Convertible',
    'coupe'       => 'Coupe',
    'hatchback'   => 'Hatchback',
    'minivan'     => 'Minivan',
    'electric'    => 'Electric',
]));

// ─── Fuel Types ─────────────────────────────────────────────
define('FUEL_TYPES', serialize([
    'petrol'   => 'Petrol',
    'diesel'   => 'Diesel',
    'electric' => 'Electric',
    'hybrid'   => 'Hybrid',
]));

// ─── Transmission Types ─────────────────────────────────────
define('TRANSMISSION_TYPES', serialize([
    'automatic' => 'Automatic',
    'manual'    => 'Manual',
]));

// ─── SEO / Meta Configuration ───────────────────────────────
// Used in <meta> tags for search engine optimization.
define('SITE_DESCRIPTION', 'LuxeDrive — India\'s premier luxury car rental service. Browse 150+ premium vehicles including Rolls Royce, Bentley, Porsche, Lamborghini, Tesla and more. Book online with free cancellation.');

// ─── Social Media Links ─────────────────────────────────────
// Used in the footer and anywhere social icons appear.
// Set a link to '' (empty string) to hide that icon.
define('SOCIAL_LINKS', serialize([
    'instagram' => 'https://instagram.com/luxedrive',
    'facebook'  => 'https://facebook.com/luxedrive',
    'twitter'   => 'https://twitter.com/luxedrive',
    'linkedin'  => 'https://linkedin.com/company/luxedrive',
]));

// ─── Working Hours ──────────────────────────────────────────
// Displayed on the contact page, footer, and homepage.
define('WORKING_HOURS', 'Mon–Sat: 9AM – 8PM | Sun: 10AM – 6PM');
