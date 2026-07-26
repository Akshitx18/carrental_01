<?php
/**
 * ============================================================
 * LuxeDrive — Cancel Booking Endpoint
 * ============================================================
 * 
 * Handles user-initiated booking cancellation with a reason.
 * Called via POST from the booking confirmation page.
 * 
 * POST fields:
 *  - booking_id: The booking to cancel
 *  - cancel_reason: Selected predefined reason or "Other"
 *  - cancel_reason_other: Custom text if "Other" was selected
 * 
 * Actions:
 *  1. Validates booking belongs to current user and is cancellable
 *  2. Updates booking status to 'cancelled'
 *  3. Stores cancellation reason in database
 *  4. Sends cancellation email notification
 *  5. Logs the activity
 *  6. Redirects back with success message
 * ============================================================
 */

require_once 'includes/db.php';
require_once 'includes/auth.php';
require_once 'includes/functions.php';
require_once 'includes/config.php';
requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('dashboard.php');
}

$bookingId = intval($_POST['booking_id'] ?? 0);
$cancelReason = sanitize($_POST['cancel_reason'] ?? '');
$cancelReasonOther = sanitize($_POST['cancel_reason_other'] ?? '');

// If "Other" was selected, use the custom text
if ($cancelReason === 'Other (Specify)' && !empty($cancelReasonOther)) {
    $cancelReason = 'Other: ' . $cancelReasonOther;
}

if (!$bookingId || empty($cancelReason)) {
    setFlash('error', 'Invalid request. Please select a cancellation reason.');
    redirect('booking-confirmation.php?booking_id=' . $bookingId);
}

// Fetch booking — must belong to current user and be cancellable (pending or approved)
$stmt = $pdo->prepare(
    "SELECT b.*, c.name AS car_name, c.brand 
     FROM bookings b JOIN cars c ON b.car_id = c.id 
     WHERE b.id = ? AND b.user_id = ? AND b.status IN ('pending', 'approved')"
);
$stmt->execute([$bookingId, getCurrentUserId()]);
$booking = $stmt->fetch();

if (!$booking) {
    setFlash('error', 'Booking not found or cannot be cancelled.');
    redirect('my-bookings.php');
}

// Update booking status and store reason
$stmt = $pdo->prepare(
    "UPDATE bookings SET status = 'cancelled', cancellation_reason = ? WHERE id = ?"
);
$stmt->execute([$cancelReason, $bookingId]);

// Send cancellation email
sendBookingCancelledEmail($bookingId, $pdo);

// Log the activity
logActivity(
    $pdo,
    'booking_cancelled',
    'Cancelled booking #' . $bookingId . ' for ' . $booking['brand'] . ' ' . $booking['car_name'],
    'user',
    getCurrentUserId(),
    json_encode(['booking_id' => $bookingId, 'reason' => $cancelReason])
);

setFlash('success', 'Your booking has been cancelled successfully. A confirmation email has been sent.');
redirect('my-bookings.php');
