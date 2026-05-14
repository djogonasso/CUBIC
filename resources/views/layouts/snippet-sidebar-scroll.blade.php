{{--
|=================================================================
| CUBIC BANK — Sidebar Active Menu Scroll
| À coller dans votre layout principal (ex: resources/views/layouts/app.blade.php)
| JUSTE AVANT la balise @endsection de la section @push('js')
|
| Si votre layout est adminlte::page, ajoutez ce bloc dans chaque
| vue qui étend ce layout, OU mieux : créez un layout intermédiaire
| resources/views/layouts/cubic.blade.php qui extends adminlte::page
| et mettez ce bloc une seule fois dedans.
|=================================================================
--}}

@push('js')
<script>
/**
 * CUBIC BANK — Auto-scroll sidebar vers le menu actif
 * Après rechargement, repositionne le sidebar sur l'item actif
 * pour que l'utilisateur n'ait pas à re-scroller.
 */
(function () {

    function scrollSidebarToActive() {
        var sidebar = document.querySelector('.sidebar');
        if (!sidebar) return;

        // Cherche l'item actif le plus profond dans l'arborescence
        var activeLink =
            sidebar.querySelector('.nav-treeview .nav-item.active > .nav-link') ||
            sidebar.querySelector('.nav-item.active > .nav-link');

        if (!activeLink) return;

        var sidebarRect  = sidebar.getBoundingClientRect();
        var itemRect     = activeLink.getBoundingClientRect();

        // Position relative de l'item dans le sidebar scrollable
        var relativeTop  = itemRect.top - sidebarRect.top + sidebar.scrollTop;

        // On centre l'item dans la zone visible (avec un offset de 60px pour respirer)
        var scrollTarget = relativeTop - (sidebar.clientHeight / 2) + 60;

        sidebar.scrollTo({
            top     : Math.max(0, scrollTarget),
            behavior: 'smooth'
        });
    }

    // AdminLTE anime l'ouverture des sous-menus en 300ms (sidebar_nav_animation_speed)
    // On attend 400ms pour être sûr que tout est déplié avant de scroller
    function init() {
        setTimeout(scrollSidebarToActive, 400);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }

    // Double sécurité : relance après window.load
    window.addEventListener('load', function () {
        setTimeout(scrollSidebarToActive, 450);
    });

})();
</script>
@endpush
