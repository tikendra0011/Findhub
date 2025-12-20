<?php
/**
 * Central Authentication & Status Check
 * Include this file at the top of every protected page
 */ 
session_start();

// Check if user is logged in
if (!isset($_SESSION['e_mail'])) {
    header("Location: login.php");
    exit();
}

// Check user status in database
include('connection.php');

$user_email = $_SESSION['e_mail'];
$status_query = "SELECT status FROM register_account WHERE email = '$user_email'";
$status_result = mysqli_query($conn, $status_query);

if (mysqli_num_rows($status_result) == 1) {
    $user = mysqli_fetch_assoc($status_result);
    $user_status = $user['status'] ?? 'active';
    
    // If user is blocked or inactive, log them out and redirect to blocked page
    if ($user_status == 'blocked') {
        session_unset();
        session_destroy();
        header("Location: blocked_user.php?type=blocked");
        exit();
    }
    
    if ($user_status == 'inactive') {
        session_unset();
        session_destroy();
        header("Location: blocked_user.php?type=inactive");
        exit();
    }
} else {
    // User not found in database
    session_unset();
    session_destroy();
    header("Location: blocked_user.php?type=deleted");
    exit();
}
?>