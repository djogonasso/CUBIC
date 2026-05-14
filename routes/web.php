<?php

use Illuminate\Support\Facades\Route;



// Controllers - Fichier
use App\Http\Controllers\Fichier\ReconnexionController;
use App\Http\Controllers\Fichier\PauseController;
use App\Http\Controllers\Fichier\MotDePasseController;
use App\Http\Controllers\Fichier\ImprimanteController;

// Controllers - Pilotage
use App\Http\Controllers\Pilotage\GestionTablesController;
use App\Http\Controllers\Pilotage\ListeTablesController;
use App\Http\Controllers\Pilotage\SecuriteController;

// Controllers - Guichet et Caisse
use App\Http\Controllers\Guichet\GuichetController;
use App\Http\Controllers\Guichet\ChequeInterneController;
use App\Http\Controllers\Guichet\CaisseController;
use App\Http\Controllers\Guichet\ChefCaisseController;
use App\Http\Controllers\Guichet\SalAgenceController;
use App\Http\Controllers\Guichet\SalCenadiController;
use App\Http\Controllers\Guichet\MandatController;

// Controllers - Virement Portefeuille
use App\Http\Controllers\Virement\VirementController;
use App\Http\Controllers\Virement\PortefeuilleController;

// Controllers - Crédit
use App\Http\Controllers\Credit\CreditController;
use App\Http\Controllers\Credit\FinPartenairesController;
use App\Http\Controllers\Credit\AgiosController;
use App\Http\Controllers\Credit\BonCaisseController;

// Controllers - Comptabilité
use App\Http\Controllers\Comptabilite\EditionsController;
use App\Http\Controllers\Comptabilite\RatiosController;
use App\Http\Controllers\Comptabilite\PaieController;
use App\Http\Controllers\Comptabilite\ImmobilisationsController;
use App\Http\Controllers\Comptabilite\ConsolidationController;
use App\Http\Controllers\Comptabilite\FinExerciceController;

// Controllers - Extras
use App\Http\Controllers\Extras\SmsBankingController;
use App\Http\Controllers\Extras\DigitalBankingController;

// Controllers - Dashboard
use App\Http\Controllers\DashboardController;

/*
|--------------------------------------------------------------------------
| CUBIC BANK - Routes
|--------------------------------------------------------------------------
*/

// Accueil → Dashboard
Route::get('/', fn() => redirect()->route('dashboard'));
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

/*
|--------------------------------------------------------------------------
| FICHIER
|--------------------------------------------------------------------------
*/
Route::prefix('fichier')->name('fichier.')->group(function () {
    Route::get('/reconnexion', [ReconnexionController::class, 'index'])->name('reconnexion');
    Route::post('/reconnexion', [ReconnexionController::class, 'store'])->name('reconnexion.store');
    Route::get('/pause', [PauseController::class, 'index'])->name('pause');
    Route::get('/mot-de-passe', [MotDePasseController::class, 'index'])->name('mot-de-passe');
    Route::post('/mot-de-passe', [MotDePasseController::class, 'update'])->name('mot-de-passe.update');
    Route::get('/imprimante', [ImprimanteController::class, 'index'])->name('imprimante');
    Route::get('/quitter', fn() => redirect()->route('fichier.reconnexion'))->name('quitter');
});

