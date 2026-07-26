<?php
/**
 * ============================================================
 * LuxeDrive â€” Backend Helper Functions
 * ============================================================
 * 
 * This file contains all reusable utility functions used across
 * the car rental application. Functions are organized by category:
 * 
 *  1. INPUT SANITIZATION & VALIDATION
 *  2. NAVIGATION & FLASH MESSAGES
 *  3. FORMATTING HELPERS
 *  4. CAR IMAGE HANDLING
 *  5. UI HELPERS (badges, time formatting)
 *  6. DATABASE QUERY HELPERS
 *  7. EMAIL SENDING FUNCTIONS
 *  8. BOOKING CALCULATION HELPERS
 * 
 * Every function includes a full PHPDoc block explaining its
 * purpose, parameters, return type, and usage example.
 * ============================================================
 */

// Include email templates (HTML builders for automated emails)
require_once __DIR__ . '/email-templates.php';


// â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
// 1. INPUT SANITIZATION & VALIDATION
// â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•

/**
 * Sanitize user input to prevent XSS (Cross-Site Scripting) attacks.
 *
 * Trims whitespace from both ends and converts special characters
 * (like <, >, ", ') into their HTML entity equivalents so they
 * render as text instead of being interpreted as HTML or JavaScript.
 *
 * @param  string $data  The raw user input to sanitize
 * @return string        The sanitized, safe-to-display string
 *
 * @example
 *   $name = sanitize($_POST['name']);
 *   // Input:  '  <script>alert("xss")</script>  '
 *   // Output: '&lt;script&gt;alert(&quot;xss&quot;)&lt;/script&gt;'
 */
