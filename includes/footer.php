<?php
// includes/footer.php
// Footer and JS scripts (Bootstrap bundle + small helper scripts).
?>
</div> <!-- /container -->
<footer class="bg-light py-3 mt-4">
  <div class="container text-center small">
    &copy; <?php echo date('Y'); ?> Event Management System
  </div>
</footer>

<!-- Bootstrap JS (Bundle includes Popper) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- Optional: small JS helpers used by frontend pages -->
<script>
  // Simple client-side form validation helper
  function requireField(id, msg) {
    const el = document.getElementById(id);
    if (!el || el.value.trim() === '') {
      alert(msg);
      el && el.focus();
      return false;
    }
    return true;
  }
</script>
</body>
</html>
