<body>
    <!-- Sidebar -->
    <nav id="sidebar" class="bg-dark text-white vh-100">
        <div class="sidebar-header text-center py-3 border-bottom border-secondary">
            <h3 class="mb-0 text-light">🛒 SMS Dashboard</h3>
        </div>

        <ul class="list-unstyled components mt-3">
            <li>
                <a href="/MainProject/RSMS/dashboard.php" class="sidebar-link">
                    <i class="fa fa-home me-2"></i> Dashboard
                </a>
            </li>

            <li>
                <a href="#inventoryMenu" data-toggle="collapse" aria-expanded="false"
                    class="dropdown-toggle sidebar-link">
                    <i class="fa fa-shopping-cart me-2"></i> Inventory
                </a>
                <ul class="collapse list-unstyled ps-4" id="inventoryMenu">
                    <li><a href="/MainProject/RSMS/admin_page/add_product.php" class="sub-link">Add Product</a></li>
                    <li><a href="/MainProject/RSMS/admin_page/viewProduct.php" class="sub-link">View Product</a></li>
                </ul>
            </li>

            <li>
                <a href="/MainProject/RSMS/admin_page/addCustomer.php" class="sidebar-link">
                    <i class="fa fa-user me-2"></i> Add Customer
                </a>
            </li>

            <li>
                <a href="#transactionMenu" data-toggle="collapse" aria-expanded="false"
                    class="dropdown-toggle sidebar-link">
                    <i class="fa-solid fa-coins me-2"></i> Transaction
                </a>
                <ul class="collapse list-unstyled ps-4" id="transactionMenu">
                    <li><a href="/MainProject/RSMS/admin_page/sale.php" class="sub-link">Add Sales</a></li>
                </ul>
            </li>

            <li>
                <a href="#reportMenu" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle sidebar-link">
                    <i class="fa-solid fa-book me-2"></i> Reports
                </a>
                <ul class="collapse list-unstyled ps-4" id="reportMenu">
                    <li><a href="/MainProject/RSMS/admin_page/saleReport.php" class="sub-link">Sales Report</a></li>
                    <!-- <li><a href="/MainProject/RSMS/admin_page/customerReport.php" class="sub-link">Ledger</a></li> -->
                    <li><a href="/MainProject/RSMS/admin_page/customer_sales_graph.php" class="sub-link">Customer Sales Graph</a></li>
                    <li><a href="/MainProject/RSMS/admin_page/sales_prediction_report.php" class="sub-link">Sales Prediction</a></li>
                </ul>
            </li>

            <li>
                <a href="/MainProject/RSMS/portfolio.php" class="sidebar-link">
                    <i class="fa fa-id-card me-2"></i> Portfolio
                </a>
            </li>
        </ul>
    </nav>

    <style>
        /* Sidebar Base */
        #sidebar {
            width: 250px;
            min-height: 100vh;
            background-color: #1e1e2f;
            transition: all 0.3s ease;
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.5);
        }

        .sidebar-header h3 {
            font-size: 1.4rem;
            letter-spacing: 0.5px;
        }

        /* Links Style */
        .sidebar-link {
            display: block;
            padding: 10px 20px;
            color: #ccc;
            text-decoration: none;
            font-size: 15px;
            transition: all 0.3s ease;
            border-radius: 6px;
            margin: 3px 10px;
        }

        .sidebar-link i {
            width: 22px;
        }

        /* Hover Effect */
        .sidebar-link:hover {
            background: linear-gradient(90deg, #007bff, #00bcd4);
            color: #fff;
            box-shadow: 0 0 10px rgba(0, 123, 255, 0.6);
            transform: translateX(5px);
        }

        /* Active Dropdown Item */
        ul ul {
            background-color: #2a2a3d;
            border-left: 3px solid #007bff;
            margin-left: 5px;
            border-radius: 4px;
        }

        .sub-link {
            display: block;
            padding: 8px 30px;
            color: #bbb;
            text-decoration: none;
            font-size: 14px;
            transition: all 0.3s ease;
        }

        .sub-link:hover {
            background-color: #007bff;
            color: #fff;
            border-radius: 4px;
            transform: translateX(3px);
        }

        /* Dropdown caret color */
        .dropdown-toggle::after {
            color: #bbb;
        }
    </style>
</body>