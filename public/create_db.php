<?php
$conn = new mysqli("127.0.0.1", "root", "", "", 3306);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$conn->query("CREATE DATABASE IF NOT EXISTS dbfood_24cntt1a");
echo "Database created successfully";
$conn->close();
?>
