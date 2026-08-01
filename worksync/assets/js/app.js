// C:\Users\ABHINAV\.gemini\antigravity\scratch\worksync\assets\js\app.js

document.addEventListener("DOMContentLoaded", function () {
    // Sidebar toggle behavior
    const sidebarCollapse = document.getElementById("sidebarCollapse");
    const sidebar = document.getElementById("sidebar");
    
    if (sidebarCollapse && sidebar) {
        sidebarCollapse.addEventListener("click", function () {
            sidebar.classList.toggle("active");
        });
    }

    // Auto-dismiss alert messages after 5 seconds
    const alerts = document.querySelectorAll(".alert-dismissible");
    alerts.forEach(function (alert) {
        setTimeout(function () {
            if (typeof bootstrap !== 'undefined' && bootstrap.Alert) {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            } else {
                alert.style.transition = "opacity 0.5s ease";
                alert.style.opacity = "0";
                setTimeout(() => alert.remove(), 500);
            }
        }, 5000);
    });

    // Delete item confirmation
    const deleteButtons = document.querySelectorAll(".btn-delete-confirm");
    deleteButtons.forEach(function (button) {
        button.addEventListener("click", function (event) {
            const message = button.getAttribute("data-confirm-message") || "Are you sure you want to delete this item?";
            if (!confirm(message)) {
                event.preventDefault();
            }
        });
    });
});
