<?php
/**
 * ============================================================
 * LuxeDrive — HTML Email Templates
 * ============================================================
 * 
 * This file contains functions that generate branded HTML email
 * content for all automated email types:
 * 
 *  1. Registration Welcome Email
 *  2. Booking Confirmation Email (with full car + payment details)
 *  3. Booking Cancellation Email
 * 
 * All templates use inline CSS for maximum email client compatibility
 * (Gmail, Outlook, Yahoo). The design matches the LuxeDrive website
 * with dark background, gold accents, and premium typography.
 * 
 * These functions are called by the email functions in functions.php
 * and should NOT be called directly from page files.
 * ============================================================
 */

/**
 * Build the outer HTML wrapper/layout used by ALL email templates.
 *
 * Creates a responsive HTML email structure with:
 *  - Dark background (#0a0a0a) matching the website theme
 *  - Centered content container (max 600px)
 *  - LuxeDrive branded header with gold accent
 *  - Footer with contact info and unsubscribe note
 *
 * @param  string $title       The email heading displayed in the header
 * @param  string $innerHtml   The main content HTML to place inside the template
 * @return string              Complete HTML document string ready to send
 */
function buildEmailTemplate($title, $innerHtml) {
    $siteName = SITE_NAME;
    $siteUrl = SITE_URL;
    $contactEmail = CONTACT_EMAIL;
    $contactPhone = CONTACT_PHONE;
    $contactAddress = CONTACT_ADDRESS;
    $year = date('Y');

    return <<<HTML
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{$title}</title>
</head>
<body style="margin:0; padding:0; background-color:#0a0a0a; font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;">
    <table width="100%" cellpadding="0" cellspacing="0" style="background-color:#0a0a0a; padding:40px 20px;">
        <tr>
            <td align="center">
                <table width="600" cellpadding="0" cellspacing="0" style="max-width:600px; width:100%;">
                    
                    <!-- Header -->
                    <tr>
                        <td style="background: linear-gradient(135deg, #1a1a2e 0%, #0a0a0a 100%); padding:32px 40px; text-align:center; border-radius:16px 16px 0 0; border-bottom:2px solid #d4af37;">
                            <h1 style="margin:0; font-size:28px; letter-spacing:4px; color:#ffffff;">
                                LUXE<span style="color:#d4af37;">DRIVE</span>
                            </h1>
                            <p style="margin:8px 0 0; font-size:12px; color:#888; letter-spacing:3px; text-transform:uppercase;">
                                Premium Luxury Car Rentals
                            </p>
                        </td>
                    </tr>
                    
                    <!-- Body -->
                    <tr>
                        <td style="background-color:#111111; padding:40px; color:#e0e0e0; font-size:15px; line-height:1.8;">
                            {$innerHtml}
                        </td>
                    </tr>
                    
                    <!-- Footer -->
                    <tr>
                        <td style="background-color:#0d0d0d; padding:28px 40px; text-align:center; border-radius:0 0 16px 16px; border-top:1px solid #1a1a1a;">
                            <p style="margin:0 0 8px; font-size:13px; color:#666;">
                                {$contactAddress}
                            </p>
                            <p style="margin:0 0 8px; font-size:13px; color:#666;">
                                📞 {$contactPhone} &nbsp; | &nbsp; ✉ {$contactEmail}
                            </p>
                            <p style="margin:16px 0 0; font-size:12px; color:#444;">
                                &copy; {$year} {$siteName}. All rights reserved.
                            </p>
                        </td>
                    </tr>
                    
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
HTML;
}


/**
 * Generate the HTML content for a Registration Welcome Email.
 *
 * Creates a personalized welcome message with:
 *  - Greeting using the user's name
 *  - Three numbered steps to get started
 *  - CTA button linking to the car fleet page
 *
 * @param  string $userName  The registered user's full name
 * @return string            Complete HTML email ready to send
 *
 * @example
 *   $html = getRegistrationEmailHtml('Rahul Kapoor');
 */
