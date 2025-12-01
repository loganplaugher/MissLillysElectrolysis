<?php
session_start();
require_once 'db.php';

$result = $conn->query("SELECT * FROM clients WHERE status = 'paused'");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Paused Clients</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .centered-container {
            max-width: 95%;
            margin: 100px auto;
            padding: 20px;
            background-color: rgb(45, 30, 0);
            border-radius: 10px;
            text-align: center;
            overflow-x: auto;
        }
        table {
            width: 100%;
            table-layout: auto;
            border-collapse: collapse;
        }
        th, td {
            padding: 10px;
            text-align: left;
            white-space: nowrap;
        }
        th {
            background-color: #ddd;
        }
        .top-bar {
            text-align: right;
            padding: 10px;
            font-size: 14px;
            color: white;
        }
        .back-btn {
            margin-bottom: 20px;
            background-color: #333;
            color: white;
            padding: 8px 16px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
        }
        .back-btn:hover {
            background-color: #555;
        }
        .dropdown {
            position: relative;
            display: inline-block;
        }
        .dropdown-content {
            display: none;
            position: absolute;
            background-color: #f9f9f9;
            min-width: 160px;
            box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
            z-index: 1;
        }
        .dropdown-content a {
            color: black;
            padding: 10px 12px;
            text-decoration: none;
            display: block;
            text-align: left;
        }
        .dropdown-content a:hover {
            background-color: #f1f1f1;
        }
        .dropdown:hover .dropdown-content {
            display: block;
        }
        .dropbtn {
            background-color: #444;
            color: white;
            padding: 6px 12px;
            font-size: 14px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
    </style>
</head>
<body>
<?php include 'nav.php'; ?>

<div class="centered-container">
    <div class="top-bar">
        Logged in as <strong><?= htmlspecialchars($_SESSION['admin']) ?></strong> |
        <a href="logout.php" style="color: #ccc">Logout</a>
    </div>

    <h2>Paused Clients</h2>
    <a href="admin_dashboard.php" class="back-btn">&larr; Back to Dashboard</a>

    <table class="styled-table">
        <thead>
            <tr>
                <th>Name</th>
                <th>Phone</th>
                <th>Address</th>
                <th>Area of Work</th>
                <th>Last Session Date</th>
                <th>Last Session Length</th>
                <th>Pause Reason</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($row['name']) ?></td>
                    <td><?= htmlspecialchars($row['phone']) ?></td>
                    <td><?= htmlspecialchars($row['address']) ?></td>
                    <td><?= htmlspecialchars($row['area_of_work']) ?></td>
                    <td><?= htmlspecialchars($row['last_session_date']) ?></td>
                    <td><?= htmlspecialchars($row['last_session_length']) ?></td>
                    <td><?= htmlspecialchars($row['pause_reason'] ?? '') ?></td>
                    <td>
                        <a href="move_to_current.php?id=<?= $row['id'] ?>">Move to Current</a> |
                        <a href="blacklist_reason.php?id=<?= $row['id'] ?>">Move to Blacklist</a> |
                        <a href="delete_client.php?id=<?= $row['id'] ?>&source=paused_clients" onclick="return confirm('Are you sure you want to delete this client?')">Delete</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>
</body>
</html>
