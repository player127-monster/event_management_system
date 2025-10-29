<?php
// add_event.php - server-side processing + form
session_start();
if (!isset($_SESSION['admin_username'])) {
    header("Location: /event_management_system/admin_login.php");
    exit();
}
require_once 'db_connect.php';

// Initialize message variables
$success = '';
$error = '';

// Process POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // simple server-side validation
    $name = trim($_POST['event_name'] ?? '');
    $date = trim($_POST['event_date'] ?? '');
    $venue = trim($_POST['event_venue'] ?? '');
    $description = trim($_POST['event_description'] ?? '');

    if ($name === '' || $date === '' || $venue === '') {
        $error = "Please fill required fields: Event name, Date, Venue.";
    } else {
        $sql = "INSERT INTO events (event_name, event_date, event_venue, event_description) VALUES (?, ?, ?, ?)";
        if ($stmt = $mysqli->prepare($sql)) {
            $stmt->bind_param('ssss', $name, $date, $venue, $description);
            if ($stmt->execute()) {
                $success = "Event added successfully (ID: " . $stmt->insert_id . ").";
            } else {
                $error = "Failed to add event: " . $stmt->error;
            }
            safe_close_stmt($stmt);
        } else {
            $error = "Prepare failed: " . $mysqli->error;
        }
    }
}

// show page (header/html)
include 'includes/header.php';
?>

<div class="card p-4">
  <h3>Add Event</h3>

  <?php if ($success): ?>
    <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
  <?php endif; ?>
  <?php if ($error): ?>
    <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
  <?php endif; ?>

  <form id="eventForm" method="post" action="add_event.php">
    <div class="mb-3">
      <label class="form-label form-required" for="event_name">Event Name</label>
      <input type="text" id="event_name" name="event_name" class="form-control" placeholder="Enter event name" required value="<?php echo htmlspecialchars($_POST['event_name'] ?? ''); ?>">
    </div>

    <div class="mb-3">
      <label class="form-label form-required" for="event_date">Date</label>
      <input type="date" id="event_date" name="event_date" class="form-control" required value="<?php echo htmlspecialchars($_POST['event_date'] ?? ''); ?>">
    </div>

    <div class="mb-3">
      <label class="form-label form-required" for="event_venue">Venue</label>
      <input type="text" id="event_venue" name="event_venue" class="form-control" placeholder="Event venue" required value="<?php echo htmlspecialchars($_POST['event_venue'] ?? ''); ?>">
    </div>

    <div class="mb-3">
      <label class="form-label" for="event_description">Description</label>
      <textarea id="event_description" name="event_description" class="form-control" rows="4" placeholder="Brief description (optional)"><?php echo htmlspecialchars($_POST['event_description'] ?? ''); ?></textarea>
    </div>

    <div>
      <button type="submit" class="btn btn-primary">Save Event</button>
      <a href="view_events.php" class="btn btn-outline-secondary">View Events</a>
    </div>
  </form>
</div>

<?php include 'includes/footer.php'; ?>
