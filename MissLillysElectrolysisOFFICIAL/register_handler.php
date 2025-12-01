<?php
require_once 'db.php';
?>
<?php include('nav.php'); ?>


<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
?>

<?php

$username = $_POST['username'];
$password = $_POST['password'];
$hash = password_hash($password, PASSWORD_DEFAULT);

$sql = "INSERT INTO admin (username, password_hash) VALUES (?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $username, $hash);


if ($stmt->execute()) {
    echo "Admin account created successfully. <a href='admin_login.php'>Login here</a>.";
} else {
    echo "Error: " . $conn->error;
}
?>
