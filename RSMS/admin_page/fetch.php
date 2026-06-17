<?php

require_once 'C:/xampp/htdocs/mainProject/RSMS/connection.php';


$pid = $_POST['pid'];


$data = ['rate' => 0];

$stmt = $mysqli->prepare("SELECT op_rate FROM product WHERE product_id = ?");
$stmt->bind_param("i", $pid);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    $data['rate'] = $row['op_rate'];
}

echo json_encode($data);

?>
