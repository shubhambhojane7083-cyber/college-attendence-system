<?php
include 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'] ?? '';
    
    // Validate email
    if (empty($email)) {
        echo json_encode(['success' => false, 'message' => 'Email is required']);
        exit;
    }
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['success' => false, 'message' => 'Please enter a valid email address']);
        exit;
    }
    
    // Check if email exists in any of the user tables
    $tables = ['admins', 'teachers', 'students'];
    $user_found = false;
    $user_table = '';
    $user_id = 0;
    
    foreach ($tables as $table) {
        $stmt = $conn->prepare("SELECT id FROM $table WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();
            $user_found = true;
            $user_table = $table;
            $user_id = $user['id'];
            break;
        }
        $stmt->close();
    }
    
    if (!$user_found) {
        // For security reasons, we don't reveal if email exists or not
        echo json_encode(['success' => true, 'message' => 'If your email exists in our system, a password reset link has been sent to your inbox.']);
        exit;
    }
    
    // Generate reset token (in a real application, you would store this in the database)
    $reset_token = bin2hex(random_bytes(32));
    $reset_link = "http://$_SERVER[HTTP_HOST]/frontend/reset_password.html?token=$reset_token";
    
    // In a real application, you would:
    // 1. Store the reset token in the database with an expiration time
    // 2. Send an email to the user with the reset link
    
    // For demo purposes, we'll just return the reset link
    echo json_encode([
        'success' => true, 
        'message' => 'Password reset link generated successfully',
        'reset_link' => $reset_link // This would normally be sent via email
    ]);
    
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}

$conn->close();
?>