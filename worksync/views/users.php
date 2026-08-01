<?php
// C:\Users\ABHINAV\.gemini\antigravity\scratch\worksync\views\users.php

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/rbac.php';
require_once __DIR__ . '/../models/User.php';

// Enforce Admin access
requireRole('Admin');

$user = getCurrentUser();
$allUsers = getAllUsers();

include_once __DIR__ . '/../includes/header.php';
?>

<div class="container-fluid p-0">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold m-0">User Directory</h2>
            <p class="text-secondary m-0">Manage system roles, registrations and permissions</p>
        </div>
        <button class="btn btn-indigo" data-bs-toggle="modal" data-bs-target="#createUserModal">
            <i class="bi bi-person-plus-fill me-2"></i> Add User
        </button>
    </div>

    <!-- Users Directory Card -->
    <div class="card glass-card p-4 rounded-4">
        <div class="table-responsive">
            <table class="table table-custom mb-0">
                <thead>
                    <tr>
                        <th>User</th>
                        <th>Email Address</th>
                        <th>Mobile Number</th>
                        <th>System Role</th>
                        <th>Registered Date</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($allUsers as $u): ?>
                        <tr>
                            <td>
                                <div class="fw-semibold text-light"><?php echo htmlspecialchars($u['name']); ?></div>
                            </td>
                            <td><?php echo htmlspecialchars($u['email']); ?></td>
                            <td><?php echo htmlspecialchars($u['phone']); ?></td>
                            <td>
                                <span class="badge bg-indigo-subtle text-indigo rounded-pill px-3 py-1" style="color: var(--primary-indigo); background: rgba(16, 185, 129, 0.15);">
                                    <?php echo htmlspecialchars($u['role']); ?>
                                </span>
                            </td>
                            <td><?php echo date('M d, Y', strtotime($u['created_at'])); ?></td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-2">
                                    <?php if ($u['id'] !== $user['id']): ?>
                                        <form action="/worksync/controllers/user_controller.php?action=update_role" method="POST" class="m-0">
                                            <input type="hidden" name="user_id" value="<?php echo $u['id']; ?>">
                                            <select class="form-select form-control-custom py-1 fs-8" name="role" style="font-size: 0.8rem; padding-right: 25px;" onchange="this.form.submit()">
                                                <option value="" disabled selected>Alter role...</option>
                                                <option value="Admin" <?php echo $u['role'] === 'Admin' ? 'selected' : ''; ?>>Admin</option>
                                                <option value="Manager" <?php echo $u['role'] === 'Manager' ? 'selected' : ''; ?>>Manager</option>
                                                <option value="Team Lead" <?php echo $u['role'] === 'Team Lead' ? 'selected' : ''; ?>>Team Lead</option>
                                                <option value="Employee" <?php echo $u['role'] === 'Employee' ? 'selected' : ''; ?>>Employee</option>
                                            </select>
                                        </form>

                                        <a href="/worksync/controllers/user_controller.php?action=delete&id=<?php echo $u['id']; ?>" class="btn btn-outline-danger btn-sm py-1 px-2 btn-delete-confirm text-danger border-danger-subtle" style="background: rgba(239, 68, 68, 0.05);" data-confirm-message="Are you sure you want to delete user '<?php echo htmlspecialchars($u['name']); ?>'?">
                                            <i class="bi bi-trash-fill"></i>
                                        </a>
                                    <?php else: ?>
                                        <span class="text-muted fs-8 pe-3" style="font-size: 0.8rem;">Current Account</span>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Create User Modal -->
    <div class="modal fade" id="createUserModal" tabindex="-1" aria-labelledby="createUserModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content glass-card p-4 rounded-4" style="background-color: var(--bg-secondary); border: 1px solid var(--border-color);">
                <div class="modal-header border-0 p-0 mb-4">
                    <h5 class="modal-title fw-bold" id="createUserModalLabel">New User Initialization</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="/worksync/controllers/user_controller.php?action=create" method="POST">
                    <div class="modal-body p-0 mb-4">
                        <div class="mb-3">
                            <label for="regName" class="form-label text-secondary">Full Name</label>
                            <input type="text" class="form-control form-control-custom" id="regName" name="name" placeholder="Rahul Sharma" required>
                        </div>
                        <div class="mb-3">
                            <label for="regEmail" class="form-label text-secondary">Email Address</label>
                            <input type="email" class="form-control form-control-custom" id="regEmail" name="email" placeholder="rahul@company.com" required>
                        </div>
                        <div class="mb-3">
                            <label for="regPhone" class="form-label text-secondary">Mobile Number (Indian)</label>
                            <input type="text" class="form-control form-control-custom" id="regPhone" name="phone" placeholder="+91 9876543210" required>
                        </div>
                        <div class="mb-3">
                            <label for="regPassword" class="form-label text-secondary">Password</label>
                            <input type="password" class="form-control form-control-custom" id="regPassword" name="password" placeholder="••••••••" required>
                            <div class="form-text text-secondary fs-8 mt-1" style="font-size: 0.75rem;">
                                Must be 12+ characters with uppercase, lowercase, numbers, and symbols.
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="regRole" class="form-label text-secondary">Assigned Role</label>
                            <select class="form-select form-control-custom" id="regRole" name="role" required>
                                <option value="Employee" selected>Employee</option>
                                <option value="Team Lead">Team Lead</option>
                                <option value="Manager">Manager</option>
                                <option value="Admin">Admin</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer border-0 p-0 d-flex gap-2">
                        <button type="button" class="btn btn-outline-custom w-100" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-indigo w-100 m-0">Initialize User</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</div>

<?php
include_once __DIR__ . '/../includes/footer.php';
?>
