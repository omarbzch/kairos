<x-loading-overlay />

<style>
    /* Estilo del Botón de Tema en el Nav */
    .kairos-theme-btn {
        background: rgba(255, 255, 255, 0.9);
        border: none;
        border-radius: 50%;
        width: 38px;
        height: 38px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.2s ease;
        position: relative;
        overflow: hidden;
        outline: none !important;
        margin: 0 10px;
        box-shadow: 0 0 15px rgba(0, 0, 0, 0.1), 0 0 1px rgba(0, 0, 0, 0.05);
    }

    .kairos-theme-btn:hover {
        background: #ffffff;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.15);
    }

    .kairos-theme-btn i {
        font-size: 1.1rem;
        transition: transform 0.3s ease, opacity 0.2s ease;
    }

    /* Colores específicos por modo */
    .light-mode .kairos-theme-btn {
        color: #f39c12;
    }

    .dark-mode .kairos-theme-btn {
        color: #7fd3ff;
        background: rgba(15, 23, 42, 0.9);
    }

    /* Botones Globales (Modo Claro y Oscuro) */
    .btn-primary {
        background-color: #1F3A5A !important;
        border-color: #1F3A5A !important;
        color: #ffffff !important;
    }

    .btn-primary:hover {
        background-color: #162a45 !important;
        border-color: #162a45 !important;
    }

    /* --- CORRECCIONES MODO OSCURO GLOBAL --- */

    /* Logo KAIROS y Títulos de Secciones en modo oscuro */
    html.dark .brand-link,
    body.dark-mode .brand-link,
    html.dark .brand-link *,
    body.dark-mode .brand-link *,
    html.dark .brand-text,
    body.dark-mode .brand-text,
    html.dark .card-title,
    body.dark-mode .card-title,
    html.dark .card-header h3,
    body.dark-mode .card-header h3,
    html.dark .display-4,
    body.dark-mode .display-4 {
        color: #93c5fd !important; /* Azul cielo muy claro para máxima legibilidad */
        font-weight: bold !important;
        text-shadow: 0 0 15px rgba(147, 197, 253, 0.4);
    }

    /* Asegurar que el logo no tenga filtros que lo oscurezcan */
    html.dark .brand-link .brand-image,
    body.dark-mode .brand-link .brand-image {
        filter: brightness(1.2) !important;
    }

    /* Header/Navbar en modo oscuro */
    html.dark .main-header.navbar, body.dark-mode .main-header.navbar {
        background-color: #0f172a !important; /* Slate-900 */
        border-bottom: 1px solid rgba(255, 255, 255, 0.05) !important;
    }

    html.dark .main-header.navbar .nav-link, body.dark-mode .main-header.navbar .nav-link {
        color: #f1f5f9 !important; /* Slate-100 */
    }

    /* Forzar fondo oscuro en el contenedor de contenido */
    html.dark, body.dark-mode,
    html.dark .content-wrapper, body.dark-mode .content-wrapper {
        background-color: #020617 !important; /* Slate-950 */
        color: #f1f5f9 !important;
    }

    /* Sidebar en modo oscuro */
    html.dark .main-sidebar, body.dark-mode .main-sidebar {
        background-color: #0f172a !important; /* Slate-900 */
    }

    /* Tarjetas y Contenedores */
    html.dark .card, body.dark-mode .card {
        background-color: #0f172a !important; /* Slate-900 */
        border-color: rgba(255, 255, 255, 0.05) !important;
    }

    html.dark .card-header, body.dark-mode .card-header {
        border-bottom: 1px solid rgba(255, 255, 255, 0.05) !important;
    }

    /* Tablas */
    html.dark .table, body.dark-mode .table {
        color: #f1f5f9 !important;
    }

    /* CORRECCIÓN: Fondo de encabezados de tabla en modo oscuro */
    html.dark .table thead th, body.dark-mode .table thead th {
        background-color: #1e293b !important; /* Slate-800 */
        color: #60a5fa !important;
        border-color: rgba(255, 255, 255, 0.1) !important;
    }

    /* Quitar clases de fondo claro de Bootstrap/AdminLTE en modo oscuro */
    html.dark .thead-light th, body.dark-mode .thead-light th {
        background-color: #1e293b !important;
        color: #60a5fa !important;
    }

    /* Formularios */
    html.dark .form-control, body.dark-mode .form-control {
        background-color: #0f172a !important;
        color: #f1f5f9 !important;
        border: 1px solid rgba(255, 255, 255, 0.1) !important;
    }

    /* Ocultar inicialmente para evitar parpadeo */
    #kairos-theme-wrapper {
        display: none;
    }
