{{-- SAVE AS: resources/views/pilotage/gestion-tables/autres-produits-client.blade.php --}}
@extends('layouts.cubic')
@section('title', 'Gestion des Autres Produits Client')
@section('content_header')
    <h1><i class="fas fa-boxes mr-2"></i>Gestion des Autres Frais ou Charges sur Compte</h1>
@endsection
@section('content')
<x-crud-table
    titre="Gestion des Autres Frais ou Charges sur Compte"
    :colonnes="[
        ['label' => 'Nom du produit',         'champ' => 'NOM_PRODUIT'],
        ['label' => 'Compte Rattaché',        'champ' => 'COMPTE_RATTACHE'],
        ['label' => 'Périodicité',            'champ' => 'PERIODICITE',
         'badge' => true, 'badge_class' => 'info'],
        ['label' => 'Intitulé des mouvements','champ' => 'INTITULE_MVT'],
    ]"
    :donnees="$donnees"
    route-nouveau="pilotage.gestion-tables.autres-produits-client"
    route-modifier="pilotage.gestion-tables.autres-produits-client"
    route-supprimer="pilotage.gestion-tables.autres-produits-client"
    cle-primaire="NOM_PRODUIT"
/>
@endsection
