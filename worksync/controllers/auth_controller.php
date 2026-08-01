<?php
// C:\Users\ABHINAV\.gemini\antigravity\scratch\worksync\controllers\auth_controller.php

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/notifications.php';

$action = $_GET['action'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($action === 'login') {
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if (empty($email) || empty($password)) {
            $_SESSION['error'] = "Please fill in all fields.";
            header("Location: /worksync/views/login.php");
            exit;
        }

        if (login($email, $password)) {
            // Success - run automated deadline check on login
            checkUpcomingDeadlines($_SESSION['user_id']);
            header("Location: /worksync/views/dashboard.php");
            exit;
        } else {
            $_SESSION['error'] = "Invalid email or password.";
            header("Location: /worksync/views/login.php");
            exit;
        }
    }
    
    if ($action === 'register') {
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $phone = trim($_POST['phone'] ?? '');
        $role = $_POST['role'] ?? 'Employee';

        if (empty($name) || empty($email) || empty($password) || empty($phone)) {
            $_SESSION['error'] = "Please fill in all fields.";
            header("Location: /worksync/views/register.php");
            exit;
        }

        // Validate Indian phone format
        $cleanPhone = preg_replace('/[\s\-]/', '', $phone);
        if (!preg_match('/^(?:\+91)?[6-9]\d{9}$/', $cleanPhone)) {
            $_SESSION['error'] = "Invalid phone number. Must be a valid Indian mobile number starting with 6, 7, 8, or 9.";
            header("Location: /worksync/views/register.php");
            exit;
        }

        // Validate password strength: min 12 chars, upper, lower, digit, symbol
        if (strlen($password) < 12 || 
            !preg_match('/[A-Z]/', $password) || 
            !preg_match('/[a-z]/', $password) || 
            !preg_match('/[0-9]/', $password) || 
            !preg_match('/[^A-Za-z0-9]/', $password)) {
            $_SESSION['error'] = "Password must be at least 12 characters and contain uppercase, lowercase, numbers, and special characters.";
            header("Location: /worksync/views/register.php");
            exit;
        }

        // Validate role input
        $validRoles = ['Admin', 'Manager', 'Team Lead', 'Employee'];
        if (!in_array($role, $validRoles)) {
            $_SESSION['error'] = "Invalid role selected.";
            header("Location: /worksync/views/register.php");
            exit;
        }

        $result = register($name, $email, $password, $role, $phone);
        if ($result === true) {
            $_SESSION['success'] = "Registration successful! You can now log in.";
            header("Location: /worksync/views/login.php");
            exit;
        } else {
            $_SESSION['error'] = $result;
            header("Location: /worksync/views/register.php");
            exit;
        }
    }
}

if ($action === 'logout') {
    logout();
    session_start();
    $_SESSION['success'] = "You have successfully logged out.";
    header("Location: /worksync/views/login.php");
    exit;
}

header("Location: /worksync/index.php");
exit;
?>
