<?php
// Exercise 5: Close Attendance Session Script
require_once 'db_connect.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id <= 0) {
    header('Location: list_sessions.php');
    exit;
}

$conn = getDBConnection();

if ($conn) {
    try {
        $stmt = $conn->prepare("UPDATE attendance_sessions SET status = 'closed' WHERE id = :id");
        $stmt->execute([':id' => $id]);
        
        header('Location: list_sessions.php?closed=1');
        exit;
        
    } catch (PDOException $e) {
        header('Location: list_sessions.php?error=' . urlencode($e->getMessage()));
        exit;
    }
    $conn = null;
} else {
    header('Location: list_sessions.php?error=Connection failed');
    exit;
}

?>

