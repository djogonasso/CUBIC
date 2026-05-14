<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

/**
 * ============================================================
 * CUBIC BANK — Contrôleur de base
 * Tous les autres contrôleurs héritent de cette classe
 * ============================================================
 */
class BaseController extends Controller
{
    /**
     * Retourne une vue avec le titre de la page
     */
    protected function vue(string $view, string $titre, array $data = [])
    {
        return view($view, array_merge($data, [
            'titre' => $titre,
        ]));
    }

    /**
     * Page "En cours de développement"
     */
    protected function enDeveloppement(string $titre)
    {
        return view('layouts.en-developpement', [
            'titre' => $titre,
        ]);
    }
}
