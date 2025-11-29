<?php
// Exercise 3: Test Database Connection
require_once 'db_connect.php';

echo "<h2>Testing Database Connection</h2>";

$conn = getDBConnection();

if ($conn) {
    echo "<p style='color: green; font-weight: bold;'>Connection successful!</p>";
    echo "<p>Database: " . DB_NAME . "</p>";
    echo "<p>Host: " . DB_HOST . "</p>";
    
    // Test query
    try {
        $stmt = $conn->query("SELECT VERSION() as version");
        $result = $stmt->fetch();
        echo "<p>MySQL Version: " . $result['version'] . "</p>";
    } catch (PDOException $e) {
        echo "<p style='color: orange;'>Query test failed: " . $e->getMessage() . "</p>";
    }
    
    $conn = null; // Close connection
} else {
    echo "<p style='color: red; font-weight: bold;'>Connection failed!</p>";
    echo "<p>Please check your database configuration in config.php</p>";
    echo "<p>Error log has been written to db_errors.log</p>";
}

?>

