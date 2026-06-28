<?php
session_start();
require 'db.php';

// Check if the user is logged in and has submitted the form
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_SESSION['user_id'])) {
    $request_type = $_POST['request_type'];
    $description = trim($_POST['description']);
    $requested_by = $_SESSION['user_id'];
    $status = 'Waiting'; // all new requests will have a default status of 'Waiting'
    try {
        // Store the data in the Requests table
        // Note: For now, asset_id is set to NULL, but we can update it later when the asset is assigned
        $stmt = $pdo->prepare('INSERT INTO Requests (asset_id, requested_by, request_type, description, status) VALUES (NULL, ?, ?, ?, ?)');
        $stmt->execute([$requested_by, $request_type, $description, $status]);

        // Redirect to the staff dashboard on successful submission
        header('Location: staff_dashboard.php');
        exit;
    } catch (\PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
} else {
    header('Location: index.php');
    exit;
}
?>