<?php
include("db.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    // Check if email already exists
    $checkQuery = "SELECT id FROM users WHERE email='$email' LIMIT 1";
    $checkResult = mysqli_query($conn, $checkQuery);

    if (mysqli_num_rows($checkResult) > 0) {
        echo "<script>alert('Email already registered! Please login.'); window.location.href='login.php';</script>";
        exit();
    }

    // Hash password before saving
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Insert into users table
    $query = "INSERT INTO users (full_name, email, password) VALUES ('$full_name', '$email', '$hashed_password')";

    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Registration Successful! Please Login.'); window.location.href='login.php';</script>";
        exit();
    } else {
        echo "<script>alert('Registration Failed! Try again.'); window.location.href='registeration.php';</script>";
        exit();
    }
}
?>
