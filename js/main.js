document.addEventListener('DOMContentLoaded', function () {
    const hamburger = document.getElementById('sc-hamburger');
    const sidebar = document.getElementById('sc-sidebar');
    const overlay = document.getElementById('sc-overlay');

    function openSidebar() {
        sidebar.classList.add('sc-sidebar-open');
        overlay.classList.add('sc-overlay-active');
    }

    function closeSidebar() {
        sidebar.classList.remove('sc-sidebar-open');
        overlay.classList.remove('sc-overlay-active');
    }

    function toggleSidebar() {
        sidebar.classList.contains('sc-sidebar-open') ? closeSidebar() : openSidebar();
    }

    if (hamburger) hamburger.addEventListener('click', toggleSidebar);
    if (overlay) overlay.addEventListener('click', closeSidebar);

    if (sidebar) {
        sidebar.querySelectorAll('a').forEach(function (link) {
            link.addEventListener('click', closeSidebar);
        });
    }

    const profileBtn = document.getElementById('sc-profile-btn');
    const profileDropdown = document.getElementById('sc-profile-dropdown');
    const notificationBtn = document.getElementById('sc-notif-btn');
    const notificationDropdown = document.getElementById('sc-notification-dropdown');

    if (notificationBtn && notificationDropdown) {
        notificationBtn.addEventListener('click', function (e) {
            e.stopPropagation();
            const isOpen = notificationDropdown.classList.toggle('sc-notification-open');
            notificationBtn.setAttribute('aria-expanded', String(isOpen));
            if (profileDropdown) profileDropdown.classList.remove('sc-dropdown-open');
        });
    }

    if (profileBtn && profileDropdown) {
        profileBtn.addEventListener('click', function (e) {
            e.stopPropagation();
            profileDropdown.classList.toggle('sc-dropdown-open');
            if (notificationDropdown) notificationDropdown.classList.remove('sc-notification-open');
        });

        document.addEventListener('click', function (e) {
            if (!profileDropdown.contains(e.target) && e.target !== profileBtn) {
                profileDropdown.classList.remove('sc-dropdown-open');
            }
            if (notificationDropdown && !notificationDropdown.contains(e.target) && e.target !== notificationBtn) {
                notificationDropdown.classList.remove('sc-notification-open');
                notificationBtn.setAttribute('aria-expanded', 'false');
            }
        });
    }
});
