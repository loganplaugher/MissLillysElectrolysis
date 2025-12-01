<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
require_once 'db.php';

if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit;
}


include('db.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id']) && isset($_POST['reason'])) {
    $id = intval($_POST['id']);
    $reason = $conn->real_escape_string($_POST['reason']);

    $client = $conn->query("SELECT * FROM current_clients WHERE id = $id")->fetch_assoc();

    if ($client) {
$stmt = $conn->prepare("INSERT INTO paused_clients (name, phone, address, area_of_work, last_session_date, last_session_length, reason) VALUES (?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("sssssss",
    $client['name'],
    $client['phone'],
    $client['address'],
    $client['area_of_work'],
    $client['last_session_date'],
    $client['last_session_length'],
    $reason
);



        $stmt->execute();

        $conn->query("DELETE FROM current_clients WHERE id = $id");
    }
}

header("Location: current_clients.php");
exit;
