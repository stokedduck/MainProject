<?php

session_start();
session_unset();
session_destroy();

// Redirect to the login page
header("Location: http://localhost/MainProject/RSMS/");
exit();
			
		
?>
