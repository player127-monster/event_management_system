<?php
// view_bookings.php - server-side list with search, update & delete
require_once 'db_connect.php';
session_start();
if (!isset($_SESSION['admin_username'])) {
    header("Location: /event_management_system/admin_login.php");
    exit();
}

$search = trim($_GET['search'] ?? '');
$clientFilter = intval($_GET['client_id'] ?? 0);

// Build query with joins
$sql = "SELECT b.booking_id, b.booking_date, c.client_id, c.client_name, e.event_id, e.event_name, e.event_date
        FROM bookings b
        JOIN clients c ON b.client_id = c.client_id
        JOIN events e ON b.event_id = e.event_id";

$where = [];
$params = [];
$types = '';

if ($search !== '') {
    $where[] = "(c.client_name LIKE ? OR e.event_name LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
    $types .= 'ss';
}
if ($clientFilter > 0) {
    $where[] = "c.client_id = ?";
    $params[] = $clientFilter;
    $types .= 'i';
}
if ($where) {
    $sql .= " WHERE " . implode(' AND ', $where);
}
$sql .= " ORDER BY e.event_date ASC, b.booking_date DESC";

$rows = [];
if ($stmt = $mysqli->prepare($sql)) {
    if ($params) {
        $bind_names[] = $types;
        for ($i = 0; $i < count($params); $i++) {
            $bind_name = 'bind' . $i;
            $$bind_name = $params[$i];
            $bind_names[] = &$$bind_name;
        }
        call_user_func_array([$stmt, 'bind_param'], $bind_names);
    }
    if ($stmt->execute()) {
        $res = $stmt->get_result();
        while ($r = $res->fetch_assoc()) $rows[] = $r;
    } else {
        $error = "Query failed: " . $stmt->error;
    }
    safe_close_stmt($stmt);
} else {
    $error = "Prepare failed: " . $mysqli->error;
}

// Load client list for dropdown
$clients = [];
if ($cstmt = $mysqli->prepare("SELECT client_id, client_name FROM clients ORDER BY client_name")) {
    if ($cstmt->execute()) {
        $cres = $cstmt->get_result();
        while ($c = $cres->fetch_assoc()) $clients[] = $c;
    }
    safe_close_stmt($cstmt);
}

// Upcoming events by client
$upcomingList = [];
$upClient = intval($_GET['upcoming_client'] ?? 0);
if ($upClient > 0) {
    $u_sql = "SELECT e.event_name, e.event_date 
              FROM bookings b 
              JOIN events e ON b.event_id = e.event_id 
              WHERE b.client_id = ? AND e.event_date >= CURDATE() 
              ORDER BY e.event_date ASC";
    if ($ustmt = $mysqli->prepare($u_sql)) {
        $ustmt->bind_param('i', $upClient);
        if ($ustmt->execute()) {
            $ures = $ustmt->get_result();
            while ($r = $ures->fetch_assoc()) $upcomingList[] = $r;
        }
        safe_close_stmt($ustmt);
    }
}

include 'includes/header.php';
?>

<div class="card p-3">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Bookings</h3>
    <form class="d-flex" method="get" action="view_bookings.php">
      <input name="search" value="<?php echo htmlspecialchars($search); ?>" class="form-control me-2" placeholder="Search by client or event">
      <select name="client_id" class="form-select me-2">
        <option value="">All clients</option>
        <?php foreach ($clients as $c): ?>
          <option value="<?php echo $c['client_id']; ?>" <?php echo ($clientFilter === (int)$c['client_id']) ? 'selected' : ''; ?>><?php echo htmlspecialchars($c['client_name']); ?></option>
        <?php endforeach; ?>
      </select>
      <button class="btn btn-outline-primary">Filter</button>
    </form>
  </div>

  <?php if (!empty($error)): ?>
    <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
  <?php endif; ?>

  <div class="table-responsive">
    <table class="table table-bordered align-middle">
      <thead class="table">
        <tr>
          <th>Booking ID</th>
          <th>Client</th>
          <th>Event</th>
          <th>Booking Date</th>
          <th>Event Date</th>
          <th class="text-end">Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php if (count($rows) === 0): ?>
          <tr><td colspan="6" class="text-center text-muted">No bookings found.</td></tr>
        <?php else: ?>
          <?php foreach ($rows as $r): ?>
            <tr>
              <td><?php echo $r['booking_id']; ?></td>
              <td><?php echo htmlspecialchars($r['client_name']); ?></td>
              <td><?php echo htmlspecialchars($r['event_name']); ?></td>
              <td><?php echo htmlspecialchars($r['booking_date']); ?></td>
              <td><?php echo htmlspecialchars($r['event_date']); ?></td>
              <td class="text-end">
                <a href="export_bookings.php?booking_id=<?php echo $r['booking_id']; ?>" class="btn btn-sm btn-success">Export</a>
                <a href="delete_booking.php?id=<?php echo $r['booking_id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this booking?');">Delete</a>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <hr>
  <h5>Upcoming Events by Client</h5>
  <form method="get" action="view_bookings.php" class="mb-3 d-flex gap-2">
    <select name="upcoming_client" class="form-select" style="max-width:360px;">
      <option value="">-- Select client --</option>
      <?php foreach ($clients as $c): ?>
        <option value="<?php echo $c['client_id']; ?>" <?php echo ($upClient === $c['client_id']) ? 'selected' : ''; ?>><?php echo htmlspecialchars($c['client_name']); ?></option>
      <?php endforeach; ?>
    </select>
    <button class="btn btn-outline-primary">Show Upcoming</button>
  </form>

  <ul class="list-group">
    <?php if ($upClient === 0): ?>
      <li class="list-group-item text-muted">Select a client to view upcoming events.</li>
    <?php elseif (count($upcomingList) === 0): ?>
      <li class="list-group-item text-muted">No upcoming events for this client.</li>
    <?php else: ?>
      <?php foreach ($upcomingList as $u): ?>
        <li class="list-group-item"><?php echo htmlspecialchars($u['event_name']) . ' — ' . htmlspecialchars($u['event_date']); ?></li>
      <?php endforeach; ?>
    <?php endif; ?>
  </ul>
</div>

<?php include 'includes/footer.php'; ?>
