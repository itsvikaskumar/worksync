<?php
// C:\Users\ABHINAV\.gemini\antigravity\scratch\worksync\includes\rbac.php

require_once __DIR__ . '/auth.php';

/**
 * Check if the logged-in user has any of the specified roles.
 * @param array|string $allowedRoles Single role string or array of role strings.
 * @return bool
 */
function hasRole($allowedRoles) {
    if (!isLoggedIn()) {
        return false;
    }
    
    $userRole = $_SESSION['user_role'] ?? '';
    
    // Admin has full access to everything
    if ($userRole === 'Admin') {
        return true;
    }

    if (is_array($allowedRoles)) {
        return in_array($userRole, $allowedRoles);
    }
    
    return $userRole === $allowedRoles;
}

/**
 * Enforce role protection. Redirects or shows error page if user is not authorized.
 * @param array|string $allowedRoles Single role string or array of role strings.
 */
function requireRole($allowedRoles) {
    if (!isLoggedIn()) {
        header("Location: /worksync/views/login.php");
        exit;
    }

    if (!hasRole($allowedRoles)) {
        // HTTP 403 Forbidden
        http_response_code(403);
        include_once __DIR__ . '/../includes/header.php';
        echo '<div class="container mt-5 pt-5 text-center">';
        echo '<div class="alert alert-danger glass-card p-5" role="alert">';
        echo '<h1 class="display-1 text-danger"><i class="bi bi-shield-lock-fill"></i> 403</h1>';
        echo '<h3 class="mb-4">Access Denied</h3>';
        echo '<p class="lead">You do not have permission to access this page.</p>';
        echo '<a href="/worksync/views/dashboard.php" class="btn btn-indigo mt-3"><i class="bi bi-house-door-fill"></i> Go to Dashboard</a>';
        echo '</div>';
        echo '</div>';
        include_once __DIR__ . '/../includes/footer.php';
        exit;
    }
}

/**
 * Check if a user is part of a project
 */
function isProjectMember($projectId, $userId) {
    global $pdo;
    
    // Admin has full access
    if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'Admin') {
        return true;
    }
    
    // Check if user is the creator of the project
    $stmt = $pdo->prepare("SELECT created_by FROM projects WHERE id = :project_id");
    $stmt->execute([':project_id' => $projectId]);
    $project = $stmt->fetch();
    if ($project && $project['created_by'] == $userId) {
        return true;
    }
    
    // Check members list
    $stmt = $pdo->prepare("SELECT id FROM project_members WHERE project_id = :project_id AND user_id = :user_id");
    $stmt->execute([':project_id' => $projectId, ':user_id' => $userId]);
    return $stmt->fetch() !== false;
}
?>
