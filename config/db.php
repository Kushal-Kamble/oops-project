<?php
// =============================================
// 📁 config/db.php - Database Connection
// OOPS Concept: Yeh file ek single connection
// provide karti hai - Singleton pattern ki taraf
// =============================================

$host     = "localhost";
$user     = "root";
$password = "";
$dbname   = "oops-dummy-name";
$port     = 3309; // ⬅️ Apna port change karo

$conn = new mysqli($host, $user, $password, $dbname, $port);

if ($conn->connect_error) {
    error_log("DB Error: " . $conn->connect_error);
    die(json_encode(['success' => false, 'message' => 'Database connection failed!']));
}

$conn->set_charset("utf8mb4");
date_default_timezone_set('Asia/Kolkata');