<?php
// CONNECT TO DATABASE
$conn = new mysqli("localhost", "root", "", "registration_form");

// Get values sent from JavaScript
$role = $_GET['role'];
$district = $_GET['district'];

// SQL to select emails matching role AND district
$sql = "SELECT email FROM users WHERE role='$role' AND district='$district'";
$result = $conn->query($sql);

// Array to store emails
$emails = [];

while($row = $result->fetch_assoc()) {
    $emails[] = $row['email'];
}

// Return emails as JSON
echo json_encode($emails);
?>
