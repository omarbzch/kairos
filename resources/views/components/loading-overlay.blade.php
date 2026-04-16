<div id="custom-preloader" class="custom-preloader">
    <div class="preloader-content">
        <div class="spinner-container">
            <i class="fas fa-circle-notch fa-spin"></i>
        </div>
        <span class="loading-text">Cargando...</span>
    </div>
</div>

<style>
    .custom-preloader {
        position: fixed;
        /* Offset por la altura del navbar de AdminLTE (aprox 57px) */
        top: 57px; 
        left: 0;
        width: 100vw;
        height: calc(100vh - 57px);
        background-color: rgba(248, 249, 250, 0.9);
        backdrop-filter: blur(4px);
        -webkit-backdrop-filter: blur(4px);
        display: flex;
        align-items: center;
        justify-content: center;
        /* Z-index menor que el navbar (1035) y sidebar (1038) de AdminLTE */
        z-index: 1034; 
        transition: opacity 0.3s ease;
        pointer-events: all;
    }

    /* Cuando el sidebar está colapsado en AdminLTE, el contenido se expande. 
       El preloader al ser fixed y z-index 1034 ya respeta visualmente el sidebar si este tiene un z-index mayor.
    */

    .custom-preloader.fade-out {
        opacity: 0;
        pointer-events: none;
    }

    .preloader-content {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 15px;
        /* Ajuste para centrar visualmente respecto al contenido (no al total de la pantalla) */
        margin-left: 0; 
    }

    /* Media query para ajustar el centrado si el sidebar está presente (escritorio) */
    @media (min-width: 992px) {
        .preloader-content {
            margin-left: 125px; /* Mitad del ancho del sidebar aprox para compensar visualmente */
        }
    }

    .spinner-container i {
        font-size: 3rem;
        color: #1f3a5a;
    }

    .loading-text {
        font-size: 1rem;
        font-weight: 600;
        color: #1f3a5a;
        text-transform: uppercase;
        letter-spacing: 1px;
        animation: pulse-animation 1.5s ease-in-out infinite;
    }

    @keyframes pulse-animation {
        0%, 100% { opacity: 1; transform: scale(1); }
        50% { opacity: 0.6; transform: scale(0.95); }
    }
</style>

<script>
    (function() {
        const preloader = document.getElementById('custom-preloader');
        
        window.addEventListener('load', function() {
            setTimeout(() => {
                preloader.classList.add('fade-out');
            }, 200);
        });

        document.addEventListener('click', function(e) {
            const link = e.target.closest('a');
            if (link && 
                link.href && 
                link.href.startsWith(window.location.origin) && 
                !link.getAttribute('target') && 
                !link.href.includes('#') &&
                !link.classList.contains('nav-link') && // No mostrar en clics de navegación del sidebar si solo expanden menús
                !e.ctrlKey && !e.shiftKey && !e.metaKey && !e.altKey) {
                
                // Solo mostrar si el enlace no es un toggle del sidebar
                if (!link.dataset.widget) {
                    preloader.classList.remove('fade-out');
                }
            }
        });

        document.addEventListener('submit', function() {
            preloader.classList.remove('fade-out');
        });
    })();
</script>
