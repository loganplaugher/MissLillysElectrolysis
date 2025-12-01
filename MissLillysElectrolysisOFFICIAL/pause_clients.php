<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit;
}


if (isset($_GET['pause'])) {
    $id = intval($_GET['pause']);

    // Grab client info from current_clients
    $result = $conn->query("SELECT * FROM current_clients WHERE id = $id");

    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();

        // Insert into paused_clients_with_reason
        $stmt = $conn->prepare("INSERT INTO paused_clients (client_name, phone_number, address, area_of_work, last_session_date, last_session_length, reason) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $default_reason = "Paused by admin";
        $stmt->bind_param("sssssss",
            $row['name'],
            $row['phone'],
            $row['address'],
            $row['area_of_work'],
            $row['last_session_date'],
            $row['last_session_length'],
            $default_reason
        );
        $stmt->execute();

        // Remove from current_clients
        $conn->query("DELETE FROM current_clients WHERE id = $id");
    }
}

header("Location: current_clients.php");
exit();
