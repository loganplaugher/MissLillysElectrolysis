<?php
require_once 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $message = $_POST['message'];

$stmt = $conn->prepare("INSERT INTO clients (name, email, phone, message, status) VALUES (?, ?, ?, ?, 'uncontacted')");
$stmt->bind_param("ssss", $name, $email, $phone, $message);

    $stmt->execute();
    $stmt->close();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Submission Success</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php include('nav.php'); ?>
<div class="centered-container">
    <h2>Request submitted successfully.</h2>
    <p>Thank you for reaching out. We'll be in touch soon!</p>
    <div style="margin-top: 20px;">
        <a href="waitlist_status.php" style="margin-right: 10px; padding: 10px 15px; background-color: #007BFF; color: white; text-decoration: none; border-radius: 5px;">View Waitlist</a>
        <a href="index.php" style="padding: 10px 15px; background-color: #28a745; color: white; text-decoration: none; border-radius: 5px;">Return Home</a>
    </div>
</div>
</body>
</html>
