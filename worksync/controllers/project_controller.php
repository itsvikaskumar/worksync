<?php
// C:\Users\ABHINAV\.gemini\antigravity\scratch\worksync\controllers\project_controller.php

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/rbac.php';
require_once __DIR__ . '/../models/Project.php';
require_once __DIR__ . '/../includes/notifications.php';

// Enforce login
if (!isLoggedIn()) {
    header("Location: /worksync/views/login.php");
    exit;
}

$action = $_GET['action'] ?? '';
$user = getCurrentUser();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Create Project
    if ($action === 'create') {
        requireRole(['Admin', 'Manager']);
        
        $name = trim($_POST['name'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $deadline = $_POST['deadline'] ?? '';
        $status = $_POST['status'] ?? 'Active';

        if (empty($name)) {
            $_SESSION['error'] = "Project name is required.";
            header("Location: /worksync/views/projects.php");
            exit;
        }

        $projectId = createProject($name, $description, $deadline, $status, $user['id']);
        if ($projectId) {
            // Auto add the creator as a member of the project
            addProjectMember($projectId, $user['id']);
            
            // Notify manager/creator
            createNotification($user['id'], "Project '{$name}' created successfully.");
            $_SESSION['success'] = "Project created successfully!";
        } else {
            $_SESSION['error'] = "Failed to create project.";
        }
        header("Location: /worksync/views/projects.php");
        exit;
    }

    // Update Project
    if ($action === 'update') {
        requireRole(['Admin', 'Manager']);
        
        $projectId = (int)($_POST['project_id'] ?? 0);
        $name = trim($_POST['name'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $deadline = $_POST['deadline'] ?? '';
        $status = $_POST['status'] ?? 'Active';

        if (empty($name) || !$projectId) {
            $_SESSION['error'] = "Project name and ID are required.";
            header("Location: /worksync/views/projects.php");
            exit;
        }

        $project = getProjectById($projectId);
        if (!$project) {
            $_SESSION['error'] = "Project not found.";
            header("Location: /worksync/views/projects.php");
            exit;
        }

        if ($user['role'] !== 'Admin' && $project['created_by'] != $user['id']) {
            $_SESSION['error'] = "You are not authorized to update this project.";
            header("Location: /worksync/views/projects.php");
            exit;
        }

        if (updateProject($projectId, $name, $description, $deadline, $status)) {
            $_SESSION['success'] = "Project updated successfully!";
        } else {
            $_SESSION['error'] = "Failed to update project.";
        }
        header("Location: /worksync/views/projects.php?id=" . $projectId);
        exit;
    }

    // Add Member to Project
    if ($action === 'add_member') {
        requireRole(['Admin', 'Manager']);
        
        $projectId = (int)($_POST['project_id'] ?? 0);
        $memberId = (int)($_POST['member_id'] ?? 0);

        if (!$projectId || !$memberId) {
            $_SESSION['error'] = "Project ID and Member ID are required.";
            header("Location: /worksync/views/projects.php");
            exit;
        }

        $project = getProjectById($projectId);
        if (!$project) {
            $_SESSION['error'] = "Project not found.";
            header("Location: /worksync/views/projects.php");
            exit;
        }

        if ($user['role'] !== 'Admin' && $project['created_by'] != $user['id']) {
            $_SESSION['error'] = "You are not authorized to manage members of this project.";
            header("Location: /worksync/views/projects.php");
            exit;
        }

        if (addProjectMember($projectId, $memberId)) {
            createNotification($memberId, "You have been added to project '{$project['name']}'.");
            $_SESSION['success'] = "Member added to project successfully!";
        } else {
            $_SESSION['error'] = "Failed to add member to project.";
        }
        header("Location: /worksync/views/projects.php?id=" . $projectId);
        exit;
    }

    // Remove Member from Project
    if ($action === 'remove_member') {
        requireRole(['Admin', 'Manager']);
        
        $projectId = (int)($_POST['project_id'] ?? 0);
        $memberId = (int)($_POST['member_id'] ?? 0);

        if (!$projectId || !$memberId) {
            $_SESSION['error'] = "Project ID and Member ID are required.";
            header("Location: /worksync/views/projects.php");
            exit;
        }

        $project = getProjectById($projectId);
        if (!$project) {
            $_SESSION['error'] = "Project not found.";
            header("Location: /worksync/views/projects.php");
            exit;
        }

        if ($user['role'] !== 'Admin' && $project['created_by'] != $user['id']) {
            $_SESSION['error'] = "You are not authorized to manage members of this project.";
            header("Location: /worksync/views/projects.php");
            exit;
        }

        if (removeProjectMember($projectId, $memberId)) {
            createNotification($memberId, "You have been removed from project '{$project['name']}'.");
            $_SESSION['success'] = "Member removed from project successfully!";
        } else {
            $_SESSION['error'] = "Failed to remove member.";
        }
        header("Location: /worksync/views/projects.php?id=" . $projectId);
        exit;
    }
}

// Delete Project
if ($action === 'delete') {
    requireRole(['Admin', 'Manager']);
    
    $projectId = (int)($_GET['id'] ?? 0);
    if (!$projectId) {
        $_SESSION['error'] = "Project ID is required.";
        header("Location: /worksync/views/projects.php");
        exit;
    }

    $project = getProjectById($projectId);
    if (!$project) {
        $_SESSION['error'] = "Project not found.";
        header("Location: /worksync/views/projects.php");
        exit;
    }

    if ($user['role'] !== 'Admin' && $project['created_by'] != $user['id']) {
        $_SESSION['error'] = "You are not authorized to delete this project.";
        header("Location: /worksync/views/projects.php");
        exit;
    }

    if (deleteProject($projectId)) {
        $_SESSION['success'] = "Project deleted successfully!";
    } else {
        $_SESSION['error'] = "Failed to delete project.";
    }
    header("Location: /worksync/views/projects.php");
    exit;
}

header("Location: /worksync/views/projects.php");
exit;
?>
