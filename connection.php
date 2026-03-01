<?php
// connection.php - UPDATED
$servername = "localhost";
$username = "root";     
$password = "";           
$dbname = "registration_form";

$conn = new mysqli($servername, $username, $password, $dbname);
$user_conn = $conn; // Add this alias for compatibility

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>