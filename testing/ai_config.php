<?php
// config.php - update credentials if needed
$host = "localhost";
$user = "root";
$pass = "";
$db   = "sms_cb_db";

// create connection
$conn = new mysqli($host, $user, $pass);

// create DB if not exists (run once)
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);
$conn->query("CREATE DATABASE IF NOT EXISTS `$db` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;");
$conn->select_db($db);
