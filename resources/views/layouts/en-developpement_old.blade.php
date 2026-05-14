{{-- resources/views/layouts/en-developpement.blade.php --}}
@extends('layouts.cubic')

@section('title', $titre ?? 'En développement')

@section('content_header')
    <h1>{{ $titre ?? 'En développement' }}</h1>
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card card-warning">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-tools mr-2"></i>
                    Module en cours de développement
                </h3>
            </div>
            <div class="card-body text-center py-5">
                <i class="fas fa-hard-hat fa-5x text-warning mb-4"></i>
                <h2 class="text-warning">{{ $titre ?? 'Cette fonctionnalité' }}</h2>
                <p class="text-muted mt-3 mb-4">
                    Ce module est en cours de développement.<br>
                    Il sera disponible prochainement.
                </p>
                <a href="{{ url()->previous() }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left mr-2"></i> Retour
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
