<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: current_clients.php");
    exit();
}


include('db.php');

if (!isset($_GET['id'])) {
    header("Location: current_clients.php");
    exit();
}

$id = intval($_GET['id']);
$client = $conn->query("SELECT * FROM current_clients WHERE id = $id")->fetch_assoc();

if (!$client) {
    echo "Client not found.";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Blacklist Client</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #1d1200;
            color: white;
            padding: 40px;
        }
        .form-box {
            background-color: #2f1c00;
            padding: 20px;
            border-radius: 10px;
            max-width: 500px;
            margin: auto;
        }
        textarea, input[type="submit"] {
            width: 100%;
            padding: 10px;
            margin-top: 10px;
            border-radius: 5px;
        }
        label {
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="form-box">
        <h2>Blacklist <?= htmlspecialchars($client['name']) ?></h2>
        <form action="handle_blacklist.php" method="POST">
            <input type="hidden" name="id" value="<?= $client['id'] ?>">
            <label for="reason">Reason for Blacklisting:</label><br>
            <textarea name="reason" rows="4" required></textarea><br>
            <input type="submit" value="Confirm Blacklist">
        </form>
    </div>
</body>
</html>
