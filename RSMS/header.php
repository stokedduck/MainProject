<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
  <div class="container">
    <!-- Brand Icon and Name -->
    <a class="navbar-brand d-flex align-items-center" href="#">
      <i class="fa-solid fa-store fa-2x me-2"></i>
      <span>Store Management System</span>
    </a>

    <!-- Toggle button for mobile view -->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
      aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- Navbar Links -->
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
          <a class="nav-link active" href="index.php">
            <i class="fa fa-home me-1"></i>Home
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="aboutus.php">
            <i class="fa-solid fa-info me-1"></i>About Us
          </a>
        </li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="loginDropdown" role="button" data-bs-toggle="dropdown"
            aria-expanded="false">
            <i class="fa-solid fa-right-to-bracket me-1"></i>Login
          </a>
          <ul class="dropdown-menu" aria-labelledby="loginDropdown">
            <li><a class="dropdown-item" href="login.php">Login as User</a></li>
            <li><a class="dropdown-item" href="admin_loginPage.php">Login as Admin</a></li>
          </ul>
        </li>
        
        </li>
      </ul>
    </div>
  </div>
</nav>