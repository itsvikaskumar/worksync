<?php
// C:\Users\ABHINAV\.gemini\antigravity\scratch\worksync\models\User.php

require_once __DIR__ . '/../config/db.php';

function getAllUsers() {
    global $pdo;
    try {
        $stmt = $pdo->query("SELECT id, name, email, role, phone, created_at FROM users ORDER BY role, name");
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        return [];
    }
}

function getUserById($id) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("SELECT id, name, email, role, phone, created_at FROM users WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    } catch (PDOException $e) {
        return null;
    }
}

function createUser($name, $email, $password, $role, $phone) {
    global $pdo;
    try {
        $hashed = password_hash($password, PASSWORD_BCRYPT);
        $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role, phone) VALUES (:name, :email, :password, :role, :phone)");
        return $stmt->execute([
            ':name' => $name,
            ':email' => $email,
            ':password' => $hashed,
            ':role' => $role,
            ':phone' => $phone
        ]);
    } catch (PDOException $e) {
        return false;
    }
}

function updateUserRole($id, $role) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("UPDATE users SET role = :role WHERE id = :id");
        return $stmt->execute([
            ':id' => $id,
            ':role' => $role
        ]);
    } catch (PDOException $e) {
        return false;
    }
}

function deleteUser($id) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("DELETE FROM users WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    } catch (PDOException $e) {
        return false;
    }
}

function getUsersByRole($role) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("SELECT id, name, email, phone FROM users WHERE role = :role ORDER BY name");
        $stmt->execute([':role' => $role]);
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        return [];
    }
}

function updateUserProfile($id, $name, $email, $phone, $newPassword = null) {
    global $pdo;
    try {
        if ($newPassword) {
            $hashed = password_hash($newPassword, PASSWORD_BCRYPT);
            $stmt = $pdo->prepare("UPDATE users SET name = :name, email = :email, phone = :phone, password = :password WHERE id = :id");
            return $stmt->execute([
                ':id' => $id,
                ':name' => $name,
                ':email' => $email,
                ':phone' => $phone,
                ':password' => $hashed
            ]);
        } else {
            $stmt = $pdo->prepare("UPDATE users SET name = :name, email = :email, phone = :phone WHERE id = :id");
            return $stmt->execute([
                ':id' => $id,
                ':name' => $name,
                ':email' => $email,
                ':phone' => $phone
            ]);
        }
    } catch (PDOException $e) {
        return false;
    }
}

function getSystemStats() {
    global $pdo;
    try {
        $users = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
        $projects = $pdo->query("SELECT COUNT(*) FROM projects")->fetchColumn();
        $tasks = $pdo->query("SELECT COUNT(*) FROM tasks")->fetchColumn();
        return [
            'total_users' => $users,
            'total_projects' => $projects,
            'total_tasks' => $tasks
        ];
    } catch (PDOException $e) {
        return ['total_users' => 0, 'total_projects' => 0, 'total_tasks' => 0];
    }
}
?>
