<?php
session_start();
if (!isset($_SESSION['loggedIn']) || $_SESSION['loggedIn'] != true) {
    header("Location: login.php");
    exit();
}

include('C:/xampp/htdocs/mainProject/RSMS/connection.php');

// Update all product expiry dates to 2027
$query = "UPDATE product SET expiryDate = CONCAT('2027', SUBSTRING(expiryDate, 5))";
$result = mysqli_query($mysqli, $query);

if ($result) {
    $_SESSION['status'] = "All product expiry dates updated to 2027 successfully!";
} else {
    $_SESSION['status'] = "Failed to update expiry dates: " . mysqli_error($mysqli);
}

header("Location: viewProduct.php");
exit();
?>
