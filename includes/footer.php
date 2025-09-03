        </div> <!-- Close content-wrapper -->
    </div> <!-- Close main-content -->
</div> <!-- Close d-flex -->

<footer class="bg-dark text-light pt-5 pb-4" style="margin-left: 250px;">
    <div class="container">
        <div class="row">
            <!-- About -->
            <div class="col-md-4 mb-4">
                <h5 class="text-warning">About Us</h5>
                <p>
                    <strong>Home Away From Home</strong> connects students with verified landlords to find safe, affordable accommodation near their campus.
                </p>
            </div>

            <!-- Quick Links -->
            <div class="col-md-4 mb-4">
                <h5 class="text-warning">Quick Links</h5>
                <ul class="list-unstyled">
                    <li><a href="/nan_ana/index.php" class="text-light text-decoration-none"><i class="bi bi-house-door me-2"></i> Home</a></li>
                    <li><a href="/nan_ana/register.php" class="text-light text-decoration-none"><i class="bi bi-person-plus me-2"></i> Register</a></li>
                    <li><a href="/nan_ana/login.php" class="text-light text-decoration-none"><i class="bi bi-box-arrow-in-right me-2"></i> Login</a></li>
                    <li><a href="/nan_ana/help.php" class="text-light text-decoration-none"><i class="bi bi-question-circle me-2"></i> Help & Support</a></li>
                    <li><a href="/nan_ana/includes/terms.php" class="text-light text-decoration-none"><i class="bi bi-file-earmark-text me-2"></i> Terms & Conditions</a></li>
                </ul>
            </div>

            <!-- Contact -->
            <div class="col-md-4 mb-4" id="contact">
                <h5 class="text-warning">Contact Info</h5>
                <p><i class="bi bi-envelope-fill me-2"></i> support@hafh.com</p>
                <p><i class="bi bi-telephone-fill me-2"></i> +233 554 335 765</p>
                <p><i class="bi bi-geo-alt-fill me-2"></i> University Avenue, Kumasi, Ghana</p>
            </div>
        </div>

        <hr class="bg-light">
        <div class="text-center">
            <img src="/nan_ana/assets/img/logo.png" alt="Logo" style="height: 40px;" class="mb-2">
            <p class="mb-0">&copy; <?= date('Y') ?> <strong>Home Away From Home</strong>. All rights reserved.</p>
            <small>Designed for student housing communities in Kumasi Technical</small>
        </div>
    </div>
</footer>

<!-- Scroll to Top Button -->
<button onclick="topFunction()" id="scrollTopBtn" title="Go to top" class="btn btn-warning shadow">
    <i class="bi bi-arrow-up"></i>
</button>

<script>
    const scrollBtn = document.getElementById("scrollTopBtn");
    window.onscroll = () => {
        scrollBtn.style.display = window.scrollY > 100 ? "block" : "none";
    };
    function topFunction() {
        document.documentElement.scrollTop = 0;
    }

    // Mobile sidebar toggle function
    function toggleSidebar() {
        const sidebar = document.getElementById('sidebar');
        sidebar.classList.toggle('show');
    }

    // Close sidebar when clicking outside on mobile
    document.addEventListener('click', function(event) {
        const sidebar = document.getElementById('sidebar');
        const mobileToggle = document.querySelector('.mobile-menu-toggle');
        
        if (window.innerWidth <= 768) {
            if (!sidebar.contains(event.target) && !mobileToggle.contains(event.target)) {
                sidebar.classList.remove('show');
            }
        }
    });

    // Dashboard sidebar toggle function
    function toggleDashboardSidebar() {
        const body = document.body;
        if (body.classList.contains('sidebar-visible')) {
            body.classList.remove('sidebar-visible');
            localStorage.setItem('sidebarVisible', 'false');
        } else {
            body.classList.add('sidebar-visible');
            localStorage.setItem('sidebarVisible', 'true');
        }
    }

    // Restore sidebar state on page load
    document.addEventListener('DOMContentLoaded', function() {
        if (localStorage.getItem('sidebarVisible') === 'true') {
            document.body.classList.add('sidebar-visible');
        }
        
        // Initialize tooltips
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    });

    // Keyboard shortcut for sidebar toggle (Press 'S' key)
    document.addEventListener('keydown', function(event) {
        if (event.key.toLowerCase() === 's' && document.body.classList.contains('dashboard-header-active')) {
            event.preventDefault();
            toggleDashboardSidebar();
        }
    });

    // Initialize Bootstrap dropdowns
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize all dropdowns
        var dropdownElementList = [].slice.call(document.querySelectorAll('.dropdown-toggle'));
        var dropdownList = dropdownElementList.map(function (dropdownToggleEl) {
            return new bootstrap.Dropdown(dropdownToggleEl);
        });
    });
</script>

<style>
    #scrollTopBtn {
        display: none;
        position: fixed;
        bottom: 25px;
        right: 25px;
        z-index: 999;
        border-radius: 50%;
        padding: 10px 15px;
    }

    /* Footer alignment respects sidebar visibility */
    body.dashboard-header-active footer {
        margin-left: 0 !important;
        width: 100% !important;
    }
    
    body.sidebar-visible footer {
        margin-left: 250px !important;
        width: calc(100% - 250px) !important;
    }
</style>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="/nan_ana/assets/js/main.js"></script>
</body>
</html>
