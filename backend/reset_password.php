<?php
include 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $token = $_POST['token'] ?? '';
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    
    // Validate inputs
    if (empty($token)) {
        echo json_encode(['success' => false, 'message' => 'Invalid reset link']);
        exit;
    }
    
    if (empty($new_password) || empty($confirm_password)) {
        echo json_encode(['success' => false, 'message' => 'Please fill in all fields']);
        exit;
    }
    
    if ($new_password !== $confirm_password) {
        echo json_encode(['success' => false, 'message' => 'Passwords do not match']);
        exit;
    }
    
    if (strlen($new_password) < 6) {
        echo json_encode(['success' => false, 'message' => 'Password must be at least 6 characters long']);
        exit;
    }
    
    // In a real application, you would:
    // 1. Verify the token exists in the database and hasn't expired
    // 2. Get the user associated with this token
    // 3. Update the user's password
    // 4. Delete or invalidate the token
    
    // For demo purposes, we'll simulate the process
    // Normally you would query the database to find the user by token
    
    // Simulate token validation (in real app, query database)
    $valid_token = true; // This would be validated against database
    
    if (!$valid_token) {
        echo json_encode(['success' => false, 'message' => 'Invalid or expired reset link']);
        exit;
    }
    
    // Hash the new password
    $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
    
    // Simulate updating user password (in real app, update database)
    // For demo, we'll assume success
    
    echo json_encode([
        'success' => true, 
        'message' => 'Password reset successfully. You can now login with your new password.'
    ]);
    
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}

$conn->close();
?>