<?php
session_start();
if (!isset($_SESSION['loggedIn']) || $_SESSION['loggedIn'] != true) {
    header("Location: login.php");
    exit();
}

include('C:/xampp/htdocs/mainProject/RSMS/connection.php');

// Update bill dates to 2025 and 2026
if (isset($_GET['update_dates'])) {
    // Update half to 2025 and half to 2026
    $mysqli->query("UPDATE bill_table SET bill_date = CONCAT('2025', SUBSTRING(bill_date, 5)) WHERE MOD(bill_id, 2) = 0");
    $mysqli->query("UPDATE bill_table SET bill_date = CONCAT('2026', SUBSTRING(bill_date, 5)) WHERE MOD(bill_id, 2) = 1");
    
    $_SESSION['status'] = "Bill dates updated to 2025 and 2026!";
    header("Location: saleReport.php");
    exit();
}
?>
