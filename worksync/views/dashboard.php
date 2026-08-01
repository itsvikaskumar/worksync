<?php
// C:\Users\ABHINAV\.gemini\antigravity\scratch\worksync\views\dashboard.php

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/rbac.php';

// Enforce login
if (!isLoggedIn()) {
    header("Location: /worksync/views/login.php");
    exit;
}

$user = getCurrentUser();

include_once __DIR__ . '/../includes/header.php';

// Choose sub-dashboard based on role
switch ($user['role']) {
    case 'Admin':
        include_once __DIR__ . '/dashboard_admin.php';
        break;
    case 'Manager':
        include_once __DIR__ . '/dashboard_manager.php';
        break;
    case 'Team Lead':
        include_once __DIR__ . '/dashboard_teamlead.php';
        break;
    case 'Employee':
    default:
        include_once __DIR__ . '/dashboard_employee.php';
        break;
}

include_once __DIR__ . '/../includes/footer.php';
?>