/*
|--------------------------------------------------------------------------
| PILOTAGE
|--------------------------------------------------------------------------
*/
Route::prefix('pilotage')->name('pilotage.')->group(function () {

    // Gestion des tables
    Route::prefix('gestion-tables')->name('gestion-tables.')->group(function () {
        Route::get('/', [GestionTablesController::class, 'index'])->name('index');
        Route::resource('agences', GestionTablesController::class . '@agences');
        Route::get('/agences', [GestionTablesController::class, 'agences'])->name('agences');
        Route::get('/banques', [GestionTablesController::class, 'banques'])->name('banques');
        Route::get('/billets', [GestionTablesController::class, 'billets'])->name('billets');
        Route::get('/caisses', [GestionTablesController::class, 'caisses'])->name('caisses');
        Route::get('/autres-parametrages', [GestionTablesController::class, 'autresParametrages'])->name('autres-parametrages');
        Route::get('/gestion-etats-comptes', [GestionTablesController::class, 'gestionEtatsComptes'])->name('gestion-etats-comptes');
        Route::get('/liaisons', [GestionTablesController::class, 'liaisons'])->name('liaisons');
        Route::get('/pieces-a-visualiser', [GestionTablesController::class, 'piecesAVisualiser'])->name('pieces-a-visualiser');
        Route::get('/comptes', [GestionTablesController::class, 'comptes'])->name('comptes');
        Route::get('/types-compte', [GestionTablesController::class, 'typesCompte'])->name('types-compte');
        Route::get('/devises', [GestionTablesController::class, 'devises'])->name('devises');
        Route::get('/journaux', [GestionTablesController::class, 'journaux'])->name('journaux');
        Route::get('/type-cheque-effet', [GestionTablesController::class, 'typeChequeEffet'])->name('type-cheque-effet');
        Route::get('/jours-feries', [GestionTablesController::class, 'joursFeries'])->name('jours-feries');
        Route::get('/etats-creances-comptes', [GestionTablesController::class, 'etatsCreancesComptes'])->name('etats-creances-comptes');
        Route::get('/configuration-bilan', [GestionTablesController::class, 'configurationBilan'])->name('configuration-bilan');
        Route::get('/parametrage-comptes', [GestionTablesController::class, 'parametrageComptes'])->name('parametrage-comptes');
        Route::get('/parametrage-type-cpte', [GestionTablesController::class, 'parametrageTypeCpte'])->name('parametrage-type-cpte');
        Route::get('/statuts', [GestionTablesController::class, 'statuts'])->name('statuts');
        Route::get('/categories', [GestionTablesController::class, 'categories'])->name('categories');
        Route::get('/villes', [GestionTablesController::class, 'villes'])->name('villes');
        Route::get('/secteurs-activite', [GestionTablesController::class, 'secteursActivite'])->name('secteurs-activite');
        Route::get('/chapitres-comptables', [GestionTablesController::class, 'chapitresComptables'])->name('chapitres-comptables');
        Route::get('/autres-produits-client', [GestionTablesController::class, 'autresProduitsClient'])->name('autres-produits-client');
    });

    // Liste des tables
    Route::prefix('liste-tables')->name('liste-tables.')->group(function () {
        Route::get('/', [ListeTablesController::class, 'index'])->name('index');
        Route::get('/agences', [ListeTablesController::class, 'agences'])->name('agences');
        Route::get('/banques', [ListeTablesController::class, 'banques'])->name('banques');
        Route::get('/clients', [ListeTablesController::class, 'clients'])->name('clients');
        Route::get('/devises', [ListeTablesController::class, 'devises'])->name('devises');
        Route::get('/caisses', [ListeTablesController::class, 'caisses'])->name('caisses');
        Route::get('/statuts', [ListeTablesController::class, 'statuts'])->name('statuts');
        Route::get('/billets', [ListeTablesController::class, 'billets'])->name('billets');
        Route::get('/journaux', [ListeTablesController::class, 'journaux'])->name('journaux');
        Route::get('/categories', [ListeTablesController::class, 'categories'])->name('categories');
        Route::get('/comptes-gestion', [ListeTablesController::class, 'comptesGestion'])->name('comptes-gestion');
        Route::get('/types-compte', [ListeTablesController::class, 'typesCompte'])->name('types-compte');
        Route::get('/villes', [ListeTablesController::class, 'villes'])->name('villes');
        Route::get('/plan-comptable', [ListeTablesController::class, 'planComptable'])->name('plan-comptable');
        Route::get('/comptes-clients', [ListeTablesController::class, 'comptesClients'])->name('comptes-clients');
    });

    // Sécurité
    Route::prefix('securite')->name('securite.')->group(function () {
        Route::get('/', [SecuriteController::class, 'index'])->name('index');
        Route::get('/creation-groupe', [SecuriteController::class, 'creationGroupe'])->name('creation-groupe');
        Route::post('/creation-groupe', [SecuriteController::class, 'storeGroupe'])->name('creation-groupe.store');
        Route::get('/gestion-utilisateurs', [SecuriteController::class, 'gestionUtilisateurs'])->name('gestion-utilisateurs');
        Route::get('/modif-groupes-utilisateurs', [SecuriteController::class, 'modifGroupesUtilisateurs'])->name('modif-groupes-utilisateurs');
        Route::get('/blocage-utilisateur', [SecuriteController::class, 'blocageUtilisateur'])->name('blocage-utilisateur');
        Route::get('/connexions-distantes', [SecuriteController::class, 'connexionsDistantes'])->name('connexions-distantes');
        Route::get('/habilitation-historique', [SecuriteController::class, 'habilitationHistorique'])->name('habilitation-historique');
        Route::get('/importer-sauvegarde', [SecuriteController::class, 'importerSauvegarde'])->name('importer-sauvegarde');
        Route::get('/modif-profil-groupe', [SecuriteController::class, 'modifProfilGroupe'])->name('modif-profil-groupe');
        Route::get('/liste-utilisateurs', [SecuriteController::class, 'listeUtilisateurs'])->name('liste-utilisateurs');
        Route::get('/changement-mot-passe', [SecuriteController::class, 'changementMotPasse'])->name('changement-mot-passe');
        Route::get('/suppression-utilisateur', [SecuriteController::class, 'suppressionUtilisateur'])->name('suppression-utilisateur');
        Route::get('/sauvegarde', [SecuriteController::class, 'sauvegarde'])->name('sauvegarde');
        Route::get('/mouchard-comptes', [SecuriteController::class, 'mouchardComptes'])->name('mouchard-comptes');
        Route::get('/suppression-groupe-utilis', [SecuriteController::class, 'suppressionGroupeUtilis'])->name('suppression-groupe-utilis');
        Route::get('/mettre-a-jour-donnees', [SecuriteController::class, 'mettreAJourDonnees'])->name('mettre-a-jour-donnees');
        Route::get('/affichage-mouchard', [SecuriteController::class, 'affichageMouchard'])->name('affichage-mouchard');
        Route::get('/affichage-arch-mouchard', [SecuriteController::class, 'affichageArchMouchard'])->name('affichage-arch-mouchard');
        Route::get('/purge-mouchard', [SecuriteController::class, 'purgeMouchard'])->name('purge-mouchard');
        Route::get('/definition-cond-particulieres', [SecuriteController::class, 'definitionCondParticulieres'])->name('definition-cond-particulieres');
        Route::get('/liste-groupes', [SecuriteController::class, 'listeGroupes'])->name('liste-groupes');
        Route::get('/restauration', [SecuriteController::class, 'restauration'])->name('restauration');
        Route::get('/chg-pwd-oracle', [SecuriteController::class, 'chgPwdOracle'])->name('chg-pwd-oracle');
        Route::get('/maintenance', [SecuriteController::class, 'maintenance'])->name('maintenance');
    });
});

