/* SmartCampus K-12 – Application JavaScript */

document.addEventListener('DOMContentLoaded', function () {
    'use strict';

    // ── Auto-dismiss flash messages ─────────────────────────────────────────
    document.querySelectorAll('.sc-flash').forEach(function (el) {
        setTimeout(function () {
            el.style.transition = 'opacity .5s';
            el.style.opacity = '0';
            setTimeout(function () { el.remove(); }, 500);
        }, 5000);
    });

    // ── Confirm dangerous actions ───────────────────────────────────────────
    document.querySelectorAll('[data-confirm]').forEach(function (el) {
        el.addEventListener('click', function (e) {
            if (!confirm(el.dataset.confirm)) {
                e.preventDefault();
            }
        });
    });

    // ── Grade input colour feedback (0-100 scale) ───────────────────────────
    document.querySelectorAll('input.grade-input').forEach(function (input) {
        function updateColor() {
            var v = parseFloat(input.value);
            input.classList.remove('is-valid', 'is-invalid');
            if (!isNaN(v)) {
                input.classList.add(v >= 75 ? 'is-valid' : 'is-invalid');
            }
        }
        input.addEventListener('input', updateColor);
        updateColor();
    });

    // ── Tooltip initialisation (Bootstrap 5) ───────────────────────────────
    var tooltipEls = document.querySelectorAll('[data-bs-toggle="tooltip"]');
    if (typeof bootstrap !== 'undefined') {
        tooltipEls.forEach(function (el) {
            new bootstrap.Tooltip(el);
        });
    }

    // ── Sidebar active-link highlight ──────────────────────────────────────
    var currentPath = window.location.pathname;
    document.querySelectorAll('.sc-sidebar .nav-link').forEach(function (link) {
        if (link.getAttribute('href') === currentPath) {
            link.classList.add('active');
        }
    });
});
