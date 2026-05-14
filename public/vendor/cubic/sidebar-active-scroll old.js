/**
 * CUBIC BANK — Sidebar Active Menu Scroll
 * =========================================
 * Après chaque chargement de page, détecte l'item de menu marqué
 * "active" dans le sidebar AdminLTE et scrolle jusqu'à lui,
 * de façon à ce que l'utilisateur retrouve exactement sa position.
 *
 * INSTALLATION :
 * Coller ce bloc dans la section @push('js') de votre layout principal,
 * OU inclure ce fichier via <script src="{{ asset('js/sidebar-active-scroll.js') }}">
 * après les scripts AdminLTE.
 */

(function () {
    /**
     * Attend que le DOM et les animations AdminLTE soient prêtes,
     * puis scroll le sidebar vers l'item actif.
     */
    function scrollSidebarToActive() {
        // Sélectionner le conteneur scrollable du sidebar AdminLTE
        var sidebar = document.querySelector('.sidebar');
        if (!sidebar) return;

        // Chercher l'item de menu actif le plus profond (sous-menu leaf)
        var activeItem = sidebar.querySelector('.nav-item.menu-open > .nav-treeview .nav-item.active > .nav-link')
                      || sidebar.querySelector('.nav-item.active > .nav-link')
                      || sidebar.querySelector('.active');

        if (!activeItem) return;

        // Calculer la position relative au sidebar
        var sidebarTop    = sidebar.getBoundingClientRect().top;
        var itemTop       = activeItem.getBoundingClientRect().top;
        var itemRelTop    = itemTop - sidebarTop + sidebar.scrollTop;

        // Centrer l'item dans la zone visible du sidebar (offset de 80px)
        var scrollTarget  = itemRelTop - (sidebar.clientHeight / 2) + 80;

        sidebar.scrollTo({
            top     : Math.max(0, scrollTarget),
            behavior: 'smooth'
        });
    }

    /**
     * AdminLTE ouvre les sous-menus avec une animation (300 ms par défaut).
     * On attend la fin de cette animation avant de scroller.
     */
    function initScroll() {
        // Délai = durée animation AdminLTE (sidebar_nav_animation_speed = 300ms) + marge
        setTimeout(scrollSidebarToActive, 350);
    }

    // Lancement au chargement complet de la page
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initScroll);
    } else {
        initScroll();
    }

    // Lancement aussi après window.load (au cas où AdminLTE initialise après DOMContentLoaded)
    window.addEventListener('load', function () {
        setTimeout(scrollSidebarToActive, 400);
    });
})();
