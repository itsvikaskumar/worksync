<?php
// C:\Users\ABHINAV\.gemini\antigravity\scratch\worksync\models\Task.php

require_once __DIR__ . '/../config/db.php';

function createTask($title, $description, $projectId, $assignedBy, $assignedTo, $priority, $status, $deadline) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("
            INSERT INTO tasks (title, description, project_id, assigned_by, assigned_to, priority, status, deadline) 
            VALUES (:title, :description, :project_id, :assigned_by, :assigned_to, :priority, :status, :deadline)
        ");
        $stmt->execute([
            ':title' => $title,
            ':description' => $description,
            ':project_id' => $projectId,
            ':assigned_by' => $assignedBy,
            ':assigned_to' => empty($assignedTo) ? null : $assignedTo,
            ':priority' => $priority,
            ':status' => $status,
            ':deadline' => empty($deadline) ? null : $deadline
        ]);
        return $pdo->lastInsertId();
    } catch (PDOException $e) {
        return false;
    }
}

function updateTask($id, $title, $description, $assignedTo, $priority, $status, $deadline) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("
            UPDATE tasks 
            SET title = :title, description = :description, assigned_to = :assigned_to, 
                priority = :priority, status = :status, deadline = :deadline 
            WHERE id = :id
        ");
        return $stmt->execute([
            ':id' => $id,
            ':title' => $title,
            ':description' => $description,
            ':assigned_to' => empty($assignedTo) ? null : $assignedTo,
            ':priority' => $priority,
            ':status' => $status,
            ':deadline' => empty($deadline) ? null : $deadline
        ]);
    } catch (PDOException $e) {
        return false;
    }
}

function updateTaskStatus($id, $status) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("UPDATE tasks SET status = :status WHERE id = :id");
        return $stmt->execute([
            ':id' => $id,
            ':status' => $status
        ]);
    } catch (PDOException $e) {
        return false;
    }
}

function deleteTask($id) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("DELETE FROM tasks WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    } catch (PDOException $e) {
        return false;
    }
}

function getTaskById($id) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("
            SELECT t.*, p.name as project_name, p.status as project_status, 
                   u1.name as assigner_name, u2.name as assignee_name 
            FROM tasks t 
            INNER JOIN projects p ON t.project_id = p.id
            LEFT JOIN users u1 ON t.assigned_by = u1.id 
            LEFT JOIN users u2 ON t.assigned_to = u2.id 
            WHERE t.id = :id
        ");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    } catch (PDOException $e) {
        return null;
    }
}

function getTasksByProject($projectId) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("
            SELECT t.*, u1.name as assigner_name, u2.name as assignee_name 
            FROM tasks t 
            LEFT JOIN users u1 ON t.assigned_by = u1.id 
            LEFT JOIN users u2 ON t.assigned_to = u2.id 
            WHERE t.project_id = :project_id
            ORDER BY t.created_at DESC
        ");
        $stmt->execute([':project_id' => $projectId]);
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        return [];
    }
}

function getTasksAssignedTo($userId) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("
            SELECT t.*, p.name as project_name, u1.name as assigner_name 
            FROM tasks t 
            INNER JOIN projects p ON t.project_id = p.id
            LEFT JOIN users u1 ON t.assigned_by = u1.id 
            WHERE t.assigned_to = :assigned_to
            ORDER BY t.deadline ASC, t.priority DESC
        ");
        $stmt->execute([':assigned_to' => $userId]);
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        return [];
    }
}

function getTasksAssignedBy($userId) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("
            SELECT t.*, p.name as project_name, u2.name as assignee_name 
            FROM tasks t 
            INNER JOIN projects p ON t.project_id = p.id
            LEFT JOIN users u2 ON t.assigned_to = u2.id 
            WHERE t.assigned_by = :assigned_by
            ORDER BY t.created_at DESC
        ");
        $stmt->execute([':assigned_by' => $userId]);
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        return [];
    }
}

/**
 * For Team Leads: view tasks of projects they are members of.
 */
function getTasksForTeamLeadProjects($leadId) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("
            SELECT t.*, p.name as project_name, u1.name as assigner_name, u2.name as assignee_name 
            FROM tasks t
            INNER JOIN projects p ON t.project_id = p.id
            INNER JOIN project_members pm ON p.id = pm.project_id
            LEFT JOIN users u1 ON t.assigned_by = u1.id 
            LEFT JOIN users u2 ON t.assigned_to = u2.id 
            WHERE pm.user_id = :lead_id
            ORDER BY t.created_at DESC
        ");
        $stmt->execute([':lead_id' => $leadId]);
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        return [];
    }
}

/**
 * Get count of tasks in various states for dashboard widgets.
 */
function getTaskStats($userId = null, $role = null) {
    global $pdo;
    try {
        $stats = [
            'total' => 0,
            'Pending' => 0,
            'In Progress' => 0,
            'Under Review' => 0,
            'Completed' => 0
        ];
        
        if ($role === 'Employee') {
            $stmt = $pdo->prepare("SELECT status, COUNT(*) as count FROM tasks WHERE assigned_to = :user_id GROUP BY status");
            $stmt->execute([':user_id' => $userId]);
        } elseif ($role === 'Manager') {
            $stmt = $pdo->prepare("
                SELECT t.status, COUNT(*) as count 
                FROM tasks t
                INNER JOIN projects p ON t.project_id = p.id
                WHERE p.created_by = :user_id
                GROUP BY t.status
            ");
            $stmt->execute([':user_id' => $userId]);
        } elseif ($role === 'Team Lead') {
            $stmt = $pdo->prepare("
                SELECT t.status, COUNT(*) as count 
                FROM tasks t
                INNER JOIN projects p ON t.project_id = p.id
                INNER JOIN project_members pm ON p.id = pm.project_id
                WHERE pm.user_id = :user_id
                GROUP BY t.status
            ");
            $stmt->execute([':user_id' => $userId]);
        } else {
            $stmt = $pdo->query("SELECT status, COUNT(*) as count FROM tasks GROUP BY status");
        }
        
        $results = $stmt->fetchAll();
        foreach ($results as $row) {
            $stats[$row['status']] = (int)$row['count'];
            $stats['total'] += (int)$row['count'];
        }
        return $stats;
    } catch (PDOException $e) {
        return [];
    }
}
?>
