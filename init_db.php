<?php
// Script to initialize database and set up default accounts

include 'backend/db_connect.php';

echo "Initializing database...\n";

// Read SQL file
$sql_file = __DIR__ . '/database/attendance_system.sql';

if (!file_exists($sql_file)) {
    die("SQL file not found at $sql_file\n");
}

echo "Creating database tables...\n";

$sql = file_get_contents($sql_file);

// Split SQL into individual statements
$statements = explode(';', $sql);

foreach ($statements as $statement) {
    $statement = trim($statement);
    if (!empty($statement)) {
        if (!$conn->query($statement)) {
            echo "Error importing SQL: " . $conn->error . "\n";
        }
    }
}

echo "Database tables created successfully\n";

// Hash the passwords
$admin_password_hash = password_hash('admin', PASSWORD_DEFAULT);
$teacher_password_hash = password_hash('teacher', PASSWORD_DEFAULT);
$student_password_hash = password_hash('student', PASSWORD_DEFAULT);

echo "Setting up default accounts...\n";

// Insert or update admin account
$stmt = $conn->prepare("INSERT INTO admins (username, password, email) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE password = ?");
$stmt->bind_param("ssss", $admin_username, $admin_password_hash, $admin_email, $admin_password_hash);
$admin_username = 'admin';
$admin_email = 'admin@example.com';
$stmt->execute();
echo "Admin account created/updated\n";

// Insert or update teacher account
$stmt = $conn->prepare("INSERT INTO teachers (username, password, email, full_name) VALUES (?, ?, ?, ?) ON DUPLICATE KEY UPDATE password = ?");
$stmt->bind_param("sssss", $teacher_username, $teacher_password_hash, $teacher_email, $teacher_full_name, $teacher_password_hash);
$teacher_username = 'teacher';
$teacher_email = 'teacher@example.com';
$teacher_full_name = 'Default Teacher';
$stmt->execute();
echo "Teacher account created/updated\n";

// Insert or update student account
$stmt = $conn->prepare("INSERT INTO students (username, password, email, full_name, roll_number, class) VALUES (?, ?, ?, ?, ?, ?) ON DUPLICATE KEY UPDATE password = ?");
$stmt->bind_param("sssssss", $student_username, $student_password_hash, $student_email, $student_full_name, $roll_number, $class, $student_password_hash);
$student_username = 'student';
$student_email = 'student@example.com';
$student_full_name = 'Default Student';
$roll_number = 'S001';
$class = 'Class 10';
$stmt->execute();
echo "Student account created/updated\n";

echo "Default accounts setup completed!\n";
echo "Login credentials:\n";
echo "  Admin: username: admin, password: admin\n";
echo "  Teacher: username: teacher, password: teacher\n";
echo "  Student: username: student, password: student\n";

$conn->close();

echo "\nDatabase initialization completed successfully!\n";
?>