<?php

namespace App\Http\Controllers\Pilotage;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class GestionTablesController extends Controller
{
    private function vue(string $view, string $table, string $ordre = null)
    {
        try {
            $query = DB::table($table);
            if ($ordre) $query->orderBy($ordre);
            $donnees = $query->get();
        } catch (\Exception $e) {
            $donnees = collect([]);
        }
        return view($view, compact('donnees'));
    }

    public function index()
    {
        return view('layouts.en-developpement', ['titre' => 'Gestion des Tables']);
    }

    // RANGÉE 1
    public function agences()         { return $this->vue('pilotage.gestion-tables.agences',              'AGENCE',                'CODE_AGENCE');   }
	public function banques()         { return $this->vue('pilotage.gestion-tables.banques', 'BANQUE', 'libelle_banque'); }
    public function billets()         { return $this->vue('pilotage.gestion-tables.billets',              'BILLET',                'CODE_BILLET');   }
    public function caisses()
    {
        try {
            $donnees = DB::table('CAISSE as c')
                ->leftJoin('UTILISATEURS as u', 'c.CODE_UTIL_CAISSE', '=', 'u.CODE_UTILISATEUR')
                ->select(
                    'c.CODE_CAISSE',
                    'c.LIBELLE_CAISSE',
                    'c.CODE_AGENCE',
                    'c.NUM_COMPTE',
                    'c.ETAT_CAISSE',
                    DB::raw("NVL(u.NOM_UTILISATEUR, c.CODE_UTIL_CAISSE) as NOM_UTILISATEUR")
                )
                ->orderBy('c.CODE_CAISSE')
                ->get();
        } catch (\Exception $e) {
            $donnees = collect([]);
        }
        return view('pilotage.gestion-tables.caisses', compact('donnees'));
    }
    public function gestionEtatsComptes() { return $this->vue('pilotage.gestion-tables.gestion-etats-comptes', 'PARAM_ETAT_COMPTE', 'ETAT_COMPTE'); }
    public function liaisons()        { return $this->vue('pilotage.gestion-tables.liaisons',             'AGENCE_LIAISON',        'CODE_LIAISON');  }
    public function piecesAVisualiser() { return $this->vue('pilotage.gestion-tables.pieces-a-visualiser','DOSSIER_IMAGE',         'CODE_PIECE');    }

    public function autresParametrages()
    {
        try { $donnees = DB::table('PARAMETRE_AGENCE')->first(); }
        catch (\Exception $e) { $donnees = null; }
        return view('pilotage.gestion-tables.autres-parametrages', compact('donnees'));
    }

    // RANGÉE 2
    public function comptes()         { return $this->vue('pilotage.gestion-tables.comptes',              'COMPTE_GESTION',        'NUM_COMPTE');    }
	public function typesCompte()     { return $this->vue('pilotage.gestion-tables.types-compte','TYPE_COMPTE','code_type_compte');                  }
    public function devises()         { return $this->vue('pilotage.gestion-tables.devises',              'DEVISE',                'CODE_DEVISE');   }
	public function journaux()        { return $this->vue('pilotage.gestion-tables.journaux', 'JOURNAL', 'code_journal'); }
    public function typeChequeEffet() { return $this->vue('pilotage.gestion-tables.type-cheque-effet',    'TYPE_CHEQUE_EFFET',     'CODE');          }
    public function joursFeries()     { return $this->vue('pilotage.gestion-tables.jours-feries',         'JOURS_FERIE',           'CODE');          }
    public function etatsCreancesComptes() { return $this->vue('pilotage.gestion-tables.etats-creances-comptes', 'PARAM_CREANCES_COMPTE', 'ETAT_COMPTE'); }

    public function configurationBilan()
    {
        try {
            $actif  = DB::table('LIGNE_ACTIF_BILAN')->orderBy('REF')->get();
            $passif = DB::table('LIGNE_PASSIF_BILAN')->orderBy('REF')->get();
        } catch (\Exception $e) { $actif = collect([]); $passif = collect([]); }
        return view('pilotage.gestion-tables.configuration-bilan', compact('actif', 'passif'));
    }

    // RANGÉE 3
    public function parametrageComptes()
    {
        try {
            $donnees = DB::table('PARAMETRE_AGENCE')->first();
            $agences = DB::table('AGENCE')->orderBy('CODE_AGENCE')->get();
        } catch (\Exception $e) { $donnees = null; $agences = collect([]); }
        return view('pilotage.gestion-tables.parametrage-comptes', compact('donnees', 'agences'));
    }

    public function parametrageTypeCpte()
    {
        try {
            $donnees = DB::table('PARAM_TYPE_CPTE_USUEL')->first();
            $agences = DB::table('AGENCE')->orderBy('CODE_AGENCE')->get();
        } catch (\Exception $e) { $donnees = null; $agences = collect([]); }
        return view('pilotage.gestion-tables.parametrage-type-cpte', compact('donnees', 'agences'));
    }

    public function statuts()         { return $this->vue('pilotage.gestion-tables.statuts',              'STATUT',                'CODE');          }
    public function categories()      { return $this->vue('pilotage.gestion-tables.categories',           'CATEGORIE',             'CODE');          }
    public function villes()          { return $this->vue('pilotage.gestion-tables.villes',               'VILLE',                 'CODE');          }
    public function secteursActivite(){ return $this->vue('pilotage.gestion-tables.secteurs-activite',    'SECTEUR_ACTIVITE',      'CODE_ACTIVITE');  }
    public function chapitresComptables() { return $this->vue('pilotage.gestion-tables.chapitres-comptables', 'CHAPITRE',          'NUM_CHAPITRE');  }
    public function autresProduitsClient() { return $this->vue('pilotage.gestion-tables.autres-produits-client', 'AUTRE_PRODUIT',  'NOM_PRODUIT');   }
}
