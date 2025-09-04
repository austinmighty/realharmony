<?php
// Prevent direct access if not logged in
if (!isset($_SESSION['admin_id'])) {
  header('Location: ../admin-login.php');
  exit;
}
?>

<footer style="
  background: #222;
  color: #fff;
  padding: 15px 20px;
  font-size: 14px;
  text-align: center;
  margin-top: 40px;
  position: relative;
  bottom: 0;
  width: 100%;
">
  <div>
    &copy; <?= date('Y') ?> REAL HARMONY INTERNATIONAL SCHOOL — Admin Dashboard.
  </div>
  <div style="margin-top: 8px;">
    <a href="../admin/admin-dashboard.php" style="color: #ddd; margin: 0 8px; text-decoration: none;">🏠 Dashboard</a>
    <a href="../admin/media-hub.php" style="color: #ddd; margin: 0 8px; text-decoration: none;">🗂 Media Hub</a>
    <a href="../admin/login/logout.php" style="color: #ff6666; margin: 0 8px; text-decoration: none;">🚪 Logout</a>
  </div>
</footer>

<style>
  @media (max-width: 600px) {
    footer {
      font-size: 13px;
      padding: 12px 10px;
    }
    footer a {
      display: block;
      margin: 5px 0;
    }
  }
</style>
