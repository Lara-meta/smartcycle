document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[data-progress]').forEach((bar) => {
        const progress = Math.max(0, Math.min(100, Number(bar.dataset.progress) || 0));
        bar.style.width = `${progress}%`;
    });
    
    const sidebar = document.getElementById('scSidebar');
    const openBtn = document.getElementById('sidebarOpenBtn');

    if (openBtn && sidebar) {
        openBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            toggleSmartSidebar(true);
        });
    }

    document.addEventListener('click', (e) => {
        if (sidebar && !sidebar.contains(e.target) && openBtn && !openBtn.contains(e.target)) {
            if (!sidebar.classList.contains('sc-sidebar-collapsed')) {
            }
        }
    });

});

function toggleSmartSidebar(show) {
    const sidebar = document.getElementById('scSidebar');
    const openBtn = document.getElementById('sidebarOpenBtn');
    
    if (!sidebar || !openBtn) return;

    if (show) {
        sidebar.classList.remove('sc-sidebar-collapsed');
        openBtn.classList.remove('sc-sidebar-toggle-visible');
    } else {
        sidebar.classList.add('sc-sidebar-collapsed');
        openBtn.classList.add('sc-sidebar-toggle-visible');
    }
}

function switchTab(tabId, element) {
    document.querySelectorAll('.tab-content').forEach(tab => {
        tab.classList.remove('active');
    });
    
    document.querySelectorAll('.nav-item').forEach(btn => {
        btn.classList.remove('active');
    });

    const targetTab = document.getElementById(tabId);
    if (targetTab) targetTab.classList.add('active');
    if (element) element.classList.add('active');
}

function previewAvatar(event) {
    const file = event.target.files[0];
    const avatarImg = document.getElementById('avatarImage');
    
    if (file && avatarImg) {
        const reader = new FileReader();
        reader.onload = function(e) {
            avatarImg.src = e.target.result;
        };
        reader.readAsDataURL(file);
    }
}
