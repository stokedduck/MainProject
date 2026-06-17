<?php
session_start();
require_once 'C:/xampp/htdocs/mainProject/RSMS/connection.php';

if (isset($_POST['billNo'])) {
    $bill_no = $_SESSION['billNo'];

    $sqlSales = "DELETE FROM sales WHERE bill_id = ?";
    $sqlBillTable = "DELETE FROM bill_table WHERE bill_id = ?";

    // Prepare and execute the first DELETE statement for the "sales" table
    $stmt1 = $mysqli->prepare($sqlSales);
    $stmt1->bind_param("s", $bill_no);
    if ($stmt1->execute()) {
        // Prepare and execute the second DELETE statement for the "bill_table" table
        $stmt2 = $mysqli->prepare($sqlBillTable);
        $stmt2->bind_param("s", $bill_no);
        if ($stmt2->execute()) {
            // Update product quantities or perform other necessary operations
            $stmt3 = $mysqli->prepare("UPDATE product SET op_qty = op_qty + ?, product_status = IF(op_qty > 0, 'Available', 'Out of Stock') WHERE productId = ?");
            $stmt3->bind_param("ss", $_SESSION['qty'], $_SESSION['productId']);
            if ($stmt3->execute()) {
                // Set a session message indicating the bill is canceled
                $_SESSION['messageCancelBill'] = "Bill #" . $bill_no . " has been canceled.";
                echo "success";
                exit; // Terminate the script after the redirection
            } else {
                $_SESSION['messageCancelBill'] = "Error updating product quantities.";
                echo "error";
            }
        } else {
            $_SESSION['messageCancelBill'] = "Error deleting bill from the bill_table.";
        }
    } else {
        $_SESSION['messageCancelBill'] = "Error deleting sales records.";
    }
}

// If the code execution reaches here, something went wrong
header('Location: sale.php');
exit; // Terminate the script
?>