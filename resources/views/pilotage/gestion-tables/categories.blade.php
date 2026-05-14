{{-- SAVE AS: resources/views/pilotage/gestion-tables/categories.blade.php --}}
@extends('layouts.cubic')
@section('title', 'Gestion des Catégories')
@section('content_header')
    <h1><i class="fas fa-folder mr-2"></i>Gestion des Catégories</h1>
@endsection
@section('content')
<x-crud-table
    titre="Gestion des Catégories"
    :colonnes="[
        ['label' => 'Code Catégorie', 'champ' => 'CODE_CATEGORIE', 'largeur' => 'width:140px'],
        ['label' => 'Libellé Long',   'champ' => 'LIBELLE_LONG'],
        ['label' => 'Libellé Réduit', 'champ' => 'LIBELLE_REDUIT'],
    ]"
    :donnees="$donnees"
    route-nouveau="pilotage.gestion-tables.categories"
    route-modifier="pilotage.gestion-tables.categories"
    route-supprimer="pilotage.gestion-tables.categories"
    cle-primaire="CODE_CATEGORIE"
/>
@endsection
