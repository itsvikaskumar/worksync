<?php
// C:\Users\ABHINAV\.gemini\antigravity\scratch\worksync\views\dashboard_teamlead.php

require_once __DIR__ . '/../models/Project.php';
require_once __DIR__ . '/../models/Task.php';

$leadId = $user['id'];

// Get projects where lead is member
$projects = getProjectsByUserMember($leadId);

// Get team tasks
$tasks = getTasksForTeamLeadProjects($leadId);
$tasksCount = count($tasks);

// Get task stats
$taskStats = getTaskStats($leadId, 'Team Lead');
$reviewCount = $taskStats['Under Review'] ?? 0;
$completedCount = $taskStats['Completed'] ?? 0;
?>

<div class="container-fluid p-0">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold m-0">Team Lead Dashboard</h2>
            <p class="text-secondary m-0">Team tasks tracking and task review portal</p>
        </div>
        <a href="/worksync/views/tasks.php" class="btn btn-indigo">
            <i class="bi bi-list-task me-2"></i> View Task Board
        </a>
    </div>

    <!-- Stats Cards Grid -->
    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="card glass-card p-4 rounded-4 position-relative overflow-hidden">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-secondary fw-semibold mb-2">Team Tasks</h6>
                        <h2 class="fw-bold m-0 text-light"><?php echo $tasksCount; ?></h2>
                    </div>
                    <div class="bg-indigo-subtle p-3 rounded-3" style="background: rgba(16, 185, 129, 0.12); color: var(--primary-indigo);">
                        <i class="bi bi-list-check fs-2"></i>
                    </div>
                </div>
                <div class="mt-3">
                    <a href="/worksync/views/tasks.php" class="text-indigo text-decoration-none fs-7" style="font-size: 0.85rem;">
                        View all team tasks <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card glass-card p-4 rounded-4 position-relative overflow-hidden">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-secondary fw-semibold mb-2">Under Review</h6>
                        <h2 class="fw-bold m-0 text-light"><?php echo $reviewCount; ?></h2>
                    </div>
                    <div class="bg-warning-subtle p-3 rounded-3" style="background: rgba(20, 184, 166, 0.12); color: var(--status-under-review);">
                        <i class="bi bi-eye-fill fs-2"></i>
                    </div>
                </div>
                <div class="mt-3">
                    <a href="/worksync/views/tasks.php" class="text-indigo text-decoration-none fs-7" style="font-size: 0.85rem;">
                        Review completed tasks <i class="bi bi-arrow-right"></i>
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
                        <i class="bi bi-check-circle fs-2"></i>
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

    <!-- Team Tasks Preview -->
    <div class="card glass-card p-4 rounded-4 mb-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 class="fw-bold m-0">Recent Team Tasks</h5>
            <a href="/worksync/views/tasks.php" class="text-indigo text-decoration-none fw-semibold">View Board</a>
        </div>
        
        <?php if (empty($tasks)): ?>
            <div class="text-center py-5 text-secondary">
                <i class="bi bi-card-checklist fs-1 text-muted mb-3 d-block"></i>
                <p class="lead mb-0">No team tasks recorded for your projects.</p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-custom">
                    <thead>
                        <tr>
                            <th>Task</th>
                            <th>Project</th>
                            <th>Assignee</th>
                            <th>Priority</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach (array_slice($tasks, 0, 5) as $t): ?>
                            <tr>
                                <td>
                                    <div class="fw-semibold text-light"><?php echo htmlspecialchars($t['title']); ?></div>
                                    <small class="text-secondary d-block text-truncate" style="max-width: 250px;"><?php echo htmlspecialchars($t['description']); ?></small>
                                </td>
                                <td><?php echo htmlspecialchars($t['project_name']); ?></td>
                                <td>
                                    <?php echo $t['assignee_name'] ? htmlspecialchars($t['assignee_name']) : '<span class="text-muted">Unassigned</span>'; ?>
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
