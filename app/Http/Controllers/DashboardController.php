<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class DashboardController extends BaseController
{
    public function index()
    {
        // Statistiques du tableau de bord
        // À adapter selon vos tables Oracle
        $stats = [
            'comptes_actifs'        => 0, // DB::table('COMPTES')->where('STATUT', 'A')->count(),
            'transactions_jour'     => 0, // DB::table('OPERATIONS')->whereDate('DATE_OPER', today())->count(),
            'credits_en_cours'      => 0, // DB::table('CREDITS')->where('STATUT', 'EN_COURS')->count(),
            'alertes'               => 0, // DB::table('ALERTES')->where('LU', 'N')->count(),
        ];

        return view('dashboard.index', compact('stats'));
    }
}
