<?php
session_start();
if (!isset($_SESSION['loggedIn']) || $_SESSION['loggedIn'] != true) {
    header("Location: login.php");
    exit();
}

include('C:/xampp/htdocs/mainProject/RSMS/connection.php');

if (isset($_POST['delete'])) {
    $id = intval($_POST['id']);
    $mysqli->query("DELETE FROM tbl_users WHERE id = $id");
    header("Location: manage_user.php");
    exit();
}

exit();
?>