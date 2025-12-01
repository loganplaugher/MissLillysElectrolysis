<?php
require_once 'db.php';

$firstNames = ['Jamie', 'Taylor', 'Jordan', 'Morgan', 'Alex', 'Casey', 'Riley', 'Reese', 'Parker', 'Quinn'];
$lastNames = ['Smith', 'Johnson', 'Brown', 'Davis', 'Miller', 'Wilson', 'Moore', 'Anderson', 'Taylor', 'Thomas'];
$messages = ['Interested in treatment.', 'Need hair removal.', 'Can I get a consultation?', 'Looking for info.', 'Please reach out!', 'How much does it cost?', 'Can you help me?', 'Need urgent service.', 'Refer me please.', 'Heard great things!'];

for ($i = 0; $i < 20; $i++) {
    $first = $firstNames[array_rand($firstNames)];
    $last = $lastNames[array_rand($lastNames)];
    $name = "$first $last";
    $email = strtolower($first) . rand(1, 99) . "@example.com";
    $phone = rand(1000000000, 9999999999);
    $message = $messages[array_rand($messages)];

    $stmt = $conn->prepare("INSERT INTO clients (name, email, phone, message, contacted) VALUES (?, ?, ?, ?, 0)");
    $stmt->bind_param("ssss", $name, $email, $phone, $message);
    $stmt->execute();
    $stmt->close();
}

echo "20 fake client entries added.";
$conn->close();
?>