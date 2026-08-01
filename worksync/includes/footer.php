<?php
// C:\Users\ABHINAV\.gemini\antigravity\scratch\worksync\includes\footer.php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
$isLoggedIn = isLoggedIn();
?>

<?php if ($isLoggedIn): ?>
    </div> <!-- Close #content -->
</div> <!-- Close .wrapper -->
<?php endif; ?>

<!-- Bootstrap 5 JS Bundle CDN -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<!-- Custom app scripts -->
<script src="/worksync/assets/js/app.js"></script>

</body>
</html>
