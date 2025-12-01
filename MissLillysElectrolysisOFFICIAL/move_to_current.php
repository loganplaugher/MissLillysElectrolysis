<?php
session_start();
require_once 'db.php';


if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    // Fetch data from paused_clients
    $stmt = $conn->prepare("SELECT * FROM paused_clients WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $client = $result->fetch_assoc();

    if ($client) {
        // Insert into current_clients
        $insert = $conn->prepare("INSERT INTO current_clients (name, phone, address, area_of_work, last_session_date, last_session_length)
                                  VALUES (?, ?, ?, ?, ?, ?)");
        $insert->bind_param("ssssss", 
            $client['name'], 
            $client['phone'], 
            $client['address'], 
            $client['area_of_work'], 
            $client['last_session_date'], 
            $client['last_session_length']
        );
        $insert->execute();

        // Delete from paused_clients
        $delete = $conn->prepare("DELETE FROM paused_clients WHERE id = ?");
        $delete->bind_param("i", $id);
        $delete->execute();
    }
}

header("Location: paused_clients.php");
exit();
?>
