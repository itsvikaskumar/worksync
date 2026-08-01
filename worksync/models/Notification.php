<?php
// C:\Users\ABHINAV\.gemini\antigravity\scratch\worksync\models\Notification.php

require_once __DIR__ . '/../includes/notifications.php';

// Wrappers mapping to the include helper for controller consistency
function addNotification($userId, $message) {
    return createNotification($userId, $message);
}

function getUserNotifications($userId) {
    return getAllNotifications($userId);
}

function getUnreadUserNotifications($userId) {
    return getUnreadNotifications($userId);
}

function readNotification($notificationId, $userId) {
    return markNotificationAsRead($notificationId, $userId);
}

function readAllNotifications($userId) {
    return markAllNotificationsAsRead($userId);
}
?>
