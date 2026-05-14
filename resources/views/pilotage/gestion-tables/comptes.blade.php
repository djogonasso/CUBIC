{{-- SAVE AS: resources/views/pilotage/gestion-tables/comptes.blade.php --}}
@extends('layouts.cubic')
@section('title', 'Gestion des Comptes de Gestion')
@section('content_header')
    <h1><i class="fas fa-file-invoice-dollar mr-2"></i>Gestion des Comptes de Gestion</h1>
@endsection
@section('content')
<x-crud-table
    titre="Gestion des Comptes de Gestion"
    :colonnes="[
        ['label' => 'Numéro Compte',   'champ' => 'NUM_COMPTE'],
		['label' => 'Intitulé Compte', 'champ' => 'intitule'],
    ]"
    :donnees="$donnees"
    route-nouveau="pilotage.gestion-tables.comptes"
    route-modifier="pilotage.gestion-tables.comptes"
    route-supprimer="pilotage.gestion-tables.comptes"
    cle-primaire="NUM_COMPTE"
    :avec-imprimer="true"
/>
@endsection
