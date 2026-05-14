<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Title
    |--------------------------------------------------------------------------
    */

    'title'        => 'CUBIC BANK',
    'title_prefix' => '',
    'title_postfix' => ' — CUBIC BANK',

    /*
    |--------------------------------------------------------------------------
    | Favicon
    |--------------------------------------------------------------------------
    */

    'use_ico_only'    => false,
    'use_full_favicon' => false,

    /*
    |--------------------------------------------------------------------------
    | Google Fonts
    |--------------------------------------------------------------------------
    */

    'google_fonts' => [
        'allowed' => true,
    ],

    /*
    |--------------------------------------------------------------------------
    | Admin Panel Logo
    | ⚠ CORRECTION : clé unique (suppression des doublons logo/auth_logo/preloader)
    |--------------------------------------------------------------------------
    */

    'logo'             => '<b>CUBIC</b> BANK',
    'logo_img'         => 'vendor/adminlte/dist/img/AdminLTELogo.png',
    'logo_img_class'   => 'brand-image img-circle elevation-3',
    'logo_img_xl'      => null,
    'logo_img_xl_class'=> 'brand-image-xs',
    'logo_img_alt'     => 'CUBIC BANK',

    /*
    |--------------------------------------------------------------------------
    | Authentication Logo
    |--------------------------------------------------------------------------
    */

    'auth_logo' => [
        'enabled' => false,
        'img' => [
            'path'   => 'vendor/adminlte/dist/img/AdminLTELogo.png',
            'alt'    => 'CUBIC BANK',
            'class'  => '',
            'width'  => 50,
            'height' => 50,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Preloader Animation
    |--------------------------------------------------------------------------
    */

    'preloader' => [
        'enabled' => true,
        'mode'    => 'fullscreen',
        'img'     => [
            'path'   => 'vendor/adminlte/dist/img/AdminLTELogo.png',
            'alt'    => 'CUBIC BANK',
            'effect' => 'animation__shake',
            'width'  => 60,
            'height' => 60,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | User Menu
    |--------------------------------------------------------------------------
    */

    'usermenu_enabled'    => true,
    'usermenu_header'     => false,
    'usermenu_header_class' => 'bg-primary',
    'usermenu_image'      => false,
    'usermenu_desc'       => false,
    'usermenu_profile_url'=> false,

    /*
    |--------------------------------------------------------------------------
    | Layout
    |--------------------------------------------------------------------------
    */

    'layout_topnav'      => null,
    'layout_boxed'       => null,
    'layout_fixed_sidebar' => true,
    'layout_fixed_navbar'  => null,
    'layout_fixed_footer'  => null,
    'layout_dark_mode'     => null,

    /*
    |--------------------------------------------------------------------------
    | Authentication Views Classes
    |--------------------------------------------------------------------------
    */

    'classes_auth_card'   => 'card-outline card-primary',
    'classes_auth_header' => '',
    'classes_auth_body'   => '',
    'classes_auth_footer' => '',
    'classes_auth_icon'   => '',
    'classes_auth_btn'    => 'btn-flat btn-primary',

    /*
    |--------------------------------------------------------------------------
    | Admin Panel Classes
    |--------------------------------------------------------------------------
    */

    'classes_body'              => '',
    'classes_brand'             => '',
    'classes_brand_text'        => '',
    'classes_content_wrapper'   => '',
    'classes_content_header'    => '',
    'classes_content'           => '',
    'classes_sidebar'           => 'sidebar-dark-primary elevation-4',
    'classes_sidebar_nav'       => '',
    'classes_topnav'            => 'navbar-white navbar-light',
    'classes_topnav_nav'        => 'navbar-expand',
    'classes_topnav_container'  => 'container',

    /*
    |--------------------------------------------------------------------------
    | Sidebar
    | ⚠ CORRECTION : sidebar_collapse_remember => true  (mémorise l'état ouvert/fermé)
    |--------------------------------------------------------------------------
    */

    'sidebar_mini'                          => 'lg',
    'sidebar_collapse'                      => false,
    'sidebar_collapse_auto_size'            => false,
    'sidebar_collapse_remember'             => true,   // ← CORRIGÉ : était false
    'sidebar_collapse_remember_no_transition' => true,
    'sidebar_scrollbar_theme'               => 'os-theme-light',
    'sidebar_scrollbar_auto_hide'           => 'l',
    'sidebar_nav_accordion'                 => true,
    'sidebar_nav_animation_speed'           => 300,

    /*
    |--------------------------------------------------------------------------
    | Control Sidebar (Right Sidebar)
    |--------------------------------------------------------------------------
    */

    'right_sidebar'                      => false,
    'right_sidebar_icon'                 => 'fas fa-cogs',
    'right_sidebar_theme'                => 'dark',
    'right_sidebar_slide'                => true,
    'right_sidebar_push'                 => true,
    'right_sidebar_scrollbar_theme'      => 'os-theme-light',
    'right_sidebar_scrollbar_auto_hide'  => 'l',

    /*
    |--------------------------------------------------------------------------
    | URLs
    | ⚠ CORRECTION : use_route_url => false
    |   Vos items de menu utilisent 'url' (URLs relatives), pas 'route' (noms de route).
    |   Avec true, l'ActiveFilter échoue à détecter la page courante → menu non actif.
    |--------------------------------------------------------------------------
    */

    'use_route_url'       => false,  // ← CORRIGÉ : était true
    'dashboard_url'       => 'dashboard',
    'logout_url'          => 'logout',
    'login_url'           => 'login',
    'register_url'        => 'register',
    'password_reset_url'  => 'password/reset',
    'password_email_url'  => 'password/email',
    'profile_url'         => false,
    'disable_darkmode_routes' => false,

    /*
    |--------------------------------------------------------------------------
    | Laravel Asset Bundling
    |--------------------------------------------------------------------------
    */

    'laravel_asset_bundling' => false,
    'laravel_css_path'       => 'css/app.css',
    'laravel_js_path'        => 'js/app.js',

    /*
    |--------------------------------------------------------------------------
    | Menu Items
    | ⚠ CORRECTION : 'active' patterns ajoutés sur chaque item à sous-menus
    |   pour forcer la détection côté serveur même avec use_route_url = false.
    |--------------------------------------------------------------------------
    */

    'menu' => [

        // -------------------------------------------------------
        // DASHBOARD
        // -------------------------------------------------------
        [
            'text'   => 'Tableau de bord',
            'url'    => 'dashboard',
            'icon'   => 'fas fa-tachometer-alt',
            'active' => ['dashboard'],
        ],

        ['header' => 'FICHIER'],

        [
            'text'   => 'Fichier',
            'icon'   => 'fas fa-file-alt',
            'active' => ['fichier/*'],
            'submenu' => [
                ['text' => 'Reconnexion',  'url' => 'fichier/reconnexion',  'icon' => 'fas fa-sign-in-alt'],
                ['text' => 'Pause',        'url' => 'fichier/pause',        'icon' => 'fas fa-pause-circle'],
                ['text' => 'Mot de passe', 'url' => 'fichier/mot-de-passe', 'icon' => 'fas fa-lock'],
                ['text' => 'Imprimante',   'url' => 'fichier/imprimante',   'icon' => 'fas fa-print'],
                ['text' => 'Quitter',      'url' => 'fichier/quitter',      'icon' => 'fas fa-times-circle'],
            ],
        ],

        ['header' => 'PILOTAGE'],

        [
            'text'   => 'Pilotage',
            'icon'   => 'fas fa-cogs',
            'active' => ['pilotage/*'],
            'submenu' => [

                // ── Gestion des tables ──────────────────────────
                [
                    'text'   => 'Gestion des tables',
                    'icon'   => 'fas fa-table',
                    'active' => ['pilotage/gestion-tables/*'],
                    'submenu' => [
                        ['text' => 'Gestion des Agences',          'url' => 'pilotage/gestion-tables/agences',               'icon' => 'fas fa-circle', 'active' => ['pilotage/gestion-tables/agences*']],
                        ['text' => 'Gestion des Banques',          'url' => 'pilotage/gestion-tables/banques',               'icon' => 'fas fa-circle', 'active' => ['pilotage/gestion-tables/banques*']],
                        ['text' => 'Gestion des Billets',          'url' => 'pilotage/gestion-tables/billets',               'icon' => 'fas fa-circle', 'active' => ['pilotage/gestion-tables/billets*']],
                        ['text' => 'Gestion des Caisses',          'url' => 'pilotage/gestion-tables/caisses',               'icon' => 'fas fa-circle', 'active' => ['pilotage/gestion-tables/caisses*']],
                        ['text' => 'Autres Paramétrages',          'url' => 'pilotage/gestion-tables/autres-parametrages',   'icon' => 'fas fa-circle', 'active' => ['pilotage/gestion-tables/autres-parametrages*']],
                        ['text' => 'Gestion états comptes',        'url' => 'pilotage/gestion-tables/gestion-etats-comptes', 'icon' => 'fas fa-circle', 'active' => ['pilotage/gestion-tables/gestion-etats-comptes*']],
                        ['text' => 'Gestion des Liaisons',         'url' => 'pilotage/gestion-tables/liaisons',              'icon' => 'fas fa-circle', 'active' => ['pilotage/gestion-tables/liaisons*']],
                        ['text' => 'Pièces à visualiser',          'url' => 'pilotage/gestion-tables/pieces-a-visualiser',   'icon' => 'fas fa-circle', 'active' => ['pilotage/gestion-tables/pieces-a-visualiser*']],
                        ['text' => 'Gestion des Comptes',          'url' => 'pilotage/gestion-tables/comptes',               'icon' => 'fas fa-circle', 'active' => ['pilotage/gestion-tables/comptes*']],
                        ['text' => 'Gestion des Types de Compte',  'url' => 'pilotage/gestion-tables/types-compte',          'icon' => 'fas fa-circle', 'active' => ['pilotage/gestion-tables/types-compte*']],
                        ['text' => 'Gestion des Devises',          'url' => 'pilotage/gestion-tables/devises',               'icon' => 'fas fa-circle', 'active' => ['pilotage/gestion-tables/devises*']],
                        ['text' => 'Gestion des Journaux',         'url' => 'pilotage/gestion-tables/journaux',              'icon' => 'fas fa-circle', 'active' => ['pilotage/gestion-tables/journaux*']],
                        ['text' => 'Type Chèque Effet',            'url' => 'pilotage/gestion-tables/type-cheque-effet',     'icon' => 'fas fa-circle', 'active' => ['pilotage/gestion-tables/type-cheque-effet*']],
                        ['text' => 'Gestion des Jours Fériés',     'url' => 'pilotage/gestion-tables/jours-feries',          'icon' => 'fas fa-circle', 'active' => ['pilotage/gestion-tables/jours-feries*']],
                        ['text' => 'Etats créances comptes',       'url' => 'pilotage/gestion-tables/etats-creances-comptes','icon' => 'fas fa-circle', 'active' => ['pilotage/gestion-tables/etats-creances-comptes*']],
                        ['text' => 'Configuration du Bilan',       'url' => 'pilotage/gestion-tables/configuration-bilan',   'icon' => 'fas fa-circle', 'active' => ['pilotage/gestion-tables/configuration-bilan*']],
                        ['text' => 'Paramétrage des Comptes',      'url' => 'pilotage/gestion-tables/parametrage-comptes',   'icon' => 'fas fa-circle', 'active' => ['pilotage/gestion-tables/parametrage-comptes*']],
                        ['text' => 'Paramétrage Type Cpte',        'url' => 'pilotage/gestion-tables/parametrage-type-cpte', 'icon' => 'fas fa-circle', 'active' => ['pilotage/gestion-tables/parametrage-type-cpte*']],
                        ['text' => 'Gestion des Statuts',          'url' => 'pilotage/gestion-tables/statuts',               'icon' => 'fas fa-circle', 'active' => ['pilotage/gestion-tables/statuts*']],
                        ['text' => 'Gestion des Catégories',       'url' => 'pilotage/gestion-tables/categories',            'icon' => 'fas fa-circle', 'active' => ['pilotage/gestion-tables/categories*']],
                        ['text' => 'Gestion des Villes',           'url' => 'pilotage/gestion-tables/villes',                'icon' => 'fas fa-circle', 'active' => ['pilotage/gestion-tables/villes*']],
                        ['text' => "Secteurs d'Activité",          'url' => 'pilotage/gestion-tables/secteurs-activite',     'icon' => 'fas fa-circle', 'active' => ['pilotage/gestion-tables/secteurs-activite*']],
                        ['text' => 'Chapitres comptables',         'url' => 'pilotage/gestion-tables/chapitres-comptables',  'icon' => 'fas fa-circle', 'active' => ['pilotage/gestion-tables/chapitres-comptables*']],
                        ['text' => 'Autres produits client',       'url' => 'pilotage/gestion-tables/autres-produits-client','icon' => 'fas fa-circle', 'active' => ['pilotage/gestion-tables/autres-produits-client*']],
                    ],
                ],

                // ── Liste des tables ─────────────────────────────
                [
                    'text'   => 'Liste des tables',
                    'icon'   => 'fas fa-list',
                    'active' => ['pilotage/liste-tables/*'],
                    'submenu' => [
                        ['text' => 'Liste des agences',         'url' => 'pilotage/liste-tables/agences',         'icon' => 'fas fa-circle', 'active' => ['pilotage/liste-tables/agences*']],
                        ['text' => 'Liste des banques',         'url' => 'pilotage/liste-tables/banques',         'icon' => 'fas fa-circle', 'active' => ['pilotage/liste-tables/banques*']],
                        ['text' => 'Liste des Clients',         'url' => 'pilotage/liste-tables/clients',         'icon' => 'fas fa-circle', 'active' => ['pilotage/liste-tables/clients*']],
                        ['text' => 'Liste des Devises',         'url' => 'pilotage/liste-tables/devises',         'icon' => 'fas fa-circle', 'active' => ['pilotage/liste-tables/devises*']],
                        ['text' => 'Liste des Caisses',         'url' => 'pilotage/liste-tables/caisses',         'icon' => 'fas fa-circle', 'active' => ['pilotage/liste-tables/caisses*']],
                        ['text' => 'Liste des Statuts',         'url' => 'pilotage/liste-tables/statuts',         'icon' => 'fas fa-circle', 'active' => ['pilotage/liste-tables/statuts*']],
                        ['text' => 'Liste des Billets',         'url' => 'pilotage/liste-tables/billets',         'icon' => 'fas fa-circle', 'active' => ['pilotage/liste-tables/billets*']],
                        ['text' => 'Liste des journaux',        'url' => 'pilotage/liste-tables/journaux',        'icon' => 'fas fa-circle', 'active' => ['pilotage/liste-tables/journaux*']],
                        ['text' => 'Liste des Catégories',      'url' => 'pilotage/liste-tables/categories',      'icon' => 'fas fa-circle', 'active' => ['pilotage/liste-tables/categories*']],
                        ['text' => 'Comptes de gestion',        'url' => 'pilotage/liste-tables/comptes-gestion', 'icon' => 'fas fa-circle', 'active' => ['pilotage/liste-tables/comptes-gestion*']],
                        ['text' => 'Liste des Types de Compte', 'url' => 'pilotage/liste-tables/types-compte',    'icon' => 'fas fa-circle', 'active' => ['pilotage/liste-tables/types-compte*']],
                        ['text' => 'Liste des Villes',          'url' => 'pilotage/liste-tables/villes',          'icon' => 'fas fa-circle', 'active' => ['pilotage/liste-tables/villes*']],
                        ['text' => 'Plan Comptable',            'url' => 'pilotage/liste-tables/plan-comptable',  'icon' => 'fas fa-circle', 'active' => ['pilotage/liste-tables/plan-comptable*']],
                        ['text' => 'Comptes clients',           'url' => 'pilotage/liste-tables/comptes-clients', 'icon' => 'fas fa-circle', 'active' => ['pilotage/liste-tables/comptes-clients*']],
                    ],
                ],

                // ── Sécurité ─────────────────────────────────────
                [
                    'text'   => 'Sécurité',
                    'icon'   => 'fas fa-shield-alt',
                    'active' => ['pilotage/securite/*'],
                    'submenu' => [
                        ['text' => "Création d'un groupe",          'url' => 'pilotage/securite/creation-groupe',               'icon' => 'fas fa-circle', 'active' => ['pilotage/securite/creation-groupe*']],
                        ['text' => 'Gestion des utilisateurs',      'url' => 'pilotage/securite/gestion-utilisateurs',          'icon' => 'fas fa-circle', 'active' => ['pilotage/securite/gestion-utilisateurs*']],
                        ['text' => "Modif. groupes d'utilisateurs", 'url' => 'pilotage/securite/modif-groupes-utilisateurs',    'icon' => 'fas fa-circle', 'active' => ['pilotage/securite/modif-groupes-utilisateurs*']],
                        ['text' => 'Blocage Utilisateur',           'url' => 'pilotage/securite/blocage-utilisateur',           'icon' => 'fas fa-circle', 'active' => ['pilotage/securite/blocage-utilisateur*']],
                        ['text' => 'Connexions Distantes',          'url' => 'pilotage/securite/connexions-distantes',          'icon' => 'fas fa-circle', 'active' => ['pilotage/securite/connexions-distantes*']],
                        ['text' => 'Habilitation historique',       'url' => 'pilotage/securite/habilitation-historique',       'icon' => 'fas fa-circle', 'active' => ['pilotage/securite/habilitation-historique*']],
                        ['text' => 'Importer une sauvegarde',       'url' => 'pilotage/securite/importer-sauvegarde',           'icon' => 'fas fa-circle', 'active' => ['pilotage/securite/importer-sauvegarde*']],
                        ['text' => "Modif. Profil d'un groupe",     'url' => 'pilotage/securite/modif-profil-groupe',           'icon' => 'fas fa-circle', 'active' => ['pilotage/securite/modif-profil-groupe*']],
                        ['text' => 'Liste des Utilisateurs',        'url' => 'pilotage/securite/liste-utilisateurs',            'icon' => 'fas fa-circle', 'active' => ['pilotage/securite/liste-utilisateurs*']],
                        ['text' => 'Changement Mot Passe',          'url' => 'pilotage/securite/changement-mot-passe',          'icon' => 'fas fa-circle', 'active' => ['pilotage/securite/changement-mot-passe*']],
                        ['text' => 'Suppression Utilisateur',       'url' => 'pilotage/securite/suppression-utilisateur',       'icon' => 'fas fa-circle', 'active' => ['pilotage/securite/suppression-utilisateur*']],
                        ['text' => 'Sauvegarde',                    'url' => 'pilotage/securite/sauvegarde',                    'icon' => 'fas fa-circle', 'active' => ['pilotage/securite/sauvegarde*']],
                        ['text' => 'Mouchard Comptes',              'url' => 'pilotage/securite/mouchard-comptes',              'icon' => 'fas fa-circle', 'active' => ['pilotage/securite/mouchard-comptes*']],
                        ['text' => 'Suppression Groupe Utilis.',    'url' => 'pilotage/securite/suppression-groupe-utilis',     'icon' => 'fas fa-circle', 'active' => ['pilotage/securite/suppression-groupe-utilis*']],
                        ['text' => 'Mettre à jour les données',     'url' => 'pilotage/securite/mettre-a-jour-donnees',         'icon' => 'fas fa-circle', 'active' => ['pilotage/securite/mettre-a-jour-donnees*']],
                        ['text' => 'Affichage Mouchard',            'url' => 'pilotage/securite/affichage-mouchard',            'icon' => 'fas fa-circle', 'active' => ['pilotage/securite/affichage-mouchard*']],
                        ['text' => 'Affichage Arch. Mouchard',      'url' => 'pilotage/securite/affichage-arch-mouchard',       'icon' => 'fas fa-circle', 'active' => ['pilotage/securite/affichage-arch-mouchard*']],
                        ['text' => 'Purge du Mouchard',             'url' => 'pilotage/securite/purge-mouchard',                'icon' => 'fas fa-circle', 'active' => ['pilotage/securite/purge-mouchard*']],
                        ['text' => 'Déf. Cond. Particulières',      'url' => 'pilotage/securite/definition-cond-particulieres', 'icon' => 'fas fa-circle', 'active' => ['pilotage/securite/definition-cond-particulieres*']],
                        ['text' => 'Liste des Groupes',             'url' => 'pilotage/securite/liste-groupes',                 'icon' => 'fas fa-circle', 'active' => ['pilotage/securite/liste-groupes*']],
                        ['text' => 'Restauration',                  'url' => 'pilotage/securite/restauration',                  'icon' => 'fas fa-circle', 'active' => ['pilotage/securite/restauration*']],
                        ['text' => 'Chg Pwd Oracle',                'url' => 'pilotage/securite/chg-pwd-oracle',                'icon' => 'fas fa-circle', 'active' => ['pilotage/securite/chg-pwd-oracle*']],
                        ['text' => 'Maintenance',                   'url' => 'pilotage/securite/maintenance',                   'icon' => 'fas fa-circle', 'active' => ['pilotage/securite/maintenance*']],
                    ],
                ],
            ],
        ],

        ['header' => 'GUICHET ET CAISSE'],

        [
            'text'   => 'Guichet et Caisse',
            'icon'   => 'fas fa-university',
            'active' => ['guichet-caisse/*'],
            'submenu' => [
                ['text' => 'Guichet',       'url' => 'guichet-caisse/guichet',        'icon' => 'fas fa-user-tie',    'active' => ['guichet-caisse/guichet*']],
                ['text' => 'Chèq. interne', 'url' => 'guichet-caisse/cheque-interne', 'icon' => 'fas fa-money-check', 'active' => ['guichet-caisse/cheque-interne*']],
                ['text' => 'Caisse',        'url' => 'guichet-caisse/caisse',         'icon' => 'fas fa-cash-register','active' => ['guichet-caisse/caisse*']],
                ['text' => 'Chef caisse',   'url' => 'guichet-caisse/chef-caisse',    'icon' => 'fas fa-user-shield',  'active' => ['guichet-caisse/chef-caisse*']],
                ['text' => 'Sal. Agence',   'url' => 'guichet-caisse/sal-agence',     'icon' => 'fas fa-building',     'active' => ['guichet-caisse/sal-agence*']],
                ['text' => 'Sal. Cenadi',   'url' => 'guichet-caisse/sal-cenadi',     'icon' => 'fas fa-landmark',     'active' => ['guichet-caisse/sal-cenadi*']],
                ['text' => 'Mandat',        'url' => 'guichet-caisse/mandat',         'icon' => 'fas fa-file-invoice', 'active' => ['guichet-caisse/mandat*']],
            ],
        ],

        ['header' => 'VIREMENT PORTEFEUILLE'],

        [
            'text'   => 'Virement Portefeuille',
            'icon'   => 'fas fa-exchange-alt',
            'active' => ['virement-portefeuille/*'],
            'submenu' => [
                ['text' => 'Virement',     'url' => 'virement-portefeuille/virement',     'icon' => 'fas fa-random', 'active' => ['virement-portefeuille/virement*']],
                ['text' => 'Portefeuille', 'url' => 'virement-portefeuille/portefeuille', 'icon' => 'fas fa-wallet', 'active' => ['virement-portefeuille/portefeuille*']],
            ],
        ],

        ['header' => 'CRÉDIT'],

        [
            'text'   => 'Crédit',
            'icon'   => 'fas fa-hand-holding-usd',
            'active' => ['credit/*'],
            'submenu' => [
                ['text' => 'Crédit',           'url' => 'credit/gestion',        'icon' => 'fas fa-credit-card',  'active' => ['credit/gestion*']],
                ['text' => 'Fin. partenaires', 'url' => 'credit/fin-partenaires','icon' => 'fas fa-handshake',    'active' => ['credit/fin-partenaires*']],
                ['text' => 'Int. & Agios',     'url' => 'credit/agios',          'icon' => 'fas fa-percentage',   'active' => ['credit/agios*']],
                ['text' => 'Bon de caisse',    'url' => 'credit/bon-caisse',     'icon' => 'fas fa-receipt',      'active' => ['credit/bon-caisse*']],
            ],
        ],

        ['header' => 'COMPTABILITÉ'],

        [
            'text'   => 'Comptabilité',
            'icon'   => 'fas fa-calculator',
            'active' => ['comptabilite/*'],
            'submenu' => [
                ['text' => 'Editions',           'url' => 'comptabilite/editions',        'icon' => 'fas fa-print',          'active' => ['comptabilite/editions*']],
                ['text' => 'Ratios prudentiels', 'url' => 'comptabilite/ratios',          'icon' => 'fas fa-chart-pie',      'active' => ['comptabilite/ratios*']],
                ['text' => 'Paie',               'url' => 'comptabilite/paie',            'icon' => 'fas fa-money-bill-wave','active' => ['comptabilite/paie*']],
                ['text' => 'Immobilisations',    'url' => 'comptabilite/immobilisations', 'icon' => 'fas fa-building',       'active' => ['comptabilite/immobilisations*']],
                ['text' => 'Consolidation',      'url' => 'comptabilite/consolidation',   'icon' => 'fas fa-layer-group',    'active' => ['comptabilite/consolidation*']],
                ['text' => "Fin d'exercice",     'url' => 'comptabilite/fin-exercice',    'icon' => 'fas fa-calendar-check', 'active' => ['comptabilite/fin-exercice*']],
            ],
        ],

        ['header' => 'EXTRAS'],

        [
            'text'   => 'Extras',
            'icon'   => 'fas fa-mobile-alt',
            'active' => ['extras/*'],
            'submenu' => [
                ['text' => 'SMS Banking',     'url' => 'extras/sms-banking',     'icon' => 'fas fa-sms',    'active' => ['extras/sms-banking*']],
                ['text' => 'Digital Banking', 'url' => 'extras/digital-banking', 'icon' => 'fas fa-laptop', 'active' => ['extras/digital-banking*']],
            ],
        ],

    ],

    /*
    |--------------------------------------------------------------------------
    | Menu Filters
    |--------------------------------------------------------------------------
    */

    'filters' => [
        // GateFilter nécessite Auth configuré avec rôles/permissions.
        // À réactiver uniquement quand le système de login et de rôles sera en place.
        // JeroenNoten\LaravelAdminLte\Menu\Filters\GateFilter::class,
        JeroenNoten\LaravelAdminLte\Menu\Filters\HrefFilter::class,
        JeroenNoten\LaravelAdminLte\Menu\Filters\SearchFilter::class,
        JeroenNoten\LaravelAdminLte\Menu\Filters\ActiveFilter::class,
        JeroenNoten\LaravelAdminLte\Menu\Filters\ClassesFilter::class,
        JeroenNoten\LaravelAdminLte\Menu\Filters\LangFilter::class,
        JeroenNoten\LaravelAdminLte\Menu\Filters\DataFilter::class,
    ],

    /*
    |--------------------------------------------------------------------------
    | Plugins Initialization
    |--------------------------------------------------------------------------
    */

    'plugins' => [
        'Datatables' => [
            'active' => false,
            'files'  => [
                ['type' => 'js',  'asset' => false, 'location' => '//cdn.datatables.net/1.10.19/js/jquery.dataTables.min.js'],
                ['type' => 'js',  'asset' => false, 'location' => '//cdn.datatables.net/1.10.19/js/dataTables.bootstrap4.min.js'],
                ['type' => 'css', 'asset' => false, 'location' => '//cdn.datatables.net/1.10.19/css/dataTables.bootstrap4.min.css'],
            ],
        ],
        'Select2' => [
            'active' => false,
            'files'  => [
                ['type' => 'js',  'asset' => false, 'location' => '//cdnjs.cloudflare.com/ajax/libs/select2/4.0.3/js/select2.min.js'],
                ['type' => 'css', 'asset' => false, 'location' => '//cdnjs.cloudflare.com/ajax/libs/select2/4.0.3/css/select2.css'],
            ],
        ],
        'Chartjs' => [
            'active' => false,
            'files'  => [
                ['type' => 'js', 'asset' => false, 'location' => '//cdnjs.cloudflare.com/ajax/libs/Chart.js/2.7.0/Chart.bundle.min.js'],
            ],
        ],
        'Sweetalert2' => [
            'active' => false,
            'files'  => [
                ['type' => 'js', 'asset' => false, 'location' => '//cdn.jsdelivr.net/npm/sweetalert2@8'],
            ],
        ],
        'Pace' => [
            'active' => false,
            'files'  => [
                ['type' => 'css', 'asset' => false, 'location' => '//cdnjs.cloudflare.com/ajax/libs/pace/1.0.2/themes/blue/pace-theme-center-radar.min.css'],
                ['type' => 'js',  'asset' => false, 'location' => '//cdnjs.cloudflare.com/ajax/libs/pace/1.0.2/pace.min.js'],
            ],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | IFrame
    |--------------------------------------------------------------------------
    */

    'iframe' => [
        'default_tab' => ['url' => null, 'title' => null],
        'buttons' => [
            'close'           => true,
            'close_all'       => true,
            'close_all_other' => true,
            'scroll_left'     => true,
            'scroll_right'    => true,
            'fullscreen'      => true,
        ],
        'options' => [
            'loading_screen'    => 1000,
            'auto_show_new_tab' => true,
            'use_navbar_items'  => true,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Livewire
    |--------------------------------------------------------------------------
    */

    'livewire' => false,
];
