<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
require_once 'db.php';


$id = $_GET['id'] ?? null;
$source = $_GET['source'] ?? '';

if (!$id || !in_array($source, ['current_clients', 'paused_clients'])) {
    die("Invalid request.");
}

if ($source === 'paused_clients') {
    $stmt = $conn->prepare("SELECT name, phone, address, area_of_work, last_session_date, last_session_length FROM paused_clients WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->bind_result($name, $phone, $address, $area_of_work, $last_session_date, $last_session_length);

    if ($stmt->fetch()) {
        $stmt->close();

        $insert = $conn->prepare("INSERT INTO deleted_clients (name, phone, address, area_of_work, last_session_date, last_session_length) VALUES (?, ?, ?, ?, ?, ?)");
        $insert->bind_param("ssssss", $name, $phone, $address, $area_of_work, $last_session_date, $last_session_length);
        $insert->execute();
        $insert->close();

        $delete = $conn->prepare("DELETE FROM paused_clients WHERE id = ?");
        $delete->bind_param("i", $id);
        $delete->execute();
        $delete->close();

        header("Location: paused_clients.php");
        exit();
    } else {
        echo "Client not found.";
    }
}


if ($source === 'paused_clients') {
    $stmt = $conn->prepare("SELECT name, phone, address, area_of_work, last_session_date, last_session_length, reason_for_paused_treatment FROM clients WHERE status = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->bind_result($name, $phone, $address, $area_of_work, $last_session_date, $last_session_length, $reason);

    if ($stmt->fetch()) {
        $stmt->close();
        $insert = $conn->prepare("INSERT INTO deleted_clients (name, phone, address, area_of_work, last_session_date, last_session_length) VALUES (?, ?, ?, ?, ?, ?)");
        $insert->bind_param("ssssss", $name, $phone, $address, $area_of_work, $last_session_date, $last_session_length);
        $insert->execute();
        $insert->close();

        $delete = $conn->prepare("DELETE FROM paused_clients WHERE id = ?");
        $delete->bind_param("i", $id);
        $delete->execute();
        $delete->close();

        header("Location: paused_clients.php");
        exit();
    } else {
        echo "Client not found.";
    }
}
?>
