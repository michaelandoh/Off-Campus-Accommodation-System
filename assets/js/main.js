document.addEventListener("DOMContentLoaded", function () {
    console.log("HAFH JS Loaded.");

    // Example: confirm logout
    const logoutLinks = document.querySelectorAll('.logout-link');
    logoutLinks.forEach(link => {
        link.addEventListener('click', function (e) {
            if (!confirm('Are you sure you want to logout?')) {
                e.preventDefault();
            }
        });
    });
});
