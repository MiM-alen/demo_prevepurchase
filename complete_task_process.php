<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Technician') {
    header('Location: index.php');
    exit;
}
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $request_id = $_POST['request_id'];
    $task_kind = $_POST['task_kind']; // የጥያቄውን አይነት መለያ (maintenance ወይም purchase)
    $technician_id = $_SESSION['user_id'];

    try {
        if ($task_kind == 'maintenance') {
            // የጥገና ስራ ከሆነ መዝግብ
            $to_location = trim($_POST['to_location']);
            $issue_fixed = trim($_POST['issue_fixed']);
            $replaced_parts = trim($_POST['replaced_parts']);

            $stmt1 = $pdo->prepare('INSERT INTO Maintenance_Logs (request_id, issue_fixed, replaced_parts, technician_id) VALUES (?, ?, ?, ?)');
            $stmt1->execute([$request_id, $issue_fixed, $replaced_parts, $technician_id]);

            if (!empty($to_location)) {
                $stmt2 = $pdo->prepare('INSERT INTO Asset_Movements (asset_id, request_id, from_location, to_location, moved_by) VALUES (NULL, ?, "Original Location", ?, ?)');
                $stmt2->execute([$request_id, $to_location, $technician_id]);
            }

        } elseif ($task_kind == 'purchase') {
            // የግዢ ስรา ከሆነ ግዢው መፈጸሙን በሎግ ቴብል ላይ መመዝገብ
            $purchase_note = trim($_POST['purchase_note']);

            $stmt1 = $pdo->prepare('INSERT INTO Maintenance_Logs (request_id, issue_fixed, replaced_parts, technician_id) VALUES (?, ?, "New Item Purchased", ?)');
            $stmt1->execute([$request_id, $purchase_note, $technician_id]);
        }

        // በመጨረሻ የጥያቄውን ሁኔታ ወደ 'Completed' መቀየር
        $stmt3 = $pdo->prepare('UPDATE Requests SET status = "Completed" WHERE request_id = ?');
        $stmt3->execute([$request_id]);

        header('Location: technician_dashboard.php');
        exit;
    } catch (\PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}