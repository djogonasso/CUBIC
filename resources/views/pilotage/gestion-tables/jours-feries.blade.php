{{-- SAVE AS: resources/views/pilotage/gestion-tables/jours-feries.blade.php --}}
@extends('layouts.cubic')
@section('title', 'Gestion des Jours Fériés')
@section('content_header')
    <h1><i class="fas fa-calendar-alt mr-2"></i>Gestion des Jours Fériés</h1>
@endsection
@section('content')
<x-crud-table
    titre="Gestion des Jours Fériés"
    :colonnes="[
        ['label' => 'Code',        'champ' => 'CODE',        'largeur' => 'width:80px'],
        ['label' => 'Jour/Mois',   'champ' => 'JOUR_MOIS',   'largeur' => 'width:120px'],
        ['label' => 'Description', 'champ' => 'DESCRIPTION'],
    ]"
    :donnees="$donnees"
    route-nouveau="pilotage.gestion-tables.jours-feries"
    route-modifier="pilotage.gestion-tables.jours-feries"
    route-supprimer="pilotage.gestion-tables.jours-feries"
    cle-primaire="CODE"
    :avec-imprimer="true"
/>
@endsection
