/* main.js
   ONE listener. ONE source of truth. Do not paste a second copy below this.

   Two toggle buttons exist in the latest sidebar/header:
   - #menuToggle        -> inside sidebar, desktop collapse/expand
   - #mobileMenuTrigger -> floating button in header.php, mobile open
*/

document.addEventListener('DOMContentLoaded', function () {

    const sidebar        = document.getElementById('sidebar');
    const desktopToggle  = document.getElementById('menuToggle');
    const mobileTrigger  = document.getElementById('mobileMenuTrigger');

    const isMobile = () => window.innerWidth <= 768;

    if (sidebar) {

        // Restore collapsed state on desktop reload
        if (!isMobile() && localStorage.getItem('sidebarCollapsed') === 'true') {
            sidebar.classList.add('collapsed');
        }

        // Desktop hamburger — inside sidebar
        if (desktopToggle) {
            desktopToggle.addEventListener('click', () => {
                if (isMobile()) {
                    sidebar.classList.remove('mobile-open');
                } else {
                    sidebar.classList.toggle('collapsed');
                    localStorage.setItem(
                        'sidebarCollapsed',
                        sidebar.classList.contains('collapsed') ? 'true' : 'false'
                    );
                }
            });
        }

        // Mobile floating trigger — opens sidebar
        if (mobileTrigger) {
            mobileTrigger.addEventListener('click', () => {
                sidebar.classList.add('mobile-open');
            });
        }

        // Click outside closes mobile sidebar
        document.addEventListener('click', (e) => {
            if (isMobile() &&
                sidebar.classList.contains('mobile-open') &&
                !sidebar.contains(e.target) &&
                !(mobileTrigger && mobileTrigger.contains(e.target))) {
                sidebar.classList.remove('mobile-open');
            }
        });
    }

    /* ── DARK MODE TOGGLE ── */
    const themeBtn = document.getElementById('themeToggle');

    if (localStorage.getItem('theme') === 'dark') {
        document.body.classList.add('dark');
    }

    if (themeBtn) {
        themeBtn.addEventListener('click', () => {
            document.body.classList.toggle('dark');
            localStorage.setItem(
                'theme',
                document.body.classList.contains('dark') ? 'dark' : 'light'
            );
        });
    }

});