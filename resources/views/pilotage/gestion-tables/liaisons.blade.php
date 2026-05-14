{{-- ============================================================
     liaisons.blade.php
     ============================================================ --}}
{{-- SAVE AS: resources/views/pilotage/gestion-tables/liaisons.blade.php --}}
@extends('layouts.cubic')
@section('title', 'Gestion des Liaisons')
@section('content_header')
    <h1><i class="fas fa-link mr-2"></i>Gestion des Liaisons</h1>
@endsection
@section('content')
<x-crud-table
    titre="Gestion des Liaisons"
    :colonnes="[
        ['label' => 'Code',           'champ' => 'CODE_LIAISON',   'largeur' => 'width:80px'],
        ['label' => 'Nom de la liaison','champ' => 'NOM_LIAISON'],
        ['label' => 'Compte Liaison', 'champ' => 'COMPTE_LIAISON'],
    ]"
    :donnees="$donnees"
    route-nouveau="pilotage.gestion-tables.liaisons"
    route-modifier="pilotage.gestion-tables.liaisons"
    route-supprimer="pilotage.gestion-tables.liaisons"
    route-details="pilotage.gestion-tables.liaisons"
    cle-primaire="CODE_LIAISON"
    :avec-details="true"
/>
@endsection
