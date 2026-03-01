<?php
// babyconnection.php 
$servername = "localhost";
$username = "root";     
$password = "";           
$dbname = "hospital2home"; 

$baby_conn = new mysqli($servername, $username, $password, $dbname);

if ($baby_conn->connect_error) {
    die("Baby DB Connection failed: " . $baby_conn->connect_error);
}
?>