function getRegistrationEmailHtml($userName) {
    $siteUrl = SITE_URL;
    $safeName = htmlspecialchars($userName, ENT_QUOTES, 'UTF-8');

    $inner = <<<HTML
        <h2 style="margin:0 0 20px; font-size:24px; color:#ffffff;">
            Welcome, {$safeName}! 🎉
        </h2>
        
        <p style="margin:0 0 16px; color:#ccc;">
            Thank you for joining <strong style="color:#d4af37;">LuxeDrive</strong> — India's premier luxury car rental service. Your account has been created successfully.
        </p>
        
        <p style="margin:0 0 20px; color:#ccc;">
            Here's how to get started:
        </p>
        
        <!-- Steps -->
        <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:28px;">
            <tr>
                <td style="padding:14px 16px; background:#1a1a1a; border-radius:10px; margin-bottom:8px;">
                    <table width="100%" cellpadding="0" cellspacing="0">
                        <tr>
                            <td width="40" style="vertical-align:top;">
                                <div style="width:32px; height:32px; background:rgba(212,175,55,0.15); border-radius:8px; text-align:center; line-height:32px; font-weight:bold; color:#d4af37; font-size:14px;">1</div>
                            </td>
                            <td style="padding-left:12px; color:#ccc; font-size:14px;">
                                <strong style="color:#fff;">Browse Our Fleet</strong><br>
                                Explore 150+ luxury, sports, and super cars.
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
            <tr><td style="height:8px;"></td></tr>
            <tr>
                <td style="padding:14px 16px; background:#1a1a1a; border-radius:10px;">
                    <table width="100%" cellpadding="0" cellspacing="0">
                        <tr>
                            <td width="40" style="vertical-align:top;">
                                <div style="width:32px; height:32px; background:rgba(212,175,55,0.15); border-radius:8px; text-align:center; line-height:32px; font-weight:bold; color:#d4af37; font-size:14px;">2</div>
                            </td>
                            <td style="padding-left:12px; color:#ccc; font-size:14px;">
                                <strong style="color:#fff;">Book Your Dream Car</strong><br>
                                Select dates, city, and complete secure payment.
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
            <tr><td style="height:8px;"></td></tr>
            <tr>
                <td style="padding:14px 16px; background:#1a1a1a; border-radius:10px;">
                    <table width="100%" cellpadding="0" cellspacing="0">
                        <tr>
                            <td width="40" style="vertical-align:top;">
                                <div style="width:32px; height:32px; background:rgba(212,175,55,0.15); border-radius:8px; text-align:center; line-height:32px; font-weight:bold; color:#d4af37; font-size:14px;">3</div>
                            </td>
                            <td style="padding-left:12px; color:#ccc; font-size:14px;">
                                <strong style="color:#fff;">Enjoy the Ride</strong><br>
                                We deliver to your doorstep. Drive in style!
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>
        
        <!-- CTA Button -->
        <table width="100%" cellpadding="0" cellspacing="0">
            <tr>
                <td align="center">
                    <a href="{$siteUrl}/cars.php" style="display:inline-block; padding:14px 36px; background:linear-gradient(135deg, #d4af37, #b8962e); color:#000; text-decoration:none; font-weight:bold; font-size:15px; border-radius:8px; letter-spacing:1px;">
                        🚗 EXPLORE OUR FLEET
                    </a>
                </td>
            </tr>
        </table>
HTML;

    return buildEmailTemplate('Welcome to LuxeDrive', $inner);
}


/**
 * Generate the HTML content for a Booking Confirmation Email.
 *
 * Creates a detailed confirmation receipt with:
 *  - Success banner with check icon
 *  - Booking reference number and transaction ID
 *  - Full car details (name, brand, type, fuel, transmission, seats, year)
 *  - Trip details (dates, city, license)
 *  - Payment breakdown (rate × days = total)
 *  - CTA to view booking in dashboard
 *
 * @param  array $booking  Associative array from getBookingWithDetails()
 * @return string          Complete HTML email ready to send
 */
