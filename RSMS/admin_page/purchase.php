<?php
session_start();
if (!isset($_SESSION['loggedIn']) || $_SESSION['loggedIn'] != true) {
    header("Location: login.php");
    exit();
}

?>
<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Include the database connection
    $conn = new mysqli("localhost", "root", "", "retail_db");

    // Check connection
    if ($conn->connect_errno) {
        echo "Failed to connect to MySQL: " . $mysqli->connect_error;
        exit();
    }

    // Get form data
    $product_name = $_POST['product_id'];
    $quantity = $_POST['op_qty'];
    $price = $_POST['price'];

    // Check if the product already exists in the database
    $query = "SELECT productId, op_qty FROM product WHERE product_name = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $product_name);
    $stmt->execute();
    $result = $stmt->get_result();
    $product = $result->fetch_assoc();

    if ($product) {
        // Product exists, update its quantity and price
        $newQuantity = $product['op_qty'] + $quantity;
        $updateQuery = "UPDATE product SET op_qty = ? WHERE productId = ?";
        $updateStmt = $conn->prepare($updateQuery);
        $updateStmt->bind_param("idi", $newQuantity, $price, $product['productId']);
        $updateStmt->execute();

        $message = "Product updated successfully!";
    } else {
        // Product does not exist, insert a new product
        $insertQuery = "INSERT INTO product (product_name, op_qty, price) VALUES (?, ?, ?)";
        $insertStmt = $conn->prepare($insertQuery);
        $insertStmt->bind_param("sid", $product_name, $quantity, $price);
        $insertStmt->execute();

        $message = "Product added successfully!";
    }

    // Close statements and connection
    $stmt->close();
    $conn->close();

    // Feedback message
    echo "<div class='alert alert-success'>$message</div>";
}
?>




<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="X-UA-Compatible" content="IE=Edge">
    <title>Add Sales</title>

    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.1.0/css/bootstrap.min.css"
        rel="stylesheet">
    <script src="https://kit.fontawesome.com/bc1b1cb975.js" crossorigin="anonymous"></script>
    <!-- for select -->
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

                        <div class="container mt-5">
                            <?php
                            // Start the session
                            // Check if the login_message session variable exists
                            if ($purchased == true) {
                                echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
								<strong>Purchased!</strong> Successfully !!
								<button type="button" class="close" data-dismiss="alert" aria-label="Close">
									<span aria-hidden="true">&times;</span>
								</button>
							</div>';

                                // Unset the login_message session variable after displaying the alert
                                unset($_SESSION['login_message']);
                            }
                            ?>
                            <div class="row justify-content-center">
                                <div class="col-md-6">
                                    <div class="card">
                                        <div class="card-header bg-primary text-white">
                                            <h4 class="card-title text-center">Purchase Entry</h4>
                                        </div>
                                        <div class="card-body">
                                            <form method="POST" action="purchase.php">
                                                <!-- Product Selection -->
                                                <div class="row">
                                                    <div class="col-mb-3">
                                                        <label for="product" class="form-label">Select Product</label>
                                                        <select class="form-select" id="product" name="product_id"
                                                            required>
                                                            <option selected disabled value="">Choose a product...
                                                            </option>

                                                            <?php
                                                            // Establish connection to the database
                                                            $conn = new mysqli("localhost", "root", "", "retail_db");

                                                            // Check connection
                                                            if ($conn->connect_error) {
                                                                die("Connection failed: " . $conn->connect_error);
                                                            }

                                                            // Query to fetch products from the Products table
                                                            $sql = "SELECT productId, p_name FROM product";
                                                            $result = $conn->query($sql);

                                                            // Loop through the result set and create <option> elements
                                                            if ($result->num_rows > 0) {
                                                                while ($row = $result->fetch_assoc()) {
                                                                    echo "<option value='" . $row['productId'] . "'>" . $row['p_name'] . "</option>";
                                                                }
                                                            } else {
                                                                echo "<option disabled>No products available</option>";
                                                            }

                                                            // Close the connection
                                                            $conn->close();
                                                            ?>
                                                        </select>
                                                    </div>

                                                    <!-- Quantity Input -->
                                                    <div class="col-mb-3">
                                                        <label for="quantity" class="form-label">Purchae Bill No:
                                                        </label>
                                                        <input type="text" name="p_billNo" required>
                                                    </div>
                                                </div>

                                                <div class="mb-3">
                                                    <label for="quantity" class="form-label">Quantity</label>
                                                    <input type="number" class="form-control" id="quantity"
                                                        name="quantity" min="1" placeholder="Enter quantity" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label for="price" class="form-label">Price</label>
                                                    <input type="number" class="form-control" id="price" name="price"
                                                        min="0" step="0.01" placeholder="Enter product price" required>
                                                </div>

                                                <!-- Submit Button -->
                                                <div class="d-grid">
                                                    <button type="submit"
                                                        class="btn btn-success btn-lg">Purchase</button>
                                                </div>
                                            </form>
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



    <!-- for jquery  -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>


    <!-- jQuery CDN - Slim version (=without AJAX) -->
    <!-- <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script> -->
    <!-- Popper.JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.0/umd/popper.min.js"></script>
    <!-- Bootstrap JS -->
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.1.0/js/bootstrap.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
    <!-- for select -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script>
        $(document).ready(function () {

            $('#sidebarCollapse').on('click', function () {
                $('#sidebar').toggleClass('active');
            });

        });


    </script>



</body>

</html>