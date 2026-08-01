<?php
// C:\Users\ABHINAV\.gemini\antigravity\scratch\worksync\views\dashboard_admin.php

require_once __DIR__ . '/../models/User.php';

// Fetch stats
$stats = getSystemStats();
$allUsers = getAllUsers();
?>

<div class="container-fluid p-0">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold m-0">Admin Dashboard</h2>
            <p class="text-secondary m-0">System administration and user management portal</p>
        </div>
        <a href="/worksync/views/users.php" class="btn btn-indigo">
            <i class="bi bi-people-fill me-2"></i> Manage Users
        </a>
    </div>

    <!-- Stats Cards Grid -->
    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="card glass-card p-4 rounded-4 position-relative overflow-hidden">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-secondary fw-semibold mb-2">Total Users</h6>
                        <h2 class="fw-bold m-0 text-light"><?php echo $stats['total_users']; ?></h2>
                    </div>
                    <div class="bg-indigo-subtle p-3 rounded-3" style="background: rgba(16, 185, 129, 0.12); color: var(--primary-indigo);">
                        <i class="bi bi-people fs-2"></i>
                    </div>
                </div>
                <div class="mt-3">
                    <a href="/worksync/views/users.php" class="text-indigo text-decoration-none fs-7" style="font-size: 0.85rem;">
                        View users directory <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card glass-card p-4 rounded-4 position-relative overflow-hidden">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-secondary fw-semibold mb-2">Total Projects</h6>
                        <h2 class="fw-bold m-0 text-light"><?php echo $stats['total_projects']; ?></h2>
                    </div>
                    <div class="bg-violet-subtle p-3 rounded-3" style="background: rgba(20, 184, 166, 0.12); color: var(--accent-violet);">
                        <i class="bi bi-folder2 fs-2"></i>
                    </div>
                </div>
                <div class="mt-3">
                    <a href="/worksync/views/projects.php" class="text-indigo text-decoration-none fs-7" style="font-size: 0.85rem;">
                        View all projects <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card glass-card p-4 rounded-4 position-relative overflow-hidden">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-secondary fw-semibold mb-2">Total Tasks</h6>
                        <h2 class="fw-bold m-0 text-light"><?php echo $stats['total_tasks']; ?></h2>
                    </div>
                    <div class="bg-success-subtle p-3 rounded-3" style="background: rgba(16, 185, 129, 0.12); color: var(--status-completed);">
                        <i class="bi bi-check2-square fs-2"></i>
                    </div>
                </div>
                <div class="mt-3">
                    <a href="/worksync/views/tasks.php" class="text-indigo text-decoration-none fs-7" style="font-size: 0.85rem;">
                        View task list <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Users Preview Section -->
    <div class="card glass-card p-4 rounded-4 mb-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 class="fw-bold m-0">Recent Users</h5>
            <a href="/worksync/views/users.php" class="text-indigo text-decoration-none fw-semibold">View All</a>
        </div>
        <div class="table-responsive">
            <table class="table table-custom">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Role</th>
                        <th>Created Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($allUsers)): ?>
                        <tr>
                            <td colspan="5" class="text-center text-secondary">No users registered yet.</td>
                        </tr>
                    <?php else: ?>
                        <?php 
                        $limitUsers = array_slice($allUsers, 0, 5);
                        foreach ($limitUsers as $u): 
                        ?>
                            <tr>
                                <td>
                                    <div class="fw-semibold"><?php echo htmlspecialchars($u['name']); ?></div>
                                </td>
                                <td><?php echo htmlspecialchars($u['email']); ?></td>
                                <td><?php echo htmlspecialchars($u['phone']); ?></td>
                                <td>
                                    <span class="badge bg-indigo-subtle text-indigo rounded-pill px-2 py-1" style="color: var(--primary-indigo); background: rgba(16, 185, 129, 0.12);">
                                        <?php echo htmlspecialchars($u['role']); ?>
                                    </span>
                                </td>
                                <td><?php echo date('M d, Y', strtotime($u['created_at'])); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
