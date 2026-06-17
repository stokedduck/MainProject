<?php
session_start();
if (!isset($_SESSION['loggedIn']) || $_SESSION['loggedIn'] != true) {
    header("Location: login.php");
    exit();
}

include('C:/xampp/htdocs/mainProject/RSMS/connection.php');

// Delete bills from 2023 and 2024
$mysqli->query("DELETE FROM bill_table WHERE YEAR(bill_date) IN (2023, 2024)");
$mysqli->query("DELETE FROM sales WHERE bill_id NOT IN (SELECT bill_id FROM bill_table)");

$_SESSION['status'] = "Bills from 2023 and 2024 deleted successfully!";
header("Location: saleReport.php");
exit();
?>
