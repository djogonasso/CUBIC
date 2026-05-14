@extends('layouts.cubic')
@section('title', 'Gestion des Agences')
@section('content_header')
    <h1><i class="fas fa-building mr-2"></i>Gestion des Agences</h1>
@endsection
@section('content')
<x-crud-table
    titre="Gestion des Agences"
    :colonnes="[
        ['label' => 'Code',                    'champ' => 'CODE_AGENCE',              'largeur' => 'width:80px'],
        ['label' => 'Libellé Agence',          'champ' => 'LIBELLE_AGENCE'],
        ['label' => 'Ville',                   'champ' => 'VILLE'],
        ['label' => 'Téléphone',               'champ' => 'TELEPHONE'],
        ['label' => 'N° Cpte Liaison Compens.','champ' => 'NUM_COMPTE_LIAISON_COMPENS'],
        ['label' => 'N° Cpte Liaison Approv.', 'champ' => 'NUM_CPTE_LIAISON_APPROV'],
    ]"
    :donnees="$donnees"
    route-nouveau="pilotage.gestion-tables.agences"
    route-modifier="pilotage.gestion-tables.agences"
    route-supprimer="pilotage.gestion-tables.agences"
    cle-primaire="CODE_AGENCE"
    :avec-imprimer="true"
/>
@endsection
