{{-- SAVE AS: resources/views/pilotage/gestion-tables/types-compte.blade.php --}}
@extends('layouts.cubic')
@section('title', 'Gestion des Types de Compte')
@section('content_header')
    <h1><i class="fas fa-tags mr-2"></i>Gestion des Types de Compte</h1>
@endsection
@section('content')
<x-crud-table
    titre="Gestion des Types de Compte"
    :colonnes="[
        ['label' => 'Code',           'champ' => 'code_type_compte', 'largeur' => 'width:100px'],
        ['label' => 'Libellé long',   'champ' => 'libelle_long'],
        ['label' => 'Libellé réduit', 'champ' => 'libelle_reduit'],
        ['label' => 'N° Compte',      'champ' => 'num_compte_compta'],
        ['label' => 'Produit',        'champ' => 'prod_type_compte'],
    ]"
    :donnees="$donnees"
    route-nouveau="pilotage.gestion-tables.types-compte"
    route-modifier="pilotage.gestion-tables.types-compte"
    route-supprimer="pilotage.gestion-tables.types-compte"
    cle-primaire="code_type_compte"
    :avec-imprimer="true"
/>
@endsection
