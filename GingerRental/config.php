<?php
$host = "localhost";
$user = "root";        
$pass = "";            
$db   = "ginger_rental";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
