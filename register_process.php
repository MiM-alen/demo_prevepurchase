<?php
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $role = $_POST['role'];

    try {
        $stmt = $pdo->prepare('INSERT INTO Users (username, email, password, role) VALUES (?, ?, ?, ?)');
        $stmt->execute([$username, $email, $password, $role]);

        echo "<script>alert('User registered successfully!'); window.location='index.php';</script>";
    } catch (\PDOException $e) {
        if ($e->getCode() == 23000) { // ኢሜይሉ ከዚህ በፊት የተመዘገበ ከሆነ
            echo "<script>alert('Error: Email already exists!'); window.history.back();</script>";
        } else {
            echo "Error: " . $e->getMessage();
        }
    }
}
?>