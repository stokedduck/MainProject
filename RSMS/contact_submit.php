<?php
include 'connection.php';

// Create table if it doesn't exist
$createTable = "CREATE TABLE IF NOT EXISTS contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    message TEXT NOT NULL,
    created_at DATETIME NOT NULL
)";
$mysqli->query($createTable);

if ($_POST) {
    $name = mysqli_real_escape_string($mysqli, $_POST['name']);
    $email = mysqli_real_escape_string($mysqli, $_POST['email']);
    $message = mysqli_real_escape_string($mysqli, $_POST['message']);
    $date = date('Y-m-d H:i:s');
    
    $query = "INSERT INTO contact_messages (name, email, message, created_at) VALUES ('$name', '$email', '$message', '$date')";
    
    if (mysqli_query($mysqli, $query)) {
        header("Location: contact.php?success=1");
    } else {
        header("Location: contact.php?error=1");
    }
    exit();
}
?>