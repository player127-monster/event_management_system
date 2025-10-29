<?php
// view_clients.php - View, Update, and Delete Clients
require_once 'db_connect.php';
session_start();
if (!isset($_SESSION['admin_username'])) {
    header("Location: /event_management_system/admin_login.php");
    exit();
}

// Handle delete action
if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);
    $stmt = $mysqli->prepare("DELETE FROM clients WHERE client_id = ?");
    $stmt->bind_param('i', $delete_id);
    if ($stmt->execute()) {
        $msg = "Client deleted successfully.";
    } else {
        $msg = "Error deleting client.";
    }
    $stmt->close();
}

// Handle update form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_id'])) {
    $update_id = intval($_POST['update_id']);
    $name = trim($_POST['client_name']);
    $contact = trim($_POST['client_contact']);
    $email = trim($_POST['client_email']);

    $stmt = $mysqli->prepare("UPDATE clients SET client_name = ?, client_contact = ?, client_email = ? WHERE client_id = ?");
    $stmt->bind_param('sssi', $name, $contact, $email, $update_id);
    if ($stmt->execute()) {
        $msg = "Client updated successfully.";
    } else {
        $msg = "Error updating client.";
    }
    $stmt->close();
}

// Search clients
$search = trim($_GET['search'] ?? '');
$sql = "SELECT client_id, client_name, client_contact, client_email FROM clients";
if ($search !== '') {
    $sql .= " WHERE client_name LIKE ? OR client_email LIKE ? OR client_contact LIKE ?";
}
$sql .= " ORDER BY client_name ASC";

$rows = [];
if ($stmt = $mysqli->prepare($sql)) {
    if ($search !== '') {
        $like = "%$search%";
        $stmt->bind_param('sss', $like, $like, $like);
    }
    if ($stmt->execute()) {
        $res = $stmt->get_result();
        while ($r = $res->fetch_assoc()) $rows[] = $r;
    }
    $stmt->close();
}

include 'includes/header.php';
?>

<div class="card p-3">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Clients</h3>
    <form class="d-flex" method="get" action="view_clients.php">
      <input name="search" value="<?php echo htmlspecialchars($search); ?>" class="form-control me-2" placeholder="Search clients by name, contact or email">
      <button class="btn btn-outline-primary">Search</button>
    </form>
  </div>

  <?php if (!empty($msg)): ?>
    <div class="alert alert-info"><?php echo htmlspecialchars($msg); ?></div>
  <?php endif; ?>

  <div class="table-responsive">
    <table class="table table-hover align-middle">
      <thead class="table-light">
        <tr>
          <th>Client ID</th>
          <th>Name</th>
          <th>Contact</th>
          <th>Email</th>
          <th class="text-end">Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php if (count($rows) === 0): ?>
          <tr><td colspan="5" class="text-center text-muted">No clients found.</td></tr>
        <?php else: ?>
          <?php foreach ($rows as $r): ?>
            <tr>
              <td><?php echo $r['client_id']; ?></td>
              <td><?php echo htmlspecialchars($r['client_name']); ?></td>
              <td><?php echo htmlspecialchars($r['client_contact']); ?></td>
              <td><?php echo htmlspecialchars($r['client_email']); ?></td>
              <td class="text-end">
                <button class="btn btn-sm btn-outline-success" data-bs-toggle="modal" data-bs-target="#editModal<?php echo $r['client_id']; ?>">Edit</button>
                <a href="view_clients.php?delete_id=<?php echo $r['client_id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure you want to delete this client?');">Delete</a>
              </td>
            </tr>

            <!-- Edit Modal -->
            <div class="modal fade" id="editModal<?php echo $r['client_id']; ?>" tabindex="-1" aria-hidden="true">
              <div class="modal-dialog">
                <div class="modal-content">
                  <form method="post" action="view_clients.php">
                    <div class="modal-header bg-primary text-white">
                      <h5 class="modal-title">Edit Client</h5>
                      <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                      <input type="hidden" name="update_id" value="<?php echo $r['client_id']; ?>">
                      <div class="mb-3">
                        <label class="form-label">Name</label>
                        <input class="form-control" name="client_name" value="<?php echo htmlspecialchars($r['client_name']); ?>" required>
                      </div>
                      <div class="mb-3">
                        <label class="form-label">Contact</label>
                        <input class="form-control" name="client_contact" value="<?php echo htmlspecialchars($r['client_contact']); ?>" required>
                      </div>
                      <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" name="client_email" value="<?php echo htmlspecialchars($r['client_email']); ?>" required>
                      </div>
                    </div>
                    <div class="modal-footer">
                      <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                      <button type="submit" class="btn btn-primary">Update</button>
                    </div>
                  </form>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php include 'includes/footer.php'; ?>
