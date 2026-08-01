<?php
// C:\Users\ABHINAV\.gemini\antigravity\scratch\worksync\views\notifications.php

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/rbac.php';
require_once __DIR__ . '/../models/Notification.php';

// Enforce login
if (!isLoggedIn()) {
    header("Location: /worksync/views/login.php");
    exit;
}

$user = getCurrentUser();

readAllNotifications($user['id']);

$notifications = getUserNotifications($user['id']);

include_once __DIR__ . '/../includes/header.php';
?>

<div class="container-fluid p-0">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold m-0">Notifications Feed</h2>
            <p class="text-secondary m-0">Stay updated on task activities and deadlines</p>
        </div>
    </div>

    <!-- Notifications List Card -->
    <div class="card glass-card p-4 rounded-4">
        <?php if (empty($notifications)): ?>
            <div class="text-center py-5 text-secondary">
                <i class="bi bi-bell-slash fs-1 text-muted mb-3 d-block"></i>
                <h5 class="fw-semibold">All Caught Up!</h5>
                <p class="mb-0">You have no system updates at this time.</p>
            </div>
        <?php else: ?>
            <div class="list-group list-group-flush bg-transparent">
                <?php foreach ($notifications as $n): ?>
                    <div class="notification-item <?php echo $n['is_read'] ? 'read' : 'unread'; ?> border-secondary py-3" style="border-bottom: 1px solid var(--border-color) !important;">
                        <div class="d-flex justify-content-between align-items-start">
                            <div class="d-flex gap-3 align-items-start">
                                <div class="bg-indigo-subtle p-2 rounded-circle mt-1" style="background: rgba(16, 185, 129, 0.1); color: var(--primary-indigo);">
                                    <i class="bi bi-bell-fill fs-6"></i>
                                </div>
                                <div>
                                    <p class="text-light m-0 fs-6"><?php echo htmlspecialchars($n['message']); ?></p>
                                    <small class="text-secondary" style="font-size: 0.8rem;"><?php echo date('M d, Y H:i', strtotime($n['created_at'])); ?></small>
                                </div>
                            </div>
                            
                            <?php if (!$n['is_read']): ?>
                                <span class="badge bg-indigo rounded-pill px-2 py-1 fs-9" style="font-size: 0.7rem; background-color: var(--primary-indigo) !important;">New</span>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php
include_once __DIR__ . '/../includes/footer.php';
?>
