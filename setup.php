<?php
$conn = new mysqli('localhost', 'root', '', '');
if ($conn->connect_error) die('Connection failed: ' . $conn->connect_error);

$queries = [
    "CREATE DATABASE IF NOT EXISTS contact_form",
    "USE contact_form",
    "CREATE TABLE IF NOT EXISTS messages (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        email VARCHAR(150) NOT NULL,
        subject VARCHAR(200) NOT NULL,
        message TEXT NOT NULL,
        is_read TINYINT(1) DEFAULT 0,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )"
];

foreach ($queries as $q) $conn->query($q);
$conn->close();
echo '<h2 style="font-family:sans-serif;color:green;">✅ Database ready! <a href="index.php">Go to contact form →</a> | <a href="admin.php">Go to admin →</a></h2>';
?>
