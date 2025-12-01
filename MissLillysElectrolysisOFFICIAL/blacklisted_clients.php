
<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit;
}


if (isset($_GET['remove'])) {
    $id = intval($_GET['remove']);
    $stmt = $conn->prepare("UPDATE clients SET status='uncontacted' WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    header("Location: blacklisted_clients.php");
    exit;
}


$result = $conn->query("SELECT * FROM clients WHERE status='blacklisted' ORDER BY id DESC");

?>

<!DOCTYPE html>
<html>
<head>
    <title>Blacklisted Clients</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .dashboard-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 30px;
        }
        .dashboard-table th, .dashboard-table td {
            border: 1px solid #000;
            padding: 10px;
            text-align: center;
        }
        .dashboard-table th {
            background-color: #f5f5f5;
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
    <h2>Blacklisted Clients</h2>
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
    <table class="dashboard-table">
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Reason for Blacklisting</th>
            <th>Actions</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= htmlspecialchars($row['name']) ?></td>
            <td><?= htmlspecialchars($row['email']) ?></td>
            <td><?= htmlspecialchars($row['phone']) ?></td>
            <td><?= htmlspecialchars($row['message']) ?></td>
            <td><a href="?remove=<?= $row['id'] ?>" onclick="return confirm('Remove this client from the blacklist?')">Remove from Blacklist</a></td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>
</body>
</html>
