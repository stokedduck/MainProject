<?php
require_once 'C:/xampp/htdocs/mainProject/RSMS/connection.php';

if (isset($_POST['product'])) {
    $select_product = $_POST['product'];

    $sql = "SELECT productId, p_name, p_unit,op_qty, op_rate FROM `product` WHERE p_name = ?";
    $stmt = $mysqli->prepare($sql);
    $stmt->bind_param("s", $select_product);

    if ($stmt->execute()) {
        $result = $stmt->get_result();
        if ($result->num_rows > 0) {
            $product = $result->fetch_assoc();
            echo json_encode(["success" => true, "product" => $product]);
        } else {
            echo json_encode(["success" => false]);
        }
    } else {
        echo json_encode(["success" => false]);
    }
} else {
    echo json_encode(["success" => false]);
}
?>
