<?php
// Script to create database tables for Exercises 4 and 5
require_once 'db_connect.php';

$conn = getDBConnection();

if (!$conn) {
    die("Connection failed. Please run test_connection.php first.");
}

try {
    // Exercise 4: Create students table
    $sql_students = "CREATE TABLE IF NOT EXISTS students (
        id INT AUTO_INCREMENT PRIMARY KEY,
        fullname VARCHAR(255) NOT NULL,
        matricule VARCHAR(50) NOT NULL UNIQUE,
        group_id INT NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
    
    $conn->exec($sql_students);
    echo "<p style='color: green;'>✓ Students table created successfully!</p>";
    
    // Exercise 5: Create attendance_sessions table
    $sql_sessions = "CREATE TABLE IF NOT EXISTS attendance_sessions (
        id INT AUTO_INCREMENT PRIMARY KEY,
        course_id INT NOT NULL,
        group_id INT NOT NULL,
        date DATE NOT NULL,
        opened_by INT NOT NULL,
        status ENUM('open', 'closed') DEFAULT 'open',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
    
    $conn->exec($sql_sessions);
    echo "<p style='color: green;'>✓ Attendance_sessions table created successfully!</p>";
    
    echo "<p><strong>All tables created successfully!</strong></p>";
    
} catch (PDOException $e) {
    echo "<p style='color: red;'>Error creating tables: " . $e->getMessage() . "</p>";
}

$conn = null;

?>