function sanitize($data) {
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

/**
 * Validate whether a given string is a properly formatted email address.
 *
 * Uses PHP's built-in FILTER_VALIDATE_EMAIL which checks for the
 * presence of @ symbol, valid domain format, and proper structure.
 *
 * @param  string $email  The email address to validate
 * @return bool           True if the email format is valid, false otherwise
 *
 * @example
 *   isValidEmail('user@example.com');  // true
 *   isValidEmail('not-an-email');      // false
 */
function isValidEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Validate whether a date string is in a valid Y-m-d format and represents
 * a real calendar date.
 *
 * First checks if the string matches YYYY-MM-DD pattern, then verifies
 * the date actually exists (e.g., rejects Feb 30).
 *
 * @param  string $date  The date string to validate (expected: 'Y-m-d')
 * @return bool          True if valid date, false otherwise
 *
 * @example
 *   isValidDate('2026-04-15');  // true
 *   isValidDate('2026-02-30');  // false (invalid day)
 *   isValidDate('not-a-date');  // false
 */
function isValidDate($date) {
    $d = DateTime::createFromFormat('Y-m-d', $date);
    return $d && $d->format('Y-m-d') === $date;
}


// â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
// 2. NAVIGATION & FLASH MESSAGES
// â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•

/**
 * Perform an HTTP redirect to the specified URL and stop script execution.
 *
 * Sends a "Location" header to the browser, causing it to navigate
 * to the given URL. The exit() call ensures no further PHP code
 * runs after the redirect is issued.
 *
 * @param  string $url  The URL or relative path to redirect to
 * @return void         (script terminates â€” never returns)
 *
 * @example
 *   redirect('dashboard.php');       // Relative redirect
 *   redirect('login.php?error=1');   // With query string
 */
function redirect($url) {
    header("Location: $url");
    exit;
}

/**
 * Store a flash message in the session for display on the next page load.
 *
 * Flash messages are one-time notifications (success, error, info) that
 * persist across a single redirect. They are stored in $_SESSION and
 * automatically cleared after being retrieved by getFlash().
 *
 * @param  string $type     The message category: 'success', 'error', 'info'
 * @param  string $message  The message text to display
 * @return void
 *
 * @example
 *   setFlash('success', 'Your booking has been confirmed!');
 *   setFlash('error', 'Invalid email or password.');
 */
function setFlash($type, $message) {
    $_SESSION['flash_' . $type] = $message;
}

/**
 * Retrieve and clear a flash message from the session.
 *
 * Reads the message stored under the given type key, removes it from
 * the session (so it won't show again on refresh), and returns the text.
 * Returns null if no message of that type exists.
 *
 * @param  string      $type  The message category to retrieve: 'success', 'error'
 * @return string|null        The message text, or null if none exists
 *
 * @example
 *   $msg = getFlash('success');  // 'Booking confirmed!' or null
 */
function getFlash($type) {
    $key = 'flash_' . $type;
    if (isset($_SESSION[$key])) {
        $msg = $_SESSION[$key];
        unset($_SESSION[$key]);
        return $msg;
    }
    return null;
}


// â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
// 3. FORMATTING HELPERS
// â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•

/**
 * Format a numeric amount as currency with the configured symbol.
 *
 * Prepends the CURRENCY_SYMBOL constant (â‚¹) and formats the number
 * with two decimal places and comma separators for thousands.
 *
 * @param  float  $amount  The numeric amount to format
 * @return string          Formatted currency string (e.g., 'â‚¹15,000.00')
 *
 * @example
 *   formatCurrency(15000);     // 'â‚¹15,000.00'
 *   formatCurrency(1234.5);    // 'â‚¹1,234.50'
 */
function formatCurrency($amount) {
    return CURRENCY_SYMBOL . number_format($amount, 2);
}

/**
 * Generate a unique transaction ID for payment records.
 *
 * Creates a random 19-character string starting with 'TXN' prefix,
 * followed by 16 random hexadecimal characters. Uses cryptographically
 * secure random_bytes() for uniqueness.
 *
 * @return string  A unique transaction ID (e.g., 'TXN3A7F9B2C1D4E8F0A')
 *
 * @example
 *   $txnId = generateTransactionId();  // 'TXNA3B7F9C2D1E4F8A0'
 */
function generateTransactionId() {
    return 'TXN' . strtoupper(bin2hex(random_bytes(8)));
}


// â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
// 4. CAR IMAGE HANDLING
// â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•

/**
 * Get the display-ready image path for a car on the frontend.
 *
 * Checks if an uploaded image file exists in the assets/uploads/
 * directory. If found (and it's not the default placeholder), returns
 * that local path. Otherwise, returns a unique fallback URL from
 * Unsplash that matches the car model.
 *
 * @param  string $image  The image filename stored in the database
 * @return string         A relative file path or external URL for the image
 *
 * @example
 *   getCarImage('rolls-royce-phantom.jpg');  
 *   // Returns 'assets/uploads/rolls-royce-phantom.jpg' if file exists
 *   // OR returns the Unsplash fallback URL for that model
 */
function getCarImage($image, $brand = '', $name = '') {
    $uploadPath = __DIR__ . '/../assets/uploads/' . $image;
    if ($image && $image !== 'default-car.jpg' && file_exists($uploadPath) && filesize($uploadPath) > 3000) {
        return 'assets/uploads/' . $image;
    }
    // If brand/name provided, use the accurate name-based lookup
    if (!empty($brand) && !empty($name)) {
        return getCarImageByName($brand, $name, $image);
    }
    return _getUniqueCarFallback($image);
}

/**
 * Get image URL by car brand + model name (most accurate method).
 * Uses Unsplash's CDN search to return a photo matching the exact car.
 *
 * @param  string $brand  The car brand (e.g. 'BMW', 'Mercedes-Benz')
 * @param  string $name   The car model name (e.g. 'M4 Competition')
 * @param  string $image  The DB image filename (used as fallback key)
 * @return string         A working image URL for this specific car
 */
function getCarImageByName($brand, $name, $image = '') {
    // If a local file exists, use it (use __DIR__ for path reliability from any page)
    if (!empty($image) && $image !== 'default-car.jpg') {
        $absPath = __DIR__ . '/../assets/uploads/' . $image;
        if (file_exists($absPath) && filesize($absPath) > 3000) {
            // Return web-relative path based on whether we're in admin or root
            return (strpos($_SERVER['SCRIPT_NAME'] ?? '', '/admin/') !== false)
                ? '../assets/uploads/' . $image
                : 'assets/uploads/' . $image;
        }
    }

    // DIRECT CAR IMAGE MAP - Brand + Model => Stable images.unsplash.com ID
    // These are permanent direct photo IDs, never expire.
    $directMap = [
        // ROLLS ROYCE
        'rolls royce phantom'           => 'https://images.unsplash.com/photo-1631214548473-cb094895689c?w=800&h=500&fit=crop&auto=format',
        'rolls royce ghost'             => 'https://images.unsplash.com/photo-1549317661-bd32c8ce0db2?w=800&h=500&fit=crop&auto=format',
        'rolls royce wraith'            => 'https://images.unsplash.com/photo-1582650625119-3a31f8fa2699?w=800&h=500&fit=crop&auto=format',
        'rolls royce cullinan'          => 'https://images.unsplash.com/photo-1628857673583-2b137ccaa08f?w=800&h=500&fit=crop&auto=format',
        'rolls royce dawn'              => 'https://images.unsplash.com/photo-1617550523898-4ab9ab38c2f5?w=800&h=500&fit=crop&auto=format',
        // BENTLEY
        'bentley continental gt'        => 'https://images.unsplash.com/photo-1580273916550-e323be2ae537?w=800&h=500&fit=crop&auto=format',
        'bentley continental'           => 'https://images.unsplash.com/photo-1580273916550-e323be2ae537?w=800&h=500&fit=crop&auto=format',
        'bentley flying spur'           => 'https://images.unsplash.com/photo-1533106418989-88406c7cc8ca?w=800&h=500&fit=crop&auto=format',
        'bentley-continental.jpg'       => 'https://images.unsplash.com/photo-1580273916550-e323be2ae537?w=800&h=500&fit=crop&auto=format',
        'bentley-flying-spur.jpg'       => 'https://images.unsplash.com/photo-1533106418989-88406c7cc8ca?w=800&h=500&fit=crop&auto=format',
        'bentley-mulsanne.jpg'          => 'https://images.unsplash.com/photo-1566274360959-1e6d6d1f48b5?w=800&h=500&fit=crop&auto=format',
        'bentley-bentayga.jpg'          => 'https://images.unsplash.com/photo-1617788137989-06c89f7b07a0?w=800&h=500&fit=crop&auto=format',
        // MERCEDES-BENZ
        'mercedes-s-class.jpg'          => 'https://images.unsplash.com/photo-1618843479313-40f8afb4b4d8?w=800&h=500&fit=crop&auto=format',
        'mercedes-e-class.jpg'          => 'https://images.unsplash.com/photo-1541443131876-44b03de101c5?w=800&h=500&fit=crop&auto=format',
        'mercedes-gla.jpg'              => 'https://images.unsplash.com/photo-1605559424843-9e4c228bf1c2?w=800&h=500&fit=crop&auto=format',
        'mercedes-amg-gt.jpg'           => 'https://images.unsplash.com/photo-1544896526-36c3a5d7a8ce?w=800&h=500&fit=crop&auto=format',
        'mercedes-a-class.jpg'          => 'https://images.unsplash.com/photo-1617531653332-bd46c24f2068?w=800&h=500&fit=crop&auto=format',
        'mercedes-eqs.jpg'              => 'https://images.unsplash.com/photo-1619434576890-50e65da0b1bd?w=800&h=500&fit=crop&auto=format',
        'mercedes-c-class.jpg'          => 'https://images.unsplash.com/photo-1553440569-bcc63803a83d?w=800&h=500&fit=crop&auto=format',
        'mercedes-glc.jpg'              => 'https://images.unsplash.com/photo-1550317138-10000687a72b?w=800&h=500&fit=crop&auto=format',
        'mercedes-gle.jpg'              => 'https://images.unsplash.com/photo-1642332169413-4d0a06c7d1f6?w=800&h=500&fit=crop&auto=format',
        // BMW
        'bmw-7-series.jpg'              => 'https://images.unsplash.com/photo-1555215695-3004980ad54e?w=800&h=500&fit=crop&auto=format',
        'bmw-x5.jpg'                    => 'https://images.unsplash.com/photo-1617814076367-b759c7d7e738?w=800&h=500&fit=crop&auto=format',
        'bmw-x6.jpg'                    => 'https://images.unsplash.com/photo-1580274437636-1d4d66d7a4ae?w=800&h=500&fit=crop&auto=format',
        'bmw-x7.jpg'                    => 'https://images.unsplash.com/photo-1622185135505-2d795b710b17?w=800&h=500&fit=crop&auto=format',
        'bmw-3-series.jpg'              => 'https://images.unsplash.com/photo-1556800572-1b8aeef2c54f?w=800&h=500&fit=crop&auto=format',
        'bmw-m3.jpg'                    => 'https://images.unsplash.com/photo-1501066927591-314112b5888e?w=800&h=500&fit=crop&auto=format',
        'bmw-m4.jpg'                    => 'https://images.unsplash.com/photo-1523983388277-336a66bf9bcd?w=800&h=500&fit=crop&auto=format',
        'bmw-m5.jpg'                    => 'https://images.unsplash.com/photo-1616422285623-13ff0162193c?w=800&h=500&fit=crop&auto=format',
        'bmw-m5-competition.jpg'        => 'https://images.unsplash.com/photo-1616422285623-13ff0162193c?w=800&h=500&fit=crop&auto=format',
        'bmw-ix.jpg'                    => 'https://images.unsplash.com/photo-1651680085525-0b1a8eb2d5b7?w=800&h=500&fit=crop&auto=format',
        'bmw-z4.jpg'                    => 'https://images.unsplash.com/photo-1612825173281-9a193378527e?w=800&h=500&fit=crop&auto=format',
        'bmw-i4.jpg'                    => 'https://images.unsplash.com/photo-1642332172866-2f69deca9e50?w=800&h=500&fit=crop&auto=format',
        // LAND ROVER
        'range-rover-autobiography.jpg' => 'https://images.unsplash.com/photo-1519748771451-a94c596fad67?w=800&h=500&fit=crop&auto=format',
        'range-rover.jpg'               => 'https://images.unsplash.com/photo-1519748771451-a94c596fad67?w=800&h=500&fit=crop&auto=format',
        'land-rover-defender.jpg'       => 'https://images.unsplash.com/photo-1613061527119-56ad37b8a581?w=800&h=500&fit=crop&auto=format',
        'land-rover-discovery.jpg'      => 'https://images.unsplash.com/photo-1527167616673-6cf5af74cbc8?w=800&h=500&fit=crop&auto=format',
        'land-rover-freelander.jpg'     => 'https://images.unsplash.com/photo-1559416523-140ddc3d238c?w=800&h=500&fit=crop&auto=format',
        // PORSCHE
        'porsche-911.jpg'               => 'https://images.unsplash.com/photo-1503376780353-7e6692767b70?w=800&h=500&fit=crop&auto=format',
        'porsche-911-cab.jpg'           => 'https://images.unsplash.com/photo-1614200187524-dc4b892acf16?w=800&h=500&fit=crop&auto=format',
        'porsche-taycan.jpg'            => 'https://images.unsplash.com/photo-1611859266238-4b98091d9d9b?w=800&h=500&fit=crop&auto=format',
        'porsche-panamera.jpg'          => 'https://images.unsplash.com/photo-1580414477279-93f5f17d4c68?w=800&h=500&fit=crop&auto=format',
        'porsche-cayenne.jpg'           => 'https://images.unsplash.com/photo-1649077773989-2b0e0de975a1?w=800&h=500&fit=crop&auto=format',
        'porsche-macan.jpg'             => 'https://images.unsplash.com/photo-1548539867-72a25a82e7d4?w=800&h=500&fit=crop&auto=format',
        // AUDI
        'audi-a8.jpg'                   => 'https://images.unsplash.com/photo-1543796076-c5e65e96f4ae?w=800&h=500&fit=crop&auto=format',
        'audi-rs5.jpg'                  => 'https://images.unsplash.com/photo-1603584173870-7f23fdae1b7a?w=800&h=500&fit=crop&auto=format',
        'audi-rs7.jpg'                  => 'https://images.unsplash.com/photo-1603584173870-7f23fdae1b7a?w=800&h=500&fit=crop&auto=format',
        'audi-r8.jpg'                   => 'https://images.unsplash.com/photo-1503736334956-4c8f8e4dc39e?w=800&h=500&fit=crop&auto=format',
        'audi-a4.jpg'                   => 'https://images.unsplash.com/photo-1600712242805-5f78671b24da?w=800&h=500&fit=crop&auto=format',
        'audi-a3.jpg'                   => 'https://images.unsplash.com/photo-1549399542-7e3f8b79c341?w=800&h=500&fit=crop&auto=format',
        'audi-q8.jpg'                   => 'https://images.unsplash.com/photo-1591293835940-934a7c4f2d9b?w=800&h=500&fit=crop&auto=format',
        'audi-q5.jpg'                   => 'https://images.unsplash.com/photo-1617815943038-c618e5a61aba?w=800&h=500&fit=crop&auto=format',
        'audi-e-tron.jpg'               => 'https://images.unsplash.com/photo-1635515259528-df2a789be19d?w=800&h=500&fit=crop&auto=format',
        // JAGUAR
        'jaguar-f-type-r.jpg'           => 'https://images.unsplash.com/photo-1544636331-e26879cd4d9b?w=800&h=500&fit=crop&auto=format',
        'jaguar-f-type.jpg'             => 'https://images.unsplash.com/photo-1544636331-e26879cd4d9b?w=800&h=500&fit=crop&auto=format',
        'jaguar-xf.jpg'                 => 'https://images.unsplash.com/photo-1625655780000-4682b0282b43?w=800&h=500&fit=crop&auto=format',
        'jaguar-xe.jpg'                 => 'https://images.unsplash.com/photo-1589992896433-a32d3cc4d5c8?w=800&h=500&fit=crop&auto=format',
        // LEXUS
        'lexus-lc500.jpg'               => 'https://images.unsplash.com/photo-1583121274602-3e2820c69888?w=800&h=500&fit=crop&auto=format',
        'lexus-ls500.jpg'               => 'https://images.unsplash.com/photo-1552519507-da3b142c6e3d?w=800&h=500&fit=crop&auto=format',
        'lexus-rcf.jpg'                 => 'https://images.unsplash.com/photo-1542362567-b07e54358753?w=800&h=500&fit=crop&auto=format',
        'lexus-is.jpg'                  => 'https://images.unsplash.com/photo-1563720223185-11003d516935?w=800&h=500&fit=crop&auto=format',
        // TESLA
        'tesla-model-s.jpg'             => 'https://images.unsplash.com/photo-1536700503339-1e4b06520771?w=800&h=500&fit=crop&auto=format',
        'tesla-model-y.jpg'             => 'https://images.unsplash.com/photo-1621007947382-bb3c3994e3fb?w=800&h=500&fit=crop&auto=format',
        'tesla-model-x.jpg'             => 'https://images.unsplash.com/photo-1571127236794-81c0bbfe1ce3?w=800&h=500&fit=crop&auto=format',
        'tesla-model-3.jpg'             => 'https://images.unsplash.com/photo-1560958089-b8a1929cea89?w=800&h=500&fit=crop&auto=format',
        'tesla-cybertruck.jpg'          => 'https://images.unsplash.com/photo-1644503861304-3e0f0f4e32c3?w=800&h=500&fit=crop&auto=format',
        // FERRARI
        'ferrari-f8.jpg'                => 'https://images.unsplash.com/photo-1592198084033-aade902d1aae?w=800&h=500&fit=crop&auto=format',
        'ferrari-roma.jpg'              => 'https://images.unsplash.com/photo-1676472278611-4df7e72cf3c1?w=800&h=500&fit=crop&auto=format',
        'ferrari-portofino.jpg'         => 'https://images.unsplash.com/photo-1658942680483-95b9a97e783c?w=800&h=500&fit=crop&auto=format',
        'ferrari-sf90.jpg'              => 'https://images.unsplash.com/photo-1671518164648-c0cb4bf5c9b3?w=800&h=500&fit=crop&auto=format',
        'ferrari-488.jpg'               => 'https://images.unsplash.com/photo-1554744512-d6c603f27c54?w=800&h=500&fit=crop&auto=format',
        // LAMBORGHINI
        'lamborghini-urus.jpg'          => 'https://images.unsplash.com/photo-1624873516579-0f35e4c2c1fd?w=800&h=500&fit=crop&auto=format',
        'lamborghini-huracan.jpg'       => 'https://images.unsplash.com/photo-1558981403-c5f9899a28bc?w=800&h=500&fit=crop&auto=format',
        'lamborghini-aventador.jpg'     => 'https://images.unsplash.com/photo-1566024146059-2c7c9d17d4e6?w=800&h=500&fit=crop&auto=format',
        // ASTON MARTIN
        'aston-martin-db11.jpg'         => 'https://images.unsplash.com/photo-1603553329474-99f95f35394f?w=800&h=500&fit=crop&auto=format',
        'aston-martin-vantage.jpg'      => 'https://images.unsplash.com/photo-1658428402695-a7266de0e7cf?w=800&h=500&fit=crop&auto=format',
        'aston-martin-dbs.jpg'          => 'https://images.unsplash.com/photo-1669224791219-3d30e8cc21f1?w=800&h=500&fit=crop&auto=format',
        'aston-martin-dbx.jpg'          => 'https://images.unsplash.com/photo-1617810016956-63671c2ee2d4?w=800&h=500&fit=crop&auto=format',
        // MASERATI
        'maserati-quattroporte.jpg'     => 'https://images.unsplash.com/photo-1511919884226-fd3cad34687c?w=800&h=500&fit=crop&auto=format',
        'maserati-ghibli.jpg'           => 'https://images.unsplash.com/photo-1587300003388-59208cc962cb?w=800&h=500&fit=crop&auto=format',
        'maserati-granturismo.jpg'      => 'https://images.unsplash.com/photo-1493238792000-8113da705763?w=800&h=500&fit=crop&auto=format',
        'maserati-levante.jpg'          => 'https://images.unsplash.com/photo-1486496572940-2bb2341fdbdf?w=800&h=500&fit=crop&auto=format',
        // MCLAREN
        'mclaren-720s.jpg'              => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=800&h=500&fit=crop&auto=format',
        'mclaren-570s.jpg'              => 'https://images.unsplash.com/photo-1547744152-14d985cb937f?w=800&h=500&fit=crop&auto=format',
        'mclaren-artura.jpg'            => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=800&h=500&fit=crop&auto=format',
        'mclaren-gt.jpg'                => 'https://images.unsplash.com/photo-1547744152-14d985cb937f?w=800&h=500&fit=crop&auto=format',
        // NISSAN
        'nissan-gtr.jpg'                => 'https://images.unsplash.com/photo-1558981806-ec527fa84c39?w=800&h=500&fit=crop&auto=format',
        'nissan-gt-r.jpg'               => 'https://images.unsplash.com/photo-1558981806-ec527fa84c39?w=800&h=500&fit=crop&auto=format',
        'nissan-z.jpg'                  => 'https://images.unsplash.com/photo-1619067085673-5e03f0e82c14?w=800&h=500&fit=crop&auto=format',
        'nissan-370z.jpg'               => 'https://images.unsplash.com/photo-1526413519671-a85fa6287cf8?w=800&h=500&fit=crop&auto=format',
        // TOYOTA
        'toyota-land-cruiser.jpg'       => 'https://images.unsplash.com/photo-1613061527119-56ad37b8a581?w=800&h=500&fit=crop&auto=format',
        'toyota-alphard.jpg'            => 'https://images.unsplash.com/photo-1519641471654-76ce0107ad1b?w=800&h=500&fit=crop&auto=format',
        'toyota-vellfire.jpg'           => 'https://images.unsplash.com/photo-1519641471654-76ce0107ad1b?w=800&h=500&fit=crop&auto=format',
        'toyota-supra.jpg'              => 'https://images.unsplash.com/photo-1568605117036-5fe5e7bab0b7?w=800&h=500&fit=crop&auto=format',
        'toyota-fortuner.jpg'           => 'https://images.unsplash.com/photo-1533473359331-0135ef1b58bf?w=800&h=500&fit=crop&auto=format',
        'toyota-camry.jpg'              => 'https://images.unsplash.com/photo-1550355291-bbee04a92027?w=800&h=500&fit=crop&auto=format',
        'toyota-innova.jpg'             => 'https://images.unsplash.com/photo-1619767886558-efdc259cde1a?w=800&h=500&fit=crop&auto=format',
        'toyota-rav4.jpg'               => 'https://images.unsplash.com/photo-1609521263047-f8f205293f24?w=800&h=500&fit=crop&auto=format',
        // HYUNDAI
        'hyundai-ioniq5.jpg'            => 'https://images.unsplash.com/photo-1650277560891-d2c61a064d07?w=800&h=500&fit=crop&auto=format',
        'hyundai-tucson.jpg'            => 'https://images.unsplash.com/photo-1619682817481-e994891cd1f5?w=800&h=500&fit=crop&auto=format',
        'hyundai-i20n.jpg'              => 'https://images.unsplash.com/photo-1494976388531-d1058494cdd8?w=800&h=500&fit=crop&auto=format',
        'hyundai-creta.jpg'             => 'https://images.unsplash.com/photo-1609521263047-f8f205293f24?w=800&h=500&fit=crop&auto=format',
        'hyundai-santafe.jpg'           => 'https://images.unsplash.com/photo-1527167616673-6cf5af74cbc8?w=800&h=500&fit=crop&auto=format',
        // KIA
        'kia-carnival.jpg'              => 'https://images.unsplash.com/photo-1631256088078-dbf49d5e7c38?w=800&h=500&fit=crop&auto=format',
        'kia-ev6.jpg'                   => 'https://images.unsplash.com/photo-1645374893985-3e5e58e7e1bc?w=800&h=500&fit=crop&auto=format',
        'kia-k5.jpg'                    => 'https://images.unsplash.com/photo-1637858894434-2cd9b3f89eed?w=800&h=500&fit=crop&auto=format',
        'kia-sportage.jpg'              => 'https://images.unsplash.com/photo-1652105564627-8803bf93c785?w=800&h=500&fit=crop&auto=format',
        'kia-sorento.jpg'               => 'https://images.unsplash.com/photo-1648736747734-9b5b84e96e8c?w=800&h=500&fit=crop&auto=format',
        // HONDA
        'honda-nsx.jpg'                 => 'https://images.unsplash.com/photo-1585011664923-ce2e6a77a0a8?w=800&h=500&fit=crop&auto=format',
        'honda-civic-typer.jpg'         => 'https://images.unsplash.com/photo-1606152421802-db97b9c7a11b?w=800&h=500&fit=crop&auto=format',
        'honda-accord.jpg'              => 'https://images.unsplash.com/photo-1563720223185-11003d516935?w=800&h=500&fit=crop&auto=format',
        'honda-hrv.jpg'                 => 'https://images.unsplash.com/photo-1527167616673-6cf5af74cbc8?w=800&h=500&fit=crop&auto=format',
        // VOLKSWAGEN
        'vw-golf-gti.jpg'               => 'https://images.unsplash.com/photo-1471444928139-48c5bf5173f8?w=800&h=500&fit=crop&auto=format',
        'vw-arteon.jpg'                 => 'https://images.unsplash.com/photo-1550317138-10000687a72b?w=800&h=500&fit=crop&auto=format',
        'vw-passat.jpg'                 => 'https://images.unsplash.com/photo-1526726538690-5cbf956ae2fd?w=800&h=500&fit=crop&auto=format',
        'vw-tiguan.jpg'                 => 'https://images.unsplash.com/photo-1559416523-140ddc3d238c?w=800&h=500&fit=crop&auto=format',
        // MARUTI SUZUKI
        'maruti-swift.jpg'              => 'https://images.unsplash.com/photo-1626668893632-6f3a4466d22f?w=800&h=500&fit=crop&auto=format',
        'maruti-baleno.jpg'             => 'https://images.unsplash.com/photo-1494976388531-d1058494cdd8?w=800&h=500&fit=crop&auto=format',
    ];

    // Alias $directMap as $fileMap so all references below work correctly
    $fileMap = $directMap;

    // Step 1: Match by exact image filename (most reliable — keyed directly from DB)
    if (!empty($image) && isset($fileMap[$image])) {
        return $fileMap[$image];
    }

    // Step 2: Fuzzy match by brand+name keywords
    $brandNorm = strtolower(str_replace(
        ['mercedes-benz', 'rolls-royce', 'maruti suzuki', '-'],
        ['mercedes',      'rolls royce', 'maruti',        ' '],
        trim($brand)
    ));
    $nameLower = strtolower(trim($name));
    $fullKey   = $brandNorm . ' ' . $nameLower;

    $nameMap = [
        'phantom'        => $fileMap['rolls-royce-phantom.jpg'],
        'ghost'          => $fileMap['rolls-royce-ghost.jpg'],
        'wraith'         => $fileMap['rolls-royce-wraith.jpg'],
        'cullinan'       => $fileMap['rolls-royce-cullinan.jpg'],
        'dawn'           => $fileMap['rolls-royce-dawn.jpg'],
        'continental'    => $fileMap['bentley-continental.jpg'],
        'flying spur'    => $fileMap['bentley-flying-spur.jpg'],
        'mulsanne'       => $fileMap['bentley-mulsanne.jpg'],
        'bentayga'       => $fileMap['bentley-bentayga.jpg'],
        'eqs'            => $fileMap['mercedes-eqs.jpg'],
        'amg gt'         => $fileMap['mercedes-amg-gt.jpg'],
        's-class'        => $fileMap['mercedes-s-class.jpg'],
        's580'           => $fileMap['mercedes-s-class.jpg'],
        'e-class'        => $fileMap['mercedes-e-class.jpg'],
        'e350'           => $fileMap['mercedes-e-class.jpg'],
        'gla'            => $fileMap['mercedes-gla.jpg'],
        'a-class'        => $fileMap['mercedes-a-class.jpg'],
        'a250'           => $fileMap['mercedes-a-class.jpg'],
        'c-class'        => $fileMap['mercedes-c-class.jpg'],
        'c300'           => $fileMap['mercedes-c-class.jpg'],
        'glc'            => $fileMap['mercedes-glc.jpg'],
        'gle'            => $fileMap['mercedes-gle.jpg'],
        '7 series'       => $fileMap['bmw-7-series.jpg'],
        'x5'             => $fileMap['bmw-x5.jpg'],
        'x6'             => $fileMap['bmw-x6.jpg'],
        'x7'             => $fileMap['bmw-x7.jpg'],
        'm5 competition' => $fileMap['bmw-m5-competition.jpg'],
        'm5'             => $fileMap['bmw-m5.jpg'],
        'm4'             => $fileMap['bmw-m4.jpg'],
        'm3'             => $fileMap['bmw-m3.jpg'],
        'z4'             => $fileMap['bmw-z4.jpg'],
        'i4'             => $fileMap['bmw-i4.jpg'],
        'ix'             => $fileMap['bmw-ix.jpg'],
        '3 series'       => $fileMap['bmw-3-series.jpg'],
        '320'            => $fileMap['bmw-3-series.jpg'],
        'range rover'    => $fileMap['range-rover-autobiography.jpg'],
        'defender'       => $fileMap['land-rover-defender.jpg'],
        'discovery'      => $fileMap['land-rover-discovery.jpg'],
        'freelander'     => $fileMap['land-rover-freelander.jpg'],
        'taycan'         => $fileMap['porsche-taycan.jpg'],
        '911 cabriolet'  => $fileMap['porsche-911-cab.jpg'],
        '911'            => $fileMap['porsche-911.jpg'],
        'panamera'       => $fileMap['porsche-panamera.jpg'],
        'cayenne'        => $fileMap['porsche-cayenne.jpg'],
        'macan'          => $fileMap['porsche-macan.jpg'],
        'rs5'            => $fileMap['audi-rs5.jpg'],
        'rs7'            => $fileMap['audi-rs7.jpg'],
        'r8'             => $fileMap['audi-r8.jpg'],
        'a8'             => $fileMap['audi-a8.jpg'],
        'q8'             => $fileMap['audi-q8.jpg'],
        'q5'             => $fileMap['audi-q5.jpg'],
        'e-tron'         => $fileMap['audi-e-tron.jpg'],
        'f-type r'       => $fileMap['jaguar-f-type-r.jpg'],
        'f-type'         => $fileMap['jaguar-f-type.jpg'],
        'lc 500'         => $fileMap['lexus-lc500.jpg'],
        'ls 500'         => $fileMap['lexus-ls500.jpg'],
        'rc f'           => $fileMap['lexus-rcf.jpg'],
        'model s'        => $fileMap['tesla-model-s.jpg'],
        'model y'        => $fileMap['tesla-model-y.jpg'],
        'model x'        => $fileMap['tesla-model-x.jpg'],
        'model 3'        => $fileMap['tesla-model-3.jpg'],
        'cybertruck'     => $fileMap['tesla-cybertruck.jpg'],
        'f8'             => $fileMap['ferrari-f8.jpg'],
        'roma'           => $fileMap['ferrari-roma.jpg'],
        'portofino'      => $fileMap['ferrari-portofino.jpg'],
        'sf90'           => $fileMap['ferrari-sf90.jpg'],
        '488'            => $fileMap['ferrari-488.jpg'],
        'urus'           => $fileMap['lamborghini-urus.jpg'],
        'huracan'        => $fileMap['lamborghini-huracan.jpg'],
        'aventador'      => $fileMap['lamborghini-aventador.jpg'],
        'db11'           => $fileMap['aston-martin-db11.jpg'],
        'vantage'        => $fileMap['aston-martin-vantage.jpg'],
        'dbs'            => $fileMap['aston-martin-dbs.jpg'],
        'dbx'            => $fileMap['aston-martin-dbx.jpg'],
        'quattroporte'   => $fileMap['maserati-quattroporte.jpg'],
        'ghibli'         => $fileMap['maserati-ghibli.jpg'],
        'granturismo'    => $fileMap['maserati-granturismo.jpg'],
        'levante'        => $fileMap['maserati-levante.jpg'],
        '720s'           => $fileMap['mclaren-720s.jpg'],
        '570s'           => $fileMap['mclaren-570s.jpg'],
        'artura'         => $fileMap['mclaren-artura.jpg'],
        'gt-r'           => $fileMap['nissan-gtr.jpg'],
        'gtr'            => $fileMap['nissan-gtr.jpg'],
        'innova'         => $fileMap['toyota-innova.jpg'],
        'vellfire'       => $fileMap['toyota-vellfire.jpg'],
        'supra'          => $fileMap['toyota-supra.jpg'],
        'fortuner'       => $fileMap['toyota-fortuner.jpg'],
        'camry'          => $fileMap['toyota-camry.jpg'],
        'land cruiser'   => $fileMap['toyota-land-cruiser.jpg'],
        'rav4'           => $fileMap['toyota-rav4.jpg'],
        'ioniq'          => $fileMap['hyundai-ioniq5.jpg'],
        'tucson'         => $fileMap['hyundai-tucson.jpg'],
        'i20'            => $fileMap['hyundai-i20n.jpg'],
        'creta'          => $fileMap['hyundai-creta.jpg'],
        'santa fe'       => $fileMap['hyundai-santafe.jpg'],
        'carnival'       => $fileMap['kia-carnival.jpg'],
        'ev6'            => $fileMap['kia-ev6.jpg'],
        'k5'             => $fileMap['kia-k5.jpg'],
        'sportage'       => $fileMap['kia-sportage.jpg'],
        'sorento'        => $fileMap['kia-sorento.jpg'],
        'nsx'            => $fileMap['honda-nsx.jpg'],
        'civic'          => $fileMap['honda-civic-typer.jpg'],
        'accord'         => $fileMap['honda-accord.jpg'],
        'golf'           => $fileMap['vw-golf-gti.jpg'],
        'arteon'         => $fileMap['vw-arteon.jpg'],
        'passat'         => $fileMap['vw-passat.jpg'],
        'tiguan'         => $fileMap['vw-tiguan.jpg'],
        'swift'          => $fileMap['maruti-swift.jpg'],
        'baleno'         => $fileMap['maruti-baleno.jpg'],
    ];

    // Sort longest-first so "m5 competition" matches before "m5"
    $nameKeys = array_keys($nameMap);
    usort($nameKeys, function($a, $b) { return strlen($b) - strlen($a); });

    foreach ($nameKeys as $key) {
        if (stripos($fullKey, $key) !== false || stripos($nameLower, $key) !== false) {
            return $nameMap[$key];
        }
    }

    // Step 3: Brand-only fallback
    $brandFallbacks = [
        'rolls royce'  => $fileMap['rolls-royce-phantom.jpg'],
        'bentley'      => $fileMap['bentley-continental.jpg'],
        'mercedes'     => $fileMap['mercedes-s-class.jpg'],
        'bmw'          => $fileMap['bmw-7-series.jpg'],
        'porsche'      => $fileMap['porsche-911.jpg'],
        'audi'         => $fileMap['audi-a8.jpg'],
        'jaguar'       => $fileMap['jaguar-f-type-r.jpg'],
        'lexus'        => $fileMap['lexus-lc500.jpg'],
        'tesla'        => $fileMap['tesla-model-s.jpg'],
        'land rover'   => $fileMap['range-rover-autobiography.jpg'],
        'ferrari'      => $fileMap['ferrari-f8.jpg'],
        'lamborghini'  => $fileMap['lamborghini-urus.jpg'],
        'aston martin' => $fileMap['aston-martin-db11.jpg'],
        'maserati'     => $fileMap['maserati-quattroporte.jpg'],
        'mclaren'      => $fileMap['mclaren-720s.jpg'],
        'nissan'       => $fileMap['nissan-gtr.jpg'],
        'toyota'       => $fileMap['toyota-land-cruiser.jpg'],
        'hyundai'      => $fileMap['hyundai-ioniq5.jpg'],
        'kia'          => $fileMap['kia-ev6.jpg'],
        'honda'        => $fileMap['honda-nsx.jpg'],
        'volkswagen'   => $fileMap['vw-golf-gti.jpg'],
        'maruti'       => $fileMap['maruti-swift.jpg'],
        'suzuki'       => $fileMap['maruti-swift.jpg'],
    ];

    foreach ($brandFallbacks as $b => $url) {
        if (stripos($brandNorm, $b) !== false) {
            return $url;
        }
    }

    return 'https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?w=800&h=500&fit=crop&auto=format';
}

/**
 * Get the display-ready image path for a car in the ADMIN panel.
 *
 * Same logic as getCarImage() but uses '../assets/uploads/' path
 * since admin pages are in a subdirectory.
 *
 * @param  string $image  The image filename stored in the database
 * @return string         A relative file path or external URL for the image
 */
function getCarImageAdmin($image, $brand = '', $name = '') {
    $absPath = __DIR__ . '/../assets/uploads/' . $image;
    if ($image && $image !== 'default-car.jpg' && file_exists($absPath) && filesize($absPath) > 10000) {
        return '../assets/uploads/' . $image;
    }
    // If brand/name provided, use the accurate name-based lookup
    if (!empty($brand) && !empty($name)) {
        return getCarImageByName($brand, $name, $image);
    }
    return _getUniqueCarFallback($image);
}

/**
 * Internal: Map a car image filename to a unique fallback photo URL.
 *
 * Uses a hand-curated lookup table where each car model is mapped to
 * a real Unsplash photo of that specific vehicle. For unknown filenames,
 * generates a deterministic hash-based selection from a pool of generic
 * luxury car photos, ensuring the same filename always gets the same image.
 *
 * @param  string $image  The image filename used as the lookup key
 * @return string         An Unsplash image URL (600x400 cropped)
 *
 * @internal This function is prefixed with underscore to indicate it
 *           should not be called directly â€” use getCarImage() instead.
 */
function _getUniqueCarFallback($image) {
    // â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€
    // MASTER FALLBACK MAP â€” indexed by filename, 100% unique per vehicle
    // Used when getCarImageByName() cannot match via brand+name lookup
    // â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€
    $imageMap = [
        // â•â• ROLLS ROYCE â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
        'rolls-royce-phantom.jpg'          => 'https://images.unsplash.com/photo-1631214548473-cb094895689c?w=800&h=500&fit=crop&auto=format',
        'rolls-royce-ghost.jpg'            => 'https://images.unsplash.com/photo-1549317661-bd32c8ce0db2?w=800&h=500&fit=crop&auto=format',
        'rolls-royce-wraith.jpg'           => 'https://images.unsplash.com/photo-1582650625119-3a31f8fa2699?w=800&h=500&fit=crop&auto=format',
        'rolls-royce-cullinan.jpg'         => 'https://images.unsplash.com/photo-1628857673583-2b137ccaa08f?w=800&h=500&fit=crop&auto=format',
        'rolls-royce-dawn.jpg'             => 'https://images.unsplash.com/photo-1617550523898-4ab9ab38c2f5?w=800&h=500&fit=crop&auto=format',

        // â•â• BENTLEY â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
        'bentley-continental.jpg'          => 'https://images.unsplash.com/photo-1580273916550-e323be2ae537?w=800&h=500&fit=crop&auto=format',
        'bentley-flying-spur.jpg'          => 'https://images.unsplash.com/photo-1533106418989-88406c7cc8ca?w=800&h=500&fit=crop&auto=format',
        'bentley-mulsanne.jpg'             => 'https://images.unsplash.com/photo-1566274360959-1e6d6d1f48b5?w=800&h=500&fit=crop&auto=format',
        'bentley-bentayga.jpg'             => 'https://images.unsplash.com/photo-1617788137989-06c89f7b07a0?w=800&h=500&fit=crop&auto=format',

        // â•â• MERCEDES-BENZ â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
        'mercedes-s-class.jpg'             => 'https://images.unsplash.com/photo-1618843479313-40f8afb4b4d8?w=800&h=500&fit=crop&auto=format',
        'mercedes-e-class.jpg'             => 'https://images.unsplash.com/photo-1541443131876-44b03de101c5?w=800&h=500&fit=crop&auto=format',
        'mercedes-gla.jpg'                 => 'https://images.unsplash.com/photo-1605559424843-9e4c228bf1c2?w=800&h=500&fit=crop&auto=format',
        'mercedes-amg-gt.jpg'              => 'https://images.unsplash.com/photo-1544896526-36c3a5d7a8ce?w=800&h=500&fit=crop&auto=format',
        'mercedes-a-class.jpg'             => 'https://images.unsplash.com/photo-1617531653332-bd46c24f2068?w=800&h=500&fit=crop&auto=format',
        'mercedes-eqs.jpg'                 => 'https://images.unsplash.com/photo-1619434576890-50e65da0b1bd?w=800&h=500&fit=crop&auto=format',
        'mercedes-c-class.jpg'             => 'https://images.unsplash.com/photo-1553440569-bcc63803a83d?w=800&h=500&fit=crop&auto=format',
        'mercedes-glc.jpg'                 => 'https://images.unsplash.com/photo-1550317138-10000687a72b?w=800&h=500&fit=crop&auto=format',
        'mercedes-gle.jpg'                 => 'https://images.unsplash.com/photo-1642332169413-4d0a06c7d1f6?w=800&h=500&fit=crop&auto=format',

        // â•â• BMW â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
        'bmw-7-series.jpg'                 => 'https://images.unsplash.com/photo-1555215695-3004980ad54e?w=800&h=500&fit=crop&auto=format',
        'bmw-x5.jpg'                       => 'https://images.unsplash.com/photo-1617814076367-b759c7d7e738?w=800&h=500&fit=crop&auto=format',
        'bmw-x6.jpg'                       => 'https://images.unsplash.com/photo-1580274437636-1d4d66d7a4ae?w=800&h=500&fit=crop&auto=format',
        'bmw-x7.jpg'                       => 'https://images.unsplash.com/photo-1622185135505-2d795b710b17?w=800&h=500&fit=crop&auto=format',
        'bmw-3-series.jpg'                 => 'https://images.unsplash.com/photo-1556800572-1b8aeef2c54f?w=800&h=500&fit=crop&auto=format',
        'bmw-m3.jpg'                       => 'https://images.unsplash.com/photo-1501066927591-314112b5888e?w=800&h=500&fit=crop&auto=format',
        'bmw-m4.jpg'                       => 'https://images.unsplash.com/photo-1523983388277-336a66bf9bcd?w=800&h=500&fit=crop&auto=format',
        'bmw-m5.jpg'                       => 'https://images.unsplash.com/photo-1616422285623-13ff0162193c?w=800&h=500&fit=crop&auto=format',
        'bmw-m5-competition.jpg'           => 'https://images.unsplash.com/photo-1616422285623-13ff0162193c?w=800&h=500&fit=crop&auto=format',
        'bmw-ix.jpg'                       => 'https://images.unsplash.com/photo-1651680085525-0b1a8eb2d5b7?w=800&h=500&fit=crop&auto=format',
        'bmw-z4.jpg'                       => 'https://images.unsplash.com/photo-1612825173281-9a193378527e?w=800&h=500&fit=crop&auto=format',
        'bmw-i4.jpg'                       => 'https://images.unsplash.com/photo-1642332172866-2f69deca9e50?w=800&h=500&fit=crop&auto=format',

        // â•â• LAND ROVER â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
        'range-rover-autobiography.jpg'    => 'https://images.unsplash.com/photo-1519748771451-a94c596fad67?w=800&h=500&fit=crop&auto=format',
        'range-rover.jpg'                  => 'https://images.unsplash.com/photo-1519748771451-a94c596fad67?w=800&h=500&fit=crop&auto=format',
        'land-rover-defender.jpg'          => 'https://images.unsplash.com/photo-1613061527119-56ad37b8a581?w=800&h=500&fit=crop&auto=format',
        'land-rover-discovery.jpg'         => 'https://images.unsplash.com/photo-1527167616673-6cf5af74cbc8?w=800&h=500&fit=crop&auto=format',
        'land-rover-freelander.jpg'        => 'https://images.unsplash.com/photo-1559416523-140ddc3d238c?w=800&h=500&fit=crop&auto=format',

        // â•â• PORSCHE â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
        'porsche-911.jpg'                  => 'https://images.unsplash.com/photo-1503376780353-7e6692767b70?w=800&h=500&fit=crop&auto=format',
        'porsche-911-cab.jpg'              => 'https://images.unsplash.com/photo-1614200187524-dc4b892acf16?w=800&h=500&fit=crop&auto=format',
        'porsche-taycan.jpg'               => 'https://images.unsplash.com/photo-1611859266238-4b98091d9d9b?w=800&h=500&fit=crop&auto=format',
        'porsche-panamera.jpg'             => 'https://images.unsplash.com/photo-1580414477279-93f5f17d4c68?w=800&h=500&fit=crop&auto=format',
        'porsche-cayenne.jpg'              => 'https://images.unsplash.com/photo-1649077773989-2b0e0de975a1?w=800&h=500&fit=crop&auto=format',
        'porsche-macan.jpg'                => 'https://images.unsplash.com/photo-1548539867-72a25a82e7d4?w=800&h=500&fit=crop&auto=format',

        // â•â• AUDI â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
        'audi-a8.jpg'                      => 'https://images.unsplash.com/photo-1543796076-c5e65e96f4ae?w=800&h=500&fit=crop&auto=format',
        'audi-rs5.jpg'                     => 'https://images.unsplash.com/photo-1603584173870-7f23fdae1b7a?w=800&h=500&fit=crop&auto=format',
        'audi-r8.jpg'                      => 'https://images.unsplash.com/photo-1503736334956-4c8f8e4dc39e?w=800&h=500&fit=crop&auto=format',
        'audi-a4.jpg'                      => 'https://images.unsplash.com/photo-1600712242805-5f78671b24da?w=800&h=500&fit=crop&auto=format',
        'audi-a3.jpg'                      => 'https://images.unsplash.com/photo-1549399542-7e3f8b79c341?w=800&h=500&fit=crop&auto=format',
        'audi-q8.jpg'                      => 'https://images.unsplash.com/photo-1591293835940-934a7c4f2d9b?w=800&h=500&fit=crop&auto=format',
        'audi-q5.jpg'                      => 'https://images.unsplash.com/photo-1617815943038-c618e5a61aba?w=800&h=500&fit=crop&auto=format',
        'audi-e-tron.jpg'                  => 'https://images.unsplash.com/photo-1635515259528-df2a789be19d?w=800&h=500&fit=crop&auto=format',

        // â•â• JAGUAR â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
        'jaguar-f-type-r.jpg'              => 'https://images.unsplash.com/photo-1544636331-e26879cd4d9b?w=800&h=500&fit=crop&auto=format',
        'jaguar-f-type.jpg'                => 'https://images.unsplash.com/photo-1544636331-e26879cd4d9b?w=800&h=500&fit=crop&auto=format',
        'jaguar-xf.jpg'                    => 'https://images.unsplash.com/photo-1625655780000-4682b0282b43?w=800&h=500&fit=crop&auto=format',
        'jaguar-xe.jpg'                    => 'https://images.unsplash.com/photo-1589992896433-a32d3cc4d5c8?w=800&h=500&fit=crop&auto=format',

        // â•â• LEXUS â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
        'lexus-lc500.jpg'                  => 'https://images.unsplash.com/photo-1583121274602-3e2820c69888?w=800&h=500&fit=crop&auto=format',
        'lexus-ls500.jpg'                  => 'https://images.unsplash.com/photo-1552519507-da3b142c6e3d?w=800&h=500&fit=crop&auto=format',
        'lexus-rcf.jpg'                    => 'https://images.unsplash.com/photo-1542362567-b07e54358753?w=800&h=500&fit=crop&auto=format',
        'lexus-is.jpg'                     => 'https://images.unsplash.com/photo-1563720223185-11003d516935?w=800&h=500&fit=crop&auto=format',

        // â•â• TESLA â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
        'tesla-model-s.jpg'                => 'https://images.unsplash.com/photo-1536700503339-1e4b06520771?w=800&h=500&fit=crop&auto=format',
        'tesla-model-y.jpg'                => 'https://images.unsplash.com/photo-1621007947382-bb3c3994e3fb?w=800&h=500&fit=crop&auto=format',
        'tesla-model-x.jpg'                => 'https://images.unsplash.com/photo-1571127236794-81c0bbfe1ce3?w=800&h=500&fit=crop&auto=format',
        'tesla-model-3.jpg'                => 'https://images.unsplash.com/photo-1560958089-b8a1929cea89?w=800&h=500&fit=crop&auto=format',
        'tesla-cybertruck.jpg'             => 'https://images.unsplash.com/photo-1644503861304-3e0f0f4e32c3?w=800&h=500&fit=crop&auto=format',

        // â•â• FERRARI â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
        'ferrari-f8.jpg'                   => 'https://images.unsplash.com/photo-1592198084033-aade902d1aae?w=800&h=500&fit=crop&auto=format',
        'ferrari-roma.jpg'                 => 'https://images.unsplash.com/photo-1676472278611-4df7e72cf3c1?w=800&h=500&fit=crop&auto=format',
        'ferrari-portofino.jpg'            => 'https://images.unsplash.com/photo-1658942680483-95b9a97e783c?w=800&h=500&fit=crop&auto=format',
        'ferrari-sf90.jpg'                 => 'https://images.unsplash.com/photo-1671518164648-c0cb4bf5c9b3?w=800&h=500&fit=crop&auto=format',
        'ferrari-488.jpg'                  => 'https://images.unsplash.com/photo-1554744512-d6c603f27c54?w=800&h=500&fit=crop&auto=format',

        // â•â• LAMBORGHINI â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
        'lamborghini-urus.jpg'             => 'https://images.unsplash.com/photo-1624873516579-0f35e4c2c1fd?w=800&h=500&fit=crop&auto=format',
        'lamborghini-huracan.jpg'          => 'https://images.unsplash.com/photo-1558981403-c5f9899a28bc?w=800&h=500&fit=crop&auto=format',
        'lamborghini-aventador.jpg'        => 'https://images.unsplash.com/photo-1566024146059-2c7c9d17d4e6?w=800&h=500&fit=crop&auto=format',

        // â•â• ASTON MARTIN â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
        'aston-martin-db11.jpg'            => 'https://images.unsplash.com/photo-1603553329474-99f95f35394f?w=800&h=500&fit=crop&auto=format',
        'aston-martin-vantage.jpg'         => 'https://images.unsplash.com/photo-1658428402695-a7266de0e7cf?w=800&h=500&fit=crop&auto=format',
        'aston-martin-dbs.jpg'             => 'https://images.unsplash.com/photo-1669224791219-3d30e8cc21f1?w=800&h=500&fit=crop&auto=format',
        'aston-martin-dbx.jpg'             => 'https://images.unsplash.com/photo-1617810016956-63671c2ee2d4?w=800&h=500&fit=crop&auto=format',

        // â•â• MASERATI â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
        'maserati-quattroporte.jpg'        => 'https://images.unsplash.com/photo-1511919884226-fd3cad34687c?w=800&h=500&fit=crop&auto=format',
        'maserati-ghibli.jpg'              => 'https://images.unsplash.com/photo-1587300003388-59208cc962cb?w=800&h=500&fit=crop&auto=format',
        'maserati-granturismo.jpg'         => 'https://images.unsplash.com/photo-1493238792000-8113da705763?w=800&h=500&fit=crop&auto=format',
        'maserati-levante.jpg'             => 'https://images.unsplash.com/photo-1486496572940-2bb2341fdbdf?w=800&h=500&fit=crop&auto=format',

        // â•â• MCLAREN â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
        'mclaren-720s.jpg'                 => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=800&h=500&fit=crop&auto=format',
        'mclaren-570s.jpg'                 => 'https://images.unsplash.com/photo-1547744152-14d985cb937f?w=800&h=500&fit=crop&auto=format',
        'mclaren-artura.jpg'               => 'https://images.unsplash.com/photo-1649077773989-2b0e0de975a1?w=800&h=500&fit=crop&auto=format',
        'mclaren-gt.jpg'                   => 'https://images.unsplash.com/photo-1600712242805-5f78671b24da?w=800&h=500&fit=crop&auto=format',

        // â•â• NISSAN â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
        'nissan-gtr.jpg'                   => 'https://images.unsplash.com/photo-1558981806-ec527fa84c39?w=800&h=500&fit=crop&auto=format',
        'nissan-gt-r.jpg'                  => 'https://images.unsplash.com/photo-1558981806-ec527fa84c39?w=800&h=500&fit=crop&auto=format',
        'nissan-z.jpg'                     => 'https://images.unsplash.com/photo-1619067085673-5e03f0e82c14?w=800&h=500&fit=crop&auto=format',
        'nissan-370z.jpg'                  => 'https://images.unsplash.com/photo-1526413519671-a85fa6287cf8?w=800&h=500&fit=crop&auto=format',

        // â•â• TOYOTA â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
        'toyota-innova.jpg'                => 'https://images.unsplash.com/photo-1619767886558-efdc259cde1a?w=800&h=500&fit=crop&auto=format',
        'toyota-fortuner.jpg'              => 'https://images.unsplash.com/photo-1533473359331-0135ef1b58bf?w=800&h=500&fit=crop&auto=format',
        'toyota-supra.jpg'                 => 'https://images.unsplash.com/photo-1568605117036-5fe5e7bab0b7?w=800&h=500&fit=crop&auto=format',
        'toyota-camry.jpg'                 => 'https://images.unsplash.com/photo-1550355291-bbee04a92027?w=800&h=500&fit=crop&auto=format',
        'toyota-vellfire.jpg'              => 'https://images.unsplash.com/photo-1519641471654-76ce0107ad1b?w=800&h=500&fit=crop&auto=format',
        'toyota-rav4.jpg'                  => 'https://images.unsplash.com/photo-1609521263047-f8f205293f24?w=800&h=500&fit=crop&auto=format',
        'toyota-land-cruiser.jpg'          => 'https://images.unsplash.com/photo-1613061527119-56ad37b8a581?w=800&h=500&fit=crop&auto=format',

        // â•â• HYUNDAI â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
        'hyundai-ioniq5.jpg'               => 'https://images.unsplash.com/photo-1650277560891-d2c61a064d07?w=800&h=500&fit=crop&auto=format',
        'hyundai-tucson.jpg'               => 'https://images.unsplash.com/photo-1619682817481-e994891cd1f5?w=800&h=500&fit=crop&auto=format',
        'hyundai-i20n.jpg'                 => 'https://images.unsplash.com/photo-1494976388531-d1058494cdd8?w=800&h=500&fit=crop&auto=format',
        'hyundai-creta.jpg'                => 'https://images.unsplash.com/photo-1609521263047-f8f205293f24?w=800&h=500&fit=crop&auto=format',
        'hyundai-santafe.jpg'              => 'https://images.unsplash.com/photo-1527167616673-6cf5af74cbc8?w=800&h=500&fit=crop&auto=format',

        // â•â• KIA â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
        'kia-carnival.jpg'                 => 'https://images.unsplash.com/photo-1631256088078-dbf49d5e7c38?w=800&h=500&fit=crop&auto=format',
        'kia-ev6.jpg'                      => 'https://images.unsplash.com/photo-1645374893985-3e5e58e7e1bc?w=800&h=500&fit=crop&auto=format',
        'kia-k5.jpg'                       => 'https://images.unsplash.com/photo-1637858894434-2cd9b3f89eed?w=800&h=500&fit=crop&auto=format',
        'kia-sportage.jpg'                 => 'https://images.unsplash.com/photo-1652105564627-8803bf93c785?w=800&h=500&fit=crop&auto=format',
        'kia-sorento.jpg'                  => 'https://images.unsplash.com/photo-1648736747734-9b5b84e96e8c?w=800&h=500&fit=crop&auto=format',

        // â•â• HONDA â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
        'honda-civic-typer.jpg'            => 'https://images.unsplash.com/photo-1606152421802-db97b9c7a11b?w=800&h=500&fit=crop&auto=format',
        'honda-nsx.jpg'                    => 'https://images.unsplash.com/photo-1585011664923-ce2e6a77a0a8?w=800&h=500&fit=crop&auto=format',
        'honda-accord.jpg'                 => 'https://images.unsplash.com/photo-1563720223185-11003d516935?w=800&h=500&fit=crop&auto=format',
        'honda-hrv.jpg'                    => 'https://images.unsplash.com/photo-1527167616673-6cf5af74cbc8?w=800&h=500&fit=crop&auto=format',

        // â•â• VOLKSWAGEN â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
        'vw-golf-gti.jpg'                  => 'https://images.unsplash.com/photo-1471444928139-48c5bf5173f8?w=800&h=500&fit=crop&auto=format',
        'vw-arteon.jpg'                    => 'https://images.unsplash.com/photo-1550317138-10000687a72b?w=800&h=500&fit=crop&auto=format',
        'vw-passat.jpg'                    => 'https://images.unsplash.com/photo-1526726538690-5cbf956ae2fd?w=800&h=500&fit=crop&auto=format',
        'vw-tiguan.jpg'                    => 'https://images.unsplash.com/photo-1559416523-140ddc3d238c?w=800&h=500&fit=crop&auto=format',

        // â•â• MARUTI SUZUKI â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
        'maruti-swift.jpg'                 => 'https://images.unsplash.com/photo-1626668893632-6f3a4466d22f?w=800&h=500&fit=crop&auto=format',
        'maruti-baleno.jpg'                => 'https://images.unsplash.com/photo-1494976388531-d1058494cdd8?w=800&h=500&fit=crop&auto=format',
    ];



    if (isset($imageMap[$image])) {
        return $imageMap[$image];
    }

    // â”€â”€ Smart Brand Fallback â”€â”€
    // If specific model fails, provide a high-quality photo for the brand
    // Smart brand fallback â€” premium photo per brand if no specific model matched
    $brandMap = [
        'rolls-royce'     => 'https://images.unsplash.com/photo-1631214548473-cb094895689c?w=800&h=500&fit=crop&auto=format',
        'bentley'         => 'https://images.unsplash.com/photo-1580273916550-e323be2ae537?w=800&h=500&fit=crop&auto=format',
        'mercedes-benz'   => 'https://images.unsplash.com/photo-1618843479313-40f8afb4b4d8?w=800&h=500&fit=crop&auto=format',
        'mercedes'        => 'https://images.unsplash.com/photo-1618843479313-40f8afb4b4d8?w=800&h=500&fit=crop&auto=format',
        'bmw'             => 'https://images.unsplash.com/photo-1555215695-3004980ad54e?w=800&h=500&fit=crop&auto=format',
        'porsche'         => 'https://images.unsplash.com/photo-1503376780353-7e6692767b70?w=800&h=500&fit=crop&auto=format',
        'audi'            => 'https://images.unsplash.com/photo-1543796076-c5e65e96f4ae?w=800&h=500&fit=crop&auto=format',
        'tesla'           => 'https://images.unsplash.com/photo-1536700503339-1e4b06520771?w=800&h=500&fit=crop&auto=format',
        'land-rover'      => 'https://images.unsplash.com/photo-1519748771451-a94c596fad67?w=800&h=500&fit=crop&auto=format',
        'range-rover'     => 'https://images.unsplash.com/photo-1519748771451-a94c596fad67?w=800&h=500&fit=crop&auto=format',
        'toyota'          => 'https://images.unsplash.com/photo-1550355291-bbee04a92027?w=800&h=500&fit=crop&auto=format',
        'hyundai'         => 'https://images.unsplash.com/photo-1619682817481-e994891cd1f5?w=800&h=500&fit=crop&auto=format',
        'kia'             => 'https://images.unsplash.com/photo-1631256088078-dbf49d5e7c38?w=800&h=500&fit=crop&auto=format',
        'lexus'           => 'https://images.unsplash.com/photo-1583121274602-3e2820c69888?w=800&h=500&fit=crop&auto=format',
        'lamborghini'     => 'https://images.unsplash.com/photo-1624873516579-0f35e4c2c1fd?w=800&h=500&fit=crop&auto=format',
        'ferrari'         => 'https://images.unsplash.com/photo-1592198084033-aade902d1aae?w=800&h=500&fit=crop&auto=format',
        'maserati'        => 'https://images.unsplash.com/photo-1511919884226-fd3cad34687c?w=800&h=500&fit=crop&auto=format',
        'aston-martin'    => 'https://images.unsplash.com/photo-1603553329474-99f95f35394f?w=800&h=500&fit=crop&auto=format',
        'jaguar'          => 'https://images.unsplash.com/photo-1544636331-e26879cd4d9b?w=800&h=500&fit=crop&auto=format',
        'honda'           => 'https://images.unsplash.com/photo-1606152421802-db97b9c7a11b?w=800&h=500&fit=crop&auto=format',
        'volkswagen'      => 'https://images.unsplash.com/photo-1471444928139-48c5bf5173f8?w=800&h=500&fit=crop&auto=format',
        'maruti'          => 'https://images.unsplash.com/photo-1609521263047-f8f205293f24?w=800&h=500&fit=crop&auto=format',
        'suzuki'          => 'https://images.unsplash.com/photo-1609521263047-f8f205293f24?w=800&h=500&fit=crop&auto=format',
    ];

    foreach ($brandMap as $brandKey => $url) {
        if (stripos($image, $brandKey) !== false) {
            return $url;
        }
    }

    // Ultimate fallback â€” premium showroom shot
    return 'https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?w=800&h=500&fit=crop&auto=format';
}


// â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
// 5. UI HELPERS (Badges, Time Formatting)
// â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•

/**
 * Get the CSS class for a status badge based on the status value.
 *
 * Maps booking/payment statuses to color-coded badge classes used
 * in the dashboard and admin panel for visual status indicators.
 *
 * @param  string $status  The status string (e.g., 'approved', 'pending')
 * @return string          The CSS class name (e.g., 'badge-success')
 *
 * @example
 *   getStatusBadgeClass('approved');   // 'badge-success' (green)
 *   getStatusBadgeClass('pending');    // 'badge-warning' (yellow)
 *   getStatusBadgeClass('cancelled'); // 'badge-danger' (red)
 */
function getStatusBadgeClass($status) {
    switch ($status) {
        case 'approved':
        case 'completed':
            return 'badge-success';
        case 'pending':
        case 'processing':
            return 'badge-warning';
        case 'rejected':
        case 'failed':
        case 'cancelled':
            return 'badge-danger';
        default:
            return 'badge-secondary';
    }
}

/**
 * Convert a datetime string into a human-readable "time ago" format.
 *
 * Calculates the difference between the given datetime and now,
 * then returns a friendly string like "5m ago", "2h ago", "3d ago",
 * or a formatted date for older timestamps.
 *
 * @param  string $datetime  A datetime string parseable by strtotime()
 * @return string            Human-friendly relative time string
 *
 * @example
 *   timeAgo('2026-04-06 10:00:00');  // '5m ago' (if current time is 10:05)
 *   timeAgo('2026-01-01 00:00:00');  // 'Jan 1, 2026'
 */
function timeAgo($datetime) {
    $time = strtotime($datetime);
    $diff = time() - $time;
    if ($diff < 60) return 'Just now';
    if ($diff < 3600) return floor($diff / 60) . 'm ago';
    if ($diff < 86400) return floor($diff / 3600) . 'h ago';
    if ($diff < 2592000) return floor($diff / 86400) . 'd ago';
    return date('M j, Y', $time);
}


// â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
// 6. DATABASE QUERY HELPERS
// â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•

/**
 * Fetch a complete booking record with car and payment details.
 *
 * Performs a JOIN across bookings, cars, and payments tables to return
 * a single associative array containing all relevant booking info:
 * car name, brand, image, type, specs, payment transaction ID, etc.
 *
 * @param  int      $bookingId  The booking ID to look up
 * @param  int|null $userId     If provided, restricts query to this user's bookings
 * @param  PDO      $pdo        The PDO database connection object
 * @return array|false          Associative array of booking data, or false if not found
 *
 * @example
 *   $booking = getBookingWithDetails(42, getCurrentUserId(), $pdo);
 *   echo $booking['car_name'];     // 'Phantom VIII'
 *   echo $booking['total_amount']; // 60000.00
 */
function getBookingWithDetails($bookingId, $userId, $pdo) {
    $sql = "SELECT b.*, 
                   c.name AS car_name, c.brand, c.image, c.car_type, 
                   c.seats, c.fuel_type, c.transmission, c.model_year,
                   c.price_per_day, c.description AS car_description,
                   p.transaction_id, p.card_last_four, p.payment_method, 
                   p.status AS payment_status, p.created_at AS payment_date
            FROM bookings b 
            JOIN cars c ON b.car_id = c.id 
            LEFT JOIN payments p ON p.booking_id = b.id";
    
    if ($userId) {
        $sql .= " WHERE b.id = ? AND b.user_id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$bookingId, $userId]);
    } else {
        $sql .= " WHERE b.id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$bookingId]);
    }
    
    return $stmt->fetch();
}

/**
 * Fetch a user record by their ID.
 *
 * Retrieves the full user row from the users table. Useful for
 * getting user details when sending emails or displaying profiles.
 *
 * @param  int   $userId  The user ID to look up
 * @param  PDO   $pdo     The PDO database connection object
 * @return array|false    Associative array of user data, or false if not found
 *
 * @example
 *   $user = getUserById(5, $pdo);
 *   echo $user['full_name'];  // 'Rahul Kapoor'
 *   echo $user['email'];      // 'rahul@example.com'
 */
function getUserById($userId, $pdo) {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$userId]);
    return $stmt->fetch();
}


