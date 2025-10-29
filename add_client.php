<?php
// add_client.php - insert client
require_once 'db_connect.php';
session_start();
if (!isset($_SESSION['admin_username'])) {
    header("Location: /event_management_system/admin_login.php");
    exit();
}
$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['client_name'] ?? '');
    $contact = trim($_POST['client_contact'] ?? '');
    $email = trim($_POST['client_email'] ?? '');

    if ($name === '' || $contact === '') {
        $error = "Client name and contact are required.";
    } else {
        $sql = "INSERT INTO clients (client_name, client_contact, client_email) VALUES (?, ?, ?)";
        if ($stmt = $mysqli->prepare($sql)) {
            $stmt->bind_param('sss', $name, $contact, $email);
            if ($stmt->execute()) {
                $success = "Client added successfully (ID: " . $stmt->insert_id . ").";
            } else {
                $error = "Insert failed: " . $stmt->error;
            }
            safe_close_stmt($stmt);
        } else {
            $error = "Prepare failed: " . $mysqli->error;
        }
    }
}

include 'includes/header.php';
?>

<div class="card p-4">
  <h3>Add Client</h3>

  <?php if ($success): ?><div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div><?php endif; ?>
  <?php if ($error): ?><div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>

  <form method="post" action="add_client.php">
    <div class="mb-3">
      <label class="form-label form-required" for="client_name">Client Name</label>
      <input type="text" id="client_name" name="client_name" class="form-control" required value="<?php echo htmlspecialchars($_POST['client_name'] ?? ''); ?>">
    </div>

    <div class="mb-3">
      <label class="form-label form-required" for="client_contact">Contact Number</label>
      <input type="tel" id="client_contact" name="client_contact" class="form-control" required value="<?php echo htmlspecialchars($_POST['client_contact'] ?? ''); ?>">
    </div>

    <div class="mb-3">
      <label class="form-label" for="client_email">Email</label>
      <input type="email" id="client_email" name="client_email" class="form-control" value="<?php echo htmlspecialchars($_POST['client_email'] ?? ''); ?>">
    </div>

    <div>
      <button type="submit" class="btn btn-primary">Save Client</button>
      <a href="view_clients.php" class="btn btn-outline-secondary">View Clients</a>
    </div>
  </form>
</div>

<?php include 'includes/footer.php'; ?>
