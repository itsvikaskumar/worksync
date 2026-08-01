<?php
// C:\Users\ABHINAV\.gemini\antigravity\scratch\worksync\views\projects.php

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/rbac.php';
require_once __DIR__ . '/../models/Project.php';
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/Task.php';

// Enforce login
if (!isLoggedIn()) {
    header("Location: /worksync/views/login.php");
    exit;
}

$user = getCurrentUser();
$projectId = isset($_GET['id']) ? (int)$_GET['id'] : null;

// Determine projects visible
if ($user['role'] === 'Admin') {
    $projects = getAllProjects();
} elseif ($user['role'] === 'Manager') {
    $created = getProjectsCreatedBy($user['id']);
    $member = getProjectsByUserMember($user['id']);
    $projects = array_unique(array_merge($created, $member), SORT_REGULAR);
} else {
    $projects = getProjectsByUserMember($user['id']);
}

// Single project details
$project = null;
$members = [];
$tasks = [];
$nonMembers = [];
if ($projectId) {
    if (!isProjectMember($projectId, $user['id'])) {
        $_SESSION['error'] = "You are not authorized to view that project.";
        header("Location: /worksync/views/projects.php");
        exit;
    }

    $project = getProjectById($projectId);
    if (!$project) {
        $_SESSION['error'] = "Project not found.";
        header("Location: /worksync/views/projects.php");
        exit;
    }

    $members = getProjectMembersDetails($projectId);
    $tasks = getTasksByProject($projectId);
    
    if (in_array($user['role'], ['Admin', 'Manager'])) {
        $allSystemUsers = getAllUsers();
        $memberIds = getProjectMemberIds($projectId);
        foreach ($allSystemUsers as $su) {
            if (!in_array($su['id'], $memberIds)) {
                $nonMembers[] = $su;
            }
        }
    }
}

include_once __DIR__ . '/../includes/header.php';
?>

<div class="container-fluid p-0">