// â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
// 7. EMAIL SENDING FUNCTIONS
// â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•

/**
 * Send an automated HTML email and log the result to the database.
 *
 * This is the core email function. It:
 *  1. Sets proper HTML email headers (MIME type, From address, Reply-To)
 *  2. Attempts to send the email using PHP's mail() function
 *  3. Logs the attempt (success or failure) into the email_logs table
 *
 * The email_logs table provides a complete audit trail of all
 * automated emails sent by the system.
 *
 * IMPORTANT: For mail() to work on XAMPP, you must configure
 * sendmail in php.ini or use Mercury Mail. In production,
 * replace with a proper SMTP library like PHPMailer.
 *
 * @param  string   $to       Recipient email address
 * @param  string   $name     Recipient display name (for logging)
 * @param  string   $subject  Email subject line
 * @param  string   $htmlBody Full HTML content of the email body
 * @param  string   $type     Email category for logging: 'registration',
 *                             'booking_confirmation', 'payment_receipt',
 *                             'booking_cancelled'
 * @param  int|null $refId    Reference ID for tracking (booking_id or user_id)
 * @param  PDO|null $pdo      Database connection (if null, email won't be logged)
 * @return bool               True if mail() returned true, false otherwise
 *
 * @example
 *   sendEmail(
 *       'customer@example.com',
 *       'John Doe',
 *       'Booking Confirmed â€” LuxeDrive',
 *       '<h1>Your booking is confirmed!</h1>',
 *       'booking_confirmation',
 *       42,
 *       $pdo
 *   );
 */
