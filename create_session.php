<?php
// Exercise 5: Create Attendance Session Script
require_once 'db_connect.php';

$message = '';
$messageType = '';
$sessionId = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $course_id = isset($_POST['course_id']) ? intval($_POST['course_id']) : 0;
    $group_id = isset($_POST['group_id']) ? intval($_POST['group_id']) : 0;
    $opened_by = isset($_POST['opened_by']) ? intval($_POST['opened_by']) : 0;
    $date = isset($_POST['date']) ? trim($_POST['date']) : date('Y-m-d');
    
    // Validation
    if ($course_id <= 0 || $group_id <= 0 || $opened_by <= 0) {
        $message = "All fields are required and IDs must be greater than 0.";
        $messageType = 'error';
    } else {
        $conn = getDBConnection();
        
        if ($conn) {
            try {
                $stmt = $conn->prepare("INSERT INTO attendance_sessions (course_id, group_id, date, opened_by, status) 
                                       VALUES (:course_id, :group_id, :date, :opened_by, 'open')");
                $stmt->execute([
                    ':course_id' => $course_id,
                    ':group_id' => $group_id,
                    ':date' => $date,
                    ':opened_by' => $opened_by
                ]);
                
                $sessionId = $conn->lastInsertId();
                $message = "Session created successfully! Session ID: $sessionId";
                $messageType = 'success';
                
            } catch (PDOException $e) {
                $message = "Error creating session: " . $e->getMessage();
                $messageType = 'error';
            }
            $conn = null;
        } else {
            $message = "Database connection failed.";
            $messageType = 'error';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Attendance Session</title>
    <link rel="stylesheet" href="Style.css">
</head>
<body>
    <div class="container">
        <h1>Create Attendance Session</h1>
        
        <div class="nav-menu">
            <a href="create_session.php">Create Session</a>
            <a href="list_sessions.php">List Sessions</a>
            <a href="studentAttendance.php">Attendance Table</a>
        </div>
        
        <?php if ($message): ?>
            <div class="message <?php echo $messageType; ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>
        
        <div class="form-section">
            <form method="POST" action="create_session.php">
                <div class="form-group">
                    <label for="course_id">Course ID:</label>
                    <input type="number" id="course_id" name="course_id" required min="1">
                </div>
                
                <div class="form-group">
                    <label for="group_id">Group ID:</label>
                    <input type="number" id="group_id" name="group_id" required min="1">
                </div>
                
                <div class="form-group">
                    <label for="date">Date:</label>
                    <input type="date" id="date" name="date" required value="<?php echo date('Y-m-d'); ?>">
                </div>
                
                <div class="form-group">
                    <label for="opened_by">Professor ID (Opened By):</label>
                    <input type="number" id="opened_by" name="opened_by" required min="1">
                </div>
                
                <button type="submit" class="btn">Create Session</button>
            </form>
        </div>
    </div>
</body>
</html>

