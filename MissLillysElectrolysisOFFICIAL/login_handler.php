
<?php
session_start();
require_once 'db.php';


$username = $_POST['username'];
$password = $_POST['password'];

$sql = "SELECT * FROM admin WHERE username=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if ($user && password_verify($password, $user['password_hash'])) {
    $_SESSION['admin'] = true;
    header("Location: admin_dashboard.php");
} else {
    echo "Invalid credentials.";
}
?>