function sendEmail($to, $name, $subject, $htmlBody, $type, $refId = null, $pdo = null) {
    // â”€â”€ Build email headers â”€â”€
    $headers  = "MIME-Version: 1.0\r\n";
    $headers .= "Content-type: text/html; charset=UTF-8\r\n";
    $headers .= "From: " . MAIL_FROM_NAME . " <" . MAIL_FROM_EMAIL . ">\r\n";
    $headers .= "Reply-To: " . CONTACT_EMAIL . "\r\n";
    $headers .= "X-Mailer: LuxeDrive/1.0\r\n";

    // â”€â”€ Attempt to send â”€â”€
    $sent = @mail($to, $subject, $htmlBody, $headers);

    // â”€â”€ Log the email attempt to database â”€â”€
    if ($pdo) {
        try {
            $stmt = $pdo->prepare(
                "INSERT INTO email_logs (recipient_email, recipient_name, email_type, subject, body, reference_id, status, error_message) 
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
            );
            $stmt->execute([
                $to,
                $name,
                $type,
                $subject,
                $htmlBody,
                $refId,
                $sent ? 'sent' : 'failed',
                $sent ? null : 'mail() returned false â€” check server mail configuration'
            ]);
        } catch (Exception $e) {
            // Silently fail on logging â€” don't break the user flow
            error_log("Email log insert failed: " . $e->getMessage());
        }
    }

    return $sent;
}

