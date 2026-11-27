/* =====================================================
   dashboard.js
   Taruh di: public/js/dashboard.js
   ===================================================== */

document.addEventListener('DOMContentLoaded', function () {

    /* ── SET LEBAR BAR DISTRIBUSI ── */
    document.querySelectorAll('.bar-fill[data-pct]').forEach(function (el) {
        el.style.width = el.getAttribute('data-pct') + '%';
    });

    /* ── EFEK 3D TILT PADA STAT CARD ── */
    document.querySelectorAll('.scard').forEach(function (card) {
        card.addEventListener('mousemove', function (e) {
            const rect    = card.getBoundingClientRect();
            const x       = e.clientX - rect.left;
            const y       = e.clientY - rect.top;
            const cx      = rect.width  / 2;
            const cy      = rect.height / 2;
            const rotateX = ((y - cy) / cy) * -6;
            const rotateY = ((x - cx) / cx) *  6;

            card.style.transform =
                `perspective(600px) rotateX(${rotateX}deg) rotateY(${rotateY}deg) translateY(-3px)`;
        });

        card.addEventListener('mouseleave', function () {
            card.style.transform =
                'perspective(600px) rotateX(4deg) rotateY(-2deg)';
        });
    });

});