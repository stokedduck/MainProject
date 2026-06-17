<?php

require_once 'C:/xampp/htdocs/mainProject/RSMS/connection.php';


$cid = $_POST['cid'];

$sql = "SELECT cname, cphone FROM `customer` WHERE cid = '$cid'";
$result = mysqli_query($mysqli, $sql);
while ($rows = mysqli_fetch_array($result)) {
    $data['name'] = $rows['cname'];
    $data['mobile'] = $rows['cphone'];
}

echo json_encode($data);

?>
