{{-- SAVE AS: resources/views/pilotage/gestion-tables/villes.blade.php --}}
@extends('layouts.cubic')
@section('title', 'Gestion des Villes')
@section('content_header')
    <h1><i class="fas fa-city mr-2"></i>Gestion des Villes</h1>
@endsection
@section('content')
<x-crud-table
    titre="Gestion des Villes"
    :colonnes="[
        ['label' => 'Code Ville',               'champ' => 'CODE_VILLE',           'largeur' => 'width:120px'],
        ['label' => 'Libellé',                  'champ' => 'LIBELLE'],
        ['label' => 'Code Département',         'champ' => 'CODE_DEPARTEMENT'],
        ['label' => 'Nbre Jours Encais. Chèques','champ' => 'NB_JOUR_ENCAIS_CHEQUE'],
    ]"
    :donnees="$donnees"
    route-nouveau="pilotage.gestion-tables.villes"
    route-modifier="pilotage.gestion-tables.villes"
    route-supprimer="pilotage.gestion-tables.villes"
    cle-primaire="CODE_VILLE"
    :avec-imprimer="true"
/>
@endsection
