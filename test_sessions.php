<?php
// Exercise 5: Test script to insert 2-3 sessions manually
require_once 'db_connect.php';

$conn = getDBConnection();

if (!$conn) {
    die("Database connection failed. Please check your configuration.");
}

echo "<h2>Testing Session Creation - Inserting Sample Sessions</h2>";

try {
    // Insert 3 test sessions
    $testSessions = [
        ['course_id' => 1, 'group_id' => 1, 'date' => date('Y-m-d'), 'opened_by' => 1],
        ['course_id' => 1, 'group_id' => 2, 'date' => date('Y-m-d', strtotime('+1 day')), 'opened_by' => 1],
        ['course_id' => 2, 'group_id' => 1, 'date' => date('Y-m-d', strtotime('+2 days')), 'opened_by' => 2]
    ];
    
    $stmt = $conn->prepare("INSERT INTO attendance_sessions (course_id, group_id, date, opened_by, status) 
                           VALUES (:course_id, :group_id, :date, :opened_by, 'open')");
    
    foreach ($testSessions as $session) {
        $stmt->execute([
            ':course_id' => $session['course_id'],
            ':group_id' => $session['group_id'],
            ':date' => $session['date'],
            ':opened_by' => $session['opened_by']
        ]);
        
        $sessionId = $conn->lastInsertId();
        echo "<p style='color: green;'>✓ Session created: ID = $sessionId, Course = {$session['course_id']}, Group = {$session['group_id']}, Date = {$session['date']}</p>";
    }
    
    echo "<p><strong>All test sessions inserted successfully!</strong></p>";
    echo "<p><a href='list_sessions.php'>View all sessions</a></p>";
    
} catch (PDOException $e) {
    echo "<p style='color: red;'>Error: " . $e->getMessage() . "</p>";
}

$conn = null;

?>

