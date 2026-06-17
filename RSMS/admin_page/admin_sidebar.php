<nav id="sidebar">
  <div class="sidebar-header">
    <i class="fa fa-cogs"></i> SMS Admin
  </div>
  <ul class="list-unstyled components">
    <li><a href="admin.php"><i class="fa fa-home me-2"></i> Dashboard</a></li>
    <li><a href="manage_user.php"><i class="fa fa-users me-2"></i> Manage Users</a></li>
    <li>
                <a href="#reportMenu" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle sidebar-link">
                    <i class="fa-solid fa-book me-2"></i> Reports
                </a>
                <ul class="collapse list-unstyled ps-4" id="reportMenu">
                    <li><a href="/MainProject/RSMS/admin_page/salereport_admin.php" class="sub-link">Sales Report</a></li>
                    <!-- <li><a href="/MainProject/RSMS/admin_page/customerReport.php" class="sub-link">Ledger</a></li> -->
                    <!-- <li><a href="/MainProject/RSMS/admin_page/customer_sales_graph.php" class="sub-link">Customer Sales Graph</a></li> -->
                    <li><a href="/MainProject/RSMS/admin_page/salesprediction_admin.php" class="sub-link">Sales Prediction</a></li>
                </ul>
            </li>
    <li><a href="viewproduct_admin.php" class="sub-link">View Product</a></li>
    <li><a href="site_settings.php" class="sub-link">Site Settings</a></li>
  </ul>
</nav>