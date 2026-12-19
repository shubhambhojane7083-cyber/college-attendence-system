<?php
include 'db_connect.php';
include 'session_check.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get form data
    $full_name = $_POST['fullName'] ?? '';
    $email = $_POST['email'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $current_password = $_POST['currentPassword'] ?? '';
    $new_password = $_POST['newPassword'] ?? '';
    $confirm_password = $_POST['confirmPassword'] ?? '';
    
    // Validate required fields
    if (empty($full_name) || empty($email) || empty($phone)) {
        echo json_encode(['success' => false, 'message' => 'Please fill in all required fields']);
        exit;
    }
    
    // Validate email format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['success' => false, 'message' => 'Please enter a valid email address']);
        exit;
    }
    
    // Determine which table to update based on user role
    switch ($role) {
        case 'admin':
            $table = 'admins';
            break;
        case 'teacher':
            $table = 'teachers';
            break;
        case 'student':
            $table = 'students';
            break;
        default:
            echo json_encode(['success' => false, 'message' => 'Invalid user role']);
            exit;
    }
    
    // Begin transaction
    $conn->begin_transaction();
    
    try {
        // If password change requested, validate current password
        if (!empty($new_password) || !empty($confirm_password)) {
            if (empty($current_password)) {
                echo json_encode(['success' => false, 'message' => 'Please enter your current password to change password']);
                exit;
            }
            
            if ($new_password !== $confirm_password) {
                echo json_encode(['success' => false, 'message' => 'New password and confirm password do not match']);
                exit;
            }
            
            // Verify current password
            $stmt = $conn->prepare("SELECT password FROM $table WHERE id = ?");
            $stmt->bind_param("i", $user_id);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($result->num_rows > 0) {
                $user = $result->fetch_assoc();
                if (!password_verify($current_password, $user['password'])) {
                    echo json_encode(['success' => false, 'message' => 'Current password is incorrect']);
                    exit;
                }
            } else {
                echo json_encode(['success' => false, 'message' => 'User not found']);
                exit;
            }
            
            $stmt->close();
            
            // Update user with new password
            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("UPDATE $table SET name = ?, email = ?, phone = ?, password = ? WHERE id = ?");
            $stmt->bind_param("ssssi", $full_name, $email, $phone, $hashed_password, $user_id);
        } else {
            // Update user without changing password
            $stmt = $conn->prepare("UPDATE $table SET name = ?, email = ?, phone = ? WHERE id = ?");
            $stmt->bind_param("sssi", $full_name, $email, $phone, $user_id);
        }
        
        $stmt->execute();
        $stmt->close();
        
        // Commit transaction
        $conn->commit();
        
        echo json_encode(['success' => true, 'message' => 'Profile updated successfully']);
    } catch (Exception $e) {
        // Rollback transaction on error
        $conn->rollback();
        echo json_encode(['success' => false, 'message' => 'Error updating profile: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}

$conn->close();
?>