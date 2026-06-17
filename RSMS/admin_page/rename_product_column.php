<?php
session_start();
if (!isset($_SESSION['loggedIn']) || $_SESSION['loggedIn'] != true) {
    header("Location: login.php");
    exit();
}

include('C:/xampp/htdocs/mainProject/RSMS/connection.php');

echo "<h2>Renaming productId to product_id in database...</h2>";

// Rename column in product table
$sql = "ALTER TABLE `product` CHANGE `productId` `product_id` INT(11) NOT NULL AUTO_INCREMENT";

if ($mysqli->query($sql)) {
    echo "<p style='color: green;'>✓ Successfully renamed productId to product_id in product table</p>";
} else {
    echo "<p style='color: red;'>✗ Error: " . $mysqli->error . "</p>";
}

echo "<br><a href='viewProduct.php'>Go to Product List</a>";
?>
