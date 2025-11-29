<?php
// Exercise 5: List Attendance Sessions
require_once 'db_connect.php';

$conn = getDBConnection();
$sessions = [];

if ($conn) {
    try {
        $stmt = $conn->query("SELECT * FROM attendance_sessions ORDER BY date DESC, id DESC");
        $sessions = $stmt->fetchAll();
    } catch (PDOException $e) {
        $error = "Error fetching sessions: " . $e->getMessage();
    }
}

$message = '';
$messageType = '';

if (isset($_GET['closed'])) {
    $message = "Session closed successfully!";
    $messageType = 'success';
} elseif (isset($_GET['error'])) {
    $message = "Error: " . htmlspecialchars($_GET['error']);
    $messageType = 'error';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>List Attendance Sessions</title>
    <link rel="stylesheet" href="Style.css">
</head>
<body>
    <div class="container">
        <h1>Attendance Sessions</h1>
        
        <div class="nav-menu">
            <a href="create_session.php">Create Session</a>
            <a href="list_sessions.php">List Sessions</a>
            <a href="studentAttendance.php">Attendance Table</a>
        </div>
        
        <?php if ($message): ?>
            <div class="message <?php echo $messageType; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>
        
        <?php if (isset($error)): ?>
            <div class="message error">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>
        
        <div class="form-section">
            <?php if (empty($sessions)): ?>
                <p>No sessions found. <a href="create_session.php">Create a session</a> to get started.</p>
            <?php else: ?>
                <table style="width: 100%; border-collapse: collapse; margin-top: 20px;">
                    <thead>
                        <tr>
                            <th style="border: 1px solid #ddd; padding: 8px; background-color: #222; color: white;">ID</th>
                            <th style="border: 1px solid #ddd; padding: 8px; background-color: #222; color: white;">Course ID</th>
                            <th style="border: 1px solid #ddd; padding: 8px; background-color: #222; color: white;">Group ID</th>
                            <th style="border: 1px solid #ddd; padding: 8px; background-color: #222; color: white;">Date</th>
                            <th style="border: 1px solid #ddd; padding: 8px; background-color: #222; color: white;">Opened By</th>
                            <th style="border: 1px solid #ddd; padding: 8px; background-color: #222; color: white;">Status</th>
                            <th style="border: 1px solid #ddd; padding: 8px; background-color: #222; color: white;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($sessions as $session): ?>
                            <tr>
                                <td style="border: 1px solid #ddd; padding: 8px;"><?php echo htmlspecialchars($session['id']); ?></td>
                                <td style="border: 1px solid #ddd; padding: 8px;"><?php echo htmlspecialchars($session['course_id']); ?></td>
                                <td style="border: 1px solid #ddd; padding: 8px;"><?php echo htmlspecialchars($session['group_id']); ?></td>
                                <td style="border: 1px solid #ddd; padding: 8px;"><?php echo htmlspecialchars($session['date']); ?></td>
                                <td style="border: 1px solid #ddd; padding: 8px;"><?php echo htmlspecialchars($session['opened_by']); ?></td>
                                <td style="border: 1px solid #ddd; padding: 8px;">
                                    <span style="padding: 4px 8px; border-radius: 4px; 
                                          background-color: <?php echo $session['status'] === 'open' ? '#28a745' : '#dc3545'; ?>; 
                                          color: white;">
                                        <?php echo strtoupper(htmlspecialchars($session['status'])); ?>
                                    </span>
                                </td>
                                <td style="border: 1px solid #ddd; padding: 8px;">
                                    <?php if ($session['status'] === 'open'): ?>
                                        <a href="close_session.php?id=<?php echo $session['id']; ?>" class="btn" 
                                           style="padding: 5px 10px; margin: 2px; background-color: #dc3545;"
                                           onclick="return confirm('Are you sure you want to close this session?');">Close</a>
                                    <?php else: ?>
                                        <span style="color: #999;">Closed</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>

