<?php
include "db.php";

// 1. Wrap everything in this isset check
if (isset($_POST['username'], $_POST['password'])) {
    
    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE username = '$username' AND password = '$password'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        // 2. Start the session and save the user ID here!
        session_start();
        $row = $result->fetch_assoc();
        $_SESSION['user_id'] = $row['id']; 
        $_SESSION['username'] = $row['username'];
        $_SESSION['role'] = $row['role'];
        echo "Login Successful!";
        header("Location: dashboard.php");
        exit();
    } else {
        echo "Invalid Username or Password!";
    }
}