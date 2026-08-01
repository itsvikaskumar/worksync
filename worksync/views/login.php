<?php
// C:\Users\ABHINAV\.gemini\antigravity\scratch\worksync\views\login.php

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
    <title>Login - WorkSync</title>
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
                <p class="text-secondary mt-1">Role-Based Task Management Portal</p>
            </div>

            <!-- Error/Success Alerts -->
            <?php if (isset($_SESSION['error'])): ?>
                <div class="alert alert-danger alert-dismissible fade show glass-card border-danger text-light px-4 py-3 mb-4 rounded-4" role="alert">
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-exclamation-triangle-fill text-danger fs-5"></i>
                        <div><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <?php if (isset($_SESSION['success'])): ?>
                <div class="alert alert-success alert-dismissible fade show glass-card border-success text-light px-4 py-3 mb-4 rounded-4" role="alert">
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-check-circle-fill text-success fs-5"></i>
                        <div><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <!-- Login Form Card -->
            <div class="card glass-card p-4 p-md-5 rounded-4">
                <h3 class="fw-bold mb-4 text-center">Sign In</h3>
                
                <form action="/worksync/controllers/auth_controller.php?action=login" method="POST">
                    <div class="mb-3">
                        <label for="email" class="form-label text-secondary">Email Address</label>
                        <input type="email" class="form-control form-control-custom" id="email" name="email" placeholder="name@company.com" required>
                    </div>
                    <div class="mb-4">
                        <label for="password" class="form-label text-secondary">Password</label>
                        <input type="password" class="form-control form-control-custom" id="password" name="password" placeholder="••••••••" required>
                    </div>
                    
                    <button type="submit" class="btn btn-indigo w-100 py-3 mb-3">
                        <i class="bi bi-box-arrow-in-right me-2"></i> Log In
                    </button>
                    
                    <div class="text-center mt-3">
                        <span class="text-secondary">Don't have an account? </span>
                        <a href="/worksync/views/register.php" class="text-indigo text-decoration-none fw-semibold">Register here</a>
                    </div>
                </form>
            </div>

            <!-- Demo Credentials Helper -->
            <div class="card glass-card mt-4 p-4 rounded-4 border-info">
                <h6 class="fw-bold text-info mb-3"><i class="bi bi-info-circle-fill me-2"></i>Demo Accounts for Testing</h6>
                <div class="row fs-7" style="font-size: 0.85rem;">
                    <div class="col-12 mb-2">
                        <div class="p-2 rounded" style="background: rgba(255,255,255,0.03);">
                            <span class="text-secondary text-xs">Note: Passwords are masked. Format: <code>FirstName@LastName#Sync2026!</code></span>
                        </div>
                    </div>
                    <div class="col-6 mb-2">
                        <strong class="text-light">Admin (Rahul Sharma):</strong><br>
                        <span class="text-secondary">rahul.sharma@example.com<br>Password: <code>••••••••</code></span>
                    </div>
                    <div class="col-6 mb-2">
                        <strong class="text-light">Manager (Priya Verma):</strong><br>
                        <span class="text-secondary">priya.verma@example.com<br>Password: <code>••••••••</code></span>
                    </div>
                    <div class="col-6">
                        <strong class="text-light">Team Lead (Amit Kumar):</strong><br>
                        <span class="text-secondary">amit.kumar@example.com<br>Password: <code>••••••••</code></span>
                    </div>
                    <div class="col-6">
                        <strong class="text-light">Employee (Neha Singh):</strong><br>
                        <span class="text-secondary">neha.singh@example.com<br>Password: <code>••••••••</code></span>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
