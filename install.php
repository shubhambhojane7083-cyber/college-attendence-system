<?php
// Installation script for Student Attendance Management System

// This script will help users set up the database and configure the system

// Check if running from command line
if (php_sapi_name() !== 'cli') {
    die("This script must be run from the command line.");
}

echo "Student Attendance Management System Installation Script\n";
echo "=====================================================\n\n";

// Check if required extensions are installed
echo "Checking requirements...\n";

$requirements = [
    'mysqli' => extension_loaded('mysqli'),
    'pdo' => extension_loaded('pdo'),
    'json' => extension_loaded('json'),
    'session' => extension_loaded('session')
];

$all_requirements_met = true;

foreach ($requirements as $extension => $loaded) {
    if ($loaded) {
        echo "✓ $extension extension is loaded\n";
    } else {
        echo "✗ $extension extension is NOT loaded\n";
        $all_requirements_met = false;
    }
}

if (!$all_requirements_met) {
    echo "\nSome required extensions are missing. Please install them before continuing.\n";
    exit(1);
}

echo "\nAll requirements met!\n\n";

// Database configuration
echo "Please enter your database configuration:\n";
echo "Database host (default: localhost): ";
$host = trim(fgets(STDIN)) ?: 'localhost';

echo "Database username: ";
$username = trim(fgets(STDIN));

echo "Database password (leave empty if none): ";
$password = trim(fgets(STDIN));

echo "Database name (default: attendance_system): ";
$database = trim(fgets(STDIN)) ?: 'attendance_system';

// Test database connection
echo "\nTesting database connection...\n";

$connection = @new mysqli($host, $username, $password);

if ($connection->connect_error) {
    echo "✗ Failed to connect to database: " . $connection->connect_error . "\n";
    exit(1);
}

echo "✓ Successfully connected to database server\n";

// Create database if it doesn't exist
echo "Creating database '$database' if it doesn't exist...\n";
$connection->query("CREATE DATABASE IF NOT EXISTS `$database`");

// Select database
$connection->select_db($database);

// Read SQL file
$sql_file = __DIR__ . '/database/attendance_system.sql';

if (!file_exists($sql_file)) {
    echo "✗ SQL file not found at $sql_file\n";
    exit(1);
}

echo "Importing database schema...\n";

$sql = file_get_contents($sql_file);

// Split SQL into individual statements
$statements = explode(';', $sql);

foreach ($statements as $statement) {
    $statement = trim($statement);
    if (!empty($statement)) {
        if (!$connection->query($statement)) {
            echo "✗ Error importing SQL: " . $connection->error . "\n";
            exit(1);
        }
    }
}

echo "✓ Database schema imported successfully\n";

// Create config file
$config_content = "<?php
// Database configuration
\$servername = \"$host\";
\$username = \"$username\";
\$password = \"$password\";
\$dbname = \"$database\";

// Create connection
\$conn = new mysqli(\$servername, \$username, \$password, \$dbname);

// Check connection
if (\$conn->connect_error) {
    die(\"Connection failed: \" . \$conn->connect_error);
}
?>";

$config_file = __DIR__ . '/backend/db_connect.php';

if (file_put_contents($config_file, $config_content)) {
    echo "✓ Database configuration file created successfully\n";
} else {
    echo "✗ Failed to create database configuration file\n";
    exit(1);
}

echo "\nInstallation completed successfully!\n";
echo "=====================================\n";
echo "You can now access the application through your web browser.\n";
echo "Default login credentials:\n";
echo "  Admin: username: admin, password: admin\n";
echo "  Teacher: username: teacher, password: teacher\n";
echo "  Student: username: student, password: student\n";
echo "\nPlease remember to change these default passwords after your first login.\n";

$connection->close();
?>