<?php
$pageCSS = ["assets/css/settings.css"];
$pageJS = "assets/js/settings.js";

include '../../includes/header.php';
include '../../includes/sidebar.php';
?>

  <!-- Main Content -->
  <div class="main">
    <h1>Settings</h1>

    <div class="settings-box">

      <!-- Item -->
      <div class="setting-item">
        <div class="setting-left">
          <div class="setting-icon">⚙️</div>
          <div class="setting-text">
            <h4>Profile Settings</h4>
            <p>Manage your profile information, change email, update password.</p>
          </div>
        </div>
        <button class="edit-btn">Edit</button>
      </div>

      <!-- Item -->
      <div class="setting-item">
        <div class="setting-left">
          <div class="setting-icon">⚙️</div>
          <div class="setting-text">
            <h4>Agency Settings</h4>
            <p>Update agency name, logo, contact details, and preferences.</p>
          </div>
        </div>
        <button class="edit-btn">Edit</button>
      </div>

      <!-- Item -->
      <div class="setting-item">
        <div class="setting-left">
          <div class="setting-icon">⚙️</div>
          <div class="setting-text">
            <h4>Notification Settings</h4>
            <p>Set up email notifications and notification preferences.</p>
          </div>
        </div>
        <button class="edit-btn">Edit</button>
      </div>

      <!-- Item -->
       <div class="setting-item">
        <div class="setting-left">
          <div class="setting-icon">⚙️</div>
          <div class="setting-text">
            <h4>Billing & Payment</h4>
            <p>Manage billing information, payment methods, and invoices.</p>
          </div>
        </div>
        <button class="edit-btn">Edit</button>
      </div>

      <!-- Item -->
      <div class="setting-item">
        <div class="setting-left">
          <div class="setting-icon">⚙️</div>
          <div class="setting-text">
            <h4>Security Settings</h4>
            <p>Update your password, enable two-factor authentication.</p>
          </div>
        </div>
        <button class="edit-btn">Edit</button>
      </div>

      <!-- Pagination -->
      <div class="pagination">
        <button class="page-btn">Previous</button>
        <button class="page-btn active">1</button>
        <button class="page-btn">2</button>
        <button class="page-btn">></button>
        <button class="page-btn">Next</button>
      </div>
    </div>
  </div>
</div>

<?php include '../../includes/footer.php'; ?>