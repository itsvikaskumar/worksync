<?php
// C:\Users\ABHINAV\.gemini\antigravity\scratch\worksync\controllers\user_controller.php

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/rbac.php';
require_once __DIR__ . '/../models/User.php';

// Enforce login
if (!isLoggedIn()) {
    header("Location: /worksync/views/login.php");
    exit;
}

$action = $_GET['action'] ?? '';
$user = getCurrentUser();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Create User (Admin Only)
    if ($action === 'create') {
        requireRole('Admin');
        
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $phone = trim($_POST['phone'] ?? '');
        $role = $_POST['role'] ?? 'Employee';

        if (empty($name) || empty($email) || empty($password) || empty($phone)) {
            $_SESSION['error'] = "All fields are required.";
            header("Location: /worksync/views/users.php");
            exit;
        }

        // Validate Indian phone format
        $cleanPhone = preg_replace('/[\s\-]/', '', $phone);
        if (!preg_match('/^(?:\+91)?[6-9]\d{9}$/', $cleanPhone)) {
            $_SESSION['error'] = "Invalid phone number. Must be a valid Indian mobile number starting with 6, 7, 8, or 9.";
            header("Location: /worksync/views/users.php");
            exit;
        }

        // Validate password strength: min 12 chars, upper, lower, digit, symbol
        if (strlen($password) < 12 || 
            !preg_match('/[A-Z]/', $password) || 
            !preg_match('/[a-z]/', $password) || 
            !preg_match('/[0-9]/', $password) || 
            !preg_match('/[^A-Za-z0-9]/', $password)) {
            $_SESSION['error'] = "Password must be at least 12 characters and contain uppercase, lowercase, numbers, and special characters.";
            header("Location: /worksync/views/users.php");
            exit;
        }

        $validRoles = ['Admin', 'Manager', 'Team Lead', 'Employee'];
        if (!in_array($role, $validRoles)) {
            $_SESSION['error'] = "Invalid role.";
            header("Location: /worksync/views/users.php");
            exit;
        }

        if (createUser($name, $email, $password, $role, $phone)) {
            $_SESSION['success'] = "User '{$name}' created successfully!";
        } else {
            $_SESSION['error'] = "Failed to create user. Email may be already taken.";
        }
        header("Location: /worksync/views/users.php");
        exit;
    }

    // Update Role (Admin Only)
    if ($action === 'update_role') {
        requireRole('Admin');
        
        $targetUserId = (int)($_POST['user_id'] ?? 0);
        $role = $_POST['role'] ?? '';

        $validRoles = ['Admin', 'Manager', 'Team Lead', 'Employee'];
        if (!$targetUserId || !in_array($role, $validRoles)) {
            $_SESSION['error'] = "Invalid parameters for role update.";
            header("Location: /worksync/views/users.php");
            exit;
        }

        if ($targetUserId === $user['id']) {
            $_SESSION['error'] = "You cannot change your own role.";
            header("Location: /worksync/views/users.php");
            exit;
        }

        if (updateUserRole($targetUserId, $role)) {
            $_SESSION['success'] = "User role updated successfully!";
        } else {
            $_SESSION['error'] = "Failed to update user role.";
        }
        header("Location: /worksync/views/users.php");
        exit;
    }

    // Update Profile (Any logged in user)
    if ($action === 'update_profile') {
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        if (empty($name) || empty($email) || empty($phone)) {
            $_SESSION['error'] = "Name, Email, and Phone are required.";
            header("Location: /worksync/views/profile.php");
            exit;
        }

        // Validate Indian phone format
        $cleanPhone = preg_replace('/[\s\-]/', '', $phone);
        if (!preg_match('/^(?:\+91)?[6-9]\d{9}$/', $cleanPhone)) {
            $_SESSION['error'] = "Invalid phone number. Must be a valid Indian mobile number starting with 6, 7, 8, or 9.";
            header("Location: /worksync/views/profile.php");
            exit;
        }

        $newPassword = null;
        if (!empty($password)) {
            if ($password !== $confirmPassword) {
                $_SESSION['error'] = "Passwords do not match.";
                header("Location: /worksync/views/profile.php");
                exit;
            }
            if (strlen($password) < 12 || 
                !preg_match('/[A-Z]/', $password) || 
                !preg_match('/[a-z]/', $password) || 
                !preg_match('/[0-9]/', $password) || 
                !preg_match('/[^A-Za-z0-9]/', $password)) {
                $_SESSION['error'] = "New password must be at least 12 characters and contain uppercase, lowercase, numbers, and special characters.";
                header("Location: /worksync/views/profile.php");
                exit;
            }
            $newPassword = $password;
        }

        if (updateUserProfile($user['id'], $name, $email, $phone, $newPassword)) {
            $_SESSION['user_name'] = $name;
            $_SESSION['user_email'] = $email;
            $_SESSION['user_phone'] = $phone;
            $_SESSION['success'] = "Profile updated successfully!";
        } else {
            $_SESSION['error'] = "Failed to update profile. Email might be in use.";
        }
        header("Location: /worksync/views/profile.php");
        exit;
    }
}

// Delete User
if ($action === 'delete') {
    requireRole('Admin');
    
    $targetUserId = (int)($_GET['id'] ?? 0);
    
    if (!$targetUserId) {
        $_SESSION['error'] = "User ID is required.";
        header("Location: /worksync/views/users.php");
        exit;
    }

    if ($targetUserId === $user['id']) {
        $_SESSION['error'] = "You cannot delete your own admin account.";
        header("Location: /worksync/views/users.php");
        exit;
    }

    if (deleteUser($targetUserId)) {
        $_SESSION['success'] = "User deleted successfully.";
    } else {
        $_SESSION['error'] = "Failed to delete user.";
    }
    header("Location: /worksync/views/users.php");
    exit;
}

header("Location: /worksync/index.php");
exit;
?>
