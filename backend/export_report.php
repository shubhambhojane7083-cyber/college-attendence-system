<?php
include 'db_connect.php';
include 'session_check.php';

// Check if user is an admin
check_access('admin');

// Get export parameters
$report_type = isset($_GET['report_type']) ? $_GET['report_type'] : 'overall';
$date_from = isset($_GET['date_from']) ? $_GET['date_from'] : date('Y-m-01');
$date_to = isset($_GET['date_to']) ? $_GET['date_to'] : date('Y-m-t');
$class_id = isset($_GET['class_id']) ? intval($_GET['class_id']) : 0;
$export_format = isset($_GET['export']) ? $_GET['export'] : 'excel';

// Set appropriate headers for export
if ($export_format === 'excel') {
    header('Content-Type: application/vnd.ms-excel');
    header('Content-Disposition: attachment; filename="attendance_report_' . date('Y-m-d') . '.xls"');
} else if ($export_format === 'pdf') {
    // For PDF, we'll generate HTML that can be converted
    header('Content-Type: application/pdf');
    header('Content-Disposition: attachment; filename="attendance_report_' . date('Y-m-d') . '.pdf"');
}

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
        
        // Output as Excel
        if ($export_format === 'excel') {
            echo "Overall Attendance Report\n";
            echo "Date Range: $date_from to $date_to\n\n";
            echo "Metric\tValue\n";
            echo "Total Students\t" . ($overall_stats['total_students'] ?? 0) . "\n";
            echo "Total Records\t" . ($overall_stats['total_records'] ?? 0) . "\n";
            echo "Total Present\t" . ($overall_stats['total_present'] ?? 0) . "\n";
            echo "Total Absent\t" . ($overall_stats['total_absent'] ?? 0) . "\n";
            echo "Overall Percentage\t" . ($overall_stats['overall_percentage'] ?? 0) . "%\n";
        }
        
        $stmt->close();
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
        
        // Output as Excel
        if ($export_format === 'excel') {
            echo "Student-wise Attendance Report\n";
            echo "Date Range: $date_from to $date_to\n\n";
            echo "Student ID\tName\tClass\tTotal Days\tPresent\tAbsent\tPercentage\n";
            
            while ($row = $student_result->fetch_assoc()) {
                echo $row['student_id'] . "\t" . 
                     $row['name'] . "\t" . 
                     $row['class_name'] . "\t" . 
                     ($row['total_days'] ?? 0) . "\t" . 
                     ($row['present_days'] ?? 0) . "\t" . 
                     ($row['absent_days'] ?? 0) . "\t" . 
                     ($row['percentage'] ?? 0) . "%\n";
            }
        }
        
        $student_stmt->close();
        break;
}

$conn->close();
?>