<?php
// Include your database connection code here
require_once 'C:/xampp/htdocs/mainProject/RSMS/connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    $productId = $_POST['productId'];
    

    // Modify your SQL query to fetch the necessary product data
    $sql = "SELECT productId,p_name, op_rate FROM product WHERE productId = '$productId'";
    $result = mysqli_query($mysqli, $sql);

    if ($result && mysqli_num_rows($result) > 0) {
        $productData = mysqli_fetch_assoc($result);

        // Return the product data as JSON
        echo json_encode($productData);
    } else {
        echo json_encode(["error" => "Product not found"]);
    }
} else {
    echo json_encode(["error" => "Invalid request"]);
}
?>
