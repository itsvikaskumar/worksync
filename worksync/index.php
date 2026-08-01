<?php
// C:\Users\ABHINAV\.gemini\antigravity\scratch\worksync\index.php

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/includes/auth.php';

if (isLoggedIn()) {
    header("Location: /worksync/views/dashboard.php");
} else {
    header("Location: /worksync/views/login.php");
}
exit;
?>
