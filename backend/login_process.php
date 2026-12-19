<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $role = $_POST['role'];
    $remember_me = isset($_POST['remember_me']) ? $_POST['remember_me'] : false;

    // Validate inputs
    if (empty($username) || empty($password) || empty($role)) {
        echo json_encode(['success' => false, 'message' => 'All fields are required']);
        exit;
    }

    // For direct login, accept any username/password
    // Set session variables
    $_SESSION['user_id'] = 1;
    $_SESSION['username'] = $username;
    $_SESSION['role'] = $role;
    
    // Handle "Remember Me" functionality
    if ($remember_me) {
        // Set a cookie for 30 days
        setcookie('remember_user', $username, time() + (30 * 24 * 60 * 60), '/', '', true, true);
        setcookie('remember_role', $role, time() + (30 * 24 * 60 * 60), '/', '', true, true);
    }
    
    // Determine redirect based on role
    switch ($role) {
        case 'admin':
            $redirect = '../frontend/admin_dashboard.html';
            break;
        case 'teacher':
            $redirect = '../frontend/teacher_dashboard.html';
            break;
        case 'student':
            $redirect = '../frontend/student_dashboard.html';
            break;
        default:
            $redirect = '../frontend/login.html';
    }
    
    echo json_encode(['success' => true, 'redirect' => $redirect]);
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}
?>