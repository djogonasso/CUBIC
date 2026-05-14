{{-- SAVE AS: resources/views/pilotage/gestion-tables/billets.blade.php --}}
@extends('layouts.cubic')
@section('title', 'Gestion des Billets')
@section('content_header')
    <h1><i class="fas fa-money-bill-wave mr-2"></i>Gestion des Billets</h1>
@endsection
@section('content')
<x-crud-table
    titre="Gestion des Billets"
    :colonnes="[
        ['label' => 'Code Billet',    'champ' => 'CODE_BILLET',   'largeur' => 'width:120px'],
        ['label' => 'Libellé Billet', 'champ' => 'LIBELLE_BILLET'],
        ['label' => 'Valeur',         'champ' => 'VALEUR'],
        ['label' => 'Code Devise',    'champ' => 'CODE_DEVISE'],
    ]"
    :donnees="$donnees"
    route-nouveau="pilotage.gestion-tables.billets"
    route-modifier="pilotage.gestion-tables.billets"
    route-supprimer="pilotage.gestion-tables.billets"
    cle-primaire="CODE_BILLET"
    :avec-imprimer="true"
/>
@endsection
