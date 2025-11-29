<?php
// Exercise 4: Update Student Script
require_once 'db_connect.php';

$message = '';
$messageType = '';
$student = null;

// Get student ID
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id <= 0) {
    header('Location: list_students.php');
    exit;
}

$conn = getDBConnection();

if ($conn) {
    // Fetch student data
    try {
        $stmt = $conn->prepare("SELECT * FROM students WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $student = $stmt->fetch();
        
        if (!$student) {
            header('Location: list_students.php');
            exit;
        }
    } catch (PDOException $e) {
        $message = "Error fetching student: " . $e->getMessage();
        $messageType = 'error';
    }
    
    // Handle form submission
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $fullname = isset($_POST['fullname']) ? trim($_POST['fullname']) : '';
        $matricule = isset($_POST['matricule']) ? trim($_POST['matricule']) : '';
        $group_id = isset($_POST['group_id']) ? intval($_POST['group_id']) : 0;
        
        if (empty($fullname) || empty($matricule) || $group_id <= 0) {
            $message = "All fields are required and group_id must be greater than 0.";
            $messageType = 'error';
        } else {
            try {
                $stmt = $conn->prepare("UPDATE students SET fullname = :fullname, matricule = :matricule, group_id = :group_id WHERE id = :id");
                $stmt->execute([
                    ':fullname' => $fullname,
                    ':matricule' => $matricule,
                    ':group_id' => $group_id,
                    ':id' => $id
                ]);
                
                $message = "Student updated successfully!";
                $messageType = 'success';
                
                // Refresh student data
                $stmt = $conn->prepare("SELECT * FROM students WHERE id = :id");
                $stmt->execute([':id' => $id]);
                $student = $stmt->fetch();
                
            } catch (PDOException $e) {
                if ($e->getCode() == 23000) {
                    $message = "Error: Matricule '$matricule' already exists.";
                } else {
                    $message = "Error updating student: " . $e->getMessage();
                }
                $messageType = 'error';
            }
        }
    }
    
    $conn = null;
} else {
    $message = "Database connection failed.";
    $messageType = 'error';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Student</title>
    <link rel="stylesheet" href="Style.css">
</head>
<body>
    <div class="container">
        <h1>Update Student</h1>
        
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
        
        <?php if ($student): ?>
            <div class="form-section">
                <form method="POST" action="update_student.php?id=<?php echo $id; ?>">
                    <div class="form-group">
                        <label for="fullname">Full Name:</label>
                        <input type="text" id="fullname" name="fullname" required 
                               pattern="[a-zA-Z\s]+" value="<?php echo htmlspecialchars($student['fullname']); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="matricule">Matricule:</label>
                        <input type="text" id="matricule" name="matricule" required 
                               value="<?php echo htmlspecialchars($student['matricule']); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="group_id">Group ID:</label>
                        <input type="number" id="group_id" name="group_id" required min="1" 
                               value="<?php echo htmlspecialchars($student['group_id']); ?>">
                    </div>
                    
                    <button type="submit" class="btn">Update Student</button>
                    <a href="list_students.php" class="btn" style="background-color: #6c757d;">Cancel</a>
                </form>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>

