<?php
// process_reservation.php
require_once 'Senoras/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method not allowed');
}

try {
    // Get form data
    $full_name = $_POST['full_name'] ?? '';
    $email = $_POST['email'] ?? '';
    $contact = '+63' . ($_POST['contact'] ?? '');
    $alternate_contact = !empty($_POST['alternate_contact']) ? '+63' . $_POST['alternate_contact'] : null;
    $reservation_date = $_POST['reservation_date'] ?? '';
    $reservation_time = $_POST['reservation_time'] ?? '';
    $number_of_guests = $_POST['number_of_guests'] ?? '';
    $occasion_type = $_POST['occasion_type'] ?? '';
    $other_occasion = $_POST['other_occasion'] ?? null;
    $table_preference = $_POST['table_preference'] ?? null;
    $special_requests = $_POST['special_requests'] ?? null;
    $special_arrangements = isset($_POST['special_arrangements']) ? 1 : 0;
    $newsletter_signup = isset($_POST['newsletter_signup']) ? 1 : 1;

    // Insert into database
    $stmt = $pdo->prepare("
        INSERT INTO reservations (
            full_name, email, contact, alternate_contact, reservation_date, 
            reservation_time, number_of_guests, occasion_type, other_occasion, 
            table_preference, special_requests, special_arrangements, newsletter_signup
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");

    $stmt->execute([
        $full_name,
        $email,
        $contact,
        $alternate_contact,
        $reservation_date,
        $reservation_time,
        $number_of_guests,
        $occasion_type,
        $other_occasion,
        $table_preference,
        $special_requests,
        $special_arrangements,
        $newsletter_signup
    ]);

    // Return success
    echo json_encode(['success' => true, 'message' => 'Reservation saved to database']);

} catch (Exception $e) {
    error_log("Database error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Database error']);
}
?>