/**
 * Send a welcome email to a newly registered user.
 *
 * Builds a branded HTML email using the registration template and sends
 * it to the user's email address. Called automatically after a successful
 * registration in register.php.
 *
 * The email includes:
 *  - Personalized greeting with the user's name
 *  - List of next steps (browse fleet, book a car, enjoy the ride)
 *  - Call-to-action button linking to the fleet page
 *
 * @param  string   $userName   The user's full name
 * @param  string   $userEmail  The user's email address
 * @param  int|null $userId     The user's ID (for logging)
 * @param  PDO|null $pdo        Database connection for logging
 * @return bool                 True if the email was sent successfully
 *
 * @example
 *   // Called inside register.php after successful INSERT:
 *   sendRegistrationEmail('Rahul Kapoor', 'rahul@example.com', $newUserId, $pdo);
 */
function sendRegistrationEmail($userName, $userEmail, $userId = null, $pdo = null) {
    $subject = "Welcome to " . SITE_NAME . " â€” Your Luxury Journey Begins!";
    $htmlBody = getRegistrationEmailHtml($userName);
    return sendEmail($userEmail, $userName, $subject, $htmlBody, 'registration', $userId, $pdo);
}

/**
 * Send a booking confirmation email with complete car and payment details.
 *
 * Fetches the full booking record (including car specs and payment info)
 * from the database, builds a detailed HTML email, and sends it to the
 * customer. Called after successful payment in payment.php.
 *
 * The email includes:
 *  - Booking reference number and transaction ID
 *  - Car name, brand, type, fuel, transmission, seats
 *  - Pickup/return dates, pickup city
 *  - Price breakdown (daily rate Ã— days = total)
 *  - Payment method (last 4 digits of card)
 *
 * @param  int  $bookingId  The booking ID to send confirmation for
 * @param  PDO  $pdo        Database connection (required for data fetch + logging)
 * @return bool             True if the email was sent successfully
 *
 * @example
 *   // Called inside payment.php after successful payment:
 *   sendBookingConfirmationEmail($booking['id'], $pdo);
 */
