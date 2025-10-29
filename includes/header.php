<?php
// includes/header.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Event Management System</title>
  <!-- Bootstrap 5 (CDN) -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="/event_management_system/style.css">
</head>
<body>

<?php if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true): ?>
  <!-- ✅ Navbar shown only if logged in -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
    <div class="container">
      <a class="navbar-brand" href="/event_management_system/index.php">Event Management System</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navMenu">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link" href="/event_management_system/index.php">Dashboard</a></li>
          <li class="nav-item"><a class="nav-link" href="/event_management_system/add_event.php">Add Event</a></li>
          <li class="nav-item"><a class="nav-link" href="/event_management_system/view_events.php">Events</a></li>
          <li class="nav-item"><a class="nav-link" href="/event_management_system/add_client.php">Add Client</a></li>
          <li class="nav-item"><a class="nav-link" href="/event_management_system/view_clients.php">Clients</a></li>
          <li class="nav-item"><a class="nav-link" href="/event_management_system/add_booking.php">Add Booking</a></li>
          <li class="nav-item"><a class="nav-link" href="/event_management_system/view_bookings.php">Bookings</a></li>
          <li class="nav-item">
            <a href="/event_management_system/logout.php" class="btn">Logout</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>
<?php else: ?>
  <!-- 🚫 Shown when NOT logged in -->
  <nav class="navbar navbar-dark bg-dark mb-4">
  <div class="container text-center">
    <a class="navbar-brand mx-auto" href="#">Event Management System</a>
  </div>
</nav>

<?php endif; ?>

<div class="container">
