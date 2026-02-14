{{-- Dark mode toggle partial for admin views --}}
<style>
    /* Minimal modern toggle button */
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
    /* Dark variant */
    .dark .kairos-toggle-btn, body.dark-mode .kairos-toggle-btn {
        background: linear-gradient(180deg, rgba(17,24,39,0.85), rgba(10,15,25,0.8));
        color: #f6f9fb;
        border: 1px solid rgba(255,255,255,0.06);
        box-shadow: 0 8px 26px rgba(0,0,0,0.45);
    }
    /* Visually-hidden for accessibility */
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
                if (body) body.classList.add('dark-mode'); // AdminLTE compatible
                if (icon) icon.textContent = '☀️';
                // Update admin navs (AdminLTE selectors)
                try {
                    const navs = document.querySelectorAll('header.main-header, .main-header .navbar, nav.main-header, .navbar');
                    navs.forEach(el => {
                        el.classList.remove('navbar-light','navbar-white','bg-white','bg-primary');
                        el.classList.add('navbar-dark','bg-dark');
                        el.style.transition = 'background-color 0.25s ease, color 0.25s ease';
                    });
                } catch(e) { /* ignore */ }
            } else {
                root.classList.remove('dark');
                if (body) body.classList.remove('dark-mode');
                if (icon) icon.textContent = '🌙';
                // Revert admin navs to light
                try {
                    const navs = document.querySelectorAll('header.main-header, .main-header .navbar, nav.main-header, .navbar');
                    navs.forEach(el => {
                        el.classList.remove('navbar-dark','bg-dark');
                        el.classList.add('navbar-light','navbar-white','bg-white');
                        el.style.transition = 'background-color 0.25s ease, color 0.25s ease';
                    });
                } catch(e) { /* ignore */ }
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
                // ignore
            }
        }

        // Init: prefer stored, otherwise system preference
        const stored = readStoredTheme();
        if (stored) {
            applyTheme(stored);
        } else {
            const prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
            applyTheme(prefersDark ? 'dark' : 'light');
        }

        // Attach event
        if (btn) {
            btn.addEventListener('click', function () {
                const current = readStoredTheme() || (document.documentElement.classList.contains('dark') ? 'dark' : 'light');
                const next = current === 'dark' ? 'light' : 'dark';
                applyTheme(next);
                storeTheme(next);
            }, false);
        }

        // Expose for debugging
        window.kairosTheme = {
            get: () => readStoredTheme(),
            set: (t) => { applyTheme(t); storeTheme(t); }
        };
    })();
</script>
