<?php
require_once 'db.php';

$result = $conn->query("SELECT COUNT(*) AS total FROM clients");
$row = $result->fetch_assoc();
$total = $row['total'];
?>


<!DOCTYPE html>
<html>
<head>
    <title>Current Waitlist Status</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php include('nav.php'); ?>
<div class="centered-container">
    <h2>Current Waitlist Status:</h2>
    <p>We are currently booked out too far in advance to take on new clients. Because of this, we are operating with a waitlist in order to take new clients in the order that they come in. Check back for availability updates.</p>
    <p>There are currently <strong><?php echo $total; ?></strong> client(s) on the waitlist.</p>

    <p><a href="index.php">Return to Home Page</a></p>
</div>
</body>
</html>
