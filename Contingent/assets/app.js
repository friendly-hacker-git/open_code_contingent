/* Made with Open Code (AI) for the world */
(function () {
    const root = document.documentElement;
    const storedKey = 'ock-theme';
    const toggle = document.getElementById('theme-toggle');
    const browserLight = window.matchMedia ? window.matchMedia('(prefers-color-scheme: light)') : null;

    function applyTheme(theme) {
        root.dataset.theme = theme;
        if (!toggle) return;
        const label = toggle.querySelector('.theme-label');
        var i18n = window.I18N || window.OCK_I18N || { themeLabel: 'Theme', themeDark: 'Dark', themeLight: 'Light' };
        if (label) label.textContent = i18n.themeLabel + ': ' + (theme === 'dark' ? i18n.themeDark : i18n.themeLight);
        toggle.setAttribute('aria-label', theme === 'dark' ? 'Switch to light theme' : 'Switch to dark theme');
        toggle.setAttribute('aria-pressed', theme === 'dark' ? 'false' : 'true');
    }

    const manual = localStorage.getItem(storedKey);
    applyTheme(manual || (browserLight && browserLight.matches ? 'light' : 'dark'));

    if (browserLight && !manual) {
        const followBrowser = function (event) {
            if (!localStorage.getItem(storedKey)) {
                applyTheme(event.matches ? 'light' : 'dark');
            }
        };
        if (browserLight.addEventListener) {
            browserLight.addEventListener('change', followBrowser);
        } else if (browserLight.addListener) {
            browserLight.addListener(followBrowser);
        }
    }

    if (toggle) {
        toggle.addEventListener('click', function () {
            const next = root.dataset.theme === 'dark' ? 'light' : 'dark';
            localStorage.setItem(storedKey, next);
            applyTheme(next);
        });
    }

    document.querySelectorAll('.tab').forEach(function (tab) {
        tab.addEventListener('click', function () {
            const name = tab.dataset.panel;
            document.querySelectorAll('.tab').forEach(function (item) {
                item.classList.toggle('active', item === tab);
            });
            document.querySelectorAll('.panel').forEach(function (panel) {
                panel.classList.toggle('active', panel.id === 'panel-' + name);
            });
        });
    });

    document.querySelectorAll('[data-reveal]').forEach(function (button) {
        button.addEventListener('click', function () {
            const target = document.getElementById(button.dataset.reveal);
            if (!target) return;
            target.hidden = false;
            const input = target.querySelector('input');
            if (input) input.focus();
        });
    });

    document.querySelectorAll('.masked-row').forEach(function (row) {
        ['copy', 'contextmenu', 'selectstart'].forEach(function (eventName) {
            row.addEventListener(eventName, function (event) {
                event.preventDefault();
            });
        });
    });

    const bubble = document.getElementById('help-bubble');
    if (bubble) {
        document.querySelectorAll('[data-help]').forEach(function (item) {
            item.addEventListener('mouseenter', function () {
                bubble.textContent = item.dataset.help;
                bubble.classList.add('visible');
            });
            item.addEventListener('mouseleave', function () {
                bubble.classList.remove('visible');
            });
            item.addEventListener('mousemove', function (event) {
                bubble.style.left = event.clientX + 'px';
                bubble.style.top = event.clientY + 'px';
            });
        });
    }

    const backdrop = document.getElementById('modal-backdrop');
    document.querySelectorAll('[data-modal-open]').forEach(function (button) {
        button.addEventListener('click', function () {
            if (backdrop) backdrop.classList.add('open');
        });
    });
    document.querySelectorAll('[data-modal-close]').forEach(function (button) {
        button.addEventListener('click', function () {
            if (backdrop) backdrop.classList.remove('open');
        });
    });

    const toast = document.getElementById('toast');
    if (toast && window.location.search.indexOf('saved=1') !== -1) {
        toast.textContent = 'Settings saved';
        toast.classList.add('visible');
        window.setTimeout(function () { toast.classList.remove('visible'); }, 2600);
    }
})();
