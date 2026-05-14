{{-- SAVE AS: resources/views/pilotage/gestion-tables/pieces-a-visualiser.blade.php --}}
@extends('layouts.cubic')
@section('title', 'Pièces à Visualiser')
@section('content_header')
    <h1><i class="fas fa-file-alt mr-2"></i>Pièces Constitutives de Dossiers</h1>
@endsection
@section('content')
<x-crud-table
    titre="Pièces Constitutives de Dossiers"
    :colonnes="[
        ['label' => 'Type de Dossier', 'champ' => 'TYPE_DOSSIER'],
        ['label' => 'Code pièce',      'champ' => 'CODE_PIECE'],
        ['label' => 'Libellé pièce',   'champ' => 'LIBELLE_PIECE'],
        ['label' => 'Chemin',          'champ' => 'CHEMIN'],
    ]"
    :donnees="$donnees"
    route-nouveau="pilotage.gestion-tables.pieces-a-visualiser"
    route-modifier="pilotage.gestion-tables.pieces-a-visualiser"
    route-supprimer="pilotage.gestion-tables.pieces-a-visualiser"
    cle-primaire="CODE_PIECE"
/>
@endsection