/*
|--------------------------------------------------------------------------
| GUICHET ET CAISSE
|--------------------------------------------------------------------------
*/
Route::prefix('guichet-caisse')->name('guichet-caisse.')->group(function () {

    // Guichet
    Route::prefix('guichet')->name('guichet.')->group(function () {
        Route::get('/', [GuichetController::class, 'index'])->name('index');
        Route::get('/creation-client', [GuichetController::class, 'creationClient'])->name('creation-client');
        Route::get('/ouverture-compte', [GuichetController::class, 'ouvertureCompte'])->name('ouverture-compte');
        Route::get('/consultation-cpte-detaillee', [GuichetController::class, 'consultationCpteDetaillee'])->name('consultation-cpte-detaillee');
        Route::get('/historique-payant', [GuichetController::class, 'historiquePayant'])->name('historique-payant');
        Route::get('/solde-compte', [GuichetController::class, 'soldeCompte'])->name('solde-compte');
        Route::get('/lever-cloture', [GuichetController::class, 'leverCloture'])->name('lever-cloture');
        Route::get('/consultation-cpte-client', [GuichetController::class, 'consultationCpteClient'])->name('consultation-cpte-client');
        Route::get('/lst-cptes-cond-particulieres', [GuichetController::class, 'lstCptesCondParticulieres'])->name('lst-cptes-cond-particulieres');
        Route::get('/correspondance-comptes', [GuichetController::class, 'correspondanceComptes'])->name('correspondance-comptes');
        Route::get('/mise-a-jour-portefeuille', [GuichetController::class, 'miseAJourPortefeuille'])->name('mise-a-jour-portefeuille');
        Route::get('/cond-particulieres-compte', [GuichetController::class, 'condParticulieresCompte'])->name('cond-particulieres-compte');
        Route::get('/conditions-banques', [GuichetController::class, 'conditionsBanques'])->name('conditions-banques');
        Route::get('/mise-a-jour-client', [GuichetController::class, 'miseAJourClient'])->name('mise-a-jour-client');
        Route::get('/attestation-ouverture', [GuichetController::class, 'attestationOuverture'])->name('attestation-ouverture');
        Route::get('/historique-gratuit', [GuichetController::class, 'historiqueGratuit'])->name('historique-gratuit');
        Route::get('/liste-operations', [GuichetController::class, 'listeOperations'])->name('liste-operations');
        Route::get('/comptes-dormants', [GuichetController::class, 'comptesDormants'])->name('comptes-dormants');
        Route::get('/apurer-comptes-clients', [GuichetController::class, 'apurerComptesClients'])->name('apurer-comptes-clients');
        Route::get('/epargne-quotidienne', [GuichetController::class, 'epargneQuotidienne'])->name('epargne-quotidienne');
        Route::get('/crm', [GuichetController::class, 'crm'])->name('crm');
        Route::get('/mise-en-place-cantonnement', [GuichetController::class, 'miseEnPlaceCantonnement'])->name('mise-en-place-cantonnement');
        Route::get('/frais-de-service', [GuichetController::class, 'fraisDeService'])->name('frais-de-service');
        Route::get('/acquisit-sign-photo', [GuichetController::class, 'acquisitSignPhoto'])->name('acquisit-sign-photo');
        Route::get('/gestion-signataires', [GuichetController::class, 'gestionSignataires'])->name('gestion-signataires');
        Route::get('/verification-signature', [GuichetController::class, 'verificationSignature'])->name('verification-signature');
        Route::get('/recherche-compte', [GuichetController::class, 'rechercheCompte'])->name('recherche-compte');
        Route::get('/blocage-deblocage', [GuichetController::class, 'blocageDeblocage'])->name('blocage-deblocage');
        Route::get('/cloture-compte-client', [GuichetController::class, 'clotureCompteClient'])->name('cloture-compte-client');
        Route::get('/lever-cantonnement', [GuichetController::class, 'leverCantonnement'])->name('lever-cantonnement');
        Route::get('/modifier-intitule-compte', [GuichetController::class, 'modifierIntituleCompte'])->name('modifier-intitule-compte');
        Route::get('/fiche-ouverture-compte', [GuichetController::class, 'ficheOuvertureCompte'])->name('fiche-ouverture-compte');
        Route::get('/gestion-ayants-droits', [GuichetController::class, 'gestionAyantsDroits'])->name('gestion-ayants-droits');
        Route::get('/statistiques-gestionnaires', [GuichetController::class, 'statistiquesGestionnaires'])->name('statistiques-gestionnaires');
    });

    // Chèque Interne
    Route::prefix('cheque-interne')->name('cheque-interne.')->group(function () {
        Route::get('/', [ChequeInterneController::class, 'index'])->name('index');
        Route::get('/reception-cheques', [ChequeInterneController::class, 'receptionCheques'])->name('reception-cheques');
        Route::get('/opposition-cheque', [ChequeInterneController::class, 'oppositionCheque'])->name('opposition-cheque');
        Route::get('/sortie-cheques-guichet', [ChequeInterneController::class, 'sortieChequesPourGuichet'])->name('sortie-cheques-guichet');
        Route::get('/etats-cheque', [ChequeInterneController::class, 'etatsCheque'])->name('etats-cheque');
        Route::get('/maj-chequier-perso', [ChequeInterneController::class, 'majChequierPerso'])->name('maj-chequier-perso');
        Route::get('/liste-ddes-chequier', [ChequeInterneController::class, 'listeDdesChequier'])->name('liste-ddes-chequier');
        Route::get('/demandes-chequier', [ChequeInterneController::class, 'demandesChequier'])->name('demandes-chequier');
        Route::get('/personnalisation-chequier', [ChequeInterneController::class, 'personnalisationChequier'])->name('personnalisation-chequier');
        Route::get('/lever-opposition-cheque', [ChequeInterneController::class, 'leverOppositionCheque'])->name('lever-opposition-cheque');
        Route::get('/cheques-compte', [ChequeInterneController::class, 'chequesCompte'])->name('cheques-compte');
        Route::get('/cheques-stock', [ChequeInterneController::class, 'chequesStock'])->name('cheques-stock');
        Route::get('/maj-cheques-stock', [ChequeInterneController::class, 'majChequesStock'])->name('maj-cheques-stock');
        Route::get('/liste-cheques-enregistres', [ChequeInterneController::class, 'listeChequesEnregistres'])->name('liste-cheques-enregistres');
    });

    // Caisse
    Route::prefix('caisse')->name('caisse.')->group(function () {
        Route::get('/', [CaisseController::class, 'index'])->name('index');
        Route::get('/ouverture-caisse', [CaisseController::class, 'ouvertureCaisse'])->name('ouverture-caisse');
        Route::get('/fermeture-caisse', [CaisseController::class, 'fermetureCaisse'])->name('fermeture-caisse');
        Route::get('/versement-espece-client', [CaisseController::class, 'versementEspeceClient'])->name('versement-espece-client');
        Route::get('/paiement-cheque-client', [CaisseController::class, 'paiementChequeClient'])->name('paiement-cheque-client');
        Route::get('/verification-signature', [CaisseController::class, 'verificationSignature'])->name('verification-signature');
        Route::get('/vente-cheque-voyage', [CaisseController::class, 'venteChequeVoyage'])->name('vente-cheque-voyage');
        Route::get('/remb-cheque-voyage', [CaisseController::class, 'rembChequeVoyage'])->name('remb-cheque-voyage');
        Route::get('/reponses-dde-forcage', [CaisseController::class, 'reponsesDdeForcage'])->name('reponses-dde-forcage');
        Route::get('/notifications-gestionnaire', [CaisseController::class, 'notificationsGestionnaire'])->name('notifications-gestionnaire');
        Route::get('/acceptation-emis-transfert', [CaisseController::class, 'acceptationEmisTransfert'])->name('acceptation-emis-transfert');
        Route::get('/acceptation-recep-transfert', [CaisseController::class, 'acceptationRecepTransfert'])->name('acceptation-recep-transfert');
        Route::get('/collecte-epargne', [CaisseController::class, 'collecteEpargne'])->name('collecte-epargne');
        Route::get('/retrait-collecte-journaliere', [CaisseController::class, 'retraitCollecteJournaliere'])->name('retrait-collecte-journaliere');
        Route::get('/vente-devise', [CaisseController::class, 'venteDevise'])->name('vente-devise');
        Route::get('/achat-devise', [CaisseController::class, 'achatDevise'])->name('achat-devise');
        Route::get('/change-billets', [CaisseController::class, 'changeBillets'])->name('change-billets');
        Route::get('/liste-notifications', [CaisseController::class, 'listeNotifications'])->name('liste-notifications');
        Route::get('/recette-caisse', [CaisseController::class, 'recetteCaisse'])->name('recette-caisse');
        Route::get('/depense-caisse', [CaisseController::class, 'depenseCaisse'])->name('depense-caisse');
        Route::get('/correspondance-comptes', [CaisseController::class, 'correspondanceComptes'])->name('correspondance-comptes');
        Route::get('/reedition-operations-caisses', [CaisseController::class, 'reeditionOperationsCaisses'])->name('reedition-operations-caisses');
        Route::get('/versement-espece-deplace', [CaisseController::class, 'versementEspeceDeplace'])->name('versement-espece-deplace');
        Route::get('/paiement-cheque-deplace', [CaisseController::class, 'paiementChequeDeplace'])->name('paiement-cheque-deplace');
    });

    // Chef Caisse
    Route::prefix('chef-caisse')->name('chef-caisse.')->group(function () {
        Route::get('/', [ChefCaisseController::class, 'index'])->name('index');
        Route::get('/ouverture-journee', [ChefCaisseController::class, 'ouvertureJournee'])->name('ouverture-journee');
        Route::get('/fermeture-journee', [ChefCaisseController::class, 'fermetureJournee'])->name('fermeture-journee');
        Route::get('/solde-compte', [ChefCaisseController::class, 'soldeCompte'])->name('solde-compte');
        Route::get('/consultation-compte-client', [ChefCaisseController::class, 'consultationCompteClient'])->name('consultation-compte-client');
        Route::get('/recherche-compte', [ChefCaisseController::class, 'rechercheCompte'])->name('recherche-compte');
        Route::get('/validation-ecriture', [ChefCaisseController::class, 'validationEcriture'])->name('validation-ecriture');
        Route::get('/affiche-billetage-caisse', [ChefCaisseController::class, 'afficheBilletageCaisse'])->name('affiche-billetage-caisse');
        Route::get('/notifications-gestionnaire', [ChefCaisseController::class, 'notificationsGestionnaire'])->name('notifications-gestionnaire');
        Route::get('/debit-gestion-caisse', [ChefCaisseController::class, 'debitGestionCaisse'])->name('debit-gestion-caisse');
        Route::get('/debit-client-caisse', [ChefCaisseController::class, 'debitClientCaisse'])->name('debit-client-caisse');
        Route::get('/credit-client-caisse', [ChefCaisseController::class, 'creditClientCaisse'])->name('credit-client-caisse');
        Route::get('/credit-gestion-caisse', [ChefCaisseController::class, 'creditGestionCaisse'])->name('credit-gestion-caisse');
        Route::get('/historique-payant', [ChefCaisseController::class, 'historiquePayant'])->name('historique-payant');
        Route::get('/approvisionnement-caisse', [ChefCaisseController::class, 'approvisionnementCaisse'])->name('approvisionnement-caisse');
        Route::get('/extourne-ecriture-caisse', [ChefCaisseController::class, 'extourneEcritureCaisse'])->name('extourne-ecriture-caisse');
        Route::get('/maj-billetage-caisse', [ChefCaisseController::class, 'majBilletageCaisse'])->name('maj-billetage-caisse');
        Route::get('/etat-des-banques', [ChefCaisseController::class, 'etatDesBanques'])->name('etat-des-banques');
        Route::get('/journal-caisse', [ChefCaisseController::class, 'journalCaisse'])->name('journal-caisse');
        Route::get('/etat-des-caisses', [ChefCaisseController::class, 'etatDesCaisses'])->name('etat-des-caisses');
        Route::get('/transfert-inter-caisse', [ChefCaisseController::class, 'transfertInterCaisse'])->name('transfert-inter-caisse');
        Route::get('/affecter-caisse', [ChefCaisseController::class, 'affecterCaisse'])->name('affecter-caisse');
        Route::get('/historique-gratuit', [ChefCaisseController::class, 'historiqueGratuit'])->name('historique-gratuit');
        Route::get('/historique-compte-gestion', [ChefCaisseController::class, 'historiqueCompteGestion'])->name('historique-compte-gestion');
        Route::get('/liste-demandes-forcage', [ChefCaisseController::class, 'listeDemandesForcage'])->name('liste-demandes-forcage');
        Route::get('/manquants-excedents-caisse', [ChefCaisseController::class, 'manquantsExcedentsCaisse'])->name('manquants-excedents-caisse');
        Route::get('/liste-notifications', [ChefCaisseController::class, 'listeNotifications'])->name('liste-notifications');
    });

    Route::get('/sal-agence', [SalAgenceController::class, 'index'])->name('sal-agence.index');
    Route::get('/sal-cenadi', [SalCenadiController::class, 'index'])->name('sal-cenadi.index');
    Route::get('/mandat', [MandatController::class, 'index'])->name('mandat.index');
});

