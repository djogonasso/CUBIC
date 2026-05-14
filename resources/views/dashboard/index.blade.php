{{-- resources/views/dashboard/index.blade.php --}}
@extends('layouts.cubic')

@section('title', 'Tableau de bord — CUBIC BANK')

@section('content_header')
    <h1>
        <i class="fas fa-tachometer-alt mr-2"></i>
        Tableau de bord
        <small class="text-muted ml-2">CUBIC BANK — {{ now()->format('d/m/Y') }}</small>
    </h1>
@endsection

@section('content')

{{-- Cartes statistiques --}}
<div class="row">
    <div class="col-lg-3 col-6">
        <div class="small-box bg-info">
            <div class="inner">
                <h3>{{ number_format($stats['comptes_actifs']) }}</h3>
                <p>Comptes actifs</p>
            </div>
            <div class="icon"><i class="fas fa-university"></i></div>
            <a href="{{ route('pilotage.liste-tables.comptes-clients') }}" class="small-box-footer">
                Voir plus <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>

    <div class="col-lg-3 col-6">
        <div class="small-box bg-success">
            <div class="inner">
                <h3>{{ number_format($stats['transactions_jour']) }}</h3>
                <p>Transactions du jour</p>
            </div>
            <div class="icon"><i class="fas fa-exchange-alt"></i></div>
            <a href="{{ route('guichet-caisse.caisse.index') }}" class="small-box-footer">
                Voir plus <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>

    <div class="col-lg-3 col-6">
        <div class="small-box bg-warning">
            <div class="inner">
                <h3>{{ number_format($stats['credits_en_cours']) }}</h3>
                <p>Crédits en cours</p>
            </div>
            <div class="icon"><i class="fas fa-hand-holding-usd"></i></div>
            <a href="{{ route('credit.gestion.index') }}" class="small-box-footer">
                Voir plus <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>

    <div class="col-lg-3 col-6">
        <div class="small-box bg-danger">
            <div class="inner">
                <h3>{{ number_format($stats['alertes']) }}</h3>
                <p>Alertes</p>
            </div>
            <div class="icon"><i class="fas fa-bell"></i></div>
            <a href="#" class="small-box-footer">
                Voir plus <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>
</div>

{{-- Accès rapide aux modules --}}
<div class="row">
    <div class="col-12">
        <div class="card card-primary card-outline">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-th mr-2"></i>Accès rapide
                </h3>
            </div>
            <div class="card-body">
                <div class="row text-center">

                    <div class="col-lg-2 col-md-4 col-6 mb-3">
                        <a href="{{ route('pilotage.gestion-tables.index') }}" class="btn btn-block btn-outline-primary py-3">
                            <i class="fas fa-cogs fa-2x d-block mb-2"></i>
                            Pilotage
                        </a>
                    </div>

                    <div class="col-lg-2 col-md-4 col-6 mb-3">
                        <a href="{{ route('guichet-caisse.guichet.index') }}" class="btn btn-block btn-outline-success py-3">
                            <i class="fas fa-user-tie fa-2x d-block mb-2"></i>
                            Guichet
                        </a>
                    </div>

                    <div class="col-lg-2 col-md-4 col-6 mb-3">
                        <a href="{{ route('guichet-caisse.caisse.index') }}" class="btn btn-block btn-outline-info py-3">
                            <i class="fas fa-cash-register fa-2x d-block mb-2"></i>
                            Caisse
                        </a>
                    </div>

                    <div class="col-lg-2 col-md-4 col-6 mb-3">
                        <a href="{{ route('virement-portefeuille.virement.index') }}" class="btn btn-block btn-outline-warning py-3">
                            <i class="fas fa-exchange-alt fa-2x d-block mb-2"></i>
                            Virement
                        </a>
                    </div>

                    <div class="col-lg-2 col-md-4 col-6 mb-3">
                        <a href="{{ route('credit.gestion.index') }}" class="btn btn-block btn-outline-danger py-3">
                            <i class="fas fa-hand-holding-usd fa-2x d-block mb-2"></i>
                            Crédit
                        </a>
                    </div>

                    <div class="col-lg-2 col-md-4 col-6 mb-3">
                        <a href="{{ route('comptabilite.editions.index') }}" class="btn btn-block btn-outline-secondary py-3">
                            <i class="fas fa-calculator fa-2x d-block mb-2"></i>
                            Comptabilité
                        </a>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

@endsection
