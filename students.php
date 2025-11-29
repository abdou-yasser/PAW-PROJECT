<?php
// Exercise 1: Add Student functionality
// Exercise 2: Take Attendance functionality

// Handle form submissions
$action = isset($_GET['action']) ? $_GET['action'] : '';
$message = '';
$messageType = '';

// Exercise 1: Add Student
if ($action === 'add_student' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_id = isset($_POST['student_id']) ? trim($_POST['student_id']) : '';
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $group = isset($_POST['group']) ? trim($_POST['group']) : '';
    
    // Validation
    $errors = [];
    if (empty($student_id)) {
        $errors[] = "Student ID is required.";
    } elseif (!preg_match('/^\d+$/', $student_id)) {
        $errors[] = "Student ID must contain only numbers.";
    }
    
    if (empty($name)) {
        $errors[] = "Name is required.";
    } elseif (!preg_match('/^[a-zA-Z\s]+$/', $name)) {
        $errors[] = "Name must contain only letters and spaces.";
    }
    
    if (empty($group)) {
        $errors[] = "Group is required.";
    }
    
    if (empty($errors)) {
        // Load existing students from students.json
        $students = [];
        if (file_exists('students.json')) {
            $jsonData = file_get_contents('students.json');
            $students = json_decode($jsonData, true);
            if (!is_array($students)) {
                $students = [];
            }
        }
        
        // Check if student ID already exists
        $studentExists = false;
        foreach ($students as $student) {
            if ($student['student_id'] === $student_id) {
                $studentExists = true;
                break;
            }
        }
        
        if ($studentExists) {
            $message = "Student with ID $student_id already exists.";
            $messageType = 'error';
        } else {
            // Add new student
            $newStudent = [
                'student_id' => $student_id,
                'name' => $name,
                'group' => $group
            ];
            $students[] = $newStudent;
            
            // Save back to students.json
            $jsonData = json_encode($students, JSON_PRETTY_PRINT);
            if (file_put_contents('students.json', $jsonData)) {
                $message = "Student '$name' (ID: $student_id) has been successfully added!";
                $messageType = 'success';
            } else {
                $message = "Error saving student data.";
                $messageType = 'error';
            }
        }
    } else {
        $message = implode(' ', $errors);
        $messageType = 'error';
    }
}

// Exercise 2: Take Attendance
if ($action === 'take_attendance' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    // Check if attendance for today already exists
    $today = date('Y-m-d');
    $attendanceFile = "attendance_$today.json";
    
    if (file_exists($attendanceFile)) {
        $message = "Attendance for today has already been taken.";
        $messageType = 'error';
    } else {
        // Get attendance data from form
        $attendanceData = [];
        if (isset($_POST['attendance']) && is_array($_POST['attendance'])) {
            foreach ($_POST['attendance'] as $student_id => $status) {
                $attendanceData[] = [
                    'student_id' => $student_id,
                    'status' => $status
                ];
            }
        }
        
        // Save attendance data
        $jsonData = json_encode($attendanceData, JSON_PRETTY_PRINT);
        if (file_put_contents($attendanceFile, $jsonData)) {
            $message = "Attendance for today has been successfully recorded!";
            $messageType = 'success';
        } else {
            $message = "Error saving attendance data.";
            $messageType = 'error';
        }
    }
}

// Load students for display
$students = [];
if (file_exists('students.json')) {
    $jsonData = file_get_contents('students.json');
    $students = json_decode($jsonData, true);
    if (!is_array($students)) {
        $students = [];
    }
}

// Load students for display
if (!isset($students)) {
    $students = [];
    if (file_exists('students.json')) {
        $jsonData = file_get_contents('students.json');
        $students = json_decode($jsonData, true);
        if (!is_array($students)) {
            $students = [];
        }
    }
}