function getBookingConfirmationEmailHtml($booking) {
    $siteUrl = SITE_URL;
    $carName = htmlspecialchars($booking['brand'] . ' ' . $booking['car_name'], ENT_QUOTES, 'UTF-8');
    $carType = ucfirst($booking['car_type']);
    $fuel = ucfirst($booking['fuel_type']);
    $transmission = ucfirst($booking['transmission']);
    $seats = $booking['seats'];
    $year = $booking['model_year'];
    $pickupDate = date('D, M j, Y', strtotime($booking['pickup_date']));
    $returnDate = date('D, M j, Y', strtotime($booking['return_date']));
    $city = htmlspecialchars($booking['pickup_city'], ENT_QUOTES, 'UTF-8');
    $days = $booking['total_days'];
    $dailyRate = number_format($booking['price_per_day'], 2);
    $totalAmount = number_format($booking['total_amount'], 2);
    $txnId = $booking['transaction_id'] ?? 'N/A';
    $bookingId = $booking['id'];
    $currencySymbol = CURRENCY_SYMBOL;

    $inner = <<<HTML
        <!-- Success Icon -->
        <div style="text-align:center; margin-bottom:28px;">
            <div style="width:64px; height:64px; background:rgba(46,204,113,0.15); border-radius:50%; display:inline-flex; align-items:center; justify-content:center; font-size:32px;">
                ✅
            </div>
            <h2 style="margin:16px 0 4px; font-size:22px; color:#ffffff;">Booking Confirmed!</h2>
            <p style="margin:0; color:#888; font-size:14px;">Your luxury ride has been successfully reserved.</p>
        </div>
        
        <!-- Booking Reference -->
        <div style="background:rgba(212,175,55,0.1); border:1px solid rgba(212,175,55,0.25); border-radius:10px; padding:14px 20px; text-align:center; margin-bottom:24px;">
            <span style="color:#888; font-size:12px; text-transform:uppercase; letter-spacing:2px;">Booking #{$bookingId}</span>
            <br>
            <span style="color:#d4af37; font-weight:bold; font-size:16px; letter-spacing:1px;">TXN: {$txnId}</span>
        </div>
        
        <!-- Car Details -->
        <h3 style="margin:0 0 12px; font-size:14px; color:#d4af37; text-transform:uppercase; letter-spacing:2px;">🚗 Vehicle Details</h3>
        <table width="100%" cellpadding="0" cellspacing="0" style="background:#1a1a1a; border-radius:10px; margin-bottom:20px;">
            <tr>
                <td style="padding:16px 20px; border-bottom:1px solid #222;">
                    <strong style="color:#fff; font-size:18px;">{$carName}</strong>
                </td>
            </tr>
            <tr>
                <td style="padding:12px 20px;">
                    <table width="100%" cellpadding="0" cellspacing="0">
                        <tr>
                            <td width="50%" style="padding:4px 0; color:#aaa; font-size:13px;">🏷 Type: <strong style="color:#ddd;">{$carType}</strong></td>
                            <td width="50%" style="padding:4px 0; color:#aaa; font-size:13px;">👥 Seats: <strong style="color:#ddd;">{$seats}</strong></td>
                        </tr>
                        <tr>
                            <td style="padding:4px 0; color:#aaa; font-size:13px;">⛽ Fuel: <strong style="color:#ddd;">{$fuel}</strong></td>
                            <td style="padding:4px 0; color:#aaa; font-size:13px;">⚙ {$transmission}</td>
                        </tr>
                        <tr>
                            <td style="padding:4px 0; color:#aaa; font-size:13px;">📅 Year: <strong style="color:#ddd;">{$year}</strong></td>
                            <td style="padding:4px 0; color:#aaa; font-size:13px;">💰 {$currencySymbol}{$dailyRate}/day</td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>
        
        <!-- Trip Details -->
        <h3 style="margin:0 0 12px; font-size:14px; color:#d4af37; text-transform:uppercase; letter-spacing:2px;">📍 Trip Details</h3>
        <table width="100%" cellpadding="0" cellspacing="0" style="background:#1a1a1a; border-radius:10px; margin-bottom:20px;">
            <tr>
                <td style="padding:12px 20px; border-bottom:1px solid #222; color:#aaa; font-size:14px;">
                    📅 Pickup: <strong style="color:#fff;">{$pickupDate}</strong>
                </td>
            </tr>
            <tr>
                <td style="padding:12px 20px; border-bottom:1px solid #222; color:#aaa; font-size:14px;">
                    📅 Return: <strong style="color:#fff;">{$returnDate}</strong>
                </td>
            </tr>
            <tr>
                <td style="padding:12px 20px; color:#aaa; font-size:14px;">
                    📍 Pickup City: <strong style="color:#fff;">{$city}</strong>
                </td>
            </tr>
        </table>
        
        <!-- Payment Breakdown -->
        <h3 style="margin:0 0 12px; font-size:14px; color:#d4af37; text-transform:uppercase; letter-spacing:2px;">💳 Payment Summary</h3>
        <table width="100%" cellpadding="0" cellspacing="0" style="background:#1a1a1a; border-radius:10px; margin-bottom:28px;">
            <tr>
                <td style="padding:10px 20px; color:#aaa; font-size:14px;">Daily Rate</td>
                <td style="padding:10px 20px; color:#fff; font-size:14px; text-align:right;">{$currencySymbol}{$dailyRate}</td>
            </tr>
            <tr>
                <td style="padding:10px 20px; color:#aaa; font-size:14px;">Duration</td>
                <td style="padding:10px 20px; color:#fff; font-size:14px; text-align:right;">{$days} day(s)</td>
            </tr>
            <tr>
                <td colspan="2" style="padding:0 20px;"><div style="border-top:2px solid #d4af37;"></div></td>
            </tr>
            <tr>
                <td style="padding:14px 20px; color:#fff; font-size:16px; font-weight:bold;">Total Paid</td>
                <td style="padding:14px 20px; color:#d4af37; font-size:18px; font-weight:bold; text-align:right;">{$currencySymbol}{$totalAmount}</td>
            </tr>
        </table>
        
        <!-- CTA Button -->
        <table width="100%" cellpadding="0" cellspacing="0">
            <tr>
                <td align="center">
                    <a href="{$siteUrl}/my-bookings.php" style="display:inline-block; padding:14px 36px; background:linear-gradient(135deg, #d4af37, #b8962e); color:#000; text-decoration:none; font-weight:bold; font-size:15px; border-radius:8px; letter-spacing:1px;">
                        VIEW MY BOOKINGS
                    </a>
                </td>
            </tr>
        </table>
HTML;

    return buildEmailTemplate('Booking Confirmed — LuxeDrive', $inner);
}


