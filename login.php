<?php
include 'connection.php';

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = $conn->query($sql);

    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();
        if ($password == $row['password']) {
            session_start();
            $_SESSION['user_id'] = $row['userID'];
            $_SESSION['fullname'] = $row['fullname'];
            $_SESSION['role'] = $row['role'];
            $_SESSION['district'] = $row['district'];

            if ($row['role'] == "Staff") {
                header("Location: staff_dashboard.php");
            } elseif ($row['role'] == "Health Worker") {
                header("Location: health_worker_dashboard.php");
            } elseif ($row['role'] == "VHT") {
                header("Location: vht_dashboard.php");
            }
            exit();
    
        } else {
            echo "Incorrect password!";
        }
    } else {
        echo "No account found with that email!";
    }
}

