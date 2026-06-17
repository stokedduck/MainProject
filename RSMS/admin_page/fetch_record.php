<?php
require_once 'connection.php'; // Include your database connection file

if (isset($_POST['orderId'])) {
    $orderId = $_POST['orderId'];

    // Delete the item from the database
    $deleteQuery = "DELETE FROM order_items WHERE order_id = '$orderId'";
    if (mysqli_query($mysqli, $deleteQuery)) {
        // Item deleted successfully
        echo "Item removed";
    } else {
        // Handle deletion error
        echo "Error: " . mysqli_error($mysqli);
    }
}
?>
