<?php
// C:\Users\ABHINAV\.gemini\antigravity\scratch\worksync\models\Project.php

require_once __DIR__ . '/../config/db.php';

function createProject($name, $description, $deadline, $status, $createdBy) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("INSERT INTO projects (name, description, deadline, status, created_by) VALUES (:name, :description, :deadline, :status, :created_by)");
        $stmt->execute([
            ':name' => $name,
            ':description' => $description,
            ':deadline' => empty($deadline) ? null : $deadline,
            ':status' => $status,
            ':created_by' => $createdBy
        ]);
        return $pdo->lastInsertId();
    } catch (PDOException $e) {
        return false;
    }
}

function updateProject($id, $name, $description, $deadline, $status) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("UPDATE projects SET name = :name, description = :description, deadline = :deadline, status = :status WHERE id = :id");
        return $stmt->execute([
            ':id' => $id,
            ':name' => $name,
            ':description' => $description,
            ':deadline' => empty($deadline) ? null : $deadline,
            ':status' => $status
        ]);
    } catch (PDOException $e) {
        return false;
    }
}

function deleteProject($id) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("DELETE FROM projects WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    } catch (PDOException $e) {
        return false;
    }
}

function getProjectById($id) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("
            SELECT p.*, u.name as creator_name 
            FROM projects p 
            LEFT JOIN users u ON p.created_by = u.id 
            WHERE p.id = :id
        ");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    } catch (PDOException $e) {
        return null;
    }
}

function getAllProjects() {
    global $pdo;
    try {
        $stmt = $pdo->query("
            SELECT p.*, u.name as creator_name 
            FROM projects p 
            LEFT JOIN users u ON p.created_by = u.id 
            ORDER BY p.created_at DESC
        ");
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        return [];
    }
}

function getProjectsCreatedBy($managerId) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("
            SELECT p.*, u.name as creator_name 
            FROM projects p 
            LEFT JOIN users u ON p.created_by = u.id 
            WHERE p.created_by = :created_by 
            ORDER BY p.created_at DESC
        ");
        $stmt->execute([':created_by' => $managerId]);
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        return [];
    }
}

function getProjectsByUserMember($userId) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("
            SELECT p.*, u.name as creator_name 
            FROM projects p
            INNER JOIN project_members pm ON p.id = pm.project_id
            LEFT JOIN users u ON p.created_by = u.id
            WHERE pm.user_id = :user_id
            ORDER BY p.created_at DESC
        ");
        $stmt->execute([':user_id' => $userId]);
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        return [];
    }
}

/**
 * Add a member to a project.
 */
function addProjectMember($projectId, $userId) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("INSERT IGNORE INTO project_members (project_id, user_id) VALUES (:project_id, :user_id)");
        return $stmt->execute([
            ':project_id' => $projectId,
            ':user_id' => $userId
        ]);
    } catch (PDOException $e) {
        return false;
    }
}

/**
 * Remove a member from a project.
 */
function removeProjectMember($projectId, $userId) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("DELETE FROM project_members WHERE project_id = :project_id AND user_id = :user_id");
        return $stmt->execute([
            ':project_id' => $projectId,
            ':user_id' => $userId
        ]);
    } catch (PDOException $e) {
        return false;
    }
}

/**
 * Get IDs of users in a project.
 */
function getProjectMemberIds($projectId) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("SELECT user_id FROM project_members WHERE project_id = :project_id");
        $stmt->execute([':project_id' => $projectId]);
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    } catch (PDOException $e) {
        return [];
    }
}

/**
 * Get details of members in a project.
 */
function getProjectMembersDetails($projectId) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("
            SELECT u.id, u.name, u.email, u.role, u.phone 
            FROM users u
            INNER JOIN project_members pm ON u.id = pm.user_id
            WHERE pm.project_id = :project_id
            ORDER BY u.role, u.name
        ");
        $stmt->execute([':project_id' => $projectId]);
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        return [];
    }
}
?>
