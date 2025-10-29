<?php
session_start();
$err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = trim($_POST['username'] ?? '');
    $pass = trim($_POST['password'] ?? '');

    // demo credentials
    $valid_credentials = [
        'admin1' => 'admin1',
        'admin2' => 'admin2'
    ];

    if (isset($valid_credentials[$user]) && $valid_credentials[$user] === $pass) {
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_username'] = $user; // ✅ Use this name
        header('Location: index.php');
        exit;
    } else {
        $err = "Invalid username or password.";
    }
}
include 'includes/header.php';
?>

<!-- Full-height container -->
<div class="d-flex justify-content-center align-items-center" style="min-height:70vh;">
  <div class="card p-4 shadow" style="width:480px; min-height:400px;">
    <h3 class="text-center mb-4">Admin Login</h3>

    <?php if ($err): ?>
      <div class="alert alert-danger text-center"><?php echo htmlspecialchars($err); ?></div>
    <?php endif; ?>

    <form method="post" action="admin_login.php">
      <div class="mb-3">
        <label class="form-label">Username</label>
        <input class="form-control" name="username" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Password</label>
        <input type="password" class="form-control" name="password" required>
      </div>

      <div class="d-grid">
        <button class="btn btn-primary">Login</button>
      </div>
    </form>
  </div>
</div>


<?php include 'includes/footer.php'; ?>
