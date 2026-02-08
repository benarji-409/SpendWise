<?php
include("auth.php");
include("db.php");

$user_id = $_SESSION['user_id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);

    if (empty($full_name) || empty($email)) {
        echo "<script>alert('Please fill in all fields.'); window.location.href='profilesettings.php';</script>";
        exit();
    }

    // Check if email is already taken by another user
    $stmt = $conn->prepare("SELECT id FROM users WHERE email=? AND id!=?");
    $stmt->bind_param("si", $email, $user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        echo "<script>alert('Email is already associated with another account.'); window.location.href='profilesettings.php';</script>";
        exit();
    }
    $stmt->close();

    // Handle File Upload
    $profile_pic_path = "";
    if (isset($_FILES['profile_pic']) && $_FILES['profile_pic']['error'] == 0) {
        $target_dir = "uploads/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        $file_extension = pathinfo($_FILES["profile_pic"]["name"], PATHINFO_EXTENSION);
        $new_filename = "profile_" . $user_id . "_" . time() . "." . $file_extension;
        $target_file = $target_dir . $new_filename;

        if (move_uploaded_file($_FILES["profile_pic"]["tmp_name"], $target_file)) {
            $profile_pic_path = $target_file;
        }
    }

    // Update profile
    if (!empty($profile_pic_path)) {
        $update = $conn->prepare("UPDATE users SET full_name=?, email=?, profile_pic=? WHERE id=?");
        $update->bind_param("sssi", $full_name, $email, $profile_pic_path, $user_id);
    } else {
        $update = $conn->prepare("UPDATE users SET full_name=?, email=? WHERE id=?");
        $update->bind_param("ssi", $full_name, $email, $user_id);
    }

    if ($update->execute()) {
        $_SESSION['user_name'] = $full_name; // Update session variable
        echo "<script>alert('Profile updated successfully!'); window.location.href='profilesettings.php';</script>";
    } else {
        echo "<script>alert('Error updating profile.'); window.location.href='profilesettings.php';</script>";
    }
    $update->close();
}
?>