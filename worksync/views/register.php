<?php
// C:\Users\ABHINAV\.gemini\antigravity\scratch\worksync\views\register.php

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../includes/auth.php';

// Redirect if already logged in
if (isLoggedIn()) {
    header("Location: /worksync/views/dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - WorkSync</title>
    <!-- Bootstrap 5 CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/worksync/assets/css/style.css">
</head>
<body class="auth-bg d-flex align-items-center py-5">

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5">
            
            <!-- Logo Header -->
            <div class="text-center mb-4">
                <h1 class="logo-text d-inline-flex align-items-center gap-2" style="font-size: 2.5rem; font-weight: 700; background: linear-gradient(135deg, var(--primary-indigo), var(--accent-violet)); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">
                    <i class="bi bi-intersect text-indigo fs-2"></i> WorkSync
                </h1>
                <p class="text-secondary mt-1">Create your WorkSync Account</p>
            </div>

            <!-- Error Alerts -->
            <?php if (isset($_SESSION['error'])): ?>
                <div class="alert alert-danger alert-dismissible fade show glass-card border-danger text-light px-4 py-3 mb-4 rounded-4" role="alert">
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-exclamation-triangle-fill text-danger fs-5"></i>
                        <div><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <!-- Register Form Card -->
            <div class="card glass-card p-4 p-md-5 rounded-4">
                <h3 class="fw-bold mb-4 text-center">Create Account</h3>
                
                <form action="/worksync/controllers/auth_controller.php?action=register" method="POST">
                    <div class="mb-3">
                        <label for="name" class="form-label text-secondary">Full Name</label>
                        <input type="text" class="form-control form-control-custom" id="name" name="name" placeholder="Rahul Sharma" required>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label text-secondary">Email Address</label>
                        <input type="email" class="form-control form-control-custom" id="email" name="email" placeholder="rahul.sharma@example.com" required>
                    </div>
                    <div class="mb-3">
                        <label for="phone" class="form-label text-secondary">Mobile Number (Indian)</label>
                        <input type="text" class="form-control form-control-custom" id="phone" name="phone" placeholder="+91 9876543210" required>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label text-secondary">Password</label>
                        <input type="password" class="form-control form-control-custom" id="password" name="password" placeholder="••••••••" required>
                        <div class="form-text text-secondary fs-8 mt-1" style="font-size: 0.75rem;">
                            Must be 12+ characters with uppercase, lowercase, numbers, and symbols.
                        </div>
                    </div>
                    <div class="mb-4">
                        <label for="role" class="form-label text-secondary">Select Your Role</label>
                        <select class="form-select form-control-custom" id="role" name="role" required>
                            <option value="Employee">Employee</option>
                            <option value="Team Lead">Team Lead</option>
                            <option value="Manager">Manager</option>
                            <option value="Admin">Admin</option>
                        </select>
                    </div>
                    
                    <button type="submit" class="btn btn-indigo w-100 py-3 mb-3">
                        <i class="bi bi-person-plus me-2"></i> Register Account
                    </button>
                    
                    <div class="text-center mt-3">
                        <span class="text-secondary">Already have an account? </span>
                        <a href="/worksync/views/login.php" class="text-indigo text-decoration-none fw-semibold">Sign in here</a>
                    </div>
                </form>
            </div>

        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
