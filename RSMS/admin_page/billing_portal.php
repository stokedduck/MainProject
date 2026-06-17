 <?php session_start(); ?>
<?php
if (!isset($_SESSION['loggedIn']) || $_SESSION['loggedIn'] != true) {
    header("Location: login.php");
    exit();
}
?>
<?php
require_once 'C:/xampp/htdocs/mainProject/RSMS/connection.php';
if (isset($_POST['addItem'])) {
    $bill_no = intval($_POST['bill_no']);
    $_SESSION['productId'] = $_POST['billingItem'];
    $productID = $_SESSION['productId'];
    $_SESSION['qty'] = $_POST['qty']; //this is used for update product qty after cancel the bill form 
    $qty = $_SESSION['qty'];
    $rate = $_POST['productRate'];
    $totalPrice = floatval($qty) * floatval($rate);
    if ($bill_no <= 0) {
        $_SESSION['invalidInput'] = "Invalid bill. Please start a new bill.";
    } elseif (is_numeric($qty) && $qty > 0 && !empty($productID)) {
        // check the qty exits in product table
        $stmt = $mysqli->prepare("SELECT op_qty FROM product WHERE product_id = ?");
        $stmt->bind_param("i", $productID);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $lstQty = $row['op_qty'];
            if ($lstQty >= $qty) {
                // Check if the product already exists in the order
                $stmt = $mysqli->prepare("SELECT qty FROM sales WHERE bill_id = ? AND product_id = ?");
                $stmt->bind_param("ii", $bill_no, $productID);
                $stmt->execute();
                $result = $stmt->get_result();
                if ($result->num_rows > 0) {
                    // Product already exists, update the quantity
                    $row = $result->fetch_assoc();
                    $currentQty = $row['qty'];
                    $newQty = $currentQty + $qty;
                    $totalPrice = floatval($newQty) * floatval($rate);
                    $updateStmt = $mysqli->prepare("UPDATE sales SET qty = ?, total = ? WHERE bill_id = ? AND product_id = ?");
                    $updateStmt->bind_param("dsss", $newQty, $totalPrice, $bill_no, $productID);
                    $updateStmt->execute();
                } else {
                    // Product doesn't exist, insert a new record
                    // Use prepared statement to prevent SQL injection
                    $insertStmt = $mysqli->prepare("INSERT INTO sales (bill_id, product_id, qty, productRate, total) VALUES (?, ?, ?, ?, ?)");
                    $insertStmt->bind_param("iiiid", $bill_no, $productID, $qty, $rate, $totalPrice);
                    $insertStmt->execute();
                    if ($insertStmt->affected_rows > 0) {
                        // echo "Inserted!";
                    } else {
                        echo "Not Inserted!" . $mysqli->error;
                    }
                }
                // Update the product quantity after the sale
                $updateQtyStmt = $mysqli->prepare("UPDATE product SET op_qty = op_qty - ?, product_status = if(op_qty > 0 ,'Available', 'Out of Stock')  WHERE product_id = ?");
                $updateQtyStmt->bind_param("di", $qty, $productID);
                $updateQtyStmt->execute();
            } else {
                $_SESSION['qtyLeft'] = "There is only " . $lstQty . "&nbsp" . "Quantity left ";
            }
        } else {
            echo "Product not found!";
        }
    } else {
        $_SESSION['invalidInput'] = "Please select the requirement !";
    }
} else {
    // echo "Form not submitted!";
}
// Retrieve data from database
// This query fetches all items in the current bill from the 'sales' table
// Each row includes product_id which will be used for the remove button
$orderQuery = "SELECT s.product_id, s.qty, s.productRate, p.p_name, s.total
                FROM sales AS s 
                JOIN product AS p ON p.product_id = s.product_id
                WHERE s.bill_id = " . $_SESSION['billNo'];
