
<?php
session_start();
require_once 'db.php';

if (isset($_GET['uncontacted'])) {
    $id = intval($_GET['uncontacted']);
    $stmt = $conn->prepare("UPDATE clients SET status='uncontacted' WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();

    header("Location: contacted_client_submissions.php");
    exit;
}

if (isset($_GET['blacklist'])) {
    $id = intval($_GET['blacklist']);
    $stmt = $conn->prepare("UPDATE clients SET status='blacklisted' WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();

    header("Location: contacted_client_submissions.php");
    exit;
}

if (isset($_GET['current'])) {
    $id = intval($_GET['current']);
    $stmt = $conn->prepare("UPDATE clients SET status='current' WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();

    header("Location: contacted_client_submissions.php");
    exit;
}


$result = $conn->query("SELECT * FROM clients WHERE status='contacted'");

?>

<!DOCTYPE html>
<html>
<head>
    <title>Contacted Clients</title>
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
    <style>
        .action-links a {
            margin-right: 10px;
        }
    </style>
</head>
<body>
<?php include('nav.php'); ?>

<div class="centered-container wide-container">
    <p style="text-align: right;">
        Logged in as <strong><?= htmlspecialchars($_SESSION['admin']) ?></strong> |
        <a href="logout.php" style="color: white; font-weight: bold;">Logout</a>
    </p>
    <h2>Contacted Clients</h2>
        <div style="text-align: center; margin-top: 30px;">
    <a href="admin_dashboard.php" style="
        background-color: #222;
        color: white;
        padding: 10px 20px;
        text-decoration: none;
        border-radius: 8px;
        font-weight: bold;
        box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        transition: background-color 0.2s;
    " onmouseover="this.style.backgroundColor='#444'" onmouseout="this.style.backgroundColor='#222'">
        ← Back to Dashboard
    </a>
</div>
<div style="text-align: center; margin-top: 20px;">
    <a href="uncontacted_client_submissions.php" style="
        background-color: #0077cc;
        color: white;
        padding: 10px 20px;
        margin-right: 10px;
        text-decoration: none;
        border-radius: 8px;
        font-weight: bold;
        box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        transition: background-color 0.2s;
    " onmouseover="this.style.backgroundColor='#005fa3'" onmouseout="this.style.backgroundColor='#0077cc'">
        View Uncontacted Clients
    </a>
</div>

    <table class="dashboard-table" style="width: 95%; max-width: 1000px; margin: 20px auto;">
        <tr>
            </th><th>Name</th><th>Email</th><th>Phone</th><th>Message</th><th>Actions</th>
        </tr>
        <?php $index = 1; while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $index++ ?></td>
            <td><?= htmlspecialchars($row['name']) ?></td>
            <td><?= htmlspecialchars($row['email']) ?></td>
            <td><?= htmlspecialchars($row['phone']) ?></td>
            <td><?= htmlspecialchars($row['message']) ?></td>
            <td class="action-links">
                <a href="?uncontacted=<?= $row['id'] ?>">Mark as Uncontacted</a>
                <a href="?blacklist=<?= $row['id'] ?>" onclick="return confirm('Are you sure you want to blacklist this client?');">Move to Blacklist</a>
                <a href="delete_client.php?id=<?= $row['id'] ?>&source=contacted_client_submissions"
   onclick="return confirm('Are you sure you want to delete this client?')">Delete</a>
   <a href="?current=<?= $row['id'] ?>" onclick="return confirm('Move this client to Current Clients?');">Move to Current</a> 




            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>
</body>
</html>
