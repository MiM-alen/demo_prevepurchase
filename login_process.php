<?php
session_start();
require 'db.php'; // we need to include the database connection file to connect to the database

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    // Find the user by email
    $stmt = $pdo->prepare('SELECT * FROM Users WHERE email = ?');
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    // Check (If Found and Correct Password)
    // Note፡  password_verify() 
    if ($user && $password === $user['password']) {
        
        //  (Session Store Information)
        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];

        // based on the Role it Redirect for each dashboard
    // supper admin dashboard
    if ($user['role'] == 'Super Admin') {
        header('Location: admin_dashboard.php');
    } elseif ($user['role'] == 'Staff') {
        header('Location: staff_dashboard.php');
    } elseif ($user['role'] == 'Manager') {
        header('Location: manager_dashboard.php');
    } elseif ($user['role'] == 'Technician') {
        header('Location: technician_dashboard.php');
    }
    exit;
}
    } else {
        echo "<script>alert('Invalid Email or Password!'); window.location='index.php';</script>";
    }

?>