$orderItems = mysqli_query($mysqli, $orderQuery);
?>
<!-- for the cancel button -->
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Create Bill</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.1.0/css/bootstrap.min.css"
        rel="stylesheet">
    <script src="https://kit.fontawesome.com/bc1b1cb975.js" crossorigin="anonymous"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.0/umd/popper.min.js"></script>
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
                    <!-- container start -->
                    <div class="container-fluid">
                        <?php
                        if (isset($_SESSION['qtyLeft'])):
                            ?>
                            <div class="alert alert-warning alert-dismissible fade show" role="alert">
                                <strong>Hey!</strong>
                                <?php echo $_SESSION['qtyLeft']; ?>
                                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                    <span aria-hidden="true">&times;</span></button>
                            </div>
                            <?php
                            unset($_SESSION['qtyLeft']);
                        endif;
                        ?>
                        <?php
                        if (isset($_SESSION['invalidInput'])):
                            ?>
                            <div class="alert alert-warning alert-dismissible fade show" role="alert">
                                <strong>Hey!</strong>
                                <?php echo $_SESSION['invalidInput']; ?>
                                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                    <span aria-hidden="true">&times;</span></button>
                            </div>
                            <?php
                            unset($_SESSION['invalidInput']);
                        endif;
                        ?>
                        <div class="row mt-2">
                            <div class="col-md-12">
                                <div class="card">
                                    <div class="card-header bg-dark text-white">
                                        <h4 class="mb-0">Bill Details</h4>
                                    </div>
                                    <div class="card-body">
                                        <table>
                                            <?php
                                            $billNo = $_SESSION['billNo'];
                                            $query = "SELECT c.cname, b.bill_date, b.bill_id FROM customer AS c JOIN bill_table AS b ON c.cid = b.cid WHERE b.bill_id = $billNo";
                                            $result = $mysqli->query($query);
                                            if ($result) {
                                                $row = $result->fetch_assoc();
                                                ?>
                                                <tr>
                                                    <td>Date: <?php echo $row['bill_date']; ?></td>
                                                </tr>
                                                <tr>
                                                    <td>Bill No: <?php echo $row['bill_id']; ?></td>
                                                </tr>
                                                <tr>
                                                    <td>Customer: <?php echo $row['cname']; ?></td>
                                                </tr>
                                                <?php
                                            } else {
                                                echo "Error fetching customer data.";
                                            }
                                            ?>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row mt-2">
                            <div class="col-md-12">
                                <div class="card">
                                    <div class="card-header bg-dark text-white">
                                        <h4 class="mb-0"><i class="fa fa-plus"></i>&nbsp;Add Product</h4>
                                    </div>
                                    <div class="card-body">
                                        <form action="billing_portal.php" method="post">
                                            <div class="row">
                                                <div class="col-md-3 mb-3">
                                                    <input type="hidden" name="bill_no"
                                                        value="<?= $_SESSION['billNo']; ?>">
                                                    <label>Select Product</label>
                                                    <select name="billingItem" class="form-control"
                                                        onchange="fetchCus()" id="selectProduct">
                                                        <option value="" selected>--Select--</option>
                                                        <?php
                                                        require_once 'C:/xampp/htdocs/mainProject/RSMS/connection.php';
                                                        $sql = "SELECT product_id, p_name FROM `product` WHERE (op_qty > 0) ORDER BY p_name";
                                                        $products = mysqli_query($mysqli, $sql);
                                                        if ($products) {
                                                            if (mysqli_num_rows($products) > 0) {
                                                                foreach ($products as $Item) {
                                                                    ?>
                                                                    <option value="<?= $Item['product_id']; ?>">
                                                                        <?= $Item['p_name']; ?>
                                                                    </option>;
                                                                    <?php
                                                                }
                                                            } else {
                                                                echo '<option value="">No product found</option>';
                                                            }
                                                        } else {
                                                            echo '<option value="">Something went wrong </option>';
                                                        }
                                                        ?>
                                                    </select>
                                                    <input type="hidden" id="productRate" name="productRate">
                                                </div>
                                                <div class="col-md-2 mb-3">
                                                    <label for="qty">Quantity</label>
                                                    <input type="number" name="qty" value="1" class="form-control">
                                                </div>
                                                <div class="col-md-3 mb-3">
                                                    <br />
                                                    <button id="addItem" name="addItem" class="btn btn-primary">Add
                                                        Item</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row mt-2">
                            <div class="col-md-12">
                                <div class="card">
                                    <div class="card-header bg-dark text-white">
                                        <h4 class="mb-0">Order Item Details</h4>
                                    </div>
                                    <div class="card-body">
                                        <div class="table-responsive mb-3">
                                            <table class="table table-bordered table-striped">
                                                <thead class="bg-dark text-white">
                                                    <th>Sn</th>
                                                    <th>Product ID</th>
                                                    <th>Product</th>
                                                    <th>Qty</th>
                                                    <th>Rate</th>
                                                    <th>Total Price</th>
                                                    <th>Remove</th>
                                                </thead>
                                                <tbody id="orderItems">
                                                    <?php
                                                    $sn = 1;
                                                    $subtotal = 0;
                                                    // Loop through query results and render each order item
                                                    foreach ($orderItems as $orderItem) {
                                                        // Store product_id in data-productId attribute for later JavaScript retrieval
                                                        echo "<tr class='product-row' data-productid='{$orderItem['product_id']}'>";  // product_id comes from SQL query result
                                                        echo "<td>$sn</td>";
                                                        echo "<td>{$orderItem['product_id']}</td>";
                                                        echo "<td>{$orderItem['p_name']}</td>";
                                                        echo "<td>{$orderItem['qty']}</td>";
                                                        echo "<td>{$orderItem['productRate']}</td>";
                                                        echo "<td>{$orderItem['total']}</td>";
                                                        // Remove button stores product_id in data-productId attribute
                                                        // This data comes from: Database -> sales table -> product_id column
                                                        echo "<td><button class='btn btn-danger remove-button' data-productId='{$orderItem['product_id']}'>Remove</button></td>";
                                                        echo "</tr>";
                                                        $subtotal += $orderItem['total'];
                                                        $sn++;
                                                    }
                                                    ?>
                                                </tbody>
                                            </table>
                                            <form action="savedBill.php" method="post">
                                                <table>
                                                    <tbody class="form-control">
                                                        <tr>
                                                            <td class="text-right">Sub Total</td>
                                                            <td>
                                                                <input type="number" value="<?php echo $subtotal; ?>"
                                                                    id="totalAmount" class="form-control"
                                                                    name="sub_total" readonly>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td class="text-right">Discount %</td>
                                                            <td><input type="number" id="discount" class="form-control"
                                                                    value="0"></td>
                                                        </tr>
                                                        <tr>
                                                            <td class="text-right">Grand Total</td>
                                                            <td><input type="number" id="grandTotal" name="totalAmount"
                                                                    class="form-control" readonly></td>
                                                            <td></td>
                                                        </tr>
                                                        
                                                        
                                                    </tbody>
                                                </table><br>
                                                <div class="col-md-6">
                                                    <button name="saveBill" class="btn btn-success">Save</button>
                                                    <button type="button" class="btn btn-danger"
                                                        style="margin-left: 4px;" id="cancelButton">Cancel</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- container end -->
                </div>
            </div>
        </div>
    </div>
    <!-- for jquery  -->
    <script>
        function fetchCus() {
            var productId = document.getElementById("selectProduct").value;
            $.ajax({
                url: "fetch.php",
                method: "POST",
                data: {
                    pid: productId
                },
                dataType: "JSON",
                success: function (data) {
                    document.getElementById('productRate').value = data.rate;
                }
            })
        }
    </script>
    <!-- for remove product from row -->
    <script>
        $(document).ready(function () {
            $(".remove-button").click(function () {
                // Retrieve productid from the button's data-productId attribute
                // Data flow: Database (sales table) -> HTML (data-productId attribute) -> JavaScript (this line)
                var productid = $(this).data("productid");
                var $rowToRemove = $(this).closest("tr"); // Get the row to remove
                $.ajax({
                    type: "POST",
                    url: "remove_item.php",
                    data: { productid: productid },
                    success: function (response) {
                        if (response === "Item removed, and the product quantity updated!") {
                            // Remove the row from the table
                            $rowToRemove.remove();
                            // Recalculate subtotal after row removal
                            let newSubtotal = 0;
                            $("#orderItems tr").each(function () {
                                // Assuming total price is in the 6th column (index 5)
                                newSubtotal += parseFloat($(this).find("td:eq(5)").text());
                            });
                            // Update the subtotal input field
                            $("#totalAmount").val(newSubtotal.toFixed(2));
                            // Recalculate grand total after subtotal update
                            calculateGrandTotal();
                            // Optional: Show a success message to the user
                            // alert("Product removed successfully!");
                        } else {
                            alert("Error removing item: " + response); // Show actual error
                        }
                    },
                    error: function (jqXHR, textStatus, errorThrown) {
                        alert("AJAX Error: " + textStatus + " - " + errorThrown);
                    }
                });
            });
        });
    </script>
    <!-- calculate the grandtotal -->
    <script type="text/javascript">
        // JavaScript function to calculate the grand total
        function calculateGrandTotal() {
            var subTotal = parseFloat(document.getElementById('totalAmount').value);
            var discountPercentage = parseFloat($('#discount').val()) || 0;
            if (!isNaN(subTotal) && !isNaN(discountPercentage)) {
                var grandTotal = subTotal - (subTotal * (discountPercentage / 100));
                document.getElementById('grandTotal').value = grandTotal.toFixed(2);
            }
        }
        // Call the calculateGrandTotal function when the discount input changes
        document.getElementById('discount').addEventListener('input', calculateGrandTotal);
        // Initialize the grand total
        calculateGrandTotal();
        
       
    </script>
    <!-- for cancel the bill -->
    <script>
        $(document).ready(function () {
            // Attach a click event handler to the "Cancel" button
            $("#cancelButton").click(function () {
                // console.log("clicked");
                // Send an AJAX request to the cancel.php file
                if (confirm("Are you sure you want to cancel the bill?")) {
                    $.ajax({
                        type: "POST", // Use "POST" or "GET" as needed
                        url: "cancel.php", // Replace with the path to your PHP file
                        data: { billNo: <?= $_SESSION['billNo']; ?> },
                        // Include any data you need to send
                        success: function (response) {
                            if (response === "success") {
                                window.location.href = 'sale.php';
                            } else {
                                alert("Error canceling the bill");
                            }
                        }
                    });
                } else {
                    window.location.href = 'billing_portal.php';
                }
            });
        });
    </script>
    <!-- Bootstrap JS -->
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.1.0/js/bootstrap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
    <!-- for select -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <!-- for search in select -->
    <script>
        $(document).ready(function () {
            $('#customer_name').select2();
        })
    </script>
    <!-- for showing as per arrow taking near the button -->
    <script>
        $(document).ready(function () {
            // Initialize Bootstrap tooltips
            $('[data="tooltip"]').tooltip();
        });
    </script>
    <!-- for sidebar toggle -->
    <script>
        $(document).ready(function () {
            $('#sidebarCollapse').on('click', function () {
                $('#sidebar').toggleClass('active');
            });
        });
    </script>
</body>
</html>