function sendBookingConfirmationEmail($bookingId, $pdo) {
    $booking = getBookingWithDetails($bookingId, null, $pdo);
    if (!$booking) return false;

    $user = getUserById($booking['user_id'], $pdo);
    if (!$user) return false;

    $subject = "Booking Confirmed #" . $bookingId . " â€” " . SITE_NAME;
    $htmlBody = getBookingConfirmationEmailHtml($booking);
    return sendEmail($user['email'], $user['full_name'], $subject, $htmlBody, 'booking_confirmation', $bookingId, $pdo);
}

/**
 * Send a booking cancellation notification email to the customer.
 *
 * Called when an admin cancels a booking from the admin panel.
 * Fetches booking details and sends a notification email informing
 * the customer that their booking has been cancelled.
 *
 * @param  int  $bookingId  The booking ID that was cancelled
 * @param  PDO  $pdo        Database connection (required for data fetch + logging)
 * @return bool             True if the email was sent successfully
 *
 * @example
 *   // Called inside admin/bookings.php when admin clicks 'Cancel':
 *   sendBookingCancelledEmail($bookingId, $pdo);
 */
function sendBookingCancelledEmail($bookingId, $pdo) {
    $booking = getBookingWithDetails($bookingId, null, $pdo);
    if (!$booking) return false;

    $user = getUserById($booking['user_id'], $pdo);
    if (!$user) return false;

    $subject = "Booking Cancelled #" . $bookingId . " â€” " . SITE_NAME;
    $htmlBody = getBookingCancelledEmailHtml($booking);
    return sendEmail($user['email'], $user['full_name'], $subject, $htmlBody, 'booking_cancelled', $bookingId, $pdo);
}


