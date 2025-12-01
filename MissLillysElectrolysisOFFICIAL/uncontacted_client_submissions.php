
<?php
session_start();
require_once 'db.php';

if (isset($_GET['contacted'])) {
    $id = intval($_GET['contacted']);
    $stmt = $conn->prepare("UPDATE clients SET status='contacted' WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();

    header("Location: uncontacted_client_submissions.php");
    exit;
}


$result = $conn->query("SELECT * FROM clients WHERE status='uncontacted'");

?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard - Uncontacted Clients</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .action-links a {
            margin-right: 10px;
        }
    </style>
</head>
<body>
<?php include('nav.php'); ?>

<div class="centered-container wide-container">
    <p style="text-align: right; margin-top: 0;">
        Logged in as: <strong><?= htmlspecialchars($_SESSION['admin']) ?></strong> |
        <a href="logout.php" style="color: white; font-weight: bold;">Logout</a>
    </p>
    <h2>Uncontacted Client Submissions</h2>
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

    <a href="contacted_client_submissions.php" style="
        background-color: #28a745;
        color: white;
        padding: 10px 20px;
        text-decoration: none;
        border-radius: 8px;
        font-weight: bold;
        box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        transition: background-color 0.2s;
    " onmouseover="this.style.backgroundColor='#218838'" onmouseout="this.style.backgroundColor='#28a745'">
        View Contacted Clients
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
                <a href="?contacted=<?= $row['id'] ?>">Mark as Contacted</a>
                <a href="?delete=<?= $row['id'] ?>" onclick="return confirm('Are you sure you want to delete this entry?');">Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>
</body>
</html>
