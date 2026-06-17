
<!-- not required code -->


<?php

// Start the session
session_start();

require_once 'C:/xampp/htdocs/mainProject/RSMS/connection.php';

if (!isset($_SESSION['data'])) {
    $_SESSION['data'] = [];
}

if (!isset($_SESSION['productItemIds'])) {
    $_SESSION['productItemIds'] = [];
}

if (isset($_POST['addItem'])) { 
    $product_id = $_POST['billingItem'];
    $quantity = $_POST['qty'];
    
    $sql = "SELECT productId, p_name, p_unit, op_rate, op_qty FROM product WHERE productId = '$product_id' LIMIT 1";
    $result = $mysqli->query($sql);

    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);

        if ($row['op_qty'] < $quantity) {
            $_SESSION['qty_available'] = "Only " . $row['op_qty'] . " quantity available";


        } else {
            $data = [
                'product_id' => $row['productId'],
                'name' => $row['p_name'],
                'unit' => $row['p_unit'],
                'rate' => $row['op_rate'],
                'quantity' => $quantity,
            ];

            if (!in_array($row['productId'], $_SESSION['productItemIds'])) {

                array_push($_SESSION['productItemIds'], $row['productId']);
                array_push($_SESSION['productItems'], $data);
            } else {
                foreach ($_SESSION['productItems'] as $key => $productSessionItem) {
                    if ($productSessionItem['product_id'] == $row['productId']) {
                        $newQuantity = $productSessionItem['quantity'] + $quantity;
                        $data = [
                            'product_id' => $row['productId'],
                            'name' => $row['p_name'],
                            'unit' => $row['p_unit'],
                            'rate' => $row['op_rate'],
                            'quantity' => $newQuantity,
                        ];
                        $_SESSION['productItems'][$key] = $data;
                    }
                }
            }

            $_SESSION['ItemAdded'] = "Item Added: " . $row['p_name'];
        }       
    } else {
        $_SESSION['NotProduct'] = "No Such Product Found";
    }

    // Redirect to the billing portal page
    // header('Location: billing_portal.php');

    print_r($_SESSION['productItems'] );
}
?>
