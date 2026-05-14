{{-- SAVE AS: resources/views/pilotage/gestion-tables/secteurs-activite.blade.php --}}
@extends('layouts.cubic')
@section('title', "Gestion des Secteurs d'Activité")
@section('content_header')
    <h1><i class="fas fa-industry mr-2"></i>Gestion des Secteurs d'Activité</h1>
@endsection
@section('content')
<x-crud-table
    titre="Gestion des Secteurs d'Activité"
    :colonnes="[
        ['label' => 'Code Activité',   'champ' => 'CODE_ACTIVITE',    'largeur' => 'width:140px'],
        ['label' => 'Libellé Activité','champ' => 'LIBELLE_ACTIVITE'],
    ]"
    :donnees="$donnees"
    route-nouveau="pilotage.gestion-tables.secteurs-activite"
    route-modifier="pilotage.gestion-tables.secteurs-activite"
    route-supprimer="pilotage.gestion-tables.secteurs-activite"
    cle-primaire="CODE_ACTIVITE"
    :avec-imprimer="true"
/>
@endsection
