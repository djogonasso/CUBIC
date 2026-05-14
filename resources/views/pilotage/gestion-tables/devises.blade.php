{{-- SAVE AS: resources/views/pilotage/gestion-tables/devises.blade.php --}}
@extends('layouts.cubic')
@section('title', 'Gestion des Devises')
@section('content_header')
    <h1><i class="fas fa-dollar-sign mr-2"></i>Gestion des Devises</h1>
@endsection
@section('content')
<x-crud-table
    titre="Gestion des Devises"
    :colonnes="[
        ['label' => 'Code Devise',    'champ' => 'CODE_DEVISE',    'largeur' => 'width:120px'],
        ['label' => 'Libellé Long',   'champ' => 'LIBELLE_LONG'],
        ['label' => 'Libellé Court',  'champ' => 'LIBELLE_COURT'],
        ['label' => 'Région',         'champ' => 'REGION'],
        ['label' => 'Cours du Jour',  'champ' => 'COURS_DU_JOUR'],
        ['label' => 'Cours Achat',    'champ' => 'COURS_ACHAT'],
    ]"
    :donnees="$donnees"
    route-nouveau="pilotage.gestion-tables.devises"
    route-modifier="pilotage.gestion-tables.devises"
    route-supprimer="pilotage.gestion-tables.devises"
    cle-primaire="CODE_DEVISE"
    :avec-imprimer="true"
/>
@endsection
