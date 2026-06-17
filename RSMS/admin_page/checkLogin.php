<?php
session_start();
$_SESSION['username'];
if (!isset($_SESSION['loggedIn']) || $_SESSION['loggedIn'] != true) {
	header("Location: http://localhost/MainProject/RSMS");
	exit();

}

?>