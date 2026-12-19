<?php
include 'db_connect.php';
include 'session_check.php';

// Check if user is an admin
check_access('admin');

// Get report parameters
$report_type = isset($_GET['report_type']) ? $_GET['report_type'] : 'overall';
$date_from = isset($_GET['date_from']) ? $_GET['date_from'] : date('Y-m-01');
$date_to = isset($_GET['date_to']) ? $_GET['date_to'] : date('Y-m-t');
$class_id = isset($_GET['class_id']) ? intval($_GET['class_id']) : 0;

// Fetch report data based on report type
switch ($report_type) {
    case 'overall':
        // Overall attendance statistics
        $sql = "SELECT 
                    COUNT(DISTINCT s.id) as total_students,
                    COUNT(a.id) as total_records,
                    SUM(CASE WHEN a.status = 'Present' THEN 1 ELSE 0 END) as total_present,
                    SUM(CASE WHEN a.status = 'Absent' THEN 1 ELSE 0 END) as total_absent,
                    ROUND((SUM(CASE WHEN a.status = 'Present' THEN 1 ELSE 0 END) / COUNT(a.id)) * 100, 2) as overall_percentage
                FROM attendance a
                JOIN students s ON a.student_id = s.id
                WHERE a.date BETWEEN ? AND ?";
        
        if ($class_id > 0) {
            $sql .= " AND s.class_id = ?";
        }
        
        $stmt = $conn->prepare($sql);
        
        if ($class_id > 0) {
            $stmt->bind_param("ssi", $date_from, $date_to, $class_id);
        } else {
            $stmt->bind_param("ss", $date_from, $date_to);
        }
        
        $stmt->execute();
        $result = $stmt->get_result();
        $overall_stats = $result->fetch_assoc();
        
        // Class-wise attendance
        $class_sql = "SELECT 
                        c.class_name,
                        COUNT(a.id) as total_records,
                        SUM(CASE WHEN a.status = 'Present' THEN 1 ELSE 0 END) as total_present,
                        SUM(CASE WHEN a.status = 'Absent' THEN 1 ELSE 0 END) as total_absent,
                        ROUND((SUM(CASE WHEN a.status = 'Present' THEN 1 ELSE 0 END) / COUNT(a.id)) * 100, 2) as percentage
                     FROM attendance a
                     JOIN students s ON a.student_id = s.id
                     JOIN classes c ON s.class_id = c.id
                     WHERE a.date BETWEEN ? AND ?
                     GROUP BY c.id, c.class_name
                     ORDER BY c.class_name";
        
        $class_stmt = $conn->prepare($class_sql);
        $class_stmt->bind_param("ss", $date_from, $date_to);
        $class_stmt->execute();
        $class_result = $class_stmt->get_result();
        
        $class_stats = [];
        while ($row = $class_result->fetch_assoc()) {
            $class_stats[] = $row;
        }
        
        echo json_encode([
            'success' => true,
            'report_type' => 'overall',
            'overall_stats' => $overall_stats,
            'class_stats' => $class_stats,
            'date_range' => [
                'from' => $date_from,
                'to' => $date_to
            ]
        ]);
        
        $stmt->close();
        $class_stmt->close();
        break;
        
    case 'student_wise':
        // Student-wise attendance
        $student_sql = "SELECT 
                            s.student_id,
                            s.name,
                            c.class_name,
                            COUNT(a.id) as total_days,
                            SUM(CASE WHEN a.status = 'Present' THEN 1 ELSE 0 END) as present_days,
                            SUM(CASE WHEN a.status = 'Absent' THEN 1 ELSE 0 END) as absent_days,
                            ROUND((SUM(CASE WHEN a.status = 'Present' THEN 1 ELSE 0 END) / COUNT(a.id)) * 100, 2) as percentage
                        FROM students s
                        JOIN classes c ON s.class_id = c.id
                        LEFT JOIN attendance a ON s.id = a.student_id AND a.date BETWEEN ? AND ?
                        WHERE (? = 0 OR s.class_id = ?)
                        GROUP BY s.id, s.student_id, s.name, c.class_name
                        ORDER BY s.name";
        
        $student_stmt = $conn->prepare($student_sql);
        $student_stmt->bind_param("ssii", $date_from, $date_to, $class_id, $class_id);
        $student_stmt->execute();
        $student_result = $student_stmt->get_result();
        
        $student_stats = [];
        while ($row = $student_result->fetch_assoc()) {
            $student_stats[] = $row;
        }
        
        echo json_encode([
            'success' => true,
            'report_type' => 'student_wise',
            'student_stats' => $student_stats,
            'date_range' => [
                'from' => $date_from,
                'to' => $date_to
            ]
        ]);
        
        $student_stmt->close();
        break;
        
    default:
        echo json_encode(['success' => false, 'message' => 'Invalid report type']);
}

$conn->close();
?>