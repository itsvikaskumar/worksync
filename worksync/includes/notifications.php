<?php
// C:\Users\ABHINAV\.gemini\antigravity\scratch\worksync\includes\notifications.php

require_once __DIR__ . '/../config/db.php';

/**
 * Create a new notification for a user.
 * @param int $userId Target user ID
 * @param string $message Notification message
 * @return bool
 */
function createNotification($userId, $message) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("INSERT INTO notifications (user_id, message, is_read) VALUES (:user_id, :message, 0)");
        return $stmt->execute([
            ':user_id' => $userId,
            ':message' => $message
        ]);
    } catch (PDOException $e) {
        return false;
    }
}

/**
 * Fetch unread notifications for a user.
 * @param int $userId
 * @return array
 */
function getUnreadNotifications($userId) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("SELECT * FROM notifications WHERE user_id = :user_id AND is_read = 0 ORDER BY created_at DESC");
        $stmt->execute([':user_id' => $userId]);
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        return [];
    }
}

/**
 * Fetch all notifications for a user.
 * @param int $userId
 * @param int $limit
 * @return array
 */
function getAllNotifications($userId, $limit = 50) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("SELECT * FROM notifications WHERE user_id = :user_id ORDER BY created_at DESC LIMIT :limit");
        $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        return [];
    }
}

/**
 * Mark a single notification as read.
 */
function markNotificationAsRead($notificationId, $userId) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("UPDATE notifications SET is_read = 1 WHERE id = :id AND user_id = :user_id");
        return $stmt->execute([
            ':id' => $notificationId,
            ':user_id' => $userId
        ]);
    } catch (PDOException $e) {
        return false;
    }
}

/**
 * Mark all notifications as read for a user.
 */
function markAllNotificationsAsRead($userId) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("UPDATE notifications SET is_read = 1 WHERE user_id = :user_id");
        return $stmt->execute([':user_id' => $userId]);
    } catch (PDOException $e) {
        return false;
    }
}

/**
 * Auto check for upcoming deadlines and notify.
 * Typically runs on user login or dashboard load.
 */
function checkUpcomingDeadlines($userId) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("
            SELECT t.id, t.title, t.deadline 
            FROM tasks t
            WHERE t.assigned_to = :user_id 
              AND t.status != 'Completed'
              AND t.deadline IS NOT NULL
              AND t.deadline <= DATE_ADD(CURDATE(), INTERVAL 2 DAY)
              AND t.deadline >= CURDATE()
        ");
        $stmt->execute([':user_id' => $userId]);
        $tasks = $stmt->fetchAll();

        foreach ($tasks as $task) {
            $msg = "Upcoming Deadline: Task '" . $task['title'] . "' is due on " . $task['deadline'] . ".";
            $checkStmt = $pdo->prepare("SELECT id FROM notifications WHERE user_id = :user_id AND message = :msg AND created_at >= DATE_SUB(NOW(), INTERVAL 1 DAY)");
            $checkStmt->execute([':user_id' => $userId, ':msg' => $msg]);
            if (!$checkStmt->fetch()) {
                createNotification($userId, $msg);
            }
        }
    } catch (PDOException $e) {
        // Fail silently
    }
}
?>
