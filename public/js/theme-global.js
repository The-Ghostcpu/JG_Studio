(function () {
    var THEME_KEY = 'lienzo-theme';
    var SUN_ICON =
        '<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="4"></circle><line x1="12" y1="2" x2="12" y2="5"></line><line x1="12" y1="19" x2="12" y2="22"></line><line x1="2" y1="12" x2="5" y2="12"></line><line x1="19" y1="12" x2="22" y2="12"></line><line x1="4.9" y1="4.9" x2="7" y2="7"></line><line x1="17" y1="17" x2="19.1" y2="19.1"></line><line x1="17" y1="7" x2="19.1" y2="4.9"></line><line x1="4.9" y1="19.1" x2="7" y2="17"></line></svg>';
    var MOON_ICON =
        '<svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor" aria-hidden="true"><path d="M20.742 13.045A8.088 8.088 0 0 1 10.955 3.26a1 1 0 0 0-1.129-1.316A10.001 10.001 0 1 0 22.056 14.17a1 1 0 0 0-1.314-1.125z"></path></svg>';

    function getPreferredTheme() {
        var saved = null;
        try {
            saved = localStorage.getItem(THEME_KEY);
        } catch (e) {
            saved = null;
        }

        if (saved === 'dark' || saved === 'light') {
            return saved;
        }

        var prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
        return prefersDark ? 'dark' : 'light';
    }

    function applyTheme(theme) {
        document.documentElement.setAttribute('data-theme', theme);
        var isDark = theme === 'dark';

        document.querySelectorAll('[data-theme-toggle]').forEach(function (btn) {
            btn.setAttribute('aria-pressed', String(isDark));
            btn.setAttribute('aria-label', isDark ? 'Cambiar a modo claro' : 'Cambiar a modo oscuro');

            var icon = btn.querySelector('[data-theme-icon]');
            if (icon) {
                icon.innerHTML = isDark ? SUN_ICON : MOON_ICON;
            }
        });
    }

    function saveTheme(theme) {
        try {
            localStorage.setItem(THEME_KEY, theme);
        } catch (e) {
            // ignore
        }
    }

    function ensureButtonStructure(btn) {
        if (!btn.querySelector('[data-theme-icon]')) {
            var icon = document.createElement('span');
            icon.setAttribute('data-theme-icon', '');
            icon.innerHTML = MOON_ICON;
            btn.prepend(icon);
        }

        var label = btn.querySelector('[data-theme-label]');
        if (label) {
            label.remove();
        }
    }

    function createFloatingButtonIfMissing() {
        var existing = document.querySelector('[data-theme-toggle]');
        if (existing) {
            ensureButtonStructure(existing);
            return;
        }

        var btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'global-theme-toggle';
        btn.setAttribute('data-theme-toggle', '');
        btn.setAttribute('aria-label', 'Cambiar a modo oscuro');
        btn.setAttribute('aria-pressed', 'false');
        btn.innerHTML = '<span data-theme-icon>' + MOON_ICON + '</span>';
        document.body.appendChild(btn);
    }

    function bindToggleEvents() {
        document.querySelectorAll('[data-theme-toggle]').forEach(function (btn) {
            if (btn.dataset.themeBound === '1') return;
            btn.dataset.themeBound = '1';

            btn.addEventListener('click', function () {
                var current = document.documentElement.getAttribute('data-theme') || 'light';
                var next = current === 'dark' ? 'light' : 'dark';
                saveTheme(next);
                applyTheme(next);
            });
        });
    }

    function init() {
        createFloatingButtonIfMissing();
        bindToggleEvents();
        applyTheme(getPreferredTheme());
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();
