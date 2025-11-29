<?php
// Exercise 4: Add Student Script
require_once 'db_connect.php';

$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = isset($_POST['fullname']) ? trim($_POST['fullname']) : '';
    $matricule = isset($_POST['matricule']) ? trim($_POST['matricule']) : '';
    $group_id = isset($_POST['group_id']) ? intval($_POST['group_id']) : 0;
    
    // Validation
    if (empty($fullname) || empty($matricule) || $group_id <= 0) {
        $message = "All fields are required and group_id must be greater than 0.";
        $messageType = 'error';
    } else {
        $conn = getDBConnection();
        
        if ($conn) {
            try {
                $stmt = $conn->prepare("INSERT INTO students (fullname, matricule, group_id) VALUES (:fullname, :matricule, :group_id)");
                $stmt->execute([
                    ':fullname' => $fullname,
                    ':matricule' => $matricule,
                    ':group_id' => $group_id
                ]);
                
                $message = "Student '$fullname' (Matricule: $matricule) added successfully!";
                $messageType = 'success';
                
            } catch (PDOException $e) {
                if ($e->getCode() == 23000) {
                    $message = "Error: Matricule '$matricule' already exists.";
                } else {
                    $message = "Error adding student: " . $e->getMessage();
                }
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
    <title>Add Student</title>
    <link rel="stylesheet" href="Style.css">
</head>
<body>
    <div class="container">
        <h1>Add New Student</h1>
        
        <div class="nav-menu">
            <a href="add_student.php">Add Student</a>
            <a href="list_students.php">List Students</a>
            <a href="studentAttendance.php">Attendance Table</a>
        </div>
        
        <?php if ($message): ?>
            <div class="message <?php echo $messageType; ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>
        
        <div class="form-section">
            <form method="POST" action="add_student.php">
                <div class="form-group">
                    <label for="fullname">Full Name:</label>
                    <input type="text" id="fullname" name="fullname" required 
                           pattern="[a-zA-Z\s]+" title="Name must contain only letters and spaces">
                </div>
                
                <div class="form-group">
                    <label for="matricule">Matricule:</label>
                    <input type="text" id="matricule" name="matricule" required>
                </div>
                
                <div class="form-group">
                    <label for="group_id">Group ID:</label>
                    <input type="number" id="group_id" name="group_id" required min="1">
                </div>
                
                <button type="submit" class="btn">Add Student</button>
            </form>
        </div>
    </div>
</body>
</html>

