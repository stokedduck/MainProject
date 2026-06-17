<?php
session_start();
if (!isset($_SESSION['loggedIn']) || $_SESSION['loggedIn'] != true) {
    header("Location: login.php");
    exit();
}
?>
<?php
$mysqli = new mysqli("localhost", "root", "", "retail_db");
// Check connection
if ($mysqli->connect_errno) {
    echo "Failed to connect to MySQL: " . $mysqli->connect_error;
    exit();
}

// Create tables if they don't exist
$mysqli->query("CREATE TABLE IF NOT EXISTS images (
    id INT AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(100) UNIQUE NOT NULL,
    setting_value TEXT,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)");

// Get dynamic icons
$result = $mysqli->query("SELECT setting_key, setting_value FROM images WHERE setting_key IN ('invoice_icon', 'product_icon', 'customer_icon')");
$icons = [
    'invoice_icon' => 'fa-solid fa-file-invoice',
    'product_icon' => 'fa fa-th-large',
    'customer_icon' => 'fa fa-user'
];
while ($row = $result->fetch_assoc()) {
    $icons[$row['setting_key']] = $row['setting_value'];
}

// Fetch sales data
$query = "SELECT bill_date, grandTotal FROM bill_table ORDER BY bill_date ASC";
$result = $mysqli->query($query);
$sales_data = [];
while ($row = $result->fetch_assoc()) {
    $sales_data[] = $row;
}
// Initialize future date with default value (can be changed later)
$future_date = isset($_POST['date']) ? $_POST['date'] : '2025-12-03';
// Prepare data for the Python API
$data = array(
    'sales_data' => array_map(function ($entry) {
        return [
            'date' => $entry['bill_date'],
            'sales' => $entry['grandTotal']
        ];
    }, $sales_data),
    'future_date' => $future_date
);
// Convert the data to JSON format
$json_data = json_encode($data);
// Make the API request to the Flask server
$api_url = 'http://127.0.0.1:5000/predict';
$ch = curl_init($api_url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $json_data);
curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
$response = curl_exec($ch);
$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);

if ($response === false) {
    $predicted_sales = 0;
    $error_msg = "Flask server not running";
    curl_close($ch);
} else {
    curl_close($ch);
    $responseData = json_decode($response, true);
    if ($http_code === 200 && isset($responseData['predicted_sales'])) {
        $predicted_sales = $responseData['predicted_sales'];
        $error_msg = null;
    } else {
        $predicted_sales = 0;
        $error_msg = $responseData['error'] ?? "Prediction failed";
    }
}
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Dashboard</title>
    <!-- Bootstrap CSS CDN -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.1.0/css/bootstrap.min.css">
    <!-- fontawesome cdn -->
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.2.1/css/fontawesome.min.css">
    <!-- fontawesome kit -->
    <script src="https://kit.fontawesome.com/bc1b1cb975.js" crossorigin="anonymous"></script>
    <!-- Font Awesome JS -->
    <script defer src="https://use.fontawesome.com/releases/v5.0.13/js/solid.js"></script>
    <script defer src="https://use.fontawesome.com/releases/v5.0.13/js/fontawesome.js"></script>
    <!-- fontawesome kit -->
    <link rel="stylesheet" href="admin_page/side_style.css">
</head>

<body>
    <div id="maindashboardcontainer">
        <?php include 'admin_page/sidebar.php'; ?>
        <div class="dashboard_content_container">
            <?php include 'admin_page/nav.php'; ?>
            <div class="dashboard_content">
                <div class="container-fluid text-black">
                    <?php
                    // Start the session
                    // Check if the login_message session variable exists
                    if (isset($_SESSION['login_message'])) {
                        echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
								<strong>Success!</strong> ' . $_SESSION['login_message'] . '
								<button type="button" class="close" data-dismiss="alert" aria-label="Close">
									<span aria-hidden="true">&times;</span>
								</button>
							</div>';
                        // Unset the login_message session variable after displaying the alert
                        unset($_SESSION['login_message']);
                    }
                    ?>
                    <h3>Welcome to Store Management System</h3>
                    <hr>
                    <div class="row">
                        <div class="col-md-3">
                            <h5 class="text-center text-muted text-fw">Invoice List</h5>
                            <div class="box">
                                <h3>
                                    <i class="<?php echo $icons['invoice_icon']; ?> fa-2x text-primary"></i>
                                    <?php echo number_format($mysqli->query("SELECT * FROM sales")->num_rows) ?>
                                </h3>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <h5 class="text-center text-muted text-fw">Product List</h5>
                            <div class="box">
                                <h3>
                                    <i class="<?php echo $icons['product_icon']; ?> fa-2x text-success"></i>
                                    <?php echo number_format($mysqli->query("SELECT * FROM product")->num_rows) ?>
                                </h3>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <h5 class="text-center text-muted text-fw">Customer List</h5>
                            <div class="box">
                                <h3>
                                    <i class="<?php echo $icons['customer_icon']; ?> fa-2x text-warning"></i>
                                    <?php echo number_format($mysqli->query("SELECT * FROM customer")->num_rows) ?>
                                </h3>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-secondary d-flex align-items-center justify-content-center"
                                style="height: 140px; width: 140px; margin: 0 auto; border-radius: 10px;">
                                <div class="card-body text-center">
                                    <a href="/MainProject/RSMS/admin_page/sale.php" class="text-white">
                                        <i class="fa fa-shopping-cart fa-3x"></i> <!-- Remove li, use i for the icon -->
                                        <p class="mt-2"><strong>Start Sell</strong></p>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>


                </div>
            </div>
        </div>
    </div>

    <!-- jQuery CDN - Slim version (=without AJAX) -->
    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
    <!-- Popper.JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.0/umd/popper.min.js"></script>
    <!-- Bootstrap JS -->
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.1.0/js/bootstrap.min.js"></script>
    <script>
        $(document).ready(function () {
            $('#sidebarCollapse').on('click', function () {
                $('#sidebar').toggleClass('active');
            });
        });
    </script>
</body>

</html>