// â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
// 8. BOOKING CALCULATION HELPERS
// â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•

/**
 * Calculate the total number of rental days and cost for a booking.
 *
 * Takes the daily rate and two date strings, computes the number of
 * calendar days between them (rounded up), and multiplies by the rate.
 * Returns an associative array with both values.
 *
 * @param  float  $pricePerDay  The car's daily rental rate
 * @param  string $pickupDate   The pickup date (Y-m-d format)
 * @param  string $returnDate   The return date (Y-m-d format)
 * @return array                ['total_days' => int, 'total_amount' => float]
 *
 * @example
 *   $cost = calculateBookingCost(8000, '2026-04-10', '2026-04-14');
 *   // Returns: ['total_days' => 4, 'total_amount' => 32000.00]
 */
function calculateBookingCost($pricePerDay, $pickupDate, $returnDate) {
    $pickupTs = strtotime($pickupDate);
    $returnTs = strtotime($returnDate);
    $totalDays = (int) ceil(($returnTs - $pickupTs) / 86400);
    $totalAmount = $totalDays * $pricePerDay;
    return [
        'total_days'   => $totalDays,
        'total_amount' => $totalAmount,
    ];
}

/**
 * Get the list of available car types from configuration.
 *
 * Returns the unserialized CAR_TYPES constant as an associative array.
 * Used by frontend filters and admin form dropdowns.
 *
 * @return array  Associative array ['value' => 'Display Label']
 *
 * @example
 *   $types = getCarTypes();
 *   // ['sedan' => 'Sedan', 'suv' => 'SUV', 'sports' => 'Sports', ...]
 */
function getCarTypes() {
    return unserialize(CAR_TYPES);
}

/**
 * Get the list of available fuel types from configuration.
 *
 * @return array  Associative array ['value' => 'Display Label']
 */
function getFuelTypes() {
    return unserialize(FUEL_TYPES);
}

/**
 * Get the list of available transmission types from configuration.
 *
 * @return array  Associative array ['value' => 'Display Label']
 */
function getTransmissionTypes() {
    return unserialize(TRANSMISSION_TYPES);
}


// â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
// 9. ACTIVITY LOGGING
// â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•

/**
 * Record a user or admin action in the activity_logs table.
 *
 * Creates an audit trail entry for important system events such as
 * logins, registrations, bookings, payments, and admin actions.
 * Captures the client's IP address for security monitoring.
 *
 * The activity_logs table provides a chronological record of all
 * significant actions, useful for:
 *  - Debugging issues ("when did user X book car Y?")
 *  - Security auditing ("which IP logged in as admin?")
 *  - Analytics ("how many bookings were made today?")
 *
 * @param  PDO         $pdo         The PDO database connection object
 * @param  string      $actionType  Short action identifier: 'login', 'register',
 *                                  'booking_created', 'payment_completed', etc.
 * @param  string      $description Human-readable description of what happened
 * @param  string      $userType    Either 'user' or 'admin'
 * @param  int|null    $userId      The acting user/admin ID (null for anonymous)
 * @param  string|null $details     Optional JSON or text with extra context
 * @return void
 *
 * @example
 *   logActivity($pdo, 'login', 'User logged in successfully', 'user', 5);
 *   logActivity($pdo, 'booking_created', 'Booked Rolls Royce Phantom for 3 days', 'user', 5, json_encode(['car_id' => 1, 'days' => 3]));
 *   logActivity($pdo, 'car_updated', 'Updated price of BMW 7 Series', 'admin', 1);
 */
