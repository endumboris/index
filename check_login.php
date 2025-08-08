<?php
session_start();
include 'db.php';

$username = trim($_POST['username']);
$password = trim($_POST['password']);

// Look up the user
$sql = "SELECT * FROM admin_users WHERE username = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $user = $result->fetch_assoc();
    if (password_verify($password, $user['password'])) {
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_username'] = $username;
        header("Location: dashboard.html");
        exit();
    } else {
        echo "<script>alert('Incorrect password.'); window.location.href='login.html';</script>";
    }
} else {
    echo "<script>alert('User not found.'); window.location.href='login.html';</script>";
}

$stmt->close();
$conn->close();
