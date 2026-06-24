(function () {
    'use strict';

    const getTheme = () => localStorage.getItem('cyberguard-theme') || 'dark';
    const setTheme = (theme) => {
        document.documentElement.setAttribute('data-theme', theme);
        localStorage.setItem('cyberguard-theme', theme);
        updateToggleIcon(theme);
    };

    function updateToggleIcon(theme) {
        document.querySelectorAll('#themeToggle, .theme-toggle').forEach(btn => {
            const icon = btn.querySelector('i');
            if (icon) {
                icon.className = theme === 'dark' ? 'fas fa-sun' : 'fas fa-moon';
            }
        });
    }

    setTheme(getTheme());

    document.addEventListener('DOMContentLoaded', () => {
        document.querySelectorAll('#themeToggle, .theme-toggle').forEach(btn => {
            btn.addEventListener('click', () => {
                const current = getTheme();
                setTheme(current === 'dark' ? 'light' : 'dark');
            });
        });
    });

    window.CyberGuardTheme = { getTheme, setTheme };
})();