</style>

<div id="kairos-theme-wrapper">
    <li class="nav-item d-flex align-items-center">
        <button id="kairos-theme-btn" type="button" class="kairos-theme-btn" title="Cambiar modo de color">
            <i id="theme-icon" class="fas fa-sun"></i>
        </button>
    </li>
</div>

<script>
    (function () {
        const storageKey = 'kairos_theme';
        const btn = document.getElementById('kairos-theme-btn');
        const icon = document.getElementById('theme-icon');
        const wrapper = document.getElementById('kairos-theme-wrapper');

        function applyTheme(theme) {
            if (!document || !document.documentElement) return;
            const root = document.documentElement;
            const body = document.body;

            if (theme === 'dark') {
                root.classList.add('dark');
                if (body) {
                    body.classList.add('dark-mode');
                    body.classList.remove('light-mode');
                }
                if (icon) {
                    icon.className = 'fas fa-moon';
                    icon.style.transform = 'scale(1.1)';
                }

                // Forzar clases de AdminLTE para el Navbar
                const navs = document.querySelectorAll('.main-header.navbar');
                navs.forEach(el => {
                    el.classList.remove('navbar-light', 'navbar-white');
                    el.classList.add('navbar-dark', 'bg-dark');
                });
            } else {
                root.classList.remove('dark');
                if (body) {
                    body.classList.remove('dark-mode');
                    body.classList.add('light-mode');
                }
                if (icon) {
                    icon.className = 'fas fa-sun';
                    icon.style.transform = 'scale(1)';
                }

                // Restaurar clases de AdminLTE para el Navbar
                const navs = document.querySelectorAll('.main-header.navbar');
                navs.forEach(el => {
                    el.classList.remove('navbar-dark', 'bg-dark');
                    el.classList.add('navbar-light', 'navbar-white');
                });
            }
        }

        function getStoredTheme() {
            try {
                return localStorage.getItem(storageKey);
            } catch (e) { return null; }
        }

        function setStoredTheme(theme) {
            try {
                localStorage.setItem(storageKey, theme);
            } catch (e) { }
        }

        function injectIntoNavbar() {
            const navbarRight = document.querySelector('.navbar-nav.ml-auto');
            if (navbarRight && wrapper) {
                const userMenu = navbarRight.querySelector('.user-menu');
                if (userMenu) {
                    navbarRight.insertBefore(wrapper.firstElementChild, userMenu);
                } else {
                    navbarRight.appendChild(wrapper.firstElementChild);
                }
                wrapper.remove();
            } else {
                setTimeout(injectIntoNavbar, 100);
            }
        }

        const initialTheme = getStoredTheme() ||
            (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');

        applyTheme(initialTheme);

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', injectIntoNavbar);
        } else {
            injectIntoNavbar();
        }

        if (btn) {
            btn.addEventListener('click', function () {
                const currentTheme = document.documentElement.classList.contains('dark') ? 'dark' : 'light';
                const nextTheme = currentTheme === 'dark' ? 'light' : 'dark';
                applyTheme(nextTheme);
                setStoredTheme(nextTheme);
            });
        }
    })();
</script>