/*
|--------------------------------------------------------------------------
| VIREMENT PORTEFEUILLE
|--------------------------------------------------------------------------
*/
Route::prefix('virement-portefeuille')->name('virement-portefeuille.')->group(function () {
    Route::get('/virement', [VirementController::class, 'index'])->name('virement.index');
    Route::get('/portefeuille', [PortefeuilleController::class, 'index'])->name('portefeuille.index');
});

/*
|--------------------------------------------------------------------------
| CRÉDIT
|--------------------------------------------------------------------------
*/
Route::prefix('credit')->name('credit.')->group(function () {

    // Crédit - Administration
    Route::prefix('gestion')->name('gestion.')->group(function () {
        Route::get('/', [CreditController::class, 'index'])->name('index');
        Route::get('/types-credit', [CreditController::class, 'typesCredit'])->name('types-credit');
        Route::get('/liste-types-credit', [CreditController::class, 'listeTypesCredit'])->name('liste-types-credit');
        Route::get('/liste-secteur-activite', [CreditController::class, 'listeSecteurActivite'])->name('liste-secteur-activite');
        Route::get('/source-financement', [CreditController::class, 'sourceFinancement'])->name('source-financement');
        Route::get('/types-engagements', [CreditController::class, 'typesEngagements'])->name('types-engagements');
        Route::get('/commissions-credit', [CreditController::class, 'commissionsCredit'])->name('commissions-credit');
        Route::get('/mise-en-place-decouvert', [CreditController::class, 'miseEnPlaceDecouvert'])->name('mise-en-place-decouvert');
        Route::get('/modification-decouvert', [CreditController::class, 'modificationDecouvert'])->name('modification-decouvert');
        Route::get('/etat-decouvert', [CreditController::class, 'etatDecouvert'])->name('etat-decouvert');
        Route::get('/mise-en-place-forcage', [CreditController::class, 'miseEnPlaceForcage'])->name('mise-en-place-forcage');
        Route::get('/modifier-gestionnaire-credit', [CreditController::class, 'modifierGestionnaireCredit'])->name('modifier-gestionnaire-credit');
        Route::get('/stop-calcul-penalite', [CreditController::class, 'stopCalculPenalite'])->name('stop-calcul-penalite');
        Route::get('/simulation-plan-amort', [CreditController::class, 'simulationPlanAmort'])->name('simulation-plan-amort');
        Route::get('/demande-credit', [CreditController::class, 'demandeCredit'])->name('demande-credit');
        Route::get('/valider-demande', [CreditController::class, 'validerDemande'])->name('valider-demande');
        Route::get('/sort-comite-credit', [CreditController::class, 'sortComiteCredit'])->name('sort-comite-credit');
        Route::get('/mise-en-place-credit', [CreditController::class, 'miseEnPlaceCredit'])->name('mise-en-place-credit');
        Route::get('/plan-amortissement', [CreditController::class, 'planAmortissement'])->name('plan-amortissement');
        Route::get('/etat-remboursements-anticiper', [CreditController::class, 'etatRembourssementsAnticiper'])->name('etat-remboursements-anticiper');
        Route::get('/remboursement-credit', [CreditController::class, 'remboursementCredit'])->name('remboursement-credit');
        Route::get('/remb-impaye-credit', [CreditController::class, 'rembImpayeCredit'])->name('remb-impaye-credit');
        Route::get('/annuler-remboursement', [CreditController::class, 'annulerRemboursement'])->name('annuler-remboursement');
        Route::get('/declassement-credits', [CreditController::class, 'declassementCredits'])->name('declassement-credits');
        Route::get('/declassement-soldes-debiteurs', [CreditController::class, 'declassementSoldesDebiteurs'])->name('declassement-soldes-debiteurs');
        Route::get('/penalite-int-retard', [CreditController::class, 'penaliteIntRetard'])->name('penalite-int-retard');
        // Reporting
        Route::get('/liste-decouverts-forcages', [CreditController::class, 'listeDecouvertsForcages'])->name('liste-decouverts-forcages');
        Route::get('/scorings', [CreditController::class, 'scorings'])->name('scorings');
        Route::get('/avals-cautions', [CreditController::class, 'avalsCautions'])->name('avals-cautions');
        Route::get('/creances-souffrance', [CreditController::class, 'creancesSouffrance'])->name('creances-souffrance');
        Route::get('/gestion-provisions', [CreditController::class, 'gestionProvisions'])->name('gestion-provisions');
        Route::get('/liste-impayes-credit', [CreditController::class, 'listeImpayesCredit'])->name('liste-impayes-credit');
        Route::get('/statistiques-credits', [CreditController::class, 'statistiquesCredits'])->name('statistiques-credits');
        Route::get('/liste-garanties-credits', [CreditController::class, 'listeGarantiesCredits'])->name('liste-garanties-credits');
        Route::get('/revue-portefeuille-credit', [CreditController::class, 'revuePortefeuilleCredit'])->name('revue-portefeuille-credit');
        Route::get('/suivi-comptes-debiteurs', [CreditController::class, 'suiviComptesDebiteurs'])->name('suivi-comptes-debiteurs');
        Route::get('/editer-un-ta', [CreditController::class, 'editerUnTa'])->name('editer-un-ta');
        Route::get('/suivi-client-retard', [CreditController::class, 'suiviClientRetard'])->name('suivi-client-retard');
        Route::get('/balance-agee-impayes', [CreditController::class, 'balanceAgeeImpayes'])->name('balance-agee-impayes');
        Route::get('/liste-demandes', [CreditController::class, 'listeDemandes'])->name('liste-demandes');
        Route::get('/liste-credits', [CreditController::class, 'listeCredits'])->name('liste-credits');
        Route::get('/liste-remboursements', [CreditController::class, 'listeRemboursements'])->name('liste-remboursements');
        Route::get('/liste-soldes-credits', [CreditController::class, 'listeSoldesCredits'])->name('liste-soldes-credits');
    });

    // Int. & Agios
    Route::prefix('agios')->name('agios.')->group(function () {
        Route::get('/', [AgiosController::class, 'index'])->name('index');
        Route::get('/frais-tenue-compte', [AgiosController::class, 'fraisTenueCompte'])->name('frais-tenue-compte');
        Route::get('/frais-tenue-cpte-inactif', [AgiosController::class, 'fraisTenueCpteInactif'])->name('frais-tenue-cpte-inactif');
        Route::get('/calcul-agios', [AgiosController::class, 'calculAgios'])->name('calcul-agios');
        Route::get('/calcul-agios-cpte-inactif', [AgiosController::class, 'calculAgiosCpteInactif'])->name('calcul-agios-cpte-inactif');
        Route::get('/autres-frais', [AgiosController::class, 'autresFrais'])->name('autres-frais');
        Route::get('/calcul-com-collecte', [AgiosController::class, 'calculComCollecte'])->name('calcul-com-collecte');
        Route::get('/interets-crediteurs', [AgiosController::class, 'interetsCrediteurs'])->name('interets-crediteurs');
        Route::get('/echelle-interet', [AgiosController::class, 'echelleInteret'])->name('echelle-interet');
        Route::get('/simulation-calcul-par-compte', [AgiosController::class, 'simulationCalculParCompte'])->name('simulation-calcul-par-compte');
        Route::get('/calcul-agios-debit', [AgiosController::class, 'calculAgiosDebit'])->name('calcul-agios-debit');
        Route::get('/imputation-interets-agios-reserves', [AgiosController::class, 'imputationInteretsAgiosReserves'])->name('imputation-interets-agios-reserves');
    });

    // Bon de Caisse
    Route::prefix('bon-caisse')->name('bon-caisse.')->group(function () {
        Route::get('/', [BonCaisseController::class, 'index'])->name('index');
        Route::get('/saisie-bon-caisse-dat', [BonCaisseController::class, 'saisieBonCaisseDat'])->name('saisie-bon-caisse-dat');
        Route::get('/placement-bon-caisse-dat', [BonCaisseController::class, 'placementBonCaisseDat'])->name('placement-bon-caisse-dat');
        Route::get('/edition-bons-caisse-dat', [BonCaisseController::class, 'editionBonsCaisseDat'])->name('edition-bons-caisse-dat');
        Route::get('/amort-mensuel-int-bc-dat', [BonCaisseController::class, 'amortMensuelIntBcDat'])->name('amort-mensuel-int-bc-dat');
        Route::get('/arret-placement-av-echeance', [BonCaisseController::class, 'arretPlacementAvEcheance'])->name('arret-placement-av-echeance');
        Route::get('/arret-normal-placement', [BonCaisseController::class, 'arretNormalPlacement'])->name('arret-normal-placement');
        Route::get('/retour-carton-bc-dat', [BonCaisseController::class, 'retourCartonBcDat'])->name('retour-carton-bc-dat');
    });

    Route::get('/fin-partenaires', [FinPartenairesController::class, 'index'])->name('fin-partenaires.index');
});

