<?php
// C:\Users\ABHINAV\.gemini\antigravity\scratch\worksync\views\tasks.php

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/rbac.php';
require_once __DIR__ . '/../models/Task.php';
require_once __DIR__ . '/../models/Project.php';
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/Comment.php';

// Enforce login
if (!isLoggedIn()) {
    header("Location: /worksync/views/login.php");
    exit;
}

$user = getCurrentUser();
$taskId = isset($_GET['id']) ? (int)$_GET['id'] : null;
$filterProjectId = isset($_GET['project_id']) ? (int)$_GET['project_id'] : null;

// Determine projects associated
if ($user['role'] === 'Admin') {
    $userProjects = getAllProjects();
} elseif ($user['role'] === 'Manager') {
    $created = getProjectsCreatedBy($user['id']);
    $member = getProjectsByUserMember($user['id']);
    $userProjects = array_unique(array_merge($created, $member), SORT_REGULAR);
} else {
    $userProjects = getProjectsByUserMember($user['id']);
}

// Fetch tasks
if ($filterProjectId) {
    if (!isProjectMember($filterProjectId, $user['id'])) {
        $_SESSION['error'] = "You are not authorized to view tasks for that project.";
        header("Location: /worksync/views/tasks.php");
        exit;
    }
    $tasks = getTasksByProject($filterProjectId);
} else {
    if ($user['role'] === 'Admin') {
        $tasks = [];
        foreach ($userProjects as $up) {
            $tasks = array_merge($tasks, getTasksByProject($up['id']));
        }
    } elseif ($user['role'] === 'Manager') {
        $tasks = [];
        foreach ($userProjects as $up) {
            $tasks = array_merge($tasks, getTasksByProject($up['id']));
        }
    } elseif ($user['role'] === 'Team Lead') {
        $tasks = getTasksForTeamLeadProjects($user['id']);
    } else {
        $tasks = getTasksAssignedTo($user['id']);
    }
}

// Single task details view
$task = null;
$comments = [];
$projectMembers = [];
if ($taskId) {
    $task = getTaskById($taskId);
    if (!$task) {
        $_SESSION['error'] = "Task not found.";
        header("Location: /worksync/views/tasks.php");
        exit;
    }

    if (!isProjectMember($task['project_id'], $user['id'])) {
        $_SESSION['error'] = "You are not authorized to view this task.";
        header("Location: /worksync/views/tasks.php");
        exit;
    }

    $comments = getCommentsByTask($taskId);
    $projectMembers = getProjectMembersDetails($task['project_id']);
}

include_once __DIR__ . '/../includes/header.php';
?>

<div class="container-fluid p-0">

<?php if (!$task): ?>
    <!-- ================= LIST OF TASKS VIEW ================= -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold m-0">Task Board</h2>
            <p class="text-secondary m-0">
                <?php echo $filterProjectId ? "Tasks for Project: " . htmlspecialchars(getProjectById($filterProjectId)['name']) : "Manage and track task workflows"; ?>
            </p>
        </div>
        
        <div class="d-flex gap-2">
            <form action="" method="GET" class="d-flex gap-2">
                <select class="form-select form-control-custom py-2" name="project_id" onchange="this.form.submit()">
                    <option value="">All Projects...</option>
                    <?php foreach ($userProjects as $up): ?>
                        <option value="<?php echo $up['id']; ?>" <?php echo $filterProjectId == $up['id'] ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($up['name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </form>

            <?php if (in_array($user['role'], ['Admin', 'Manager'])): ?>
                <button class="btn btn-indigo" data-bs-toggle="modal" data-bs-target="#createTaskModal">
                    <i class="bi bi-plus-circle-fill me-2"></i> Create Task
                </button>
            <?php endif; ?>
        </div>
    </div>

    <!-- Task List Table -->
    <div class="card glass-card p-4 rounded-4">
        <?php if (empty($tasks)): ?>
            <div class="text-center py-5 text-secondary">
                <i class="bi bi-clipboard-check fs-1 text-muted mb-3 d-block"></i>
                <h5 class="fw-semibold">No Tasks Found</h5>
                <p class="mb-0">There are no tasks assigned or created matching the criteria.</p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-custom">
                    <thead>
                        <tr>
                            <th>Task Title</th>
                            <th>Project</th>
                            <th>Assignee</th>
                            <th>Priority</th>
                            <th>Status</th>
                            <th>Deadline</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($tasks as $t): ?>
                            <tr>
                                <td>
                                    <div class="fw-semibold text-light"><?php echo htmlspecialchars($t['title']); ?></div>
                                </td>
                                <td>
                                    <span class="text-secondary"><?php echo htmlspecialchars($t['project_name'] ?? ''); ?></span>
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
                                <td>
                                    <span class="text-secondary fs-8" style="font-size: 0.85rem;">
                                        <?php echo $t['deadline'] ? date('M d, Y', strtotime($t['deadline'])) : 'None'; ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="/worksync/views/tasks.php?id=<?php echo $t['id']; ?>" class="btn btn-outline-custom btn-sm py-1 px-3">
                                        Open <i class="bi bi-chevron-right ms-1"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>

    <!-- Create Task Modal -->
    <?php if (in_array($user['role'], ['Admin', 'Manager'])): ?>
    <div class="modal fade" id="createTaskModal" tabindex="-1" aria-labelledby="createTaskModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content glass-card p-4 rounded-4" style="background-color: var(--bg-secondary); border: 1px solid var(--border-color);">
                <div class="modal-header border-0 p-0 mb-4">
                    <h5 class="modal-title fw-bold" id="createTaskModalLabel">Initialize Workspace Task</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="/worksync/controllers/task_controller.php?action=create" method="POST">
                    <div class="modal-body p-0 mb-4">
                        <div class="mb-3">
                            <label for="taskTitle" class="form-label text-secondary">Task Title</label>
                            <input type="text" class="form-control form-control-custom" id="taskTitle" name="title" placeholder="e.g. Design homepage layout" required>
                        </div>
                        <div class="mb-3">
                            <label for="taskDesc" class="form-label text-secondary">Description</label>
                            <textarea class="form-control form-control-custom" id="taskDesc" name="description" rows="3" placeholder="Provide task action details..."></textarea>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="taskProject" class="form-label text-secondary">Associated Project</label>
                                <select class="form-select form-control-custom" id="taskProject" name="project_id" required>
                                    <option value="" disabled selected>Select project...</option>
                                    <?php foreach ($userProjects as $up): ?>
                                        <option value="<?php echo $up['id']; ?>"><?php echo htmlspecialchars($up['name']); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="taskAssignee" class="form-label text-secondary">Assignee</label>
                                <select class="form-select form-control-custom" id="taskAssignee" name="assigned_to">
                                    <option value="">Leave Unassigned</option>
                                    <?php 
                                    $allUsers = getAllUsers();
                                    foreach ($allUsers as $au): 
                                    ?>
                                        <option value="<?php echo $au['id']; ?>"><?php echo htmlspecialchars($au['name']); ?> (<?php echo $au['role']; ?>)</option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="taskPriority" class="form-label text-secondary">Priority</label>
                                <select class="form-select form-control-custom" id="taskPriority" name="priority">
                                    <option value="Low">Low</option>
                                    <option value="Medium" selected>Medium</option>
                                    <option value="High">High</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="taskDeadline" class="form-label text-secondary">Deadline Date</label>
                                <input type="date" class="form-control form-control-custom" id="taskDeadline" name="deadline">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-0 p-0 d-flex gap-2">
                        <button type="button" class="btn btn-outline-custom w-100" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-indigo w-100 m-0">Create Task</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <?php endif; ?>

<?php else: ?>
    <!-- ================= SINGLE TASK DETAILS & COMMENTS VIEW ================= -->
    <div class="d-flex align-items-center gap-3 mb-4">
        <a href="/worksync/views/tasks.php<?php echo $filterProjectId ? "?project_id=" . $filterProjectId : ''; ?>" class="btn btn-outline-custom py-2 px-3">
            <i class="bi bi-arrow-left"></i> Back
        </a>
        <div>
            <h2 class="fw-bold m-0"><?php echo htmlspecialchars($task['title']); ?></h2>
            <p class="text-secondary m-0">Task Workspace Details</p>
        </div>
        
        <?php 
        $project = getProjectById($task['project_id']);
        $canEdit = ($user['role'] === 'Admin') || ($user['role'] === 'Manager' && $project['created_by'] == $user['id']) || ($user['role'] === 'Team Lead' && isProjectMember($task['project_id'], $user['id']));
        $canDelete = ($user['role'] === 'Admin') || ($user['role'] === 'Manager' && $project['created_by'] == $user['id']);
        ?>
        
        <div class="ms-auto d-flex gap-2">
            <?php if ($canEdit): ?>
                <button class="btn btn-outline-custom py-2" data-bs-toggle="modal" data-bs-target="#editTaskModal">
                    <i class="bi bi-pencil-square"></i> Edit
                </button>
            <?php endif; ?>
            <?php if ($canDelete): ?>
                <a href="/worksync/controllers/task_controller.php?action=delete&id=<?php echo $task['id']; ?>" class="btn btn-danger py-2 btn-delete-confirm" data-confirm-message="Are you sure you want to delete this task?">
                    <i class="bi bi-trash"></i> Delete
                </a>
            <?php endif; ?>
        </div>
    </div>

    <div class="row g-4">
        <!-- Left Column -->
        <div class="col-lg-8">
            <div class="card glass-card p-4 rounded-4 mb-4">
                <h5 class="fw-bold mb-3">Task Details</h5>
                <p class="text-light fs-6" style="white-space: pre-wrap;"><?php echo htmlspecialchars($task['description'] ?: 'No description provided.'); ?></p>
                
                <hr class="border-secondary my-4">
                
                <div class="row g-3 fs-7" style="font-size: 0.9rem;">
                    <div class="col-md-3 col-6">
                        <span class="text-secondary d-block">Status</span>
                        <?php 
                        $statusClass = strtolower(str_replace(' ', '_', $task['status']));
                        ?>
                        <span class="status-badge status-<?php echo $statusClass; ?> mt-1">
                            <?php echo $task['status']; ?>
                        </span>
                    </div>
                    <div class="col-md-3 col-6">
                        <span class="text-secondary d-block">Priority</span>
                        <span class="priority-badge priority-<?php echo strtolower($task['priority']); ?> mt-1">
                            <?php echo $task['priority']; ?>
                        </span>
                    </div>
                    <div class="col-md-3 col-6">
                        <span class="text-secondary d-block">Assigned To</span>
                        <strong class="text-light mt-1 d-inline-block">
                            <?php echo htmlspecialchars($task['assignee_name'] ?: 'Unassigned'); ?>
                        </strong>
                    </div>
                    <div class="col-md-3 col-6">
                        <span class="text-secondary d-block">Deadline</span>
                        <strong class="text-light mt-1 d-inline-block">
                            <?php echo $task['deadline'] ? date('M d, Y', strtotime($task['deadline'])) : 'None'; ?>
                        </strong>
                    </div>
                </div>

                <hr class="border-secondary my-4">

                <?php 
                $canChangeStatus = ($user['role'] === 'Admin') || ($task['assigned_to'] == $user['id']) || (in_array($user['role'], ['Manager', 'Team Lead']) && isProjectMember($task['project_id'], $user['id']));
                if ($canChangeStatus):
                ?>
                    <form action="/worksync/controllers/task_controller.php?action=update_status" method="POST" class="d-flex align-items-center gap-3">
                        <input type="hidden" name="task_id" value="<?php echo $task['id']; ?>">
                        <label for="updateStatus" class="form-label text-secondary mb-0 fw-semibold">Quick Status Update:</label>
                        <select class="form-select form-control-custom w-auto py-2" id="updateStatus" name="status" onchange="this.form.submit()">
                            <option value="Pending" <?php echo $task['status'] === 'Pending' ? 'selected' : ''; ?>>Pending</option>
                            <option value="In Progress" <?php echo $task['status'] === 'In Progress' ? 'selected' : ''; ?>>In Progress</option>
                            <option value="Under Review" <?php echo $task['status'] === 'Under Review' ? 'selected' : ''; ?>>Under Review</option>
                            <option value="Completed" <?php echo $task['status'] === 'Completed' ? 'selected' : ''; ?>>Completed</option>
                        </select>
                    </form>
                <?php endif; ?>
            </div>

            <!-- Task Discussion with Alternating Chat Bubbles (Visual Improvement) -->
            <div class="card glass-card p-4 rounded-4">
                <h5 class="fw-bold mb-4"><i class="bi bi-chat-text-fill text-indigo me-2"></i>Task Discussion</h5>
                
                <form action="/worksync/controllers/task_controller.php?action=add_comment" method="POST" class="mb-4">
                    <input type="hidden" name="task_id" value="<?php echo $task['id']; ?>">
                    <div class="mb-3">
                        <textarea class="form-control form-control-custom" name="comment" rows="3" placeholder="Add a comment or query..." required></textarea>
                    </div>
                    <button type="submit" class="btn btn-indigo px-4">Submit Comment</button>
                </form>

                <div class="comment-thread d-flex flex-column">
                    <?php if (empty($comments)): ?>
                        <p class="text-secondary text-center py-3 m-0">No discussion updates yet.</p>
                    <?php else: ?>
                        <?php foreach ($comments as $c): 
                            $isCurrentUser = ($c['user_id'] == $user['id']);
                            $bubbleClass = $isCurrentUser ? 'comment-right ms-auto text-end' : 'comment-left me-auto';
                        ?>
                            <div class="comment-bubble <?php echo $bubbleClass; ?>">
                                <div class="comment-user-badge">
                                    <?php echo htmlspecialchars($c['user_name']); ?>
                                    <span class="text-secondary fw-normal"> (<?php echo $c['user_role']; ?>)</span>
                                </div>
                                <div class="text-light" style="white-space: pre-wrap; font-size: 0.95rem;"><?php echo htmlspecialchars($c['comment']); ?></div>
                                <small class="text-muted d-block mt-2" style="font-size: 0.75rem;"><?php echo date('M d, H:i', strtotime($c['created_at'])); ?></small>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Right Column -->
        <div class="col-lg-4">
            <div class="card glass-card p-4 rounded-4 h-100">
                <h5 class="fw-bold mb-4"><i class="bi bi-folder-fill text-indigo me-2"></i>Parent Project</h5>
                <h4 class="fw-semibold text-light mb-3"><?php echo htmlspecialchars($task['project_name']); ?></h4>
                <p class="text-secondary fs-7 mb-4"><?php echo htmlspecialchars($project['description']); ?></p>
                
                <hr class="border-secondary my-4">
                
                <h6 class="fw-bold text-secondary mb-3">Project Metadata</h6>
                <div class="fs-7 mb-2">
                    <span class="text-secondary">Project Status:</span>
                    <span class="status-badge status-<?php echo strtolower(str_replace(' ', '_', $project['status'])); ?> py-0.5 px-2 ms-2" style="font-size: 0.8rem;">
                        <?php echo $project['status']; ?>
                    </span>
                </div>
                <div class="fs-7">
                    <span class="text-secondary">Assigned By:</span>
                    <strong class="text-light ms-2"><?php echo htmlspecialchars($task['assigner_name'] ?: 'System'); ?></strong>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Task Modal -->
    <?php if ($canEdit): ?>
    <div class="modal fade" id="editTaskModal" tabindex="-1" aria-labelledby="editTaskModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content glass-card p-4 rounded-4" style="background-color: var(--bg-secondary); border: 1px solid var(--border-color);">
                <div class="modal-header border-0 p-0 mb-4">
                    <h5 class="modal-title fw-bold" id="editTaskModalLabel">Modify Task Scope</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="/worksync/controllers/task_controller.php?action=update" method="POST">
                    <input type="hidden" name="task_id" value="<?php echo $task['id']; ?>">
                    <div class="modal-body p-0 mb-4">
                        <div class="mb-3">
                            <label for="editTaskTitle" class="form-label text-secondary">Task Title</label>
                            <input type="text" class="form-control form-control-custom" id="editTaskTitle" name="title" value="<?php echo htmlspecialchars($task['title']); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="editTaskDesc" class="form-label text-secondary">Description</label>
                            <textarea class="form-control form-control-custom" id="editTaskDesc" name="description" rows="3"><?php echo htmlspecialchars($task['description']); ?></textarea>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="editTaskAssignee" class="form-label text-secondary">Assignee</label>
                                <select class="form-select form-control-custom" id="editTaskAssignee" name="assigned_to">
                                    <option value="">Unassigned</option>
                                    <?php foreach ($projectMembers as $pm): ?>
                                        <option value="<?php echo $pm['id']; ?>" <?php echo $task['assigned_to'] == $pm['id'] ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($pm['name']); ?> (<?php echo $pm['role']; ?>)
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="editTaskPriority" class="form-label text-secondary">Priority</label>
                                <select class="form-select form-control-custom" id="editTaskPriority" name="priority">
                                    <option value="Low" <?php echo $task['priority'] === 'Low' ? 'selected' : ''; ?>>Low</option>
                                    <option value="Medium" <?php echo $task['priority'] === 'Medium' ? 'selected' : ''; ?>>Medium</option>
                                    <option value="High" <?php echo $task['priority'] === 'High' ? 'selected' : ''; ?>>High</option>
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="editTaskDeadline" class="form-label text-secondary">Deadline Date</label>
                                <input type="date" class="form-control form-control-custom" id="editTaskDeadline" name="deadline" value="<?php echo $task['deadline']; ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="editTaskStatus" class="form-label text-secondary">Status</label>
                                <select class="form-select form-control-custom" id="editTaskStatus" name="status">
                                    <option value="Pending" <?php echo $task['status'] === 'Pending' ? 'selected' : ''; ?>>Pending</option>
                                    <option value="In Progress" <?php echo $task['status'] === 'In Progress' ? 'selected' : ''; ?>>In Progress</option>
                                    <option value="Under Review" <?php echo $task['status'] === 'Under Review' ? 'selected' : ''; ?>>Under Review</option>
                                    <option value="Completed" <?php echo $task['status'] === 'Completed' ? 'selected' : ''; ?>>Completed</option>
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
