#!/bin/bash

# ============================================================
# CUBIC BANK — Script de génération des controllers
# Lancez ce script depuis la racine de votre projet Laravel :
# bash generate_controllers.sh
# ============================================================

echo "🏦 CUBIC BANK — Génération des controllers..."

# FICHIER
php artisan make:controller Fichier/ReconnexionController
php artisan make:controller Fichier/PauseController
php artisan make:controller Fichier/MotDePasseController
php artisan make:controller Fichier/ImprimanteController

# PILOTAGE
php artisan make:controller Pilotage/GestionTablesController
php artisan make:controller Pilotage/ListeTablesController
php artisan make:controller Pilotage/SecuriteController

# GUICHET ET CAISSE
php artisan make:controller Guichet/GuichetController
php artisan make:controller Guichet/ChequeInterneController
php artisan make:controller Guichet/CaisseController
php artisan make:controller Guichet/ChefCaisseController
php artisan make:controller Guichet/SalAgenceController
php artisan make:controller Guichet/SalCenadiController
php artisan make:controller Guichet/MandatController

# VIREMENT PORTEFEUILLE
php artisan make:controller Virement/VirementController
php artisan make:controller Virement/PortefeuilleController

# CRÉDIT
php artisan make:controller Credit/CreditController
php artisan make:controller Credit/FinPartenairesController
php artisan make:controller Credit/AgiosController
php artisan make:controller Credit/BonCaisseController

# COMPTABILITÉ
php artisan make:controller Comptabilite/EditionsController
php artisan make:controller Comptabilite/RatiosController
php artisan make:controller Comptabilite/PaieController
php artisan make:controller Comptabilite/ImmobilisationsController
php artisan make:controller Comptabilite/ConsolidationController
php artisan make:controller Comptabilite/FinExerciceController

# EXTRAS
php artisan make:controller Extras/SmsBankingController
php artisan make:controller Extras/DigitalBankingController

# DASHBOARD
php artisan make:controller DashboardController

echo "✅ Tous les controllers ont été générés !"
echo ""
echo "📁 Ils se trouvent dans : app/Http/Controllers/"
echo ""
echo "Prochaine étape : Copier les fichiers de routes et de vues."
