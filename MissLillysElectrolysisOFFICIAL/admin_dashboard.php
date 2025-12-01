
<?php
session_start();
require_once 'db.php';
if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .dashboard-buttons {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 15px;
            margin-top: 20px;
        }
        .dashboard-button {
            background-color: white;
            padding: 20px 30px;
            border-radius: 15px;
            font-weight: bold;
            font-size: 16px;
            box-shadow: 2px 2px 10px rgba(0,0,0,0.3);
            text-align: center;
            text-decoration: none;
            color: black;
            min-width: 180px;
        }
        .dashboard-container {
            background-color: #201200;
            padding: 40px;
            border-radius: 10px;
            text-align: center;
            max-width: 720px;
            margin: 80px auto;
        }
    </style>
</head>
<body>
<?php include('nav.php'); ?>

<div class="dashboard-container">
    <p style="text-align: right;">
        Logged in as <strong><?= htmlspecialchars($_SESSION['admin']) ?></strong> |
        <a href="logout.php" style="color: #d4a373;">Logout</a>
    </p>
    <h2 style="color: white;">Admin Dashboard</h2>

    <div class="dashboard-buttons">
        <a href="current_clients.php" class="dashboard-button">Current Clients</a>
        <a href="contacted_client_submissions.php" class="dashboard-button">Contacted Clients</a>
        <a href="paused_clients.php" class="dashboard-button">Paused Clients</a>
    </div>
    <div class="dashboard-buttons" style="margin-top: 30px;">
        <a href="uncontacted_client_submissions.php" class="dashboard-button">Uncontacted Clients</a>
        <a href="blacklisted_clients.php" class="dashboard-button">Blacklisted Clients</a>
    </div>
</div>
</body>
</html>
