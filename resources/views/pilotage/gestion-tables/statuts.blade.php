{{-- SAVE AS: resources/views/pilotage/gestion-tables/statuts.blade.php --}}
@extends('layouts.cubic')
@section('title', 'Gestion des Statuts')
@section('content_header')
    <h1><i class="fas fa-tag mr-2"></i>Gestion des Statuts</h1>
@endsection
@section('content')
<x-crud-table
    titre="Gestion des Statuts"
    :colonnes="[
        ['label' => 'Code Statut',    'champ' => 'CODE_STATUT',    'largeur' => 'width:120px'],
        ['label' => 'Libellé Long',   'champ' => 'LIBELLE_LONG'],
        ['label' => 'Libellé Réduit', 'champ' => 'LIBELLE_REDUIT'],
    ]"
    :donnees="$donnees"
    route-nouveau="pilotage.gestion-tables.statuts"
    route-modifier="pilotage.gestion-tables.statuts"
    route-supprimer="pilotage.gestion-tables.statuts"
    cle-primaire="CODE_STATUT"
/>
@endsection