/*
|--------------------------------------------------------------------------
| COMPTABILITÉ
|--------------------------------------------------------------------------
*/
Route::prefix('comptabilite')->name('comptabilite.')->group(function () {

    // Editions
    Route::prefix('editions')->name('editions.')->group(function () {
        Route::get('/', [EditionsController::class, 'index'])->name('index');
        Route::get('/detail-mouvement', [EditionsController::class, 'detailMouvement'])->name('detail-mouvement');
        Route::get('/balance-rupture', [EditionsController::class, 'balanceRupture'])->name('balance-rupture');
        Route::get('/edition-soldes-clients', [EditionsController::class, 'editionSoldesClients'])->name('edition-soldes-clients');
        Route::get('/bilan', [EditionsController::class, 'bilan'])->name('bilan');
        Route::get('/balance-client', [EditionsController::class, 'balanceClient'])->name('balance-client');
        Route::get('/soldes-comptes-clients', [EditionsController::class, 'soldesComptesClients'])->name('soldes-comptes-clients');
        Route::get('/maj-solde-compte-client', [EditionsController::class, 'majSoldeCompteClient'])->name('maj-solde-compte-client');
        Route::get('/balance-generale-detaillee', [EditionsController::class, 'balanceGeneraleDetaillee'])->name('balance-generale-detaillee');
        Route::get('/statistiques-compte', [EditionsController::class, 'statistiquesCompte'])->name('statistiques-compte');
        Route::get('/soldes-clients', [EditionsController::class, 'soldesClients'])->name('soldes-clients');
        Route::get('/lettrage', [EditionsController::class, 'lettrage'])->name('lettrage');
        Route::get('/operations-lettrees', [EditionsController::class, 'operationsLettrees'])->name('operations-lettrees');
        Route::get('/liste-clients', [EditionsController::class, 'listeClients'])->name('liste-clients');
        Route::get('/historique-compte-gestion', [EditionsController::class, 'historiqueCompteGestion'])->name('historique-compte-gestion');
        Route::get('/historique-type-compte', [EditionsController::class, 'historiqueTypeCompte'])->name('historique-type-compte');
        Route::get('/balance-mouvement', [EditionsController::class, 'balanceMouvement'])->name('balance-mouvement');
        Route::get('/journal-journaux', [EditionsController::class, 'journalJournaux'])->name('journal-journaux');
        Route::get('/journal-journaux-devise', [EditionsController::class, 'journalJournauxDevise'])->name('journal-journaux-devise');
        Route::get('/liste-operations', [EditionsController::class, 'listeOperations'])->name('liste-operations');
        Route::get('/echelle-interet', [EditionsController::class, 'echelleInteret'])->name('echelle-interet');
        Route::get('/edition-journal', [EditionsController::class, 'editionJournal'])->name('edition-journal');
        Route::get('/liste-globale-operations', [EditionsController::class, 'listeGlobaleOperations'])->name('liste-globale-operations');
        Route::get('/soldes-type-compte', [EditionsController::class, 'soldesTypeCompte'])->name('soldes-type-compte');
        Route::get('/liste-operations-montant', [EditionsController::class, 'listeOperationsMontant'])->name('liste-operations-montant');
        Route::get('/statistiques-transaction', [EditionsController::class, 'statistiquesTransaction'])->name('statistiques-transaction');
        Route::get('/etat-suivi-solde-ini', [EditionsController::class, 'etatSuiviSoldeIni'])->name('etat-suivi-solde-ini');
        Route::get('/etat-suivi-nombre', [EditionsController::class, 'etatSuiviNombre'])->name('etat-suivi-nombre');
        Route::get('/recap-mouvements-trans', [EditionsController::class, 'recapMouvementsTrans'])->name('recap-mouvements-trans');
        Route::get('/compte-exploitation', [EditionsController::class, 'compteExploitation'])->name('compte-exploitation');
        Route::get('/releve-compte', [EditionsController::class, 'releveCompte'])->name('releve-compte');
        Route::get('/grand-livre', [EditionsController::class, 'grandLivre'])->name('grand-livre');
        Route::get('/compte-depassement', [EditionsController::class, 'compteDepassement'])->name('compte-depassement');
        Route::get('/operations-compte', [EditionsController::class, 'operationsCompte'])->name('operations-compte');
        Route::get('/ouvertures-clotures-compte', [EditionsController::class, 'ouverturesCloturesCompte'])->name('ouvertures-clotures-compte');
        Route::get('/solde-intermediaire', [EditionsController::class, 'soldeIntermediaire'])->name('solde-intermediaire');
        Route::get('/comptes-anomalie', [EditionsController::class, 'comptesAnomalie'])->name('comptes-anomalie');
        Route::get('/soldes-clients-anterieurs', [EditionsController::class, 'soldesClientsAnterieurs'])->name('soldes-clients-anterieurs');
    });

    // Ratios Prudentiels
    Route::prefix('ratios')->name('ratios.')->group(function () {
        Route::get('/', [RatiosController::class, 'index'])->name('index');
        Route::get('/gestion-etats-comptables', [RatiosController::class, 'gestionEtatsComptables'])->name('gestion-etats-comptables');
        Route::get('/gestion-postes-comptables', [RatiosController::class, 'gestionPostesComptables'])->name('gestion-postes-comptables');
        Route::get('/correspondances-comptables', [RatiosController::class, 'correspondancesComptables'])->name('correspondances-comptables');
        Route::get('/edition-corresp-compt-finan', [RatiosController::class, 'editionCorrespComptFinan'])->name('edition-corresp-compt-finan');
        Route::get('/fonds-propres-nets', [RatiosController::class, 'fondsPropresNets'])->name('fonds-propres-nets');
        Route::get('/ratio-couverture-risques', [RatiosController::class, 'ratioCouvertureRisques'])->name('ratio-couverture-risques');
        Route::get('/ratio-division-risques', [RatiosController::class, 'ratioDivisionRisques'])->name('ratio-division-risques');
        Route::get('/ratio-couverture-immobilisations', [RatiosController::class, 'ratioCouvertureImmobilisations'])->name('ratio-couverture-immobilisations');
        Route::get('/edition-bilan-banque', [RatiosController::class, 'editionBilanBanque'])->name('edition-bilan-banque');
        Route::get('/edition-comptes-resultat', [RatiosController::class, 'editionComptesResultat'])->name('edition-comptes-resultat');
        Route::get('/soldes-intermediaires-gestion', [RatiosController::class, 'soldesIntermediairesGestion'])->name('soldes-intermediaires-gestion');
        Route::get('/normes-fonds-solidarite', [RatiosController::class, 'normesFondsSolidarite'])->name('normes-fonds-solidarite');
        Route::get('/norme-engagements-apparentes', [RatiosController::class, 'normeEngagementsApparentes'])->name('norme-engagements-apparentes');
        Route::get('/coefficient-couverture-credits', [RatiosController::class, 'coefficientCouvertureCredits'])->name('coefficient-couverture-credits');
        Route::get('/calcul-coefficient-liquidite', [RatiosController::class, 'calculCoefficientLiquidite'])->name('calcul-coefficient-liquidite');
        Route::get('/ratio-lignes-financement-recus', [RatiosController::class, 'ratioLignesFinancementRecus'])->name('ratio-lignes-financement-recus');
    });

    // Paie
    Route::prefix('paie')->name('paie.')->group(function () {
        Route::get('/', [PaieController::class, 'index'])->name('index');
        Route::get('/convention-collective', [PaieController::class, 'conventionCollective'])->name('convention-collective');
        Route::get('/services', [PaieController::class, 'services'])->name('services');
        Route::get('/exercices', [PaieController::class, 'exercices'])->name('exercices');
        Route::get('/categories', [PaieController::class, 'categories'])->name('categories');
        Route::get('/echelons', [PaieController::class, 'echelons'])->name('echelons');
        Route::get('/periodes', [PaieController::class, 'periodes'])->name('periodes');
        Route::get('/variables', [PaieController::class, 'variables'])->name('variables');
        Route::get('/rubriques', [PaieController::class, 'rubriques'])->name('rubriques');
        Route::get('/profils', [PaieController::class, 'profils'])->name('profils');
        Route::get('/type-evenements', [PaieController::class, 'typeEvenements'])->name('type-evenements');
        Route::get('/parametres', [PaieController::class, 'parametres'])->name('parametres');
        Route::get('/type-heures-supp', [PaieController::class, 'typeHeuresSupp'])->name('type-heures-supp');
        Route::get('/salaries', [PaieController::class, 'salaries'])->name('salaries');
        Route::get('/contrats', [PaieController::class, 'contrats'])->name('contrats');
        Route::get('/avances', [PaieController::class, 'avances'])->name('avances');
        Route::get('/heures-supp', [PaieController::class, 'heuresSupp'])->name('heures-supp');
        Route::get('/evenements-rh', [PaieController::class, 'evenementsRh'])->name('evenements-rh');
        Route::get('/remboursements', [PaieController::class, 'remboursements'])->name('remboursements');
        Route::get('/conges', [PaieController::class, 'conges'])->name('conges');
        Route::get('/salaires', [PaieController::class, 'salaires'])->name('salaires');
        Route::get('/preparation', [PaieController::class, 'preparation'])->name('preparation');
        Route::get('/constatation', [PaieController::class, 'constatation'])->name('constatation');
        Route::get('/ordre-paiement', [PaieController::class, 'ordrePaiement'])->name('ordre-paiement');
        Route::get('/reglement', [PaieController::class, 'reglement'])->name('reglement');
        Route::get('/simulation', [PaieController::class, 'simulation'])->name('simulation');
    });

    // Immobilisations
    Route::prefix('immobilisations')->name('immobilisations.')->group(function () {
        Route::get('/', [ImmobilisationsController::class, 'index'])->name('index');
        Route::get('/gestion-immobilisations', [ImmobilisationsController::class, 'gestionImmobilisations'])->name('gestion-immobilisations');
        Route::get('/fournisseurs-immobilisations', [ImmobilisationsController::class, 'fournisseursImmobilisations'])->name('fournisseurs-immobilisations');
        Route::get('/familles-immobilisations', [ImmobilisationsController::class, 'famillesImmobilisations'])->name('familles-immobilisations');
        Route::get('/centres-responsabilite', [ImmobilisationsController::class, 'centresResponsabilite'])->name('centres-responsabilite');
        Route::get('/calcul-amortissement', [ImmobilisationsController::class, 'calculAmortissement'])->name('calcul-amortissement');
    });

    // Consolidation
    Route::prefix('consolidation')->name('consolidation.')->group(function () {
        Route::get('/', [ConsolidationController::class, 'index'])->name('index');
        Route::get('/balance-rupture', [ConsolidationController::class, 'balanceRupture'])->name('balance-rupture');
        Route::get('/edition-soldes-clients', [ConsolidationController::class, 'editionSoldesClients'])->name('edition-soldes-clients');
        Route::get('/controle-soldes-conso', [ConsolidationController::class, 'controleSoldesConso'])->name('controle-soldes-conso');
        Route::get('/bilan-conso', [ConsolidationController::class, 'bilanConso'])->name('bilan-conso');
        Route::get('/balance-client-conso', [ConsolidationController::class, 'balanceClientConso'])->name('balance-client-conso');
        Route::get('/soldes-comptes-clients', [ConsolidationController::class, 'soldesComptesClients'])->name('soldes-comptes-clients');
        Route::get('/correspondance-cpte-a-cpte', [ConsolidationController::class, 'correspondanceCpteACpte'])->name('correspondance-cpte-a-cpte');
        Route::get('/rapprochement-cpte-a-cpte', [ConsolidationController::class, 'rapprochementCpteACpte'])->name('rapprochement-cpte-a-cpte');
        Route::get('/rapprochement-cpte-chaine', [ConsolidationController::class, 'rapprochementCpteChaine'])->name('rapprochement-cpte-chaine');
        Route::get('/balance-mouvement', [ConsolidationController::class, 'balanceMouvement'])->name('balance-mouvement');
        Route::get('/journal-journaux-conso', [ConsolidationController::class, 'journalJournauxConso'])->name('journal-journaux-conso');
        Route::get('/liste-operations', [ConsolidationController::class, 'listeOperations'])->name('liste-operations');
        Route::get('/echelle-interet', [ConsolidationController::class, 'echelleInteret'])->name('echelle-interet');
        Route::get('/edition-journal', [ConsolidationController::class, 'editionJournal'])->name('edition-journal');
        Route::get('/donnees-agences', [ConsolidationController::class, 'donneesAgences'])->name('donnees-agences');
        Route::get('/dates-donnees-agences', [ConsolidationController::class, 'datesDonneesAgences'])->name('dates-donnees-agences');
        Route::get('/import-journal-journaux', [ConsolidationController::class, 'importJournalJournaux'])->name('import-journal-journaux');
        Route::get('/portefeuille-risque', [ConsolidationController::class, 'portefeuilleRisque'])->name('portefeuille-risque');
        Route::get('/statistiques-transaction', [ConsolidationController::class, 'statistiquesTransaction'])->name('statistiques-transaction');
        Route::get('/etat-suivi-solde-ini', [ConsolidationController::class, 'etatSuiviSoldeIni'])->name('etat-suivi-solde-ini');
        Route::get('/etat-suivi-nombre', [ConsolidationController::class, 'etatSuiviNombre'])->name('etat-suivi-nombre');
        Route::get('/recap-mouvements-trans', [ConsolidationController::class, 'recapMouvementsTrans'])->name('recap-mouvements-trans');
        Route::get('/compte-exploitation', [ConsolidationController::class, 'compteExploitation'])->name('compte-exploitation');
        Route::get('/releve-compte', [ConsolidationController::class, 'releveCompte'])->name('releve-compte');
        Route::get('/grand-livre-conso', [ConsolidationController::class, 'grandLivreConso'])->name('grand-livre-conso');
        Route::get('/parametres-consolidation', [ConsolidationController::class, 'parametresConsolidation'])->name('parametres-consolidation');
        Route::get('/editions-soldes-anterieurs', [ConsolidationController::class, 'editionsSoldesAnterieurs'])->name('editions-soldes-anterieurs');
        Route::get('/gestion-base-de-donnees', [ConsolidationController::class, 'gestionBaseDeDonnees'])->name('gestion-base-de-donnees');
    });

    // Fin d'exercice
    Route::prefix('fin-exercice')->name('fin-exercice.')->group(function () {
        Route::get('/', [FinExerciceController::class, 'index'])->name('index');
        Route::get('/parametre-comptes-cloture', [FinExerciceController::class, 'parametreComptesCloture'])->name('parametre-comptes-cloture');
        Route::get('/ajout-fin-exercice', [FinExerciceController::class, 'ajoutFinExercice'])->name('ajout-fin-exercice');
        Route::get('/compte-exploitation', [FinExerciceController::class, 'compteExploitation'])->name('compte-exploitation');
        Route::get('/balance', [FinExerciceController::class, 'balance'])->name('balance');
        Route::get('/bilan', [FinExerciceController::class, 'bilan'])->name('bilan');
        Route::get('/resultat', [FinExerciceController::class, 'resultat'])->name('resultat');
        Route::get('/archive-compte-exploitation', [FinExerciceController::class, 'archiveCompteExploitation'])->name('archive-compte-exploitation');
        Route::get('/archive-balance', [FinExerciceController::class, 'archiveBalance'])->name('archive-balance');
        Route::get('/archive-bilan', [FinExerciceController::class, 'archiveBilan'])->name('archive-bilan');
        Route::get('/archive-resultat', [FinExerciceController::class, 'archiveResultat'])->name('archive-resultat');
        Route::get('/cloturer-exercice', [FinExerciceController::class, 'cloturerExercice'])->name('cloturer-exercice');
    });
});

