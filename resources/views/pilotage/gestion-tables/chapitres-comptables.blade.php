{{-- SAVE AS: resources/views/pilotage/gestion-tables/chapitres-comptables.blade.php --}}
@extends('layouts.cubic')
@section('title', 'Gestion des Chapitres Comptables')
@section('content_header')
    <h1><i class="fas fa-book-open mr-2"></i>Gestion des Chapitres Comptables</h1>
@endsection
@section('content')
<x-crud-table
    titre="Gestion des Chapitres Comptables"
    :colonnes="[
        ['label' => 'Numéro Chapitre',  'champ' => 'NUM_CHAPITRE'],
        ['label' => 'Intitulé Chapitre','champ' => 'INTITULE_CHAPITRE'],
    ]"
    :donnees="$donnees"
    route-nouveau="pilotage.gestion-tables.chapitres-comptables"
    route-modifier="pilotage.gestion-tables.chapitres-comptables"
    route-supprimer="pilotage.gestion-tables.chapitres-comptables"
    cle-primaire="NUM_CHAPITRE"
/>
@endsection
