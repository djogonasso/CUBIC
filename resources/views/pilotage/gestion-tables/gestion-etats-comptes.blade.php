{{-- gestion-etats-comptes-list.blade.php --}}
@extends('layouts.cubic')
@section('title', 'Gestion États Comptes')
@section('content_header')
    <h1><i class="fas fa-list-alt mr-2"></i>Gestion des États Comptes</h1>
@endsection
@section('content')
<x-crud-table
    titre="Gestion des États Comptes"
    :colonnes="[
        ['label' => 'État Compte',   'champ' => 'ETAT_COMPTE'],
		['label' => 'Nombre Jours', 'champ' => 'nbre_jours_avt_chgmnt'],
        ['label' => 'Solde Crédit',  'champ' => 'SOLDE_CREDIT', 'boolean' => true],
        ['label' => 'Solde Débit',   'champ' => 'SOLDE_DEBIT',  'boolean' => true],
    ]"
    :donnees="$donnees"
    route-nouveau="pilotage.gestion-tables.gestion-etats-comptes"
    route-modifier="pilotage.gestion-tables.gestion-etats-comptes"
    route-supprimer="pilotage.gestion-tables.gestion-etats-comptes"
    cle-primaire="ETAT_COMPTE"
/>
@endsection
