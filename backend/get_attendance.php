<?php
include 'db_connect.php';
include 'session_check.php';

// Check if user is a teacher
check_access('teacher');

// Get attendance data
$class_id = isset($_GET['class_id']) ? intval($_GET['class_id']) : 0;
$subject_id = isset($_GET['subject_id']) ? intval($_GET['subject_id']) : 0;
$date = isset($_GET['date']) ? $_GET['date'] : date('Y-m-d');

// Fetch students for the selected class
$sql = "SELECT s.id, s.student_id, s.name, c.class_name 
        FROM students s 
        JOIN classes c ON s.class_id = c.id 
        WHERE s.class_id = ? 
        ORDER BY s.name";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $class_id);
$stmt->execute();
$result = $stmt->get_result();

$students = [];
while ($row = $result->fetch_assoc()) {
    $students[] = $row;
}

// Fetch existing attendance for the selected date, class, and subject
$attendance_sql = "SELECT student_id, status 
                   FROM attendance 
                   WHERE subject_id = ? AND date = ?";

$att_stmt = $conn->prepare($attendance_sql);
$att_stmt->bind_param("is", $subject_id, $date);
$att_stmt->execute();
$att_result = $att_stmt->get_result();

$attendance = [];
while ($row = $att_result->fetch_assoc()) {
    $attendance[$row['student_id']] = $row['status'];
}

// Combine student data with attendance data
foreach ($students as &$student) {
    $student_id = $student['id'];
    $student['status'] = isset($attendance[$student_id]) ? $attendance[$student_id] : 'Absent';
}

echo json_encode([
    'success' => true,
    'students' => $students,
    'date' => $date
]);

$stmt->close();
$att_stmt->close();
$conn->close();
?>