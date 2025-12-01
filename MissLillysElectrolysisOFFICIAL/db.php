<?php

$servername = "localhost"; 
$username   = "root";      
$password   = "";           
$dbname     = "miss_lilly_clients"; 


$conn = new mysqli($servername, $username, $password, $dbname);


if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
} else {
   
}


mysqli_set_charset($conn, "utf8mb4");
?>
