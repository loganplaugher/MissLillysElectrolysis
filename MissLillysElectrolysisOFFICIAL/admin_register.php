
<?php
require_once 'db.php';
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
    <title>Register Admin</title>
</head>

<body>

<?php include('nav.php'); ?>


    <h2>Create a New Admin Account</h2>
    <form method="POST" action="register_handler.php">
        <label>Username:</label><br>
        <input type="text" name="username" required><br>
        <label>Password:</label><br>
        <input type="password" name="password" required><br>
        <input type="submit" value="Register">
    </form>
</body>
</html>