<?php if (!$project): ?>
    <!-- ================= LIST OF PROJECTS VIEW ================= -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold m-0">Projects Directory</h2>
            <p class="text-secondary m-0">View and manage workspace initiatives</p>
        </div>
        
        <?php if (in_array($user['role'], ['Admin', 'Manager'])): ?>
            <button class="btn btn-indigo" data-bs-toggle="modal" data-bs-target="#createProjectModal">
                <i class="bi bi-plus-circle-fill me-2"></i> Create Project
            </button>
        <?php endif; ?>
    </div>

    <!-- Project Cards Grid -->
    <div class="row g-4">
        <?php if (empty($projects)): ?>
            <div class="col-12">
                <div class="card glass-card text-center py-5 rounded-4">
                    <i class="bi bi-folder-x fs-1 text-muted mb-3 d-block"></i>
                    <h4 class="fw-semibold">No Projects Found</h4>
                    <p class="text-secondary mb-0">You are not associated with any active projects.</p>
                </div>
            </div>
        <?php else: ?>
            <?php foreach ($projects as $p): 
                $pMembers = getProjectMembersDetails($p['id']);
                $pTasks = getTasksByProject($p['id']);
                $completedTasks = array_filter($pTasks, function($t) { return $t['status'] === 'Completed'; });
                $progressPercent = count($pTasks) > 0 ? round((count($completedTasks) / count($pTasks)) * 100) : 0;
            ?>
                <div class="col-md-4">
                    <div class="card glass-card h-100 p-4 rounded-4 d-flex flex-column justify-content-between">
                        <div>
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <?php 
                                $statusClass = strtolower(str_replace(' ', '_', $p['status']));
                                ?>
                                <span class="status-badge status-<?php echo $statusClass; ?>">
                                    <?php echo $p['status']; ?>
                                </span>
                                
                                <span class="text-secondary fs-8" style="font-size: 0.8rem;">
                                    Due: <?php echo $p['deadline'] ? date('M d, Y', strtotime($p['deadline'])) : 'None'; ?>
                                </span>
                            </div>

                            <h4 class="fw-bold text-light mb-2 text-truncate"><?php echo htmlspecialchars($p['name']); ?></h4>
                            <p class="text-secondary text-truncate-3-lines mb-4 fs-7" style="font-size: 0.9rem; min-height: 60px;">
                                <?php echo htmlspecialchars($p['description'] ?: 'No description provided.'); ?>
                            </p>
                        </div>

                        <div>
                            <!-- Circular SVG Progress Ring (Visual Improvement) -->
                            <div class="d-flex align-items-center justify-content-between pt-3 border-top border-secondary" style="border-color: var(--border-color) !important;">
                                <div class="text-secondary fs-8" style="font-size: 0.8rem;">
                                    <i class="bi bi-people-fill me-1"></i> <?php echo count($pMembers); ?> Members
                                </div>
                                
                                <div class="d-flex align-items-center gap-3">
                                    <div class="progress-ring-container" title="Task progress">
                                        <svg width="50" height="50">
                                            <circle stroke="rgba(255,255,255,0.05)" stroke-width="4" fill="transparent" r="20" cx="25" cy="25" />
                                            <circle class="progress-ring-circle" stroke="var(--primary-indigo)" stroke-width="4" fill="transparent" r="20" cx="25" cy="25"
                                                    stroke-dasharray="125.66" stroke-dashoffset="<?php echo 125.66 - (125.66 * $progressPercent / 100); ?>" />
                                        </svg>
                                        <span class="progress-ring-text" style="font-size: 0.75rem;"><?php echo $progressPercent; ?>%</span>
                                    </div>
                                    <a href="/worksync/views/projects.php?id=<?php echo $p['id']; ?>" class="btn btn-outline-custom btn-sm py-1 px-3">
                                        Open <i class="bi bi-arrow-right-short"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <!-- Create Project Modal -->
    <?php if (in_array($user['role'], ['Admin', 'Manager'])): ?>
    <div class="modal fade" id="createProjectModal" tabindex="-1" aria-labelledby="createProjectModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content glass-card p-4 rounded-4" style="background-color: var(--bg-secondary); border: 1px solid var(--border-color);">
                <div class="modal-header border-0 p-0 mb-4">
                    <h5 class="modal-title fw-bold" id="createProjectModalLabel">New Project Initialization</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="/worksync/controllers/project_controller.php?action=create" method="POST">
                    <div class="modal-body p-0 mb-4">
                        <div class="mb-3">
                            <label for="projectName" class="form-label text-secondary">Project Name</label>
                            <input type="text" class="form-control form-control-custom" id="projectName" name="name" placeholder="e.g. Website Redesign" required>
                        </div>
                        <div class="mb-3">
                            <label for="projectDesc" class="form-label text-secondary">Description</label>
                            <textarea class="form-control form-control-custom" id="projectDesc" name="description" rows="3" placeholder="Provide detailed project goals..."></textarea>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="projectDeadline" class="form-label text-secondary">Deadline Date</label>
                                <input type="date" class="form-control form-control-custom" id="projectDeadline" name="deadline">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="projectStatus" class="form-label text-secondary">Status</label>
                                <select class="form-select form-control-custom" id="projectStatus" name="status">
                                    <option value="Active" selected>Active</option>
                                    <option value="Completed">Completed</option>
                                    <option value="On Hold">On Hold</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-0 p-0 d-flex gap-2">
                        <button type="button" class="btn btn-outline-custom w-100" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-indigo w-100 m-0">Start Project</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <?php endif; ?>

