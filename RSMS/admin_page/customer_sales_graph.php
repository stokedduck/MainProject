<?php
session_start();
if (!isset($_SESSION['loggedIn']) || $_SESSION['loggedIn'] != true) {
    header("Location: login.php");
    exit();
}

require_once '../connection.php';

// Get customer sales data for current month
$current_month = date('Y-m');
$query = "SELECT c.cname, 
                 COALESCE(SUM(bt.grandTotal), 0) as total_sales, 
                 COALESCE(COUNT(bt.bill_id), 0) as total_orders
          FROM customer c
          LEFT JOIN bill_table bt ON c.cid = bt.cid 
                   AND DATE_FORMAT(bt.bill_date, '%Y-%m') = ? 
                   AND bt.grandTotal > 0
          GROUP BY c.cid, c.cname
          ORDER BY total_sales DESC
          LIMIT 10";

$stmt = $mysqli->prepare($query);
$stmt->bind_param("s", $current_month);
$stmt->execute();
$result = $stmt->get_result();

$customers = [];
$sales = [];
$customer_data = [];
while ($row = $result->fetch_assoc()) {
    $customers[] = substr($row['cname'], 0, 15);
    $sales[] = floatval($row['total_sales']);
    $customer_data[] = $row;
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Customer Sales Dashboard</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.1.0/css/bootstrap.min.css">
    <script src="https://kit.fontawesome.com/bc1b1cb975.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" type="text/css" href="side_style.css">
</head>
<body>
    <div id="maindashboardcontainer">
        <?php include('sidebar.php'); ?>
        <div class="dashboard_content_container">
            <?php include('nav.php'); ?>
            <div class="dashboard_content">
                <div class="dashboard_content_main">
                    <div class="container-fluid">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="card">
                                    <div class="card-header bg-success text-white">
                                        <h4><i class="fa fa-chart-bar"></i> Customer Sales - <?php echo date('F Y'); ?></h4>
                                        <button onclick="location.reload()" class="btn btn-light btn-sm float-right">
                                            <i class="fa fa-refresh"></i> Refresh
                                        </button>
                                    </div>
                                    <div class="card-body">
                                        <div style="height: 400px;">
                                            <canvas id="customerSalesChart"></canvas>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row mt-3">
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-header bg-info text-white">
                                        <h5>Top Customers This Month</h5>
                                    </div>
                                    <div class="card-body">
                                        <?php if (count($customer_data) > 0): ?>
                                        <table class="table table-sm">
                                            <thead>
                                                <tr><th>Customer</th><th>Sales</th><th>Orders</th></tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($customer_data as $row): ?>
                                                <tr>
                                                    <td><?php echo $row['cname']; ?></td>
                                                    <td>Rs <?php echo number_format($row['total_sales'], 0); ?></td>
                                                    <td><?php echo $row['total_orders']; ?></td>
                                                </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                        <?php else: ?>
                                        <p class="text-muted">No sales data for this month.</p>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-header bg-warning text-white">
                                        <h5>Quick Stats</h5>
                                    </div>
                                    <div class="card-body">
                                        <?php
                                        $stats_query = "SELECT 
                                                       COUNT(DISTINCT bt.cid) as active_customers,
                                                       COALESCE(SUM(bt.grandTotal), 0) as month_total,
                                                       COUNT(bt.bill_id) as month_orders
                                                       FROM bill_table bt
                                                       WHERE DATE_FORMAT(bt.bill_date, '%Y-%m') = ? 
                                                       AND bt.grandTotal > 0";
                                        $stats_stmt = $mysqli->prepare($stats_query);
                                        $stats_stmt->bind_param("s", $current_month);
                                        $stats_stmt->execute();
                                        $stats = $stats_stmt->get_result()->fetch_assoc();
                                        ?>
                                        <div class="row">
                                            <div class="col-md-12">
                                                <h6>Active Customers: <span class="badge badge-primary"><?php echo $stats['active_customers']; ?></span></h6>
                                                <h6>Total Sales: <span class="badge badge-success">Rs <?php echo number_format($stats['month_total'], 0); ?></span></h6>
                                                <h6>Total Orders: <span class="badge badge-info"><?php echo $stats['month_orders']; ?></span></h6>
                                                <h6>Avg Order Value: <span class="badge badge-warning">Rs <?php echo $stats['month_orders'] > 0 ? number_format($stats['month_total'] / $stats['month_orders'], 0) : 0; ?></span></h6>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.0/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.1.0/js/bootstrap.min.js"></script>
    <script>
        console.log('Customer data:', <?php echo json_encode($customers); ?>);
        console.log('Sales data:', <?php echo json_encode($sales); ?>);
        
        var ctx = document.getElementById('customerSalesChart').getContext('2d');
        var customerChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: <?php echo json_encode($customers); ?>,
                datasets: [{
                    label: 'Sales (Rs)',
                    data: <?php echo json_encode($sales); ?>,
                    backgroundColor: 'rgba(40, 167, 69, 0.8)',
                    borderColor: 'rgba(40, 167, 69, 1)',
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: true },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return 'Sales: Rs ' + context.parsed.y.toLocaleString();
                            }
                        }
                    }
                }
            }
        });
    </script>
    <script>
        $(document).ready(function () {
            $('#sidebarCollapse').on('click', function () {
                $('#sidebar').toggleClass('active');
            });
        });
    </script>
</body>
</html>
