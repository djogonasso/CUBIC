{{-- SAVE AS: resources/views/pilotage/gestion-tables/banques.blade.php --}}
@extends('layouts.cubic')
@section('title', 'Gestion des Banques')
@section('content_header')
    <h1><i class="fas fa-university mr-2"></i>Gestion des Banques</h1>
@endsection
@section('content')
<x-crud-table
    titre="Gestion des Banques"
    :colonnes="[
        ['label' => 'Code Banque',             'champ' => 'code_banque',              'largeur' => 'width:120px'],
        ['label' => 'Libellé Banque',          'champ' => 'libelle_banque'],
        ['label' => 'Ville',                   'champ' => 'ville'],
        ['label' => 'Téléphone',               'champ' => 'telephone'],
        ['label' => 'N° Compte Liaison',       'champ' => 'num_compte_liaison'],
        ['label' => 'N° Compte Liaison Comp.', 'champ' => 'num_compte_liaison_compens'],
    ]"
    :donnees="$donnees"
    route-nouveau="pilotage.gestion-tables.banques"
    route-modifier="pilotage.gestion-tables.banques"
    route-supprimer="pilotage.gestion-tables.banques"
    cle-primaire="code_banque"
    :avec-imprimer="true"
/>
@endsection
