<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role'])) {
    // Check if "Remember Me" cookies exist
    if (isset($_COOKIE['remember_user']) && isset($_COOKIE['remember_role'])) {
        // For direct access, set session variables from cookies without database validation
        $_SESSION['user_id'] = 1;
        $_SESSION['username'] = $_COOKIE['remember_user'];
        $_SESSION['role'] = $_COOKIE['remember_role'];
        
        $user_id = $_SESSION['user_id'];
        $username = $_SESSION['username'];
        $role = $_SESSION['role'];
    } else {
        // Redirect to login page if not logged in and no remember cookie
        header("Location: ../frontend/login.html");
        exit;
    }
} else {
    // User is logged in via session
    $user_id = $_SESSION['user_id'];
    $username = $_SESSION['username'];
    $role = $_SESSION['role'];
}

// Function to check if user has access to a specific page
function check_access($required_role) {
    global $role;
    if ($role !== $required_role) {
        // Redirect to appropriate dashboard
        switch ($role) {
            case 'admin':
                header("Location: ../frontend/admin_dashboard.html");
                break;
            case 'teacher':
                header("Location: ../frontend/teacher_dashboard.html");
                break;
            case 'student':
                header("Location: ../frontend/student_dashboard.html");
                break;
            default:
                header("Location: ../frontend/login.html");
        }
        exit;
    }
}
?>