/* ============================================================
   responsive.js — Comportamiento responsive GLOBAL de CopiGaby
   Maneja el menú lateral en móvil/tablet: botón hamburguesa,
   overlay y cierre automático. Se carga desde viewMenuLateral.php,
   o sea, aplica a TODOS los módulos sin repetir código.
   ============================================================ */
(function () {
    'use strict';

    // ---------- Utilidades ----------
    function bodyOpen() { return document.body.classList.contains('cg-sidebar-open'); }
    function openSidebar() {
        document.body.classList.add('cg-sidebar-open');
        var backdrop = document.getElementById('cgSidebarBackdrop');
        if (backdrop) backdrop.classList.add('visible');
    }
    function closeSidebar() {
        document.body.classList.remove('cg-sidebar-open');
        var backdrop = document.getElementById('cgSidebarBackdrop');
        if (backdrop) backdrop.classList.remove('visible');
    }

    // ---------- Botón hamburguesa ----------
    // Se crea e inserta como el primer hijo del header superior de cada módulo
    function injectToggle() {
        if (document.getElementById('cgSidebarToggle')) return; // ya existe

        // Header del MÓDULO (fuera del <aside> del menú lateral).
        // El primer <header> del DOM es el del sidebar, así que lo excluimos.
        var header = Array.prototype.find.call(
            document.querySelectorAll('header'),
            function (h) { return !h.closest('aside'); }
        );
        if (!header) return;

        var btn = document.createElement('button');
        btn.type = 'button';
        btn.id = 'cgSidebarToggle';
        btn.className = 'cg-sidebar-toggle';
        btn.setAttribute('aria-label', 'Abrir menú');
        btn.innerHTML =
            '<svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">' +
            '<path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>';

        // El botón siempre queda como PRIMER elemento del header
        // (a la izquierda del logo/título en todos los módulos)
        header.insertBefore(btn, header.firstChild);

        btn.addEventListener('click', function () {
            bodyOpen() ? closeSidebar() : openSidebar();
        });
    }

    // ---------- Cierre con el overlay ----------
    document.addEventListener('click', function (e) {
        if (e.target && e.target.id === 'cgSidebarBackdrop') closeSidebar();
    });

    // ---------- Cerrar con la tecla ESC ----------
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && bodyOpen()) closeSidebar();
    });

    // ---------- Al volver a escritorio, restaurar todo ----------
    window.addEventListener('resize', function () {
        if (window.innerWidth >= 1024) closeSidebar();
    });

    // ---------- Arranque ----------
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', injectToggle);
    } else {
        injectToggle();
    }

    // Navegación AJAX entre módulos: al cambiar de vista el header
    // se reemplaza por uno nuevo sin el botón, así que lo re-inyectamos.
    document.addEventListener('copigaby:contentReady', injectToggle);
    document.addEventListener('copigaby:navigated', injectToggle);

    // Red de seguridad: revisa periódicamente que el botón exista
    // (cubre cualquier otra forma de recarga de contenido)
    setInterval(function () {
        if (!document.getElementById('cgSidebarToggle')) injectToggle();
    }, 500);
})();