/**
 * Generate the HTML content for a Booking Cancellation Email.
 *
 * Creates a cancellation notice with:
 *  - Warning icon and heading
 *  - Booking reference number
 *  - Car name and trip dates
 *  - Explanation of next steps (refund info)
 *  - CTA to browse fleet for a new booking
 *
 * @param  array $booking  Associative array from getBookingWithDetails()
 * @return string          Complete HTML email ready to send
 */
function getBookingCancelledEmailHtml($booking) {
    $siteUrl = SITE_URL;
    $carName = htmlspecialchars($booking['brand'] . ' ' . $booking['car_name'], ENT_QUOTES, 'UTF-8');
    $pickupDate = date('D, M j, Y', strtotime($booking['pickup_date']));
    $returnDate = date('D, M j, Y', strtotime($booking['return_date']));
    $totalAmount = number_format($booking['total_amount'], 2);
    $bookingId = $booking['id'];
    $currencySymbol = CURRENCY_SYMBOL;

    $inner = <<<HTML
        <!-- Cancel Icon -->
        <div style="text-align:center; margin-bottom:28px;">
            <div style="width:64px; height:64px; background:rgba(231,76,60,0.15); border-radius:50%; display:inline-flex; align-items:center; justify-content:center; font-size:32px;">
                ❌
            </div>
            <h2 style="margin:16px 0 4px; font-size:22px; color:#ffffff;">Booking Cancelled</h2>
            <p style="margin:0; color:#888; font-size:14px;">Your booking #{$bookingId} has been cancelled.</p>
        </div>
        
        <!-- Booking Summary -->
        <table width="100%" cellpadding="0" cellspacing="0" style="background:#1a1a1a; border-radius:10px; margin-bottom:24px;">
            <tr>
                <td style="padding:16px 20px; border-bottom:1px solid #222;">
                    <strong style="color:#fff; font-size:16px;">🚗 {$carName}</strong>
                </td>
            </tr>
            <tr>
                <td style="padding:12px 20px; color:#aaa; font-size:14px;">
                    📅 {$pickupDate} — {$returnDate}
                </td>
            </tr>
            <tr>
                <td style="padding:12px 20px; border-top:1px solid #222; color:#aaa; font-size:14px;">
                    💰 Amount: <strong style="color:#e74c3c;">{$currencySymbol}{$totalAmount}</strong>
                </td>
            </tr>
        </table>
        
        <p style="color:#ccc; font-size:14px; margin-bottom:24px;">
            If a payment was made for this booking, a refund will be processed within 5–7 business days to your original payment method. If you have questions, please contact our support team.
        </p>
        
        <!-- CTA Button -->
        <table width="100%" cellpadding="0" cellspacing="0">
            <tr>
                <td align="center">
                    <a href="{$siteUrl}/cars.php" style="display:inline-block; padding:14px 36px; background:linear-gradient(135deg, #d4af37, #b8962e); color:#000; text-decoration:none; font-weight:bold; font-size:15px; border-radius:8px; letter-spacing:1px;">
                        BROWSE OUR FLEET
                    </a>
                </td>
            </tr>
        </table>
HTML;

    return buildEmailTemplate('Booking Cancelled — LuxeDrive', $inner);
}