<?php else: ?>
    <!-- ================= SINGLE PROJECT VIEW ================= -->
    <div class="d-flex align-items-center gap-3 mb-4">
        <a href="/worksync/views/projects.php" class="btn btn-outline-custom py-2 px-3">
            <i class="bi bi-arrow-left"></i> Back
        </a>
        <div>
            <h2 class="fw-bold m-0"><?php echo htmlspecialchars($project['name']); ?></h2>
            <p class="text-secondary m-0">Project Workspace Overview</p>
        </div>
        
        <?php if (in_array($user['role'], ['Admin']) || ($user['role'] === 'Manager' && $project['created_by'] == $user['id'])): ?>
            <div class="ms-auto d-flex gap-2">
                <button class="btn btn-outline-custom py-2" data-bs-toggle="modal" data-bs-target="#editProjectModal">
                    <i class="bi bi-pencil-square"></i> Edit
                </button>
                <a href="/worksync/controllers/project_controller.php?action=delete&id=<?php echo $project['id']; ?>" class="btn btn-danger py-2 btn-delete-confirm" data-confirm-message="Are you sure you want to permanently delete this project? All associated tasks will be lost.">
                    <i class="bi bi-trash"></i> Delete
                </a>
            </div>
        <?php endif; ?>
    </div>

    <div class="row g-4">
        <!-- Left: Details -->
        <div class="col-lg-8">
            <div class="card glass-card p-4 rounded-4 mb-4">
                <h5 class="fw-bold mb-3">Project Description</h5>
                <p class="text-light fs-6" style="white-space: pre-wrap;"><?php echo htmlspecialchars($project['description'] ?: 'No description provided.'); ?></p>
                
                <hr class="border-secondary my-4">
                
                <div class="row g-3 fs-7" style="font-size: 0.9rem;">
                    <div class="col-sm-4">
                        <span class="text-secondary d-block">Status</span>
                        <?php 
                        $statusClass = strtolower(str_replace(' ', '_', $project['status']));
                        ?>
                        <span class="status-badge status-<?php echo $statusClass; ?> mt-1">
                            <?php echo $project['status']; ?>
                        </span>
                    </div>
                    <div class="col-sm-4">
                        <span class="text-secondary d-block">Target Deadline</span>
                        <strong class="text-light mt-1 d-inline-block">
                            <?php echo $project['deadline'] ? date('M d, Y', strtotime($project['deadline'])) : 'Unspecified'; ?>
                        </strong>
                    </div>
                    <div class="col-sm-4">
                        <span class="text-secondary d-block">Created By</span>
                        <span class="text-light mt-1 d-inline-block">
                            <?php echo htmlspecialchars($project['creator_name'] ?: 'System'); ?>
                        </span>
                    </div>
                </div>
            </div>

            <!-- Tasks inside Project -->
            <div class="card glass-card p-4 rounded-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="fw-bold m-0">Project Tasks</h5>
                    <a href="/worksync/views/tasks.php?project_id=<?php echo $project['id']; ?>" class="btn btn-indigo btn-sm py-1 px-3">
                        <i class="bi bi-list-task"></i> View task board
                    </a>
                </div>

                <?php if (empty($tasks)): ?>
                    <div class="text-center py-5 text-secondary">
                        <i class="bi bi-check-all fs-1 text-muted mb-2 d-block"></i>
                        <p class="mb-0">No tasks created for this project yet.</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-custom mb-0">
                            <thead>
                                <tr>
                                    <th>Task</th>
                                    <th>Assignee</th>
                                    <th>Priority</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($tasks as $t): ?>
                                    <tr>
                                        <td>
                                            <a href="/worksync/views/tasks.php?id=<?php echo $t['id']; ?>" class="fw-semibold text-light text-decoration-none">
                                                <?php echo htmlspecialchars($t['title']); ?>
                                            </a>
                                        </td>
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
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Right: Members -->
        <div class="col-lg-4">
            <div class="card glass-card p-4 rounded-4 h-100">
                <h5 class="fw-bold mb-4"><i class="bi bi-people-fill text-indigo me-2"></i>Project Members</h5>
                
                <?php if (in_array($user['role'], ['Admin']) || ($user['role'] === 'Manager' && $project['created_by'] == $user['id'])): ?>
                    <?php if (!empty($nonMembers)): ?>
                        <form action="/worksync/controllers/project_controller.php?action=add_member" method="POST" class="mb-4">
                            <input type="hidden" name="project_id" value="<?php echo $project['id']; ?>">
                            <div class="input-group">
                                <select class="form-select form-control-custom" name="member_id" required>
                                    <option value="" disabled selected>Add user...</option>
                                    <?php foreach ($nonMembers as $nm): ?>
                                        <option value="<?php echo $nm['id']; ?>"><?php echo htmlspecialchars($nm['name']); ?> (<?php echo $nm['role']; ?>)</option>
                                    <?php endforeach; ?>
                                </select>
                                <button type="submit" class="btn btn-indigo px-3"><i class="bi bi-plus-lg"></i></button>
                            </div>
                        </form>
                    <?php endif; ?>
                <?php endif; ?>

                <ul class="list-group list-group-flush bg-transparent">
                    <?php foreach ($members as $m): ?>
                        <li class="list-group-item bg-transparent text-light border-secondary px-0 py-3 d-flex justify-content-between align-items-center">
                            <div>
                                <div class="fw-semibold text-light"><?php echo htmlspecialchars($m['name']); ?></div>
                                <div class="text-secondary" style="font-size: 0.8rem;"><?php echo $m['role']; ?></div>
                                <small class="text-muted" style="font-size: 0.75rem;"><?php echo htmlspecialchars($m['phone'] ?? ''); ?></small>
                            </div>
                            
                            <?php if (in_array($user['role'], ['Admin']) || ($user['role'] === 'Manager' && $project['created_by'] == $user['id'])): ?>
                                <?php if ($m['id'] != $project['created_by']): ?>
                                    <form action="/worksync/controllers/project_controller.php?action=remove_member" method="POST" class="m-0">
                                        <input type="hidden" name="project_id" value="<?php echo $project['id']; ?>">
                                        <input type="hidden" name="member_id" value="<?php echo $m['id']; ?>">
                                        <button type="submit" class="btn btn-sm btn-outline-danger border-0 p-1" title="Remove member">
                                            <i class="bi bi-x-circle fs-5"></i>
                                        </button>
                                    </form>
                                <?php endif; ?>
                            <?php endif; ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    </div>

    <!-- Edit Project Modal -->
    <?php if (in_array($user['role'], ['Admin']) || ($user['role'] === 'Manager' && $project['created_by'] == $user['id'])): ?>
    <div class="modal fade" id="editProjectModal" tabindex="-1" aria-labelledby="editProjectModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content glass-card p-4 rounded-4" style="background-color: var(--bg-secondary); border: 1px solid var(--border-color);">
                <div class="modal-header border-0 p-0 mb-4">
                    <h5 class="modal-title fw-bold" id="editProjectModalLabel">Edit Project Workspace</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="/worksync/controllers/project_controller.php?action=update" method="POST">
                    <input type="hidden" name="project_id" value="<?php echo $project['id']; ?>">
                    <div class="modal-body p-0 mb-4">
                        <div class="mb-3">
                            <label for="editProjectName" class="form-label text-secondary">Project Name</label>
                            <input type="text" class="form-control form-control-custom" id="editProjectName" name="name" value="<?php echo htmlspecialchars($project['name']); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="editProjectDesc" class="form-label text-secondary">Description</label>
                            <textarea class="form-control form-control-custom" id="editProjectDesc" name="description" rows="3"><?php echo htmlspecialchars($project['description']); ?></textarea>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="editProjectDeadline" class="form-label text-secondary">Deadline Date</label>
                                <input type="date" class="form-control form-control-custom" id="editProjectDeadline" name="deadline" value="<?php echo $project['deadline']; ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="editProjectStatus" class="form-label text-secondary">Status</label>
                                <select class="form-select form-control-custom" id="editProjectStatus" name="status">
                                    <option value="Active" <?php echo $project['status'] === 'Active' ? 'selected' : ''; ?>>Active</option>
                                    <option value="Completed" <?php echo $project['status'] === 'Completed' ? 'selected' : ''; ?>>Completed</option>
                                    <option value="On Hold" <?php echo $project['status'] === 'On Hold' ? 'selected' : ''; ?>>On Hold</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-0 p-0 d-flex gap-2">
                        <button type="button" class="btn btn-outline-custom w-100" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-indigo w-100 m-0">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <?php endif; ?>

<?php endif; ?>

</div>

<?php
include_once __DIR__ . '/../includes/footer.php';
?>
