<?php
session_start();
require_once 'C:/xampp/htdocs/mainProject/RSMS/connection.php';

if (isset($_POST['productid'])) {
    $product_id = $_POST['productid'];
    $billNo = $_SESSION['billNo'];

    // Fetch sold quantity
    $selectQtyQuery = "SELECT qty FROM sales WHERE bill_id = ? AND product_id = ?";
    $selectQtyStmt = $mysqli->prepare($selectQtyQuery);
    $selectQtyStmt->bind_param("ii", $billNo, $product_id);
    $selectQtyStmt->execute();
    $result = $selectQtyStmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $salesQty = $row['qty'];

        // Update the quantity of the product
        $updateQtyQuery = "UPDATE product SET op_qty = op_qty + ?, product_status = IF(op_qty > 0, 'Available', 'Out of Stock') WHERE product_id = ?";
        $updateQtyStmt = $mysqli->prepare($updateQtyQuery);
        $updateQtyStmt->bind_param("ii", $salesQty, $product_id);

        if ($updateQtyStmt->execute()) {
            // Delete the item from the database
            $deleteQuery = "DELETE FROM sales WHERE product_id = ? AND bill_id = ?";
            $deleteStmt = $mysqli->prepare($deleteQuery);
            $deleteStmt->bind_param("ss", $product_id, $billNo);

            if ($deleteStmt->execute()) {
                // Item deleted successfully and product quantity updated
                echo "Item removed, and the product quantity updated!";
            } else {
                echo "Error deleting item: " . $deleteStmt->error;
            }
        } else {
            echo "Error updating product quantity: " . $updateQtyStmt->error;
        }
    } else {
       echo "Qty not recovered!" . $result->error;
    }
}
?>
