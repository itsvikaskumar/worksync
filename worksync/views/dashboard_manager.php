<?php
// C:\Users\ABHINAV\.gemini\antigravity\scratch\worksync\views\dashboard_manager.php

require_once __DIR__ . '/../models/Project.php';
require_once __DIR__ . '/../models/Task.php';

$managerId = $user['id'];

// Get projects created by this manager
$projects = getProjectsCreatedBy($managerId);
$projectsCount = count($projects);

// Get task stats
$taskStats = getTaskStats($managerId, 'Manager');
$pendingCount = ($taskStats['Pending'] ?? 0) + ($taskStats['In Progress'] ?? 0) + ($taskStats['Under Review'] ?? 0);
$completedCount = $taskStats['Completed'] ?? 0;
?>

<div class="container-fluid p-0">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold m-0">Manager Dashboard</h2>
            <p class="text-secondary m-0">Project creation and team overview portal</p>
        </div>
        <a href="/worksync/views/projects.php" class="btn btn-indigo">
            <i class="bi bi-plus-circle me-2"></i> Create Project
        </a>
    </div>

    <!-- Stats Cards Grid -->
    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="card glass-card p-4 rounded-4 position-relative overflow-hidden">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-secondary fw-semibold mb-2">Created Projects</h6>
                        <h2 class="fw-bold m-0 text-light"><?php echo $projectsCount; ?></h2>
                    </div>
                    <div class="bg-indigo-subtle p-3 rounded-3" style="background: rgba(16, 185, 129, 0.12); color: var(--primary-indigo);">
                        <i class="bi bi-folder2-open fs-2"></i>
                    </div>
                </div>
                <div class="mt-3">
                    <a href="/worksync/views/projects.php" class="text-indigo text-decoration-none fs-7" style="font-size: 0.85rem;">
                        View project gallery <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card glass-card p-4 rounded-4 position-relative overflow-hidden">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-secondary fw-semibold mb-2">Pending Tasks</h6>
                        <h2 class="fw-bold m-0 text-light"><?php echo $pendingCount; ?></h2>
                    </div>
                    <div class="bg-warning-subtle p-3 rounded-3" style="background: rgba(245, 158, 11, 0.12); color: var(--status-pending);">
                        <i class="bi bi-hourglass-split fs-2"></i>
                    </div>
                </div>
                <div class="mt-3">
                    <a href="/worksync/views/tasks.php" class="text-indigo text-decoration-none fs-7" style="font-size: 0.85rem;">
                        Track work orders <i class="bi bi-arrow-right"></i>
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
                        <i class="bi bi-clipboard-check fs-2"></i>
                    </div>
                </div>
                <div class="mt-3">
                    <a href="/worksync/views/tasks.php" class="text-indigo text-decoration-none fs-7" style="font-size: 0.85rem;">
                        Review finished items <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Manager's Projects Section -->
    <div class="card glass-card p-4 rounded-4 mb-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 class="fw-bold m-0">Your Projects</h5>
            <a href="/worksync/views/projects.php" class="text-indigo text-decoration-none fw-semibold">Manage Projects</a>
        </div>
        
        <?php if (empty($projects)): ?>
            <div class="text-center py-5 text-secondary">
                <i class="bi bi-folder-plus fs-1 text-muted mb-3 d-block"></i>
                <p class="lead mb-3">You haven't created any projects yet.</p>
                <a href="/worksync/views/projects.php" class="btn btn-indigo btn-sm">Create First Project</a>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-custom">
                    <thead>
                        <tr>
                            <th>Project Name</th>
                            <th>Deadline</th>
                            <th>Status</th>
                            <th>Members</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach (array_slice($projects, 0, 5) as $p): 
                            $members = getProjectMembersDetails($p['id']);
                        ?>
                            <tr>
                                <td>
                                    <div class="fw-semibold text-light"><?php echo htmlspecialchars($p['name']); ?></div>
                                    <small class="text-secondary d-block text-truncate" style="max-width: 250px;"><?php echo htmlspecialchars($p['description']); ?></small>
                                </td>
                                <td>
                                    <?php echo $p['deadline'] ? date('M d, Y', strtotime($p['deadline'])) : '<span class="text-muted">No deadline</span>'; ?>
                                </td>
                                <td>
                                    <?php 
                                    $statusClass = strtolower(str_replace(' ', '_', $p['status']));
                                    ?>
                                    <span class="status-badge status-<?php echo $statusClass; ?>">
                                        <?php echo $p['status']; ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-secondary rounded-pill px-2 py-1">
                                        <i class="bi bi-people-fill me-1"></i> <?php echo count($members); ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="/worksync/views/projects.php?id=<?php echo $p['id']; ?>" class="btn btn-outline-custom btn-sm py-1 px-2">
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
