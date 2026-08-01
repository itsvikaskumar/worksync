<?php
// C:\Users\ABHINAV\.gemini\antigravity\scratch\worksync\models\Comment.php

require_once __DIR__ . '/../config/db.php';

function addComment($taskId, $userId, $comment) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("INSERT INTO comments (task_id, user_id, comment) VALUES (:task_id, :user_id, :comment)");
        return $stmt->execute([
            ':task_id' => $taskId,
            ':user_id' => $userId,
            ':comment' => trim($comment)
        ]);
    } catch (PDOException $e) {
        return false;
    }
}

function getCommentsByTask($taskId) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("
            SELECT c.*, u.name as user_name, u.role as user_role 
            FROM comments c 
            INNER JOIN users u ON c.user_id = u.id 
            WHERE c.task_id = :task_id 
            ORDER BY c.created_at ASC
        ");
        $stmt->execute([':task_id' => $taskId]);
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        return [];
    }
}
?>