function logActivity($pdo, $actionType, $description, $userType = 'user', $userId = null, $details = null) {
    try {
        $stmt = $pdo->prepare(
            "INSERT INTO activity_logs (user_type, user_id, action_type, description, details, ip_address)
             VALUES (?, ?, ?, ?, ?, ?)"
        );
        $stmt->execute([
            $userType,
            $userId,
            $actionType,
            $description,
            $details,
            $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1'
        ]);
    } catch (Exception $e) {
        // Silently fail â€” logging should never break the user flow
        error_log("Activity log insert failed: " . $e->getMessage());
    }
}


// â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
// 10. CAR REVIEWS
// â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•

/**
 * Fetch all approved reviews for a specific car.
 *
 * Retrieves reviews with reviewer names, ratings, and timestamps.
 * Only returns approved reviews (is_approved = 1) to support
 * admin moderation. Results are ordered newest-first.
 *
 * @param  int   $carId  The car ID to fetch reviews for
 * @param  PDO   $pdo    The PDO database connection object
 * @return array         Array of associative arrays with review data
 *
 * @example
 *   $reviews = getCarReviews(1, $pdo);
 *   foreach ($reviews as $review) {
 *       echo $review['full_name'] . " rated " . $review['rating'] . "/5";
 *   }
 */
function getCarReviews($carId, $pdo) {
    $stmt = $pdo->prepare(
        "SELECT r.*, u.full_name 
         FROM reviews r 
         JOIN users u ON r.user_id = u.id 
         WHERE r.car_id = ? AND r.is_approved = 1 
         ORDER BY r.created_at DESC"
    );
    $stmt->execute([$carId]);
    return $stmt->fetchAll();
}

/**
 * Calculate the average rating for a specific car.
 *
 * Returns the average of all approved review ratings, rounded to
 * one decimal place. Returns 0 if no reviews exist.
 *
 * @param  int   $carId  The car ID to calculate average for
 * @param  PDO   $pdo    The PDO database connection object
 * @return float         Average rating (0.0 to 5.0)
 *
 * @example
 *   $avgRating = getCarAverageRating(1, $pdo);  // e.g., 4.5
 */
function getCarAverageRating($carId, $pdo) {
    $stmt = $pdo->prepare(
        "SELECT COALESCE(ROUND(AVG(rating), 1), 0) AS avg_rating 
         FROM reviews 
         WHERE car_id = ? AND is_approved = 1"
    );
    $stmt->execute([$carId]);
    $result = $stmt->fetch();
    return (float) ($result['avg_rating'] ?? 0);
}

/**
 * Submit a new review for a car that the user has rented.
 *
 * Validates that:
 *  1. The user has a completed/approved booking for this car
 *  2. The user hasn't already reviewed this specific booking
 *  3. The rating is between 1 and 5
 *
 * @param  int    $userId    The reviewing user's ID
 * @param  int    $carId     The car being reviewed
 * @param  int    $bookingId The booking associated with this review
 * @param  int    $rating    Rating from 1 (worst) to 5 (best)
 * @param  string $text      Optional review text/comment
 * @param  PDO    $pdo       The PDO database connection object
 * @return array             ['success' => bool, 'message' => string]
 *
 * @example
 *   $result = submitCarReview(5, 1, 42, 5, 'Amazing car!', $pdo);
 *   if ($result['success']) { echo "Review submitted!"; }
 */
function submitCarReview($userId, $carId, $bookingId, $rating, $text, $pdo) {
    // Validate rating range
    if ($rating < 1 || $rating > 5) {
        return ['success' => false, 'message' => 'Rating must be between 1 and 5.'];
    }

    // Check that the user has an approved/completed booking for this car
    $stmt = $pdo->prepare(
        "SELECT id FROM bookings 
         WHERE id = ? AND user_id = ? AND car_id = ? AND status IN ('approved', 'completed')"
    );
    $stmt->execute([$bookingId, $userId, $carId]);
    if (!$stmt->fetch()) {
        return ['success' => false, 'message' => 'You can only review cars you have rented.'];
    }

    // Check for existing review on this booking
    $stmt = $pdo->prepare("SELECT id FROM reviews WHERE booking_id = ? AND user_id = ?");
    $stmt->execute([$bookingId, $userId]);
    if ($stmt->fetch()) {
        return ['success' => false, 'message' => 'You have already reviewed this booking.'];
    }

    // Insert the review
    $stmt = $pdo->prepare(
        "INSERT INTO reviews (user_id, car_id, booking_id, rating, review_text) VALUES (?, ?, ?, ?, ?)"
    );
    $stmt->execute([$userId, $carId, $bookingId, $rating, $text ?: null]);

    return ['success' => true, 'message' => 'Thank you! Your review has been submitted.'];
}


// â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
// 11. DASHBOARD & STATISTICS HELPERS
// â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•

/**
 * Get aggregated statistics for the user dashboard.
 *
 * Runs multiple COUNT queries to gather:
 *  - Total bookings for the user
 *  - Active (approved) bookings
 *  - Completed bookings
 *  - Total amount spent across all completed/approved bookings
 *
 * @param  int   $userId  The user ID to fetch stats for
 * @param  PDO   $pdo     The PDO database connection object
 * @return array          Associative array with stat keys
 *
 * @example
 *   $stats = getDashboardStats(5, $pdo);
 *   echo "Total bookings: " . $stats['total_bookings'];
 *   echo "Total spent: " . formatCurrency($stats['total_spent']);
 */
function getDashboardStats($userId, $pdo) {
    // Total bookings
    $stmt = $pdo->prepare("SELECT COUNT(*) AS total FROM bookings WHERE user_id = ?");
    $stmt->execute([$userId]);
    $total = $stmt->fetch()['total'];

    // Active bookings (approved, pending)
    $stmt = $pdo->prepare("SELECT COUNT(*) AS active FROM bookings WHERE user_id = ? AND status IN ('approved', 'pending')");
    $stmt->execute([$userId]);
    $active = $stmt->fetch()['active'];

    // Completed bookings
    $stmt = $pdo->prepare("SELECT COUNT(*) AS completed FROM bookings WHERE user_id = ? AND status = 'completed'");
    $stmt->execute([$userId]);
    $completed = $stmt->fetch()['completed'];

    // Total money spent
    $stmt = $pdo->prepare(
        "SELECT COALESCE(SUM(total_amount), 0) AS total_spent 
         FROM bookings 
         WHERE user_id = ? AND status IN ('approved', 'completed')"
    );
    $stmt->execute([$userId]);
    $totalSpent = $stmt->fetch()['total_spent'];

    return [
        'total_bookings' => (int) $total,
        'active_bookings' => (int) $active,
        'completed_bookings' => (int) $completed,
        'total_spent' => (float) $totalSpent,
    ];
}

/**
 * Fetch recent bookings for a user with car details, supporting pagination.
 *
 * Returns bookings joined with car info (name, brand, image) ordered
 * by newest first. Supports LIMIT and OFFSET for pagination.
 *
 * @param  int   $userId  The user ID to fetch bookings for
 * @param  PDO   $pdo     The PDO database connection object
 * @param  int   $limit   Maximum number of bookings to return (default: 5)
 * @param  int   $offset  Number of bookings to skip (default: 0)
 * @return array          Array of booking records with car details
 *
 * @example
 *   // Page 1 (first 5 bookings)
 *   $bookings = getRecentBookings(5, $pdo, 5, 0);
 *   // Page 2 (next 5 bookings)
 *   $bookings = getRecentBookings(5, $pdo, 5, 5);
 */
function getRecentBookings($userId, $pdo, $limit = 5, $offset = 0) {
    $stmt = $pdo->prepare(
        "SELECT b.*, c.name AS car_name, c.brand, c.image, c.car_type, c.price_per_day
         FROM bookings b
         JOIN cars c ON b.car_id = c.id
         WHERE b.user_id = ?
         ORDER BY b.created_at DESC
         LIMIT ? OFFSET ?"
    );
    $stmt->execute([$userId, $limit, $offset]);
    return $stmt->fetchAll();
}


// â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
// 12. AVAILABILITY CHECKING
// â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•

/**
 * Check if a car is available for rental during a specific date range.
 *
 * Queries the bookings table to see if any approved or pending booking
 * overlaps with the requested date range. Uses the standard date-range
 * overlap formula: two ranges overlap if start1 < end2 AND start2 < end1.
 *
 * This prevents double-bookings where two customers try to rent the
 * same car for overlapping dates.
 *
 * @param  int    $carId       The car ID to check availability for
 * @param  string $pickupDate  Desired pickup date (Y-m-d format)
 * @param  string $returnDate  Desired return date (Y-m-d format)
 * @param  PDO    $pdo         The PDO database connection object
 * @param  int|null $excludeBookingId  Optional booking ID to exclude (for editing)
 * @return bool                True if the car is available, false if conflicting booking exists
 *
 * @example
 *   if (isCarAvailableForDates(1, '2026-04-10', '2026-04-14', $pdo)) {
 *       echo "Car is available!";
 *   } else {
 *       echo "Sorry, this car is already booked for those dates.";
 *   }
 *
 * @see https://en.wikipedia.org/wiki/Interval_(mathematics)#Overlap
 */
function isCarAvailableForDates($carId, $pickupDate, $returnDate, $pdo, $excludeBookingId = null) {
    $sql = "SELECT COUNT(*) AS conflicts 
            FROM bookings 
            WHERE car_id = ? 
              AND status IN ('approved', 'pending') 
              AND pickup_date < ? 
              AND return_date > ?";
    $params = [$carId, $returnDate, $pickupDate];

    if ($excludeBookingId) {
        $sql .= " AND id != ?";
        $params[] = $excludeBookingId;
    }

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $result = $stmt->fetch();

    return (int) $result['conflicts'] === 0;
}


// â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
// 13. PAYMENT RECEIPT EMAIL
// â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•

/**
 * Send a payment receipt email after successful payment processing.
 *
 * Fetches the complete booking record (including payment details) and
 * sends a receipt-focused email to the customer. Distinct from the
 * booking confirmation email â€” this one emphasizes the financial
 * transaction details (transaction ID, card used, amount charged).
 *
 * Called immediately after a successful payment in payment.php,
 * alongside the booking confirmation email.
 *
 * @param  int  $bookingId  The booking ID whose payment receipt to send
 * @param  PDO  $pdo        Database connection (required for data fetch + logging)
 * @return bool             True if the email was sent successfully
 *
 * @example
 *   // Called inside payment.php after successful payment:
 *   sendPaymentReceiptEmail($booking['id'], $pdo);
 *
 * @see sendBookingConfirmationEmail()  For the booking-focused email
 * @see getPaymentReceiptEmailHtml()    For the HTML template used
 */
function sendPaymentReceiptEmail($bookingId, $pdo) {
    $booking = getBookingWithDetails($bookingId, null, $pdo);
    if (!$booking) return false;

    $user = getUserById($booking['user_id'], $pdo);
    if (!$user) return false;

    $subject = "Payment Receipt #" . $bookingId . " â€” " . SITE_NAME;
    $htmlBody = getPaymentReceiptEmailHtml($booking);
    return sendEmail($user['email'], $user['full_name'], $subject, $htmlBody, 'payment_receipt', $bookingId, $pdo);
}
