<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}

require_once 'db.php';


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id']) && isset($_POST['reason'])) {
    $id = intval($_POST['id']);
    $reason = $conn->real_escape_string($_POST['reason']);

    $client = $conn->query("SELECT * FROM current_clients WHERE id = $id")->fetch_assoc();

    if ($client) {
        $stmt = $conn->prepare("INSERT INTO blacklisted_clients (name, email, phone, message) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $client['name'], $client['phone'], $client['phone'], $reason);
        $stmt->execute();

        $conn->query("DELETE FROM current_clients WHERE id = $id");
    }
}

header("Location: current_clients.php");
exit();
