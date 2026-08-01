<?php
// C:\Users\ABHINAV\.gemini\antigravity\scratch\worksync\views\dashboard_employee.php

require_once __DIR__ . '/../models/Task.php';

$employeeId = $user['id'];

// Get tasks assigned to this employee
$tasks = getTasksAssignedTo($employeeId);
$tasksCount = count($tasks);

// Get task stats
$taskStats = getTaskStats($employeeId, 'Employee');
$completedCount = $taskStats['Completed'] ?? 0;
$pendingCount = ($taskStats['Pending'] ?? 0) + ($taskStats['In Progress'] ?? 0) + ($taskStats['Under Review'] ?? 0);

// Filter tasks for upcoming deadlines (Pending/In Progress/Under Review and deadline within next 7 days)
$upcomingDeadlines = [];
$now = new DateTime();
foreach ($tasks as $t) {
    if ($t['status'] !== 'Completed' && $t['deadline']) {
        $deadlineDate = new DateTime($t['deadline']);
        $diff = $now->diff($deadlineDate);
        if ($deadlineDate >= $now->modify('-1 day') || $diff->days <= 7) {
            $upcomingDeadlines[] = $t;
        }
    }
}
$now = new DateTime();
?>

<div class="container-fluid p-0">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold m-0">Employee Dashboard</h2>
            <p class="text-secondary m-0">My tasks and assignment tracking portal</p>
        </div>
        <a href="/worksync/views/tasks.php" class="btn btn-indigo">
            <i class="bi bi-card-list me-2"></i> My Task List
        </a>
    </div>

    <!-- Stats Cards Grid -->
    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="card glass-card p-4 rounded-4 position-relative overflow-hidden">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-secondary fw-semibold mb-2">Assigned Tasks</h6>
                        <h2 class="fw-bold m-0 text-light"><?php echo $tasksCount; ?></h2>
                    </div>
                    <div class="bg-indigo-subtle p-3 rounded-3" style="background: rgba(16, 185, 129, 0.12); color: var(--primary-indigo);">
                        <i class="bi bi-journal-text fs-2"></i>
                    </div>
                </div>
                <div class="mt-3">
                    <a href="/worksync/views/tasks.php" class="text-indigo text-decoration-none fs-7" style="font-size: 0.85rem;">
                        View all tasks <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card glass-card p-4 rounded-4 position-relative overflow-hidden">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-secondary fw-semibold mb-2">Pending Work</h6>
                        <h2 class="fw-bold m-0 text-light"><?php echo $pendingCount; ?></h2>
                    </div>
                    <div class="bg-warning-subtle p-3 rounded-3" style="background: rgba(245, 158, 11, 0.12); color: var(--status-pending);">
                        <i class="bi bi-clock-history fs-2"></i>
                    </div>
                </div>
                <div class="mt-3">
                    <a href="/worksync/views/tasks.php" class="text-indigo text-decoration-none fs-7" style="font-size: 0.85rem;">
                        View pending tasks <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card glass-card p-4 rounded-4 position-relative overflow-hidden">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-secondary fw-semibold mb-2">Completed Tasks</h6>
                        <h2 class="fw-bold m-0 text-light"><?php echo $completedCount; ?></h2>
                    </div>
                    <div class="bg-success-subtle p-3 rounded-3" style="background: rgba(16, 185, 129, 0.12); color: var(--status-completed);">
                        <i class="bi bi-check-circle-fill fs-2"></i>
                    </div>
                </div>
                <div class="mt-3">
                    <a href="/worksync/views/tasks.php" class="text-indigo text-decoration-none fs-7" style="font-size: 0.85rem;">
                        View completed list <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <!-- Upcoming Deadlines Card -->
        <div class="col-md-5">
            <div class="card glass-card p-4 rounded-4 h-100">
                <h5 class="fw-bold mb-4"><i class="bi bi-calendar-event-fill text-danger me-2"></i>Upcoming Deadlines</h5>
                
                <?php if (empty($upcomingDeadlines)): ?>
                    <div class="text-center py-5 text-secondary">
                        <i class="bi bi-calendar-check fs-2 text-muted mb-2 d-block"></i>
                        <p class="mb-0">No urgent deadlines approaching.</p>
                    </div>
                <?php else: ?>
                    <ul class="list-group list-group-flush bg-transparent">
                        <?php foreach (array_slice($upcomingDeadlines, 0, 5) as $ut): 
                            $deadline = new DateTime($ut['deadline']);
                            $daysLeft = $now->diff($deadline)->days;
                            $daysText = ($deadline < $now) ? 'Overdue!' : ($daysLeft == 0 ? 'Due Today' : "{$daysLeft} days left");
                            $badgeColor = ($deadline < $now || $daysLeft <= 1) ? 'bg-danger' : ($daysLeft <= 3 ? 'bg-warning' : 'bg-secondary');
                        ?>
                            <li class="list-group-item bg-transparent text-light border-secondary px-0 py-3 d-flex justify-content-between align-items-center">
                                <div class="text-truncate me-2" style="max-width: 65%;">
                                    <div class="fw-semibold text-truncate"><?php echo htmlspecialchars($ut['title']); ?></div>
                                    <small class="text-secondary"><?php echo htmlspecialchars($ut['project_name']); ?></small>
                                </div>
                                <span class="badge <?php echo $badgeColor; ?> rounded-pill px-2 py-1 fs-8">
                                    <?php echo $daysText; ?>
                                </span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>
        </div>

        <!-- Assigned Tasks Preview Card -->
        <div class="col-md-7">
            <div class="card glass-card p-4 rounded-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="fw-bold m-0"><i class="bi bi-check2-square text-indigo me-2"></i>My Tasks</h5>
                    <a href="/worksync/views/tasks.php" class="text-indigo text-decoration-none fw-semibold">View All</a>
                </div>
                
                <?php if (empty($tasks)): ?>
                    <div class="text-center py-5 text-secondary">
                        <i class="bi bi-clipboard-x fs-1 text-muted mb-3 d-block"></i>
                        <p class="lead mb-0">No tasks currently assigned to you.</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-custom mb-0">
                            <thead>
                                <tr>
                                    <th>Task</th>
                                    <th>Priority</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach (array_slice($tasks, 0, 4) as $t): ?>
                                    <tr>
                                        <td>
                                            <div class="fw-semibold text-light text-truncate" style="max-width: 180px;"><?php echo htmlspecialchars($t['title']); ?></div>
                                            <small class="text-secondary"><?php echo htmlspecialchars($t['project_name']); ?></small>
                                        </td>
                                        <td>
                                            <span class="priority-badge priority-<?php echo strtolower($t['priority']); ?>">
                                                <?php echo $t['priority']; ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?php 
                                            $statusClass = strtolower(str_replace(' ', '_', $t['status']));
                                            ?>
                                            <span class="status-badge status-<?php echo $statusClass; ?>">
                                                <?php echo $t['status']; ?>
                                            </span>
                                        </td>
                                        <td>
                                            <a href="/worksync/views/tasks.php?id=<?php echo $t['id']; ?>" class="btn btn-outline-custom btn-sm py-1 px-2">
                                                <i class="bi bi-eye"></i> View
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
