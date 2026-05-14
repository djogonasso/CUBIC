{{-- SAVE AS: resources/views/pilotage/gestion-tables/journaux.blade.php --}}
@extends('layouts.cubic')
@section('title', 'Gestion des Journaux')
@section('content_header')
    <h1><i class="fas fa-book mr-2"></i>Gestion des Journaux</h1>
@endsection
@section('content')
<x-crud-table
    titre="Gestion des Journaux"
    :colonnes="[
        ['label' => 'Code Journal',   'champ' => 'code_journal',   'largeur' => 'width:120px'],
        ['label' => 'Libellé Long',   'champ' => 'libelle_long'],
        ['label' => 'Libellé Réduit', 'champ' => 'libelle_reduit'],
        ['label' => 'N° Compte',      'champ' => 'num_compte'],
        ['label' => 'Code Agence',    'champ' => 'code_agence'],
    ]"
    :donnees="$donnees"
    route-nouveau="pilotage.gestion-tables.journaux"
    route-modifier="pilotage.gestion-tables.journaux"
    route-supprimer="pilotage.gestion-tables.journaux"
    cle-primaire="code_journal"
    :avec-imprimer="true"
/>
@endsection
