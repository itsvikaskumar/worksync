<?php
// C:\Users\ABHINAV\.gemini\antigravity\scratch\worksync\includes\header.php

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/auth.php';

// Auto-seed check if DB is empty (Updated for WorkSync with Indian users and strong passwords)
try {
    $checkUserCount = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
    if ($checkUserCount == 0) {
        $schemaSql = @file_get_contents(__DIR__ . '/../database/schema.sql');
        if ($schemaSql) {
            $pdo->exec($schemaSql);
        }
        
        $adminPass = password_hash('Rahul@Sharma#Sync2026!', PASSWORD_BCRYPT);
        $managerPass = password_hash('Priya@Verma#Sync2026!', PASSWORD_BCRYPT);
        $leadPass = password_hash('Amit@Kumar#Sync2026!', PASSWORD_BCRYPT);
        $employeePass = password_hash('Neha@Singh#Sync2026!', PASSWORD_BCRYPT);
        
        $pdo->exec("
            INSERT INTO users (name, email, password, role, phone) VALUES 
            ('Rahul Sharma', 'rahul.sharma@example.com', '$adminPass', 'Admin', '+91 9876543210'),
            ('Priya Verma', 'priya.verma@example.com', '$managerPass', 'Manager', '+91 8765432109'),
            ('Amit Kumar', 'amit.kumar@example.com', '$leadPass', 'Team Lead', '+91 7654321098'),
            ('Neha Singh', 'neha.singh@example.com', '$employeePass', 'Employee', '+91 6543210987')
        ");
    }
} catch (PDOException $e) {
    try {
        $schemaSql = @file_get_contents(__DIR__ . '/../database/schema.sql');
        if ($schemaSql) {
            $pdo->exec($schemaSql);
            $adminPass = password_hash('Rahul@Sharma#Sync2026!', PASSWORD_BCRYPT);
            $managerPass = password_hash('Priya@Verma#Sync2026!', PASSWORD_BCRYPT);
            $leadPass = password_hash('Amit@Kumar#Sync2026!', PASSWORD_BCRYPT);
            $employeePass = password_hash('Neha@Singh#Sync2026!', PASSWORD_BCRYPT);
            
            $pdo->exec("
                INSERT INTO users (name, email, password, role, phone) VALUES 
                ('Rahul Sharma', 'rahul.sharma@example.com', '$adminPass', 'Admin', '+91 9876543210'),
                ('Priya Verma', 'priya.verma@example.com', '$managerPass', 'Manager', '+91 8765432109'),
                ('Amit Kumar', 'amit.kumar@example.com', '$leadPass', 'Team Lead', '+91 7654321098'),
                ('Neha Singh', 'neha.singh@example.com', '$employeePass', 'Employee', '+91 6543210987')
            ");
        }
    } catch (Exception $ex) {
        // Fail silently
    }
}

$currentUser = getCurrentUser();
$isLoggedIn = isLoggedIn();

// Fetch unread notifications count if logged in
$unreadNotificationsCount = 0;
if ($isLoggedIn) {
    try {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM notifications WHERE user_id = :user_id AND is_read = 0");
        $stmt->execute([':user_id' => $currentUser['id']]);
        $unreadNotificationsCount = $stmt->fetchColumn();
    } catch (PDOException $e) {
        $unreadNotificationsCount = 0;
    }
}

// Helper to check active navigation state
function isActivePage($pageName) {
    $currentPage = $_SERVER['PHP_SELF'];
    return (strpos($currentPage, $pageName) !== false) ? 'active' : '';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WorkSync - Premium Task Portal</title>
    
    <!-- Bootstrap 5 CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Custom Style Sheet -->
    <link rel="stylesheet" href="/worksync/assets/css/style.css">
</head>
<body>

<?php if ($isLoggedIn): ?>
<div class="wrapper">
    <!-- Sidebar -->
    <nav id="sidebar">
        <div class="sidebar-header">
            <div class="logo-text">
                <i class="bi bi-intersect text-indigo"></i>
                <span>WorkSync</span>
            </div>
        </div>

        <ul class="list-unstyled components">
            <li class="<?php echo isActivePage('dashboard.php'); ?>">
                <a href="/worksync/views/dashboard.php">
                    <i class="bi bi-grid-fill"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <li class="<?php echo isActivePage('projects.php'); ?>">
                <a href="/worksync/views/projects.php">
                    <i class="bi bi-folder-fill"></i>
                    <span>Projects</span>
                </a>
            </li>
            <li class="<?php echo isActivePage('tasks.php'); ?>">
                <a href="/worksync/views/tasks.php">
                    <i class="bi bi-check2-square"></i>
                    <span>Tasks</span>
                </a>
            </li>
            
            <?php if ($currentUser['role'] === 'Admin'): ?>
            <li class="<?php echo isActivePage('users.php'); ?>">
                <a href="/worksync/views/users.php">
                    <i class="bi bi-people-fill"></i>
                    <span>Users</span>
                </a>
            </li>
            <?php endif; ?>

            <li class="<?php echo isActivePage('notifications.php'); ?>">
                <a href="/worksync/views/notifications.php" class="d-flex justify-content-between align-items-center w-100">
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-bell-fill"></i>
                        <span>Notifications</span>
                    </div>
                    <?php if ($unreadNotificationsCount > 0): ?>
                        <span class="badge bg-danger rounded-pill"><?php echo $unreadNotificationsCount; ?></span>
                    <?php endif; ?>
                </a>
            </li>
            
            <li class="<?php echo isActivePage('profile.php'); ?>">
                <a href="/worksync/views/profile.php">
                    <i class="bi bi-person-circle"></i>
                    <span>Profile</span>
                </a>
            </li>

            <hr class="border-secondary mx-3">

            <li>
                <a href="/worksync/controllers/auth_controller.php?action=logout" class="text-danger">
                    <i class="bi bi-box-arrow-right"></i>
                    <span>Logout</span>
                </a>
            </li>
        </ul>
    </nav>

    <!-- Page Content -->
    <div id="content">
        <!-- Top Navbar -->
        <nav class="navbar navbar-expand-lg navbar-dark navbar-custom rounded-4 mb-4 glass-card px-4 py-3">
            <div class="container-fluid p-0">
                <button type="button" id="sidebarCollapse" class="btn btn-outline-custom p-2">
                    <i class="bi bi-list fs-4"></i>
                </button>

                <div class="ms-auto d-flex align-items-center gap-3">
                    <div class="text-end d-none d-md-block">
                        <div class="fw-semibold text-light"><?php echo htmlspecialchars($currentUser['name']); ?></div>
                        <span class="badge bg-indigo-subtle text-indigo rounded-pill px-2 py-1 fs-7" style="color: var(--primary-indigo); background: rgba(16, 185, 129, 0.15); font-size: 0.75rem;">
                            <?php echo $currentUser['role']; ?>
                        </span>
                    </div>
                    <a href="/worksync/views/profile.php" class="text-light">
                        <div class="rounded-circle bg-secondary border border-secondary d-flex align-items-center justify-content-center text-indigo" style="width: 42px; height: 42px; background: rgba(16, 185, 129, 0.1); border-color: rgba(16, 185, 129, 0.2) !important;">
                            <span class="fw-bold"><?php echo strtoupper(substr($currentUser['name'], 0, 1)); ?></span>
                        </div>
                    </a>
                </div>
            </div>
        </nav>
        
        <!-- Alerts block -->
        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show glass-card border-danger text-light px-4 py-3 mb-4 rounded-4" role="alert">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-exclamation-triangle-fill text-danger fs-5"></i>
                    <div><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show glass-card border-success text-light px-4 py-3 mb-4 rounded-4" role="alert">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-check-circle-fill text-success fs-5"></i>
                    <div><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>
<?php endif; ?>
