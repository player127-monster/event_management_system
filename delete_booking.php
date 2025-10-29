<?php
require_once 'db_connect.php';
session_start();
if (!isset($_SESSION['admin_username'])) {
    header("Location: /event_management_system/admin_login.php");
    exit();
}

$id = intval($_GET['id'] ?? 0);
if ($id > 0) {
    $stmt = $mysqli->prepare("DELETE FROM bookings WHERE booking_id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
}
header("Location: view_bookings.php");
exit();
?>
