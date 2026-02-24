<?php
/**
 * Simple PHP Backend for RideX Booking Process
 */

// Only allow POST requests
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // 1. Sanitize and retrieve inputs
    $firstName = filter_input(INPUT_POST, 'first_name', FILTER_SANITIZE_SPECIAL_CHARS);
    $lastName = filter_input(INPUT_POST, 'last_name', FILTER_SANITIZE_SPECIAL_CHARS);
    $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
    $phone = filter_input(INPUT_POST, 'phone', FILTER_SANITIZE_SPECIAL_CHARS);
    $licenseNumber = filter_input(INPUT_POST, 'license_number', FILTER_SANITIZE_SPECIAL_CHARS);
    $vehicleName = filter_input(INPUT_POST, 'vehicle_name', FILTER_SANITIZE_SPECIAL_CHARS);
    $pickupAddress = filter_input(INPUT_POST, 'pickup_address', FILTER_SANITIZE_SPECIAL_CHARS);
    $paymentMethod = filter_input(INPUT_POST, 'payment_method', FILTER_SANITIZE_SPECIAL_CHARS);
    $totalAmount = filter_input(INPUT_POST, 'total_amount', FILTER_SANITIZE_NUMBER_FLOAT);

    // 2. Basic Validation
    if (empty($firstName) || empty($lastName) || empty($email) || empty($phone) || empty($licenseNumber)) {
        // If validation fails, in a real app we'd redirect back with an error
        die("Error: Please fill in all required fields. <a href='javascript:history.back()'>Go back</a>");
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("Error: Invalid email format. <a href='javascript:history.back()'>Go back</a>");
    }

    // 3. Process Booking (Mock logic: usually would insert into MySQL/PostgreSQL here)
    // Example: $stmt = $pdo->prepare("INSERT INTO bookings ...");

    // 4. Generate Mock Confirmation Details
    $bookingId = "RX-" . strtoupper(substr(md5(uniqid(rand(), true)), 0, 8));
    
    // We could send a confirmation email here
    // mail($email, "RideX Booking Confirmation - $bookingId", "Your booking for $vehicleName is confirmed.");

    // 5. Redirect to Confirmation Page with URL parameters
    $redirectUrl = "confirmation.html?" . http_build_query([
        'booking_id' => $bookingId,
        'name' => $firstName,
        'vehicle' => $vehicleName,
        'amount' => $totalAmount
    ]);
    
    header("Location: " . $redirectUrl);
    exit();

} else {
    // If someone accesses book.php directly via GET, redirect to booking page
    header("Location: booking.html");
    exit();
}
?>
