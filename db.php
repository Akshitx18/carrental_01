<?php
/**
 * ============================================================
 * LuxeDrive — Database Connection (PDO)
 * ============================================================
 * 
 * This file establishes a secure database connection using PHP Data
 * Objects (PDO). PDO is preferred over legacy mysql_* and mysqli
 * functions because it:
 *  - Supports multiple database drivers (MySQL, PostgreSQL, SQLite)
 *  - Provides robust prepared-statement support to prevent SQL injection
 *  - Offers a consistent API regardless of the underlying database
 * 
 * HOW IT WORKS:
 *  1. Loads DB credentials from config.php (DB_HOST, DB_NAME, DB_USER, DB_PASS)
 *  2. Creates a PDO instance using a DSN (Data Source Name) string
 *  3. Configures error handling, fetch mode, and prepared-statement behavior
 *  4. Stores the connection in the $pdo variable (used by all other files)
 * 
 * USAGE IN OTHER FILES:
 *   require_once 'includes/db.php';
 *   // Now $pdo is available for database queries
 *   $stmt = $pdo->prepare("SELECT * FROM cars WHERE id = ?");
 *   $stmt->execute([$carId]);
 *   $car = $stmt->fetch();
 * 
 * SECURITY NOTES:
 *  - In production, move credentials to environment variables
 *  - Never commit real credentials to version control
 *  - The empty password is ONLY for XAMPP local development
 * ============================================================
 */

// Load database credentials and site configuration constants
require_once __DIR__ . '/config.php';

try {
    /**
     * Create a new PDO connection instance.
     * 
     * DSN breakdown: "mysql:host=localhost;dbname=car_rental;charset=utf8mb4"
     *  - mysql:       → The PDO driver to use (MySQL)
     *  - host=        → Database server address (localhost for XAMPP)
     *  - dbname=      → The specific database to connect to
     *  - charset=     → Character encoding (utf8mb4 supports emojis & all Unicode)
     */
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";port=" . DB_PORT . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [
            /**
             * ERRMODE_EXCEPTION: Throw PDOException on errors instead of
             * returning false silently. This makes debugging much easier
             * because you get a stack trace pointing to the exact query.
             */
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,

            /**
             * FETCH_ASSOC: Return query results as associative arrays
             * ['column_name' => 'value'] instead of both numeric and
             * associative keys. Cleaner and uses less memory.
             */
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,

            /**
             * EMULATE_PREPARES = false: Use the database's native prepared
             * statements instead of PHP's emulation. This provides:
             *  - Better security (parameters are sent separately from query)
             *  - Proper type handling (integers stay as integers)
             *  - Slight performance improvement for repeated queries
             */
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    /**
     * If the connection fails (wrong credentials, MySQL not running, etc.),
     * display a user-friendly error page styled to match the LuxeDrive theme.
     * 
     * In production, you would log the error and show a generic message
     * instead of exposing the actual error details.
     */
    die('<div style="background:#1a1a1a;color:#d4af37;padding:40px;font-family:sans-serif;text-align:center;">
        <h2>Database Connection Failed</h2>
        <p>Please make sure XAMPP MySQL is running and the <code>car_rental</code> database has been imported.</p>
        <p style="color:#888;font-size:13px;">' . $e->getMessage() . '</p>
    </div>');
}
