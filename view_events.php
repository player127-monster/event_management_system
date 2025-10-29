<?php
// view_events.php - displays events and allows delete/edit (delete implemented)
// Note: For editing, you can create edit_event.php (not included here, but easily added).
require_once 'db_connect.php';
session_start();
if (!isset($_SESSION['admin_username'])) {
    header("Location: /event_management_system/admin_login.php");
    exit();
}

// Messages
$success = '';
$error = '';

// Handle deletion (via GET ?delete_id=)
if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);
    // Delete bookings related to this event? You may choose cascade on FK. Our SQL uses ON DELETE CASCADE.
    $sql = "DELETE FROM events WHERE event_id = ?";
    if ($stmt = $mysqli->prepare($sql)) {
        $stmt->bind_param('i', $delete_id);
        if ($stmt->execute()) {
            if ($stmt->affected_rows > 0) {
                $success = "Event deleted successfully.";
            } else {
                $error = "Event not found or could not be deleted.";
            }
        } else {
            $error = "Delete failed: " . $stmt->error;
        }
        safe_close_stmt($stmt);
    } else {
        $error = "Prepare failed: " . $mysqli->error;
    }
}

// Fetch events (optional search)
$search = trim($_GET['search'] ?? '');
$params = [];
$sql = "SELECT event_id, event_name, event_date, event_venue, event_description FROM events";
if ($search !== '') {
    $sql .= " WHERE event_name LIKE ? OR event_venue LIKE ?";
}
$sql .= " ORDER BY event_date ASC";

$rows = [];
if ($stmt = $mysqli->prepare($sql)) {
    if ($search !== '') {
        $like = "%$search%";
        $stmt->bind_param('ss', $like, $like);
    }
    if ($stmt->execute()) {
        $res = $stmt->get_result();
        while ($r = $res->fetch_assoc()) {
            $rows[] = $r;
        }
    } else {
        $error = "Query failed: " . $stmt->error;
    }
    safe_close_stmt($stmt);
} else {
    $error = "Prepare failed: " . $mysqli->error;
}

include 'includes/header.php';
?>

<div class="card p-3">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Events</h3>
    <form class="d-flex" method="get" action="view_events.php">
      <input name="search" value="<?php echo htmlspecialchars($search); ?>" class="form-control me-2" placeholder="Search events by name or venue">
      <button class="btn btn-outline-primary">Search</button>
    </form>
  </div>

  <?php if ($success): ?><div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div><?php endif; ?>
  <?php if ($error): ?><div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>

  <div class="table-responsive">
    <table class="table table-striped">
      <thead>
        <tr>
          <th>Event ID</th>
          <th>Name</th>
          <th>Date</th>
          <th>Venue</th>
          <th>Description</th>
          <th class="text-end">Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php if (count($rows) === 0): ?>
          <tr><td colspan="6" class="text-center text-muted">No events found.</td></tr>
        <?php else: ?>
          <?php foreach ($rows as $r): ?>
            <tr>
              <td><?php echo $r['event_id']; ?></td>
              <td><?php echo htmlspecialchars($r['event_name']); ?></td>
              <td><?php echo htmlspecialchars($r['event_date']); ?></td>
              <td><?php echo htmlspecialchars($r['event_venue']); ?></td>
              <td><?php echo htmlspecialchars($r['event_description']); ?></td>
              <td class="text-end">
                <a href="add_event.php?edit_id=<?php echo $r['event_id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                <a href="view_events.php?delete_id=<?php echo $r['event_id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this event? This will also remove related bookings (if any).');">Delete</a>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php include 'includes/footer.php'; ?>
