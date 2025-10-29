<?php
require_once 'db_connect.php';

if (!isset($_GET['booking_id'])) {
    die("Booking ID missing!");
}

$booking_id = intval($_GET['booking_id']);

// Fetch booking details
$sql = "SELECT b.booking_id, c.client_name, e.event_name, b.booking_date, e.event_date
        FROM bookings b
        JOIN clients c ON b.client_id = c.client_id
        JOIN events e ON b.event_id = e.event_id
        WHERE b.booking_id = ?";
$stmt = $mysqli->prepare($sql);
$stmt->bind_param("i", $booking_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("No booking found!");
}

// Set headers for Excel
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=booking_$booking_id.xls");
header("Pragma: no-cache");
header("Expires: 0");

echo "Booking ID\tClient Name\tEvent Name\tBooking Date\tEvent Date\n";

while ($row = $result->fetch_assoc()) {
    echo $row['booking_id'] . "\t" .
         $row['client_name'] . "\t" .
         $row['event_name'] . "\t" .
         $row['booking_date'] . "\t" .
         $row['event_date'] . "\n";
}

$stmt->close();
$mysqli->close();
exit();
?>
