<?php
include("auth.php");
include("db.php");

$user_id = $_SESSION['user_id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $current_password = mysqli_real_escape_string($conn, $_POST['current_password']);
    $new_password = mysqli_real_escape_string($conn, $_POST['new_password']);
    $confirm_password = mysqli_real_escape_string($conn, $_POST['confirm_password']);

    // Check if new password and confirm password match
    if ($new_password !== $confirm_password) {
        echo "<script>alert('New password and confirm password do not match!'); window.location.href='profilesettings.php';</script>";
        exit();
    }

    // Fetch current password from database
    $query = "SELECT password FROM users WHERE id='$user_id' LIMIT 1";
    $result = mysqli_query($conn, $query);

    if (!$result || mysqli_num_rows($result) == 0) {
        echo "<script>alert('User not found!'); window.location.href='profilesettings.php';</script>";
        exit();
    }

    $user = mysqli_fetch_assoc($result);
    $db_password = $user['password'];

    // Verify old password
    if (!password_verify($current_password, $db_password)) {
        echo "<script>alert('Current password is incorrect!'); window.location.href='profilesettings.php';</script>";
        exit();
    }

    // Hash new password
    $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

    // Update password in database
    $update_query = "UPDATE users SET password='$hashed_password' WHERE id='$user_id'";

    if (mysqli_query($conn, $update_query)) {
        echo "<script>alert('Password updated successfully!'); window.location.href='profilesettings.php';</script>";
        exit();
    } else {
        echo "<script>alert('Error updating password!'); window.location.href='profilesettings.php';</script>";
        exit();
    }
}
?>
