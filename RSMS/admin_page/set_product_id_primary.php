<?php
session_start();
if (!isset($_SESSION['loggedIn']) || $_SESSION['loggedIn'] != true) {
    header("Location: login.php");
    exit();
}

include('C:/xampp/htdocs/mainProject/RSMS/connection.php');

echo "<h2>Setting product_id as Primary Key...</h2>";

// Drop existing primary key if exists
$mysqli->query("ALTER TABLE `product` DROP PRIMARY KEY");

// Set product_id as primary key with auto increment
$sql = "ALTER TABLE `product` ADD PRIMARY KEY (`product_id`), MODIFY `product_id` INT(11) NOT NULL AUTO_INCREMENT";

if ($mysqli->query($sql)) {
    echo "<p style='color: green;'>✓ Successfully set product_id as PRIMARY KEY with AUTO_INCREMENT</p>";
    $_SESSION['status'] = "Database updated: product_id is now the primary key";
} else {
    echo "<p style='color: red;'>✗ Error: " . $mysqli->error . "</p>";
}

echo "<br><a href='viewProduct.php'>Go to Product List</a>";
?>
