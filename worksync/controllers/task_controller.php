<?php
// C:\Users\ABHINAV\.gemini\antigravity\scratch\worksync\controllers\task_controller.php

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/rbac.php';
require_once __DIR__ . '/../models/Task.php';
require_once __DIR__ . '/../models/Project.php';
require_once __DIR__ . '/../models/Comment.php';
require_once __DIR__ . '/../includes/notifications.php';

// Enforce login
if (!isLoggedIn()) {
    header("Location: /worksync/views/login.php");
    exit;
}

$action = $_GET['action'] ?? '';
$user = getCurrentUser();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Create Task
    if ($action === 'create') {
        requireRole(['Admin', 'Manager']);
        
        $title = trim($_POST['title'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $projectId = (int)($_POST['project_id'] ?? 0);
        $assignedTo = (int)($_POST['assigned_to'] ?? 0);
        $priority = $_POST['priority'] ?? 'Medium';
        $status = $_POST['status'] ?? 'Pending';
        $deadline = $_POST['deadline'] ?? '';

        if (empty($title) || !$projectId) {
            $_SESSION['error'] = "Task title and project selection are required.";
            header("Location: /worksync/views/tasks.php");
            exit;
        }

        $project = getProjectById($projectId);
        if (!$project) {
            $_SESSION['error'] = "Project not found.";
            header("Location: /worksync/views/tasks.php");
            exit;
        }

        if ($user['role'] !== 'Admin' && $project['created_by'] != $user['id']) {
            $_SESSION['error'] = "You are not authorized to create tasks in this project.";
            header("Location: /worksync/views/tasks.php");
            exit;
        }

        // Validate assignee is member of project
        if ($assignedTo && !isProjectMember($projectId, $assignedTo)) {
            $_SESSION['error'] = "Assignee must be a member of the project.";
            header("Location: /worksync/views/tasks.php?project_id=" . $projectId);
            exit;
        }

        $taskId = createTask($title, $description, $projectId, $user['id'], $assignedTo, $priority, $status, $deadline);
        if ($taskId) {
            if ($assignedTo) {
                createNotification($assignedTo, "New Task Assigned: '{$title}' in project '{$project['name']}'.");
            }
            $_SESSION['success'] = "Task created successfully!";
        } else {
            $_SESSION['error'] = "Failed to create task.";
        }
        header("Location: /worksync/views/tasks.php?project_id=" . $projectId);
        exit;
    }

    // Update Task Details
    if ($action === 'update') {
        $taskId = (int)($_POST['task_id'] ?? 0);
        $title = trim($_POST['title'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $assignedTo = (int)($_POST['assigned_to'] ?? 0);
        $priority = $_POST['priority'] ?? 'Medium';
        $status = $_POST['status'] ?? 'Pending';
        $deadline = $_POST['deadline'] ?? '';

        if (!$taskId || empty($title)) {
            $_SESSION['error'] = "Task title and ID are required.";
            header("Location: /worksync/views/tasks.php");
            exit;
        }

        $task = getTaskById($taskId);
        if (!$task) {
            $_SESSION['error'] = "Task not found.";
            header("Location: /worksync/views/tasks.php");
            exit;
        }

        $project = getProjectById($task['project_id']);
        $hasUpdatePermission = false;

        if ($user['role'] === 'Admin') {
            $hasUpdatePermission = true;
        } elseif ($user['role'] === 'Manager' && $project['created_by'] == $user['id']) {
            $hasUpdatePermission = true;
        } elseif ($user['role'] === 'Team Lead' && isProjectMember($task['project_id'], $user['id'])) {
            $hasUpdatePermission = true;
        }

        if (!$hasUpdatePermission) {
            $_SESSION['error'] = "You are not authorized to update this task.";
            header("Location: /worksync/views/tasks.php?id=" . $taskId);
            exit;
        }

        if ($assignedTo && !isProjectMember($task['project_id'], $assignedTo)) {
            $_SESSION['error'] = "Assignee must be a member of the project.";
            header("Location: /worksync/views/tasks.php?id=" . $taskId);
            exit;
        }

        $oldAssignee = $task['assigned_to'];

        if (updateTask($taskId, $title, $description, $assignedTo, $priority, $status, $deadline)) {
            if ($assignedTo && $assignedTo != $oldAssignee) {
                createNotification($assignedTo, "New Task Assigned: '{$title}' in project '{$project['name']}'.");
            }
            $_SESSION['success'] = "Task updated successfully!";
        } else {
            $_SESSION['error'] = "Failed to update task.";
        }
        header("Location: /worksync/views/tasks.php?id=" . $taskId);
        exit;
    }

    // Update Status Only
    if ($action === 'update_status') {
        $taskId = (int)($_POST['task_id'] ?? 0);
        $status = $_POST['status'] ?? '';

        $validStatuses = ['Pending', 'In Progress', 'Under Review', 'Completed'];
        if (!$taskId || !in_array($status, $validStatuses)) {
            $_SESSION['error'] = "Invalid status request.";
            header("Location: /worksync/views/tasks.php");
            exit;
        }

        $task = getTaskById($taskId);
        if (!$task) {
            $_SESSION['error'] = "Task not found.";
            header("Location: /worksync/views/tasks.php");
            exit;
        }

        $canUpdateStatus = false;
        if ($user['role'] === 'Admin') {
            $canUpdateStatus = true;
        } elseif ($task['assigned_to'] == $user['id']) {
            $canUpdateStatus = true;
        } elseif (in_array($user['role'], ['Manager', 'Team Lead']) && isProjectMember($task['project_id'], $user['id'])) {
            $canUpdateStatus = true;
        }

        if (!$canUpdateStatus) {
            $_SESSION['error'] = "You are not authorized to update this task's status.";
            header("Location: /worksync/views/tasks.php?id=" . $taskId);
            exit;
        }

        if (updateTaskStatus($taskId, $status)) {
            if ($status === 'Completed') {
                if ($task['assigned_by'] && $task['assigned_by'] != $user['id']) {
                    createNotification($task['assigned_by'], "Task Completed: '{$task['title']}' has been marked as Completed by {$user['name']}.");
                }
            } else if ($status === 'Under Review') {
                if ($task['assigned_by'] && $task['assigned_by'] != $user['id']) {
                    createNotification($task['assigned_by'], "Task Under Review: '{$task['title']}' is ready for review.");
                }
            }
            $_SESSION['success'] = "Task status updated to {$status}!";
        } else {
            $_SESSION['error'] = "Failed to update status.";
        }
        header("Location: /worksync/views/tasks.php?id=" . $taskId);
        exit;
    }

    // Add Comment
    if ($action === 'add_comment') {
        $taskId = (int)($_POST['task_id'] ?? 0);
        $commentText = trim($_POST['comment'] ?? '');

        if (!$taskId || empty($commentText)) {
            $_SESSION['error'] = "Comment content cannot be empty.";
            header("Location: /worksync/views/tasks.php");
            exit;
        }

        $task = getTaskById($taskId);
        if (!$task) {
            $_SESSION['error'] = "Task not found.";
            header("Location: /worksync/views/tasks.php");
            exit;
        }

        if (!isProjectMember($task['project_id'], $user['id'])) {
            $_SESSION['error'] = "You are not authorized to comment on this task.";
            header("Location: /worksync/views/tasks.php");
            exit;
        }

        if (addComment($taskId, $user['id'], $commentText)) {
            if ($task['assigned_to'] && $task['assigned_to'] != $user['id']) {
                createNotification($task['assigned_to'], "New Comment on '{$task['title']}' by {$user['name']}.");
            }
            if ($task['assigned_by'] && $task['assigned_by'] != $user['id'] && $task['assigned_by'] != $task['assigned_to']) {
                createNotification($task['assigned_by'], "New Comment on '{$task['title']}' by {$user['name']}.");
            }
            $_SESSION['success'] = "Comment added successfully!";
        } else {
            $_SESSION['error'] = "Failed to add comment.";
        }
        header("Location: /worksync/views/tasks.php?id=" . $taskId);
        exit;
    }
}

// Delete Task (GET request)
if ($action === 'delete') {
    requireRole(['Admin', 'Manager']);
    
    $taskId = (int)$_GET['id'] ?? 0;
    if (!$taskId) {
        $_SESSION['error'] = "Task ID is required.";
        header("Location: /worksync/views/tasks.php");
        exit;
    }

    $task = getTaskById($taskId);
    if (!$task) {
        $_SESSION['error'] = "Task not found.";
        header("Location: /worksync/views/tasks.php");
        exit;
    }

    $project = getProjectById($task['project_id']);
    if ($user['role'] !== 'Admin' && $project['created_by'] != $user['id']) {
        $_SESSION['error'] = "You are not authorized to delete tasks from this project.";
        header("Location: /worksync/views/tasks.php?project_id=" . $task['project_id']);
        exit;
    }

    if (deleteTask($taskId)) {
        $_SESSION['success'] = "Task deleted successfully!";
    } else {
        $_SESSION['error'] = "Failed to delete task.";
    }
    header("Location: /worksync/views/tasks.php?project_id=" . $task['project_id']);
    exit;
}

header("Location: /worksync/views/tasks.php");
exit;
?>
