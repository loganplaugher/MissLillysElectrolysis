<?php
session_start();
require_once 'db.php';

if (isset($_GET['pause'])) {
    $id = intval($_GET['pause']);
    $reason = isset($_GET['reason']) ? trim($_GET['reason']) : '';

    $stmt = $conn->prepare("UPDATE clients SET status='paused', pause_reason=? WHERE id=?");
    $stmt->bind_param("si", $reason, $id);
    $stmt->execute();
    $stmt->close();

    header("Location: current_clients.php");
    exit;
}

if (isset($_GET['blacklist'])) {
    $id = intval($_GET['blacklist']);
    $stmt = $conn->prepare("UPDATE clients SET status='blacklisted' WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();

    header("Location: current_clients.php");
    exit;
}

if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}

$result = $conn->query("SELECT * FROM clients WHERE status='current'");
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Current Clients</title>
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
<?php include("nav.php"); ?>
<div class="centered-container">
    <div class="top-bar">
        Logged in as <strong><?= htmlspecialchars($_SESSION['admin']) ?></strong> |
        <a href="logout.php" style="color: #ccc">Logout</a>
    </div>

    <h2>Current Clients</h2>
    <a href="admin_dashboard.php" class="back-btn">&larr; Back to Dashboard</a>

    <table class="styled-table">
        <tr>
            <th>Client Name</th>
            <th>Phone Number</th>
            <th>Address</th>
            <th>Area of Work</th>
            <th>Last Session Date</th>
            <th>Last Session Length</th>
            <th>Next Session Date</th>
            <th>Next Session Length</th>
            <th>Payment Method</th>
            <th>Card on File</th>
            <th>Actions</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($row['name']) ?></td>
                <td><?= htmlspecialchars($row['phone']) ?></td>
                <td><?= htmlspecialchars($row['address']) ?></td>
                <td><?= htmlspecialchars($row['area_of_work']) ?></td>
                <td><?= htmlspecialchars($row['last_session_date']) ?></td>
                <td><?= htmlspecialchars($row['last_session_length']) ?></td>
                <td><?= htmlspecialchars($row['next_session_date']) ?></td>
                <td><?= htmlspecialchars($row['next_session_length']) ?></td>
                <td><?= htmlspecialchars($row['payment_method']) ?></td>
                <td><?= htmlspecialchars($row['card_on_file']) ?></td>
                <td>
    
<a href="blacklist_reason.php?id=<?= $row['id'] ?>">Move to Blacklist</a> |
<a href="delete_client.php?id=<?= $row['id'] ?>&source=current_clients" onclick="return confirm('Are you sure you want to delete this client?')">Delete</a> |
<a href="#" onclick="
    var reason = prompt('Reason for pause:');
    if (reason != null && reason.trim() !== '') {
        window.location.href='?pause=<?= $row['id'] ?>&reason=' + encodeURIComponent(reason);
    }
    return false;
">Pause</a>

<a href="?blacklist=<?= $row['id'] ?>" onclick="return confirm('Blacklist this client?');">Blacklist</a>




                    </div>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>
</div>
</body>
</html>
