<?php
// add_booking.php - create booking linking client & event.
// Prevent double-booking: same client cannot book same event twice.
require_once 'db_connect.php';
session_start();
if (!isset($_SESSION['admin_username'])) {
    header("Location: /event_management_system/admin_login.php");
    exit();
}

$success = '';
$error = '';

// Fetch clients and events for the select lists
$clients = [];
$events = [];

if ($stmt = $mysqli->prepare("SELECT client_id, client_name FROM clients ORDER BY client_name")) {
    if ($stmt->execute()) {
        $res = $stmt->get_result();
        while ($r = $res->fetch_assoc()) $clients[] = $r;
    }
    safe_close_stmt($stmt);
}

if ($stmt = $mysqli->prepare("SELECT event_id, event_name, event_date FROM events ORDER BY event_date")) {
    if ($stmt->execute()) {
        $res = $stmt->get_result();
        while ($r = $res->fetch_assoc()) $events[] = $r;
    }
    safe_close_stmt($stmt);
}

// Handle POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $client_id = intval($_POST['client_id'] ?? 0);
    $event_id = intval($_POST['event_id'] ?? 0);
    $booking_date = date('Y-m-d');

    if ($client_id <= 0 || $event_id <= 0) {
        $error = "Select both client and event.";
    } else {
        // Check double booking
        $checkSql = "SELECT COUNT(*) AS cnt FROM bookings WHERE client_id = ? AND event_id = ?";
        if ($stmt = $mysqli->prepare($checkSql)) {
            $stmt->bind_param('ii', $client_id, $event_id);
            if ($stmt->execute()) {
                $res = $stmt->get_result();
                $row = $res->fetch_assoc();
                if ($row['cnt'] > 0) {
                    $error = "This client already has a booking for the selected event.";
                    safe_close_stmt($stmt);
                } else {
                    safe_close_stmt($stmt);
                    // Insert booking inside transaction for safety
                    $mysqli->begin_transaction();
                    try {
                        $ins = "INSERT INTO bookings (client_id, event_id, booking_date) VALUES (?, ?, ?)";
                        if ($stmt2 = $mysqli->prepare($ins)) {
                            $stmt2->bind_param('iis', $client_id, $event_id, $booking_date);
                            if ($stmt2->execute()) {
                                $mysqli->commit();
                                $success = "Booking created successfully (ID: " . $stmt2->insert_id . ").";
                            } else {
                                $mysqli->rollback();
                                $error = "Failed to insert booking: " . $stmt2->error;
                            }
                            safe_close_stmt($stmt2);
                        } else {
                            $mysqli->rollback();
                            $error = "Prepare failed: " . $mysqli->error;
                        }
                    } catch (Exception $e) {
                        $mysqli->rollback();
                        $error = "Transaction failed: " . $e->getMessage();
                    }
                }
            } else {
                $error = "Check query failed: " . $stmt->error;
                safe_close_stmt($stmt);
            }
        } else {
            $error = "Prepare failed: " . $mysqli->error;
        }
    }
}

include 'includes/header.php';
?>

<div class="card p-4">
  <h3>Add Booking</h3>

  <?php if ($success): ?><div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div><?php endif; ?>
  <?php if ($error): ?><div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>

  <form id="bookingForm" method="post" action="add_booking.php">
    <div class="mb-3">
      <label class="form-label form-required" for="client_id">Client</label>
      <select id="client_id" name="client_id" class="form-select" required>
        <option value="">-- Select client --</option>
        <?php foreach ($clients as $c): ?>
          <option value="<?php echo $c['client_id']; ?>" <?php echo (isset($_POST['client_id']) && $_POST['client_id']==$c['client_id']) ? 'selected' : ''; ?>><?php echo htmlspecialchars($c['client_name']); ?> (ID:<?php echo $c['client_id']; ?>)</option>
        <?php endforeach; ?>
      </select>
    </div>

    <div class="mb-3">
      <label class="form-label form-required" for="event_id">Event</label>
      <select id="event_id" name="event_id" class="form-select" required>
        <option value="">-- Select event --</option>
        <?php foreach ($events as $e): ?>
          <option value="<?php echo $e['event_id']; ?>" <?php echo (isset($_POST['event_id']) && $_POST['event_id']==$e['event_id']) ? 'selected' : ''; ?>>
            <?php echo htmlspecialchars($e['event_name']); ?> - <?php echo htmlspecialchars($e['event_date']); ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>

    <div class="mb-3">
      <label class="form-label">Booking Date</label>
      <input type="text" class="form-control" value="<?php echo date('Y-m-d'); ?>" readonly>
      <div class="form-text">Booking date is auto-filled with today's date.</div>
    </div>

    <div>
      <button type="submit" class="btn btn-success">Confirm Booking</button>
      <a href="view_bookings.php" class="btn btn-outline-secondary">View Bookings</a>
    </div>
  </form>
</div>

<?php include 'includes/footer.php'; ?>