/**
 * Generate the HTML content for a Payment Receipt Email.
 *
 * Creates a payment-specific confirmation with:
 *  - Success payment icon
 *  - Transaction ID and payment method
 *  - Amount charged and card last-four
 *  - Car name and booking dates (brief)
 *  - CTA to view booking details
 *
 * This is separate from the booking confirmation email and focuses
 * specifically on the financial transaction details.
 *
 * @param  array $booking  Associative array from getBookingWithDetails()
 * @return string          Complete HTML email ready to send
 */
function getPaymentReceiptEmailHtml($booking) {
    $siteUrl = SITE_URL;
    $carName = htmlspecialchars($booking['brand'] . ' ' . $booking['car_name'], ENT_QUOTES, 'UTF-8');
    $totalAmount = number_format($booking['total_amount'], 2);
    $dailyRate = number_format($booking['price_per_day'], 2);
    $days = $booking['total_days'];
    $txnId = $booking['transaction_id'] ?? 'N/A';
    $cardLast4 = $booking['card_last_four'] ?? '••••';
    $paymentMethod = ucfirst(str_replace('_', ' ', $booking['payment_method'] ?? 'Credit Card'));
    $bookingId = $booking['id'];
    $currencySymbol = CURRENCY_SYMBOL;
    $paymentDate = isset($booking['payment_date']) ? date('D, M j, Y \a\t g:i A', strtotime($booking['payment_date'])) : date('D, M j, Y \a\t g:i A');
    $pickupDate = date('M j, Y', strtotime($booking['pickup_date']));
    $returnDate = date('M j, Y', strtotime($booking['return_date']));

    $inner = <<<HTML
        <!-- Payment Success Icon -->
        <div style="text-align:center; margin-bottom:28px;">
            <div style="width:64px; height:64px; background:rgba(212,175,55,0.15); border-radius:50%; display:inline-flex; align-items:center; justify-content:center; font-size:32px;">
                💳
            </div>
            <h2 style="margin:16px 0 4px; font-size:22px; color:#ffffff;">Payment Received!</h2>
            <p style="margin:0; color:#888; font-size:14px;">Your payment has been processed successfully.</p>
        </div>
        
        <!-- Transaction Details -->
        <table width="100%" cellpadding="0" cellspacing="0" style="background:#1a1a1a; border-radius:10px; margin-bottom:20px;">
            <tr>
                <td style="padding:16px 20px; border-bottom:1px solid #222; text-align:center;">
                    <span style="color:#888; font-size:11px; text-transform:uppercase; letter-spacing:2px;">Transaction ID</span><br>
                    <span style="color:#d4af37; font-weight:bold; font-size:18px; letter-spacing:1px;">{$txnId}</span>
                </td>
            </tr>
            <tr>
                <td style="padding:12px 20px;">
                    <table width="100%" cellpadding="0" cellspacing="0">
                        <tr>
                            <td width="50%" style="padding:6px 0; color:#aaa; font-size:13px;">📅 Date</td>
                            <td width="50%" style="padding:6px 0; color:#fff; font-size:13px; text-align:right;">{$paymentDate}</td>
                        </tr>
                        <tr>
                            <td style="padding:6px 0; color:#aaa; font-size:13px;">💳 Method</td>
                            <td style="padding:6px 0; color:#fff; font-size:13px; text-align:right;">{$paymentMethod}</td>
                        </tr>
                        <tr>
                            <td style="padding:6px 0; color:#aaa; font-size:13px;">🔒 Card</td>
                            <td style="padding:6px 0; color:#fff; font-size:13px; text-align:right;">•••• •••• •••• {$cardLast4}</td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>
        
        <!-- Booking Summary -->
        <h3 style="margin:0 0 12px; font-size:14px; color:#d4af37; text-transform:uppercase; letter-spacing:2px;">📋 Booking Summary</h3>
        <table width="100%" cellpadding="0" cellspacing="0" style="background:#1a1a1a; border-radius:10px; margin-bottom:20px;">
            <tr>
                <td style="padding:14px 20px; border-bottom:1px solid #222;">
                    <strong style="color:#fff; font-size:16px;">🚗 {$carName}</strong>
                    <br><span style="color:#888; font-size:13px;">Booking #{$bookingId} · {$pickupDate} — {$returnDate}</span>
                </td>
            </tr>
        </table>
        
        <!-- Amount Breakdown -->
        <h3 style="margin:0 0 12px; font-size:14px; color:#d4af37; text-transform:uppercase; letter-spacing:2px;">💰 Payment Breakdown</h3>
        <table width="100%" cellpadding="0" cellspacing="0" style="background:#1a1a1a; border-radius:10px; margin-bottom:28px;">
            <tr>
                <td style="padding:10px 20px; color:#aaa; font-size:14px;">Daily Rate</td>
                <td style="padding:10px 20px; color:#fff; font-size:14px; text-align:right;">{$currencySymbol}{$dailyRate}</td>
            </tr>
            <tr>
                <td style="padding:10px 20px; color:#aaa; font-size:14px;">Duration</td>
                <td style="padding:10px 20px; color:#fff; font-size:14px; text-align:right;">{$days} day(s)</td>
            </tr>
            <tr>
                <td style="padding:10px 20px; color:#aaa; font-size:14px;">Insurance & GST</td>
                <td style="padding:10px 20px; color:#2ecc71; font-size:14px; text-align:right;">Included</td>
            </tr>
            <tr>
                <td colspan="2" style="padding:0 20px;"><div style="border-top:2px solid #d4af37;"></div></td>
            </tr>
            <tr>
                <td style="padding:14px 20px; color:#fff; font-size:16px; font-weight:bold;">Amount Charged</td>
                <td style="padding:14px 20px; color:#d4af37; font-size:18px; font-weight:bold; text-align:right;">{$currencySymbol}{$totalAmount}</td>
            </tr>
        </table>
        
        <p style="color:#888; font-size:13px; text-align:center; margin-bottom:24px;">
            This receipt serves as proof of payment. Please save this email for your records.
        </p>
        
        <!-- CTA Button -->
        <table width="100%" cellpadding="0" cellspacing="0">
            <tr>
                <td align="center">
                    <a href="{$siteUrl}/my-bookings.php" style="display:inline-block; padding:14px 36px; background:linear-gradient(135deg, #d4af37, #b8962e); color:#000; text-decoration:none; font-weight:bold; font-size:15px; border-radius:8px; letter-spacing:1px;">
                        VIEW BOOKING DETAILS
                    </a>
                </td>
            </tr>
        </table>
HTML;

    return buildEmailTemplate('Payment Receipt — LuxeDrive', $inner);
}
