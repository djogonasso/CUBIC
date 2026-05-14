{{-- SAVE AS: resources/views/pilotage/gestion-tables/caisses.blade.php --}}
@extends('layouts.cubic')
@section('title', 'Gestion des Caisses')
@section('content_header')
    <h1><i class="fas fa-cash-register mr-2"></i>Gestion des Caisses</h1>
@endsection
@section('content')
<x-crud-table
    titre="Gestion des Caisses"
    :colonnes="[
        ['label' => 'Code Caisse',    'champ' => 'code_caisse',    'largeur' => 'width:120px'],
        ['label' => 'Libellé Caisse', 'champ' => 'libelle_caisse'],
        ['label' => 'Code Agence',    'champ' => 'code_agence'],
        ['label' => 'Utilisateur',    'champ' => 'nom_utilisateur'],
        ['label' => 'N° Compte',      'champ' => 'num_compte'],
        ['label' => 'État',           'champ' => 'etat_caisse',
         'badge' => true, 'badge_class' => 'info'],
    ]"
    :donnees="$donnees"
    route-nouveau="pilotage.gestion-tables.caisses"
    route-modifier="pilotage.gestion-tables.caisses"
    route-supprimer="pilotage.gestion-tables.caisses"
    cle-primaire="code_caisse"
    :avec-imprimer="true"
/>
@endsection
