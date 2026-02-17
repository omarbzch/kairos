<style>
    #kairos-theme-toggle { position: fixed; top: 12px; right: 12px; z-index: 99999; }
    .kairos-toggle-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 8px 12px;
        border-radius: 12px;
        border: 1px solid rgba(0,0,0,0.06);
        background: linear-gradient(180deg, rgba(255,255,255,0.9), rgba(255,255,255,0.85));
        color: #0b2233;
        font-weight: 600;
        box-shadow: 0 6px 18px rgba(8,20,30,0.08);
        transition: transform .12s ease, box-shadow .12s ease, background .12s ease;
        backdrop-filter: blur(6px);
    }
    .kairos-toggle-btn:hover { transform: translateY(-2px); box-shadow: 0 10px 28px rgba(8,20,30,0.12); }
    .kairos-toggle-btn:active { transform: translateY(0); }
    .kairos-toggle-icon { font-size: 14px; line-height: 1; }
    .dark .kairos-toggle-btn, body.dark-mode .kairos-toggle-btn {
        background: linear-gradient(180deg, rgba(17,24,39,0.85), rgba(10,15,25,0.8));
        color: #f6f9fb;
        border: 1px solid rgba(255,255,255,0.06);
        box-shadow: 0 8px 26px rgba(0,0,0,0.45);
    }
    html.dark, body.dark-mode {
        background-color: #071223 !important;
        color: #e6f3f8 !important;
    }
    html.dark h1, body.dark-mode h1 { color: #ffffff !important; }
    html.dark .card, body.dark-mode .card {
        background-color: #0f1724 !important;
        color: #e6f3f8 !important;
        border-color: rgba(255,255,255,0.04) !important;
        box-shadow: 0 8px 30px rgba(2,6,12,0.6);
    }
    html.dark .card .card-header, body.dark-mode .card .card-header {
        background: transparent !important;
        border-bottom: 1px solid rgba(255,255,255,0.03) !important;
        color: #e6f3f8 !important;
    }
    html.dark .table, body.dark-mode .table {
        color: #e6f3f8 !important;
        background-color: transparent !important;
    }
    html.dark .table thead th, body.dark-mode .table thead th {
        color: #cfeaf7 !important;
        background-color: rgba(255,255,255,0.02) !important;
        border-bottom: 1px solid rgba(255,255,255,0.04) !important;
    }
    html.dark .table tbody td, body.dark-mode .table tbody td {
        border-top: 1px solid rgba(255,255,255,0.02) !important;
    }
    html.dark .form-control, body.dark-mode .form-control {
        background-color: #0b1220 !important;
        color: #e6f3f8 !important;
        border: 1px solid rgba(255,255,255,0.06) !important;
        box-shadow: none !important;
    }
    html.dark .form-control:focus, body.dark-mode .form-control:focus {
        border-color: rgba(99,181,255,0.6) !important;
        box-shadow: 0 0 0 0.2rem rgba(99,181,255,0.08) !important;
    }
    html.dark .btn, body.dark-mode .btn {
        background-image: none !important;
        border-color: rgba(255,255,255,0.06) !important;
        color: #e6f3f8 !important;
    }
    html.dark .btn-primary, body.dark-mode .btn-primary {
        background-color: #0b8bd6 !important;
        border-color: #0a7ac0 !important;
        color: #fff !important;
        box-shadow: 0 6px 18px rgba(11,139,214,0.18);
    }
    html.dark .alert, body.dark-mode .alert {
        background-color: #0b1722 !important;
        color: #e6f3f8 !important;
        border-color: rgba(255,255,255,0.03) !important;
    }
    html.dark a, body.dark-mode a { color: #7fd3ff !important; }
    html.dark a:hover, body.dark-mode a:hover { color: #bfefff !important; }
    html.dark .main-sidebar, body.dark-mode .main-sidebar {
        background-color: #071223 !important;
        color: #e6f3f8 !important;
    }
    html.dark .main-sidebar .nav-link, body.dark-mode .main-sidebar .nav-link {
        color: #cfeaf7 !important;
    }
    html.dark .badge, body.dark-mode .badge { background-color: rgba(255,255,255,0.08) !important; color: #e6f3f8 !important; }
    .sr-only { position: absolute; width: 1px; height: 1px; padding: 0; margin: -1px; overflow: hidden; clip: rect(0,0,0,0); white-space: nowrap; border: 0; }
</style>

<div id="kairos-theme-toggle">
    <button id="kairos-theme-btn" type="button" class="kairos-toggle-btn" aria-label="Alternar tema" title="Alternar tema claro/oscuro">
        <span id="kairos-theme-icon" class="kairos-toggle-icon">🌙</span>
        <span class="sr-only">Alternar tema</span>
    </button>
</div>

<script>
    (function () {
        const storageKey = 'kairos_theme';
        const btn = document.getElementById('kairos-theme-btn');
        const icon = document.getElementById('kairos-theme-icon');

        function applyTheme(theme) {
            if (!document || !document.documentElement) return;
            const root = document.documentElement;
            const body = document.body;
            if (theme === 'dark') {
                root.classList.add('dark');
                if (body) body.classList.add('dark-mode');
                if (icon) icon.textContent = '☀️';
                try {
                    const navs = document.querySelectorAll('header.main-header, .main-header .navbar, nav.main-header, .navbar');
                    navs.forEach(el => {
                        el.classList.remove('navbar-light','navbar-white','bg-white','bg-primary');
                        el.classList.add('navbar-dark','bg-dark');
                        el.style.transition = 'background-color 0.25s ease, color 0.25s ease';
                    });
                } catch(e) { }
            } else {
                root.classList.remove('dark');
                if (body) body.classList.remove('dark-mode');
                if (icon) icon.textContent = '🌙';
                try {
                    const navs = document.querySelectorAll('header.main-header, .main-header .navbar, nav.main-header, .navbar');
                    navs.forEach(el => {
                        el.classList.remove('navbar-dark','bg-dark');
                        el.classList.add('navbar-light','navbar-white','bg-white');
                        el.style.transition = 'background-color 0.25s ease, color 0.25s ease';
                    });
                } catch(e) { }
            }
        }

        function readStoredTheme() {
            try {
                return localStorage.getItem(storageKey);
            } catch (e) {
                return null;
            }
        }

        function storeTheme(theme) {
            try {
                localStorage.setItem(storageKey, theme);
            } catch (e) {
            }
        }

        const stored = readStoredTheme();
        if (stored) {
            applyTheme(stored);
        } else {
            const prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
            applyTheme(prefersDark ? 'dark' : 'light');
        }

        if (btn) {
            btn.addEventListener('click', function () {
                const current = readStoredTheme() || (document.documentElement.classList.contains('dark') ? 'dark' : 'light');
                const next = current === 'dark' ? 'light' : 'dark';
                applyTheme(next);
                storeTheme(next);
            }, false);
        }

        window.kairosTheme = {
            get: () => readStoredTheme(),
            set: (t) => { applyTheme(t); storeTheme(t); }
        };
    })();
</script>
