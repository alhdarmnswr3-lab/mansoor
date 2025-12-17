document.addEventListener("DOMContentLoaded", function () {
    // 0. Theme Toggle Logic
    const themeToggle = document.getElementById("themeToggle");
    const icon = themeToggle?.querySelector("i");
    const html = document.documentElement;

    // Load saved theme
    const savedTheme = localStorage.getItem("theme");
    if (savedTheme) {
        html.setAttribute("data-theme", savedTheme);
        if (icon) {
            icon.className = savedTheme === "dark" ? "bi bi-sun fs-5" : "bi bi-moon-stars fs-5";
        }
    }

    if (themeToggle) {
        themeToggle.addEventListener("click", function () {
            const currentTheme = html.getAttribute("data-theme");
            const newTheme = currentTheme === "dark" ? "light" : "dark";

            html.setAttribute("data-theme", newTheme);
            localStorage.setItem("theme", newTheme);

            // Update Icon
            if (icon) {
                icon.className = newTheme === "dark" ? "bi bi-sun fs-5" : "bi bi-moon-stars fs-5";
            }
        });
    }

    // 0. Preloader Logic
    const preloader = document.getElementById("preloader");
    if (preloader) {
        window.addEventListener("load", function () {
            preloader.classList.add("fade-out");
        });
        // Fallback in case load event misfires
        setTimeout(() => {
            preloader.classList.add("fade-out");
        }, 1000);
    }

    // 1. Sidebar Toggle
    const sidebarCollapse = document.getElementById("sidebarCollapse");
    const sidebar = document.getElementById("sidebar");
    const overlay = document.getElementById("overlay");

    if (sidebarCollapse) {
        sidebarCollapse.addEventListener("click", function () {
            sidebar.classList.toggle("active");
            if (overlay) overlay.classList.toggle("active");
        });
    }

    if (overlay) {
        overlay.addEventListener("click", function () {
            sidebar.classList.remove("active");
            overlay.classList.remove("active");
        });
    }

    // 2. DataTables Initialization
    // Check if jQuery and DataTables are loaded
    if (typeof $ !== "undefined" && $.fn.DataTable) {
        $(".table").DataTable({
            language: {
                url: "//cdn.datatables.net/plug-ins/1.13.6/i18n/ar.json",
            },
            order: [], // Disable initial sort to keep server order if preferred
            responsive: true,
        });
    }

    // 3. Global Delete Confirmation (SweetAlert2)
    const deleteLinks = document.querySelectorAll('a[href*="delete"]');
    deleteLinks.forEach((link) => {
        link.addEventListener("click", function (e) {
            e.preventDefault();
            const href = this.getAttribute("href");

            if (typeof Swal !== "undefined") {
                Swal.fire({
                    title: "هل أنت متأكد؟",
                    text: "لا يمكن التراجع عن هذا الإجراء!",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#d33",
                    cancelButtonColor: "#3085d6",
                    confirmButtonText: "نعم، احذف",
                    cancelButtonText: "إلغاء",
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = href;
                    }
                });
            } else {
                // Fallback if Swal is not loaded
                if (confirm("هل أنت متأكد من الحذف؟")) {
                    window.location.href = href;
                }
            }
        });
    });
});
