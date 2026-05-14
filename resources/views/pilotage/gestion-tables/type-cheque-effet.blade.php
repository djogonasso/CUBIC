{{-- SAVE AS: resources/views/pilotage/gestion-tables/type-cheque-effet.blade.php --}}
@extends('layouts.cubic')
@section('title', 'Gestion des Types de Chèque et Effet')
@section('content_header')
    <h1><i class="fas fa-money-check mr-2"></i>Gestion des Types de Chèque et Effet</h1>
@endsection
@section('content')
<x-crud-table
    titre="Gestion des Types de Chèque et Effet"
    :colonnes="[
        ['label' => 'Code',                    'champ' => 'CODE',              'largeur' => 'width:80px'],
        ['label' => 'Libellé',                 'champ' => 'LIBELLE'],
        ['label' => 'Type Compte Encaiss.',    'champ' => 'TYPE_CPTE_ENCAISS'],
        ['label' => 'Type Compte Esc.',        'champ' => 'TYPE_CPTE_ESC'],
    ]"
    :donnees="$donnees"
    route-nouveau="pilotage.gestion-tables.type-cheque-effet"
    route-modifier="pilotage.gestion-tables.type-cheque-effet"
    route-supprimer="pilotage.gestion-tables.type-cheque-effet"
    cle-primaire="CODE"
/>
@endsection
