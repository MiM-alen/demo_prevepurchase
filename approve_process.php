<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Manager') {
    header('Location: index.php');
    exit;
}
require 'db.php';

if (isset($_GET['id']) && isset($_GET['action'])) {
    $request_id = $_GET['id'];
    $action = $_GET['action'];
    $manager_id = $_SESSION['user_id'];

    // whoever is logged in as a manager can approve or reject the request, so we update the status accordingly
    $new_status = ($action == 'Approve') ? 'Approved' : 'Rejected';

    try {
        // Update the request status in the database
        $stmt = $pdo->prepare('UPDATE Requests SET status = ?, approved_by = ? WHERE request_id = ?');
        $stmt->execute([$new_status, $manager_id, $request_id]);

        header('Location: manager_dashboard.php');
        exit;
    } catch (\PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}
?>