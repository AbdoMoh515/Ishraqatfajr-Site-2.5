document.addEventListener('DOMContentLoaded', function () {
    // All possible toggle buttons across both layouts
    const toggleButtonDesktop = document.getElementById('modeToggleDesktop');
    const toggleButtonMobile = document.getElementById('modeToggleMobile');
    const dashboardToggle = document.getElementById('modeToggle'); // Dashboard toggle
    const body = document.body;

    function setTheme(theme) {
        // Apply theme classes
        body.classList.toggle('dark-mode', theme === 'dark');
        body.classList.toggle('light-mode', theme !== 'dark');

        // Update home layout toggle buttons
        if (toggleButtonDesktop) {
            toggleButtonDesktop.innerHTML = theme === 'dark'
                ? '<i class="fas fa-sun"></i>'
                : '<i class="fas fa-moon"></i>';
        }

        if (toggleButtonMobile) {
            toggleButtonMobile.innerHTML = theme === 'dark'
                ? '<i class="fas fa-sun"></i> <span>تبديل الوضع</span>'
                : '<i class="fas fa-moon"></i> <span>تبديل الوضع</span>';
        }

        // Update dashboard toggle button (if exists)
        if (dashboardToggle) {
            // Update dashboard toggle button appearance if needed
            dashboardToggle.classList.toggle('active', theme === 'dark');
        }

        // Save with unified key
        localStorage.setItem('theme', theme);
        
        // Also save with old dashboard key for backward compatibility
        localStorage.setItem('dashboardMode', theme);
    }

    function getTheme() {
        // Check for saved theme (prioritize 'theme' key)
        let savedTheme = localStorage.getItem('theme');
        
        // Fallback to old dashboard key if theme key doesn't exist
        if (!savedTheme) {
            const oldDashboardMode = localStorage.getItem('dashboardMode');
            if (oldDashboardMode) {
                savedTheme = oldDashboardMode;
                // Migrate to new key
                localStorage.setItem('theme', savedTheme);
            }
        }
        
        return savedTheme;
    }

    // Initialize theme on page load
    const savedTheme = getTheme();
    if (savedTheme) {
        setTheme(savedTheme);
    } else if (window.matchMedia('(prefers-color-scheme: dark)').matches) {
        setTheme('dark');
    } else {
        setTheme('light');
    }

    // Event listeners for all toggle buttons
    if (toggleButtonDesktop) {
        toggleButtonDesktop.addEventListener('click', (e) => {
            e.preventDefault();
            const newTheme = body.classList.contains('dark-mode') ? 'light' : 'dark';
            setTheme(newTheme);
        });
    }

    if (toggleButtonMobile) {
        toggleButtonMobile.addEventListener('click', (e) => {
            e.preventDefault();
            const newTheme = body.classList.contains('dark-mode') ? 'light' : 'dark';
            setTheme(newTheme);
        });
    }

    if (dashboardToggle) {
        dashboardToggle.addEventListener('click', (e) => {
            e.preventDefault();
            const newTheme = body.classList.contains('dark-mode') ? 'light' : 'dark';
            setTheme(newTheme);
        });
    }

    // Listen for storage changes (for sync between tabs/windows)
    window.addEventListener('storage', function(e) {
        if (e.key === 'theme' && e.newValue) {
            setTheme(e.newValue);
        }
    });
});