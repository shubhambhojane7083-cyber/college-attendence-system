<?php
include 'db_connect.php';
include 'session_check.php';

// Check if user is a student
check_access('student');

// Get student's attendance data
$student_id = $user_id; // From session_check.php

// Fetch student's attendance summary
$sql = "SELECT 
            sub.subject_name,
            COUNT(*) as total_days,
            SUM(CASE WHEN a.status = 'Present' THEN 1 ELSE 0 END) as present_days,
            SUM(CASE WHEN a.status = 'Absent' THEN 1 ELSE 0 END) as absent_days,
            ROUND((SUM(CASE WHEN a.status = 'Present' THEN 1 ELSE 0 END) / COUNT(*)) * 100, 2) as percentage
        FROM attendance a
        JOIN subjects sub ON a.subject_id = sub.id
        WHERE a.student_id = ?
        GROUP BY sub.id, sub.subject_name
        ORDER BY sub.subject_name";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $student_id);
$stmt->execute();
$result = $stmt->get_result();

$subjects = [];
while ($row = $result->fetch_assoc()) {
    $subjects[] = $row;
}

// Fetch recent attendance records
$recent_sql = "SELECT 
                    a.date,
                    sub.subject_name,
                    t.name as teacher_name,
                    a.status,
                    a.created_at
               FROM attendance a
               JOIN subjects sub ON a.subject_id = sub.id
               JOIN teachers t ON a.teacher_id = t.id
               WHERE a.student_id = ?
               ORDER BY a.date DESC
               LIMIT 10";

$recent_stmt = $conn->prepare($recent_sql);
$recent_stmt->bind_param("i", $student_id);
$recent_stmt->execute();
$recent_result = $recent_stmt->get_result();

$recent_records = [];
while ($row = $recent_result->fetch_assoc()) {
    $recent_records[] = $row;
}

echo json_encode([
    'success' => true,
    'subjects' => $subjects,
    'recent_records' => $recent_records
]);

$stmt->close();
$recent_stmt->close();
$conn->close();
?>