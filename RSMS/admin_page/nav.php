<style>
    /* Navbar styling */
    .navbar {
        background-color: #212529;
        padding: 10px 20px;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.3);
    }

    /* Sidebar button */
    #sidebarCollapse {
        font-size: 18px;
        padding: 6px 12px;
        border-radius: 6px;
        transition: background-color 0.3s ease, transform 0.2s ease;
    }

    #sidebarCollapse:hover {
        background-color: #0d6efd;
        transform: scale(1.05);
    }

    /* Username text */
    .username {
        font-weight: 500;
        font-size: 16px;
        color: #ffffff;
        letter-spacing: 0.5px;
    }

    /* Logout button */
    .btn-logout {
        color: #ffffff;
        border: 1px solid #ffffff;
        border-radius: 6px;
        padding: 5px 12px;
        font-size: 14px;
        transition: all 0.3s ease;
    }

    .btn-logout:hover {
        background-color: #dc3545;
        border-color: #dc3545;
        color: #fff;
        box-shadow: 0 0 10px rgba(220, 53, 69, 0.6);
    }
</style>

<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container-fluid d-flex justify-content-between align-items-center">

        <!-- Sidebar Toggle -->
        <button type="button" id="sidebarCollapse" class="btn btn-primary">
            <i class="fa fa-bars" aria-hidden="true"></i>
        </button>

        <!-- Username -->
        <span class="username mx-3">
            Welcome, <?php echo $_SESSION['username']; ?>
        </span>

        <!-- Logout -->
        <a href="/MainProject/RSMS/logout.php" class="btn btn-logout">
            <i class="fa fa-power-off"></i> Log out
        </a>
    </div>
</nav>