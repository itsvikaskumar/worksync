<?php
// C:\Users\ABHINAV\.gemini\antigravity\scratch\worksync\views\profile.php

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/rbac.php';
require_once __DIR__ . '/../models/User.php';

// Enforce login
if (!isLoggedIn()) {
    header("Location: /worksync/views/login.php");
    exit;
}

$user = getCurrentUser();
$userDetails = getUserById($user['id']);
?>

<?php include_once __DIR__ . '/../includes/header.php'; ?>

<div class="container-fluid p-0">
    <div class="mb-4">
        <h2 class="fw-bold m-0">My Account Profile</h2>
        <p class="text-secondary m-0">Manage security credentials and workspace identity</p>
    </div>

    <div class="row g-4">
        <!-- Left Column -->
        <div class="col-md-4">
            <div class="card glass-card p-4 text-center rounded-4 h-100 d-flex flex-column align-items-center justify-content-center">
                <div class="rounded-circle bg-secondary border border-secondary d-flex align-items-center justify-content-center text-indigo mb-3" style="width: 100px; height: 100px; background: rgba(16, 185, 129, 0.1); border-color: rgba(16, 185, 129, 0.2) !important;">
                    <span class="fw-bold display-4"><?php echo strtoupper(substr($userDetails['name'], 0, 1)); ?></span>
                </div>
                
                <h4 class="fw-bold text-light mb-1"><?php echo htmlspecialchars($userDetails['name']); ?></h4>
                <p class="text-secondary mb-1"><?php echo htmlspecialchars($userDetails['email']); ?></p>
                <p class="text-muted fs-8 mb-3" style="font-size: 0.85rem;"><?php echo htmlspecialchars($userDetails['phone']); ?></p>
                
                <span class="badge bg-indigo-subtle text-indigo rounded-pill px-3 py-1.5 mb-4" style="color: var(--primary-indigo); background: rgba(16, 185, 129, 0.15);">
                    <i class="bi bi-shield-fill-check me-1"></i> <?php echo $userDetails['role']; ?> Role
                </span>

                <hr class="border-secondary w-100 my-3">

                <div class="text-secondary fs-8" style="font-size: 0.85rem;">
                    Registered since: <strong class="text-light"><?php echo date('F d, Y', strtotime($userDetails['created_at'])); ?></strong>
                </div>
            </div>
        </div>

        <!-- Right Column -->
        <div class="col-md-8">
            <div class="card glass-card p-4 p-md-5 rounded-4 h-100">
                <h5 class="fw-bold mb-4"><i class="bi bi-pencil-square text-indigo me-2"></i>Update Profile Details</h5>
                
                <form action="/worksync/controllers/user_controller.php?action=update_profile" method="POST">
                    <div class="row g-3">
                        <div class="col-md-4 mb-3">
                            <label for="profileName" class="form-label text-secondary">Full Name</label>
                            <input type="text" class="form-control form-control-custom" id="profileName" name="name" value="<?php echo htmlspecialchars($userDetails['name']); ?>" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="profileEmail" class="form-label text-secondary">Email Address</label>
                            <input type="email" class="form-control form-control-custom" id="profileEmail" name="email" value="<?php echo htmlspecialchars($userDetails['email']); ?>" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="profilePhone" class="form-label text-secondary">Mobile Number</label>
                            <input type="text" class="form-control form-control-custom" id="profilePhone" name="phone" value="<?php echo htmlspecialchars($userDetails['phone']); ?>" required>
                        </div>
                    </div>

                    <hr class="border-secondary my-4">
                    
                    <h6 class="fw-bold text-light mb-3"><i class="bi bi-key-fill text-warning me-2"></i>Change Security Password</h6>
                    <p class="text-secondary fs-8 mb-4" style="font-size: 0.85rem;">Leave password fields blank if you do not wish to modify your current password credentials.</p>

                    <div class="row g-3">
                        <div class="col-md-6 mb-3">
                            <label for="profilePassword" class="form-label text-secondary">New Password</label>
                            <input type="password" class="form-control form-control-custom" id="profilePassword" name="password" placeholder="••••••••">
                            <div class="form-text text-secondary fs-8 mt-1" style="font-size: 0.75rem;">
                                Must be 12+ characters with uppercase, lowercase, numbers, and symbols.
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="profileConfirmPassword" class="form-label text-secondary">Confirm New Password</label>
                            <input type="password" class="form-control form-control-custom" id="profileConfirmPassword" name="confirm_password" placeholder="••••••••">
                        </div>
                    </div>

                    <div class="text-end mt-4">
                        <button type="submit" class="btn btn-indigo px-4 py-2">
                            <i class="bi bi-save2-fill me-2"></i> Save Profile Modifications
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include_once __DIR__ . '/../includes/footer.php'; ?>