/*
|--------------------------------------------------------------------------
| EXTRAS
|--------------------------------------------------------------------------
*/
Route::prefix('extras')->name('extras.')->group(function () {

    // SMS Banking
    Route::prefix('sms-banking')->name('sms-banking.')->group(function () {
        Route::get('/', [SmsBankingController::class, 'index'])->name('index');
        Route::get('/parametrage', [SmsBankingController::class, 'parametrage'])->name('parametrage');
        Route::get('/services', [SmsBankingController::class, 'services'])->name('services');
        Route::get('/abonnement', [SmsBankingController::class, 'abonnement'])->name('abonnement');
        Route::get('/abonnements-lots', [SmsBankingController::class, 'abonnementsLots'])->name('abonnements-lots');
        Route::get('/imputations-frais-envoi-sms', [SmsBankingController::class, 'imputationsFraisEnvoiSms'])->name('imputations-frais-envoi-sms');
        Route::get('/prelevement-frais-mensuel', [SmsBankingController::class, 'prelevementFraisMensuel'])->name('prelevement-frais-mensuel');
        Route::get('/envois-groupes', [SmsBankingController::class, 'envoisGroupes'])->name('envois-groupes');
        Route::get('/consultation-sms', [SmsBankingController::class, 'consultationSms'])->name('consultation-sms');
        Route::get('/etats-sms', [SmsBankingController::class, 'etatsSms'])->name('etats-sms');
    });

    // Digital Banking
    Route::prefix('digital-banking')->name('digital-banking.')->group(function () {
        Route::get('/', [DigitalBankingController::class, 'index'])->name('index');
        $fmCodes = [
            'FM1000','FM1101','FM1103','FM1104','FM1105','FM1106','FM1107',
            'FM1108','FM1109','FM1110','FM1111','FM1116','FM1117','FM1138',
            'FM1201','FM1202','FM1203','FM1301','FM1401','FM1411','FM1421',
            'FM1423','FM1512','FM1513','FM1611','FM1612','FM1613','FM1614',
            'FM1621','FM1622','FM1625','FM1631','FM1632','FM1633','FM1634',
            'FM1635','FM1636','FM1637','FM1638','FM1639','FM1640','FM1641',
            'FM1642','FM1651','FM1652',
        ];
        foreach ($fmCodes as $fm) {
            Route::get('/' . strtolower($fm), [DigitalBankingController::class, 'etat'])
                ->name(strtolower($fm))
                ->defaults('code', $fm);
        }
    });
});
