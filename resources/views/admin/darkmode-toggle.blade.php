<x-loading-overlay />

<style>
    /* Estilo del Botón de Tema en el Nav */
    .kairos-theme-btn {
        background: rgba(255, 255, 255, 0.9);
        border: none;
        border-radius: 50%;
        width: 2.1rem; /* Tamaño estándar de la imagen de usuario en AdminLTE 3 (33.6px) */
        height: 2.1rem;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
        position: relative;
        overflow: hidden;
        outline: none !important;
        margin: 0 10px; /* Ajustado para estar alineado con otros iconos */
        margin-top: -2px; /* Pequeño ajuste para alinear con la imagen de usuario de AdminLTE */
        /* elevation-2 style shadow (estándar para elementos circulares en AdminLTE) */
        box-shadow: 0 3px 6px rgba(0,0,0,.16), 0 3px 6px rgba(0,0,0,.23) !important;
    }

    .kairos-theme-btn:hover {
        background: #ffffff;
        transform: scale(1.05);
        /* elevation-3 style shadow on hover */
        box-shadow: 0 10px 20px rgba(0,0,0,.19), 0 6px 6px rgba(0,0,0,.23) !important;
    }

    .kairos-theme-btn i {
        font-size: 1.1rem; /* Aumentado ligeramente para mejor visibilidad */
        transition: transform 0.3s ease, opacity 0.2s ease;
    }

    /* Colores específicos por modo */
    .light-mode .kairos-theme-btn {
        color: #f39c12;
    }

    .dark-mode .kairos-theme-btn {
        color: #7fd3ff;
        background: #343a40; /* Color gris oscuro típico de AdminLTE dark mode */
        /* Mantener la misma sombra que en modo claro, AdminLTE usa sombras consistentes */
        box-shadow: 0 3px 6px rgba(0,0,0,.2), 0 3px 6px rgba(0,0,0,.3) !important;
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

    /* Asegurar visibilidad de flecha en select */
    html.dark select.form-control, body.dark-mode select.form-control {
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%23f1f5f9' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='M6 8l4 4 4-4'/%3e%3c/svg%3e") !important;
    }

    /* Otros Botones en modo oscuro */
    html.dark .btn-secondary, body.dark-mode .btn-secondary {
        background-color: #1e293b !important; /* Slate-800 */
        border-color: rgba(255, 255, 255, 0.1) !important;
        color: #f1f5f9 !important;
    }

    html.dark .btn-secondary:hover, body.dark-mode .btn-secondary:hover {
        background-color: #334155 !important; /* Slate-700 */
    }

    html.dark .btn-link, body.dark-mode .btn-link {
        color: #60a5fa !important;
    }

    /* Hovers en Tablas */
    html.dark .table-hover tbody tr:hover, body.dark-mode .table-hover tbody tr:hover {
        background-color: rgba(255, 255, 255, 0.05) !important;
        color: #ffffff !important;
    }

    /* Alertas en modo oscuro */
    html.dark .alert-success, body.dark-mode .alert-success {
        background-color: rgba(6, 95, 70, 0.2) !important;
        border-color: rgba(16, 185, 129, 0.3) !important;
        color: #a7f3d0 !important;
    }

    html.dark .alert-danger, body.dark-mode .alert-danger {
        background-color: rgba(153, 27, 27, 0.2) !important;
        border-color: rgba(239, 68, 68, 0.3) !important;
        color: #fecaca !important;
    }

    /* Sidebar Hovers y Active */
    html.dark .nav-sidebar .nav-link:hover, body.dark-mode .nav-sidebar .nav-link:hover {
        background-color: rgba(255, 255, 255, 0.1) !important;
        color: #ffffff !important;
    }

    html.dark .nav-sidebar .nav-link.active, body.dark-mode .nav-sidebar .nav-link.active {
        background-color: #2563eb !important;
        color: #ffffff !important;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.3) !important;
    }

    /* Ajuste para iconos de calendario en inputs nativos */
    html.dark input[type="date"]::-webkit-calendar-picker-indicator,
    body.dark-mode input[type="date"]::-webkit-calendar-picker-indicator {
        filter: invert(1);
        cursor: pointer;
    }

    /* --- TIME PICKER MODO OSCURO --- */
    html.dark .time-picker-trigger, body.dark-mode .time-picker-trigger {
        background-color: #0f172a !important; /* Slate-900 para que coincida con otros inputs */
        color: #f1f5f9 !important;
        border: 1px solid rgba(255, 255, 255, 0.1) !important;
    }

    html.dark .time-picker-trigger:hover, body.dark-mode .time-picker-trigger:hover {
        background-color: #1e293b !important; /* Slate-800 */
    }

    html.dark .time-picker-dropdown, body.dark-mode .time-picker-dropdown {
        background-color: #0f172a !important; /* Slate-900 */
        border: 1px solid rgba(255, 255, 255, 0.2) !important;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5) !important;
    }

    html.dark .hour-btn, html.dark .minute-btn,
    body.dark-mode .hour-btn, body.dark-mode .minute-btn {
        color: #94a3b8 !important; /* Slate-400 */
    }

    html.dark .hour-btn:hover, html.dark .minute-btn:hover,
    body.dark-mode .hour-btn:hover, body.dark-mode .minute-btn:hover {
        background-color: #1e293b !important; /* Slate-800 */
        color: #f1f5f9 !important;
    }

    html.dark .hour-btn.bg-blue-600, html.dark .minute-btn.bg-blue-600,
    body.dark-mode .hour-btn.bg-blue-600, body.dark-mode .minute-btn.bg-blue-600 {
        background-color: #2563eb !important; /* Blue-600 */
        color: #ffffff !important;
    }

    html.dark .time-picker-done, body.dark-mode .time-picker-done {
        background-color: #1e293b !important; /* Slate-800 */
        color: #f1f5f9 !important;
        border: 1px solid rgba(255, 255, 255, 0.1) !important;
    }

    html.dark .time-picker-done:hover, body.dark-mode .time-picker-done:hover {
        background-color: #334155 !important; /* Slate-700 */
    }

    html.dark .time-picker-container label, body.dark-mode .time-picker-container label {
        color: #94a3b8 !important; /* Slate-400 */
    }

    html.dark .time-picker-dropdown .text-slate-400, body.dark-mode .time-picker-dropdown .text-slate-400 {
        color: #64748b !important; /* Slate-500 para títulos de columnas */
    }

    html.dark .time-picker-dropdown .text-slate-300, body.dark-mode .time-picker-dropdown .text-slate-300 {
        color: #94a3b8 !important; /* Slate-400 para los dos puntos separator para que se vea mejor */
    }

    /* Ocultar inicialmente para evitar parpadeo */
    #kairos-theme-wrapper {
        display: none;
    }

    /* --- ESTILOS MENÚ DE USUARIO (TIPO REACT) --- */
    .user-menu .dropdown-menu {
        border-radius: 1rem !important;
        border: 1px solid rgba(0,0,0,0.05) !important;
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05) !important;
        padding: 0.5rem 0 !important;
        min-width: 200px !important;
    }

    .dark-mode .user-menu .dropdown-menu {
        background-color: #1e293b !important;
        border-color: rgba(255,255,255,0.05) !important;
    }

    .user-menu .user-header-custom {
        padding: 0.75rem 1rem !important;
        border-bottom: 1px solid #f1f5f9 !important;
    }

    .dark-mode .user-menu .user-header-custom {
        border-bottom-color: rgba(255,255,255,0.05) !important;
    }

    .user-menu .user-name {
        font-size: 0.875rem !important;
        font-weight: 700 !important;
        color: #1e293b !important;
        margin-bottom: 0 !important;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .dark-mode .user-menu .user-name {
        color: #f1f5f9 !important;
    }

    .user-menu .user-email {
        font-size: 0.75rem !important;
        color: #64748b !important;
        margin-bottom: 0 !important;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .dark-mode .user-menu .user-email {
        color: #94a3b8 !important;
    }

    .user-menu .lang-section {
        padding: 0.75rem 1rem !important;
        border-bottom: 1px solid #f1f5f9 !important;
    }

    .dark-mode .user-menu .lang-section {
        border-bottom-color: rgba(255,255,255,0.05) !important;
    }

    .user-menu .lang-title {
        font-size: 10px !important;
        font-weight: 700 !important;
        color: #94a3b8 !important;
        text-transform: uppercase !important;
        letter-spacing: 0.05em !important;
        margin-bottom: 0.5rem !important;
    }

    .user-menu .lang-btns {
        display: flex !important;
        gap: 0.5rem !important;
    }

    .user-menu .lang-btn {
        flex: 1 !important;
        font-size: 11px !important;
        font-weight: 700 !important;
        padding: 0.25rem 0.5rem !important;
        border-radius: 0.375rem !important;
        text-align: center !important;
        transition: all 0.2s !important;
        border: none !important;
        text-decoration: none !important;
    }

    .user-menu .lang-btn-active {
        background-color: #1f3a5a !important;
        color: #ffffff !important;
    }

    .user-menu .lang-btn-inactive {
        background-color: #f8fafc !important;
        color: #475569 !important;
    }

    .user-menu .lang-btn-inactive:hover {
        background-color: #f1f5f9 !important;
    }

    .dark-mode .user-menu .lang-btn-inactive {
        background-color: #0f172a !important;
        color: #94a3b8 !important;
    }

    .dark-mode .user-menu .lang-btn-inactive:hover {
        background-color: #334155 !important;
    }

    .user-menu .logout-btn {
        width: 100% !important;
        display: flex !important;
        align-items: center !important;
        gap: 0.5rem !important;
        padding: 0.75rem 1rem !important;
        font-size: 0.875rem !important;
        color: #ef4444 !important;
        background: transparent !important;
        border: none !important;
        transition: background-color 0.2s !important;
        text-align: left !important;
    }

    .user-menu .logout-btn:hover {
        background-color: #fef2f2 !important;
    }

    .dark-mode .user-menu .logout-btn:hover {
        background-color: rgba(239, 68, 68, 0.1) !important;
    }
</style>

<div id="kairos-theme-wrapper">
    <li class="nav-item d-flex align-items-center">
        <button id="kairos-theme-btn" type="button" class="kairos-theme-btn" title="Cambiar modo de color">
            <i id="theme-icon" class="fas fa-sun"></i>
        </button>
    </li>
</div>

<template id="kairos-lang-template">
    <div class="user-header-custom">
        <p class="user-name">{{ auth()->user()->name }} {{ auth()->user()->surname }}</p>
        <p class="user-email">{{ auth()->user()->email }}</p>
    </div>
    <div class="lang-section">
        <p class="lang-title">{{ __('menu.Idioma') ?? 'Idioma' }}</p>
        <div class="lang-btns">
            <a href="{{ url('lang/es') }}" class="lang-btn {{ app()->getLocale() == 'es' ? 'lang-btn-active' : 'lang-btn-inactive' }}">ES</a>
            <a href="{{ url('lang/en') }}" class="lang-btn {{ app()->getLocale() == 'en' ? 'lang-btn-active' : 'lang-btn-inactive' }}">EN</a>
        </div>
    </div>
</template>

<script>
    (function () {
        const storageKey = 'kairos_theme';
        const btn = document.getElementById('kairos-theme-btn');
        const icon = document.getElementById('theme-icon');
        const wrapper = document.getElementById('kairos-theme-wrapper');
        const langTemplate = document.getElementById('kairos-lang-template');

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
                    
                    // Personalizar el menú desplegable del usuario
                    const dropdown = userMenu.querySelector('.dropdown-menu');
                    if (dropdown) {
                        // Limpiar el contenido original (opcional, pero mejor para el estilo React)
                        dropdown.innerHTML = '';
                        
                        // Insertar el contenido del template (Nombre, Email, Idioma)
                        if (langTemplate) {
                            dropdown.appendChild(langTemplate.content.cloneNode(true));
                        }
                        
                        // Añadir el botón de Logout con el estilo React
                        const logoutForm = document.createElement('form');
                        logoutForm.method = 'POST';
                        logoutForm.action = '{{ url("logout") }}';
                        
                        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';
                        const csrfInput = document.createElement('input');
                        csrfInput.type = 'hidden';
                        csrfInput.name = '_token';
                        csrfInput.value = csrfToken;
                        logoutForm.appendChild(csrfInput);
                        
                        const logoutBtn = document.createElement('button');
                        logoutBtn.type = 'submit';
                        logoutBtn.className = 'logout-btn';
                        logoutBtn.innerHTML = '<i class="fas fa-sign-out-alt"></i> {{ __("menu.Cerrar sesión") }}';
                        logoutForm.appendChild(logoutBtn);
                        
                        dropdown.appendChild(logoutForm);
                    }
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

