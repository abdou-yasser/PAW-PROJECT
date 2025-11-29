<?php
// Exercise 4: Delete Student Script
require_once 'db_connect.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id <= 0) {
    header('Location: list_students.php');
    exit;
}

$conn = getDBConnection();

if ($conn) {
    try {
        $stmt = $conn->prepare("DELETE FROM students WHERE id = :id");
        $stmt->execute([':id' => $id]);
        
        header('Location: list_students.php?deleted=1');
        exit;
        
    } catch (PDOException $e) {
        header('Location: list_students.php?error=' . urlencode($e->getMessage()));
        exit;
    }
    $conn = null;
} else {
    header('Location: list_students.php?error=Connection failed');
    exit;
}

?>

