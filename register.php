<?php
include 'connection.php';

if (isset($_POST['register'])) {
    $fullname = $_POST['fullname'];
    $phone = $_POST['phone'];
    $role = $_POST['role'];
    $district = $_POST['district'];
    $email = $_POST['email'];
    $password =$_POST['password'];

    $check = "SELECT * FROM users WHERE email='$email'";
    $result = $conn->query($check);

    if (strpos($email, "bama.")!== 0){
        $error = "Email must start with 'bama.'";
    }
    if(!empty($error)){
        echo $error;
    }else if ($result->num_rows > 0) {
        echo "Email already registered!";
    } else {
        $sql = "INSERT INTO users (fullname, phone, role, district, email, password) VALUES ('$fullname', '$phone', '$role', '$district', '$email', '$password')";
        if ($conn->query($sql) === TRUE) {
            echo "Registration successful!";
        } else {
            echo "Error: " . $conn->error;
        }
    }
}

