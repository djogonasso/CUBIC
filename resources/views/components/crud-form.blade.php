{{--
|=============================================================
| CUBIC BANK — Composant Formulaire CRUD de base réutilisable
| Fichier : resources/views/components/crud-form.blade.php
|
| UTILISATION :
| <x-crud-form
|     titre="Nouvelle Agence"
|     :route-retour="route('pilotage.gestion-tables.agences')"
|     :route-action="route('pilotage.gestion-tables.agences.store')"
|     methode="POST"
|     :avec-imprimer="false"
| >
|     {{-- Vos champs ici --}}
| </x-crud-form>
|=============================================================
--}}

@props([
    'titre'        => 'Formulaire',
    'routeRetour'  => null,
    'routeAction'  => '#',
    'methode'      => 'POST',
    'avecImprimer' => false,
    'avecReset'    => true,
    'icone'        => 'fas fa-edit',
])

<div class="card card-cubic-form">
    {{-- En-tête --}}
    <div class="card-header cubic-form-header">
        <h3 class="card-title">
            <i class="{{ $icone }} mr-2"></i>{{ $titre }}
        </h3>
    </div>

    {{-- Formulaire --}}
    <form action="{{ $routeAction }}"
          method="POST"
          enctype="multipart/form-data"
          id="cubic-form">
        @csrf
        @if(!in_array(strtoupper($methode), ['GET', 'POST']))
            @method($methode)
        @endif

        <div class="card-body">

            {{-- Messages d'erreur --}}
            @if($errors->any())
            <div class="alert alert-danger alert-dismissible">
                <button type="button" class="close" data-dismiss="alert">
                    <span>&times;</span>
                </button>
                <h6><i class="fas fa-exclamation-triangle mr-2"></i>Erreurs de validation</h6>
                <ul class="mb-0 pl-3">
                    @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            {{-- Message de succès --}}
            @if(session('success'))
            <div class="alert alert-success alert-dismissible">
                <button type="button" class="close" data-dismiss="alert">
                    <span>&times;</span>
                </button>
                <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
            </div>
            @endif

            {{-- Contenu dynamique --}}
            {{ $slot }}

        </div>

        {{-- Pied de formulaire --}}
        <div class="card-footer cubic-form-footer">
            <div class="d-flex justify-content-between">
                {{-- Bouton retour --}}
                @if($routeRetour)
                <a href="{{ $routeRetour }}" class="btn btn-cubic-retour">
                    <i class="fas fa-arrow-left mr-1"></i> Fermer
                </a>
                @endif

                <div class="btn-group">
                    {{-- Reset --}}
                    @if($avecReset)
                    <button type="reset" class="btn btn-cubic-reset">
                        <i class="fas fa-undo mr-1"></i> Réinitialiser
                    </button>
                    @endif

                    {{-- Imprimer --}}
                    @if($avecImprimer)
                    <button type="button"
                            class="btn btn-cubic-imprimer"
                            onclick="window.print()">
                        <i class="fas fa-print mr-1"></i> Imprimer
                    </button>
                    @endif

                    {{-- Enregistrer --}}
                    <button type="submit" class="btn btn-cubic-enregistrer">
                        <i class="fas fa-save mr-1"></i> Enregistrer
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>

@push('css')
<style>
/* =============================================
   CUBIC BANK — Styles du formulaire CRUD
   ============================================= */

.card-cubic-form {
    border: none;
    border-radius: 8px;
    box-shadow: 0 2px 15px rgba(0,0,0,0.08);
    overflow: hidden;
}

.cubic-form-header {
    background: linear-gradient(135deg, #1a3a5c 0%, #2196a6 100%);
    color: white;
    border-bottom: none;
    padding: 12px 20px;
}

.cubic-form-header .card-title {
    color: white;
    font-weight: 600;
    font-size: 1rem;
    margin: 0;
}

/* Champs de formulaire */
.cubic-form-group {
    margin-bottom: 1rem;
}

.cubic-label {
    font-weight: 600;
    color: #1a3a5c;
    font-size: 0.875rem;
    margin-bottom: 4px;
}

.cubic-label.required::after {
    content: ' *';
    color: #dc3545;
}

.cubic-input,
.cubic-select,
.cubic-textarea {
    border: 1px solid #d0dce8;
    border-radius: 6px;
    padding: 7px 12px;
    font-size: 0.875rem;
    transition: all 0.2s;
    background: #fbfcfd;
}

.cubic-input:focus,
.cubic-select:focus,
.cubic-textarea:focus {
    border-color: #2196a6;
    box-shadow: 0 0 0 3px rgba(33,150,166,0.1);
    background: white;
    outline: none;
}

.cubic-input.is-invalid,
.cubic-select.is-invalid {
    border-color: #dc3545;
}

/* Groupes de champs avec bouton [...] */
.cubic-input-group {
    display: flex;
    gap: 4px;
}

.cubic-input-group .cubic-input {
    flex: 1;
}

.cubic-input-group .btn-lookup {
    background: #1a3a5c;
    color: white;
    border: none;
    border-radius: 6px;
    padding: 7px 12px;
    font-size: 0.8rem;
    cursor: pointer;
    transition: background 0.2s;
    white-space: nowrap;
}

.cubic-input-group .btn-lookup:hover {
    background: #2196a6;
}

/* Section de groupe */
.cubic-section {
    border: 1px solid #d0dce8;
    border-radius: 8px;
    padding: 16px;
    margin-bottom: 16px;
    background: #f8fbfd;
}

.cubic-section-title {
    color: #1a3a5c;
    font-weight: 700;
    font-size: 0.875rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 12px;
    padding-bottom: 8px;
    border-bottom: 2px solid #2196a6;
}

/* Radio boutons style CUBIC */
.cubic-radio-group {
    border: 1px solid #d0dce8;
    border-radius: 6px;
    padding: 10px 14px;
    background: white;
}

.cubic-radio-group label {
    font-size: 0.875rem;
    color: #2c3e50;
    font-weight: normal;
}

.cubic-radio-group .form-check-inline {
    margin-right: 20px;
}

/* Pied de formulaire */
.cubic-form-footer {
    background: #f8fbfd;
    border-top: 1px solid #e8eef3;
    padding: 12px 20px;
}

/* Boutons */
.btn-cubic-retour {
    background: #6c757d;
    color: white;
    border: none;
    border-radius: 20px;
    padding: 7px 18px;
    font-size: 0.85rem;
    transition: all 0.2s;
}

.btn-cubic-retour:hover {
    background: #545b62;
    color: white;
    transform: translateY(-1px);
}

.btn-cubic-reset {
    background: #ffc107;
    color: #212529;
    border: none;
    border-radius: 20px 0 0 20px;
    padding: 7px 16px;
    font-size: 0.85rem;
    transition: all 0.2s;
}

.btn-cubic-reset:hover {
    background: #e0a800;
    transform: translateY(-1px);
}

.btn-cubic-imprimer {
    background: #17a2b8;
    color: white;
    border: none;
    padding: 7px 16px;
    font-size: 0.85rem;
    transition: all 0.2s;
}

.btn-cubic-imprimer:hover {
    background: #138496;
    color: white;
    transform: translateY(-1px);
}

.btn-cubic-enregistrer {
    background: linear-gradient(135deg, #1a3a5c, #2196a6);
    color: white;
    border: none;
    border-radius: 0 20px 20px 0;
    padding: 7px 20px;
    font-weight: 600;
    font-size: 0.85rem;
    transition: all 0.2s;
    box-shadow: 0 2px 8px rgba(33,150,166,0.3);
}

.btn-cubic-enregistrer:hover {
    color: white;
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(33,150,166,0.4);
}

/* Quand reset est absent, enregistrer a les 2 coins arrondis */
.btn-group > .btn-cubic-enregistrer:first-child {
    border-radius: 20px;
}
</style>
@endpush

@push('js')
<script>
/**
 * CUBIC BANK — Validation formulaire
 */
document.getElementById('cubic-form').addEventListener('submit', function(e) {
    const requiredFields = this.querySelectorAll('[required]');
    let valid = true;

    requiredFields.forEach(field => {
        if (!field.value.trim()) {
            field.classList.add('is-invalid');
            valid = false;
        } else {
            field.classList.remove('is-invalid');
        }
    });

    if (!valid) {
        e.preventDefault();
        const firstInvalid = this.querySelector('.is-invalid');
        if (firstInvalid) firstInvalid.focus();
    }
});

// Retirer l'état invalide à la saisie
document.querySelectorAll('.cubic-input, .cubic-select').forEach(el => {
    el.addEventListener('input', function() {
        this.classList.remove('is-invalid');
    });
});
</script>
@endpush
