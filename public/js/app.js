/* ============================================================
   KasirFnB — Global App JavaScript
   File: public/js/app.js
   ============================================================ */

document.addEventListener('DOMContentLoaded', function () {

    /* ── Sidebar toggle (mobile) ─────────────────────────── */
    const sidebar        = document.getElementById('sidebar');
    const overlay        = document.getElementById('sidebar-overlay');
    const toggleBtn      = document.getElementById('sidebar-toggle');

    function openSidebar() {
        if (!sidebar) return;
        sidebar.classList.add('open');
        overlay.classList.add('visible');
        document.body.style.overflow = 'hidden';
    }

    function closeSidebar() {
        if (!sidebar) return;
        sidebar.classList.remove('open');
        overlay.classList.remove('visible');
        document.body.style.overflow = '';
    }

    if (toggleBtn)  toggleBtn.addEventListener('click', openSidebar);
    if (overlay)    overlay.addEventListener('click', closeSidebar);

    /* ── Auto-dismiss flash after 4 s ───────────────────── */
    ['flash-success', 'flash-error'].forEach(function (id) {
        var el = document.getElementById(id);
        if (el) {
            setTimeout(function () {
                el.style.transition = 'opacity 0.4s ease';
                el.style.opacity    = '0';
                setTimeout(function () { el.remove(); }, 400);
            }, 4000);
        }
    });

    /* ── Confirm delete forms ────────────────────────────── */
    document.querySelectorAll('form[data-confirm]').forEach(function (form) {
        form.addEventListener('submit', function (e) {
            if (!confirm(form.dataset.confirm)) {
                e.preventDefault();
            }
        });
    });

});

/* ── Utility: format Rupiah ──────────────────────────────── */
function formatRupiah(number) {
    return 'Rp ' + Math.round(number).toLocaleString('id-ID');
}
