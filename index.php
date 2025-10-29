<?php
// index.php - Dashboard showing total counts
session_start();
if (!isset($_SESSION['admin_username'])) {
    header("Location: /event_management_system/admin_login.php");
    exit();
}

include 'includes/header.php';
require_once 'db_connect.php';

// Initialize counters
$totalEvents = 0;
$totalClients = 0;
$totalBookings = 0;

// Fetch total events
$result = $mysqli->query("SELECT COUNT(*) AS total FROM events");
if ($result && $row = $result->fetch_assoc()) {
    $totalEvents = $row['total'];
}

// Fetch total clients
$result = $mysqli->query("SELECT COUNT(*) AS total FROM clients");
if ($result && $row = $result->fetch_assoc()) {
    $totalClients = $row['total'];
}

// Fetch total bookings
$result = $mysqli->query("SELECT COUNT(*) AS total FROM bookings");
if ($result && $row = $result->fetch_assoc()) {
    $totalBookings = $row['total'];
}
?>

<div class="row g-3" style="min-height:70vh;">
  <div class="col-12" style="min-height:20vh;">
    <div class="card p-3">
      <h2>Dashboard</h2>
      <p class="text-muted">Overview of system statistics</p>
    </div>
  </div>

  <!-- ✅ Total Events -->
  <div class="col-md-4" style="min-height:20vh;">
    <div class="card p-3 text-center bg-light border-primary shadow-sm">
      <h5 class="text-primary">Total Events</h5>
      <div class="display-6 fw-bold text-dark" id="totalEvents">
        <?php echo $totalEvents; ?>
      </div>
    </div>
  </div>

  <!-- ✅ Total Clients -->
  <div class="col-md-4">
    <div class="card p-3 text-center bg-light border-success shadow-sm">
      <h5 class="text-success">Total Clients</h5>
      <div class="display-6 fw-bold text-dark" id="totalClients">
        <?php echo $totalClients; ?>
      </div>
    </div>
  </div>

  <!-- ✅ Total Bookings -->
  <div class="col-md-4">
    <div class="card p-3 text-center bg-light border-info shadow-sm">
      <h5 class="text-info">Total Bookings</h5>
      <div class="display-6 fw-bold text-dark" id="totalBookings">
        <?php echo $totalBookings; ?>
      </div>
    </div>
  </div>

  <!-- ✅ Quick Actions -->
  <div class="col-12">
    <div class="card p-3">
      <h5>Quick Actions</h5>
      <div class="d-flex flex-wrap gap-2">
        <a href="add_event.php" class="btn btn-primary">Add Event</a>
        <a href="add_client.php" class="btn btn-secondary">Add Client</a>
        <a href="add_booking.php" class="btn btn-success">New Booking</a>
        <a href="view_bookings.php" class="btn btn-outline-dark">View Bookings</a>
      </div>
    </div>
  </div>
</div>

<?php include 'includes/footer.php'; ?>
