<?php
include 'db_connect.php';
include 'session_check.php';

// Check if user is a teacher
check_access('teacher');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $class_id = intval($_POST['class_id']);
    $subject_id = intval($_POST['subject_id']);
    $date = $_POST['date'];
    $attendance_data = $_POST['attendance']; // JSON string of attendance data
    
    // Decode attendance data
    $attendance = json_decode($attendance_data, true);
    
    if (!$attendance) {
        echo json_encode(['success' => false, 'message' => 'Invalid attendance data']);
        exit;
    }
    
    // Begin transaction
    $conn->begin_transaction();
    
    try {
        // Delete existing attendance for this date, class, and subject
        $delete_sql = "DELETE FROM attendance WHERE subject_id = ? AND date = ?";
        $delete_stmt = $conn->prepare($delete_sql);
        $delete_stmt->bind_param("is", $subject_id, $date);
        $delete_stmt->execute();
        $delete_stmt->close();
        
        // Insert new attendance records
        $insert_sql = "INSERT INTO attendance (student_id, subject_id, date, status, teacher_id) 
                       VALUES (?, ?, ?, ?, ?)";
        $insert_stmt = $conn->prepare($insert_sql);
        
        foreach ($attendance as $student_id => $status) {
            $insert_stmt->bind_param("iissi", $student_id, $subject_id, $date, $status, $user_id);
            $insert_stmt->execute();
        }
        
        $insert_stmt->close();
        
        // Commit transaction
        $conn->commit();
        
        echo json_encode(['success' => true, 'message' => 'Attendance saved successfully']);
    } catch (Exception $e) {
        // Rollback transaction on error
        $conn->rollback();
        echo json_encode(['success' => false, 'message' => 'Error saving attendance: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}

$conn->close();
?>