<?php
// Exercise 3: Database Connection with Error Handling
require_once 'config.php';

function getDBConnection() {
    try {
        // Create PDO connection
        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];
        
        $conn = new PDO($dsn, DB_USERNAME, DB_PASSWORD, $options);
        
        return $conn;
        
    } catch (PDOException $e) {
        // Log error to file
        $errorMessage = date('Y-m-d H:i:s') . " - Database Connection Error: " . $e->getMessage() . "\n";
        error_log($errorMessage, 3, 'db_errors.log');
        
        // Return null on failure
        return null;
    }
}

?>

