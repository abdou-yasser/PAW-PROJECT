<?php
// Exercise 4: List Students Script
require_once 'db_connect.php';

$conn = getDBConnection();
$students = [];

if ($conn) {
    try {
        $stmt = $conn->query("SELECT * FROM students ORDER BY id DESC");
        $students = $stmt->fetchAll();
    } catch (PDOException $e) {
        $error = "Error fetching students: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>List Students</title>
    <link rel="stylesheet" href="Style.css">
</head>
<body>
    <div class="container">
        <h1>List of Students</h1>
        
        <div class="nav-menu">
            <a href="add_student.php">Add Student</a>
            <a href="list_students.php">List Students</a>
            <a href="studentAttendance.php">Attendance Table</a>
        </div>
        
        <?php if (isset($error)): ?>
            <div class="message error">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>
        
        <div class="form-section">
            <?php if (empty($students)): ?>
                <p>No students found. <a href="add_student.php">Add a student</a> to get started.</p>
            <?php else: ?>
                <table style="width: 100%; border-collapse: collapse; margin-top: 20px;">
                    <thead>
                        <tr>
                            <th style="border: 1px solid #ddd; padding: 8px; background-color: #222; color: white;">ID</th>
                            <th style="border: 1px solid #ddd; padding: 8px; background-color: #222; color: white;">Full Name</th>
                            <th style="border: 1px solid #ddd; padding: 8px; background-color: #222; color: white;">Matricule</th>
                            <th style="border: 1px solid #ddd; padding: 8px; background-color: #222; color: white;">Group ID</th>
                            <th style="border: 1px solid #ddd; padding: 8px; background-color: #222; color: white;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($students as $student): ?>
                            <tr>
                                <td style="border: 1px solid #ddd; padding: 8px;"><?php echo htmlspecialchars($student['id']); ?></td>
                                <td style="border: 1px solid #ddd; padding: 8px;"><?php echo htmlspecialchars($student['fullname']); ?></td>
                                <td style="border: 1px solid #ddd; padding: 8px;"><?php echo htmlspecialchars($student['matricule']); ?></td>
                                <td style="border: 1px solid #ddd; padding: 8px;"><?php echo htmlspecialchars($student['group_id']); ?></td>
                                <td style="border: 1px solid #ddd; padding: 8px;">
                                    <a href="update_student.php?id=<?php echo $student['id']; ?>" class="btn" style="padding: 5px 10px; margin: 2px;">Update</a>
                                    <a href="delete_student.php?id=<?php echo $student['id']; ?>" class="btn" style="padding: 5px 10px; margin: 2px; background-color: #dc3545;" 
                                       onclick="return confirm('Are you sure you want to delete this student?');">Delete</a>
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

