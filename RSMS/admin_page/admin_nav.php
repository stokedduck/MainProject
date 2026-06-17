<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid d-flex align-items-center">
    <!-- Sidebar toggle -->
    <button type="button" id="sidebarCollapse" class="btn btn-sm btn-outline-light me-2">
      <i class="fa fa-bars"></i>
    </button>

    <!-- Centered title -->
    <div class="flex-grow-1 text-center">
      <span class="username text-white">
        <i class="fa fa-user-circle text-primary me-1"></i>
        <?php echo htmlspecialchars($_SESSION['username']); ?>
      </span>
    </div>

    <!-- Right side: Username + Logout -->
    <div class="d-flex align-items-center gap-3 ms-auto">

      <a href="/MainProject/RSMS/logout.php" class="btn btn-sm btn-primary">
        <i class="fa fa-sign-out-alt me-1"></i> Logout
      </a>
    </div>
  </div>
</nav>