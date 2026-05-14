{{--
|=============================================================
| CUBIC BANK — Composant CRUD de base réutilisable
| Fichier : resources/views/components/crud-table.blade.php
|
| UTILISATION :
| <x-crud-table
|     titre="Gestion des Agences"
|     :colonnes="[['label'=>'Code','champ'=>'CODE'],...]"
|     :donnees="$donnees"
|     route-nouveau="pilotage.gestion-tables.agences.create"
|     route-modifier="pilotage.gestion-tables.agences.edit"
|     route-supprimer="pilotage.gestion-tables.agences.destroy"
|     :avec-recherche="true"
|     :avec-nouveau="true"
|     :avec-modifier="true"
|     :avec-supprimer="true"
| />
|=============================================================
--}}

@props([
    'titre'          => 'Gestion',
    'colonnes'       => [],
    'donnees'        => collect(),
    'routeNouveau'   => null,
    'routeModifier'  => null,
    'routeSupprimer' => null,
    'routeDetails'   => null,
    'avecRecherche'  => true,
    'avecNouveau'    => true,
    'avecModifier'   => true,
    'avecSupprimer'  => true,
    'avecDetails'    => false,
    'avecImprimer'   => false,
    'clePrimaire'    => 'id',
])

<div class="card card-cubic">
    {{-- En-tête --}}
    <div class="card-header cubic-card-header">
        <h3 class="card-title">
            <i class="fas fa-table mr-2"></i>{{ $titre }}
        </h3>
        <div class="card-tools">
            @if($avecRecherche)
            <div class="input-group input-group-sm" style="width:200px">
                <input type="text"
                       id="cubic-search-{{ Str::slug($titre) }}"
                       class="form-control cubic-search"
                       placeholder="Rechercher..."
                       onkeyup="cubicSearch(this)">
                <div class="input-group-append">
                    <button class="btn btn-default">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
            </div>
            @endif
        </div>
    </div>

    {{-- Corps --}}
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover cubic-table"
                   id="table-{{ Str::slug($titre) }}">
                <thead class="cubic-thead">
                    <tr>
                        @foreach($colonnes as $col)
                        <th class="cubic-th" style="{{ $col['largeur'] ?? '' }}">
                            {{ $col['label'] }}
                            @if($col['triable'] ?? true)
                            <i class="fas fa-sort ml-1 text-muted" style="font-size:0.7rem"></i>
                            @endif
                        </th>
                        @endforeach
                        <th class="cubic-th text-center" style="width:140px">Actions</th>
                    </tr>
                </thead>
                <tbody id="tbody-{{ Str::slug($titre) }}">
                    @forelse($donnees as $ligne)
                    <tr class="cubic-tr">
                        @foreach($colonnes as $col)
                        <td class="cubic-td">
                            @if(isset($col['badge']) && $col['badge'])
                                <span class="badge badge-{{ $col['badge_class'] ?? 'primary' }}">
                                    {{ $ligne->{strtolower($col['champ'])} ?? '' }}
                                </span>
                            @elseif(isset($col['boolean']) && $col['boolean'])
                                  @if($ligne->{strtolower($col['champ'])})
                                    <i class="fas fa-check-circle text-success"></i>
                                @else
                                    <i class="fas fa-times-circle text-danger"></i>
                                @endif
                            @else
                                {{ $ligne->{strtolower($col['champ'])} ?? '' }}
                            @endif
                        </td>
                        @endforeach
                        <td class="cubic-td text-center">
                            <div class="btn-group btn-group-sm">
                                @if($avecModifier && $routeModifier)
                                
							    <a href="{{ route($routeModifier, $ligne->{strtolower($clePrimaire)}) }}"
                                   class="btn btn-cubic-edit"
                                   title="Modifier">
                                    <i class="fas fa-edit"></i>
                                </a>
                                @endif

                                @if($avecDetails && $routeDetails)
                                <a href="{{ route($routeDetails, $ligne->{strtolower($clePrimaire)}) }}"
                                   class="btn btn-cubic-details"
                                   title="Détails">
                                    <i class="fas fa-eye"></i>
                                </a>
                                @endif

                                @if($avecSupprimer && $routeSupprimer)
                                <button type="button"
                                        class="btn btn-cubic-delete"
                                        title="Supprimer"
                                        onclick="cubicConfirmDelete('{{ route($routeSupprimer, $ligne->{strtolower($clePrimaire)}) }}')">
                                    <i class="fas fa-trash"></i>
                                </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="{{ count($colonnes) + 1 }}" class="text-center py-4 text-muted">
                            <i class="fas fa-inbox fa-2x mb-2 d-block"></i>
                            Aucune donnée disponible
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Pied de carte : boutons + pagination --}}
    <div class="card-footer cubic-card-footer">
        <div class="d-flex justify-content-between align-items-center">
            {{-- Boutons gauche --}}
            <div class="btn-group">
                @if($avecNouveau && $routeNouveau)
                <a href="{{ route($routeNouveau) }}" class="btn btn-cubic-nouveau">
                    <i class="fas fa-plus mr-1"></i> Nouveau
                </a>
                @endif

                @if($avecImprimer)
                <button type="button"
                        class="btn btn-cubic-imprimer"
                        onclick="window.print()">
                    <i class="fas fa-print mr-1"></i> Imprimer
                </button>
                @endif
            </div>

            {{-- Info et pagination --}}
            <div class="d-flex align-items-center">
                <small class="text-muted mr-3">
                    <span id="count-{{ Str::slug($titre) }}">{{ $donnees->count() }}</span>
                    enregistrement(s)
                </small>
                @if(method_exists($donnees, 'links'))
                {{ $donnees->links('pagination::bootstrap-4') }}
                @endif
            </div>
        </div>
    </div>
</div>

{{-- Modal de confirmation suppression --}}
<div class="modal fade" id="modal-delete-{{ Str::slug($titre) }}"
     tabindex="-1" role="dialog">
    <div class="modal-dialog modal-sm" role="document">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h5 class="modal-title text-white">
                    <i class="fas fa-exclamation-triangle mr-2"></i>Confirmation
                </h5>
            </div>
            <div class="modal-body text-center">
                <p>Voulez-vous vraiment supprimer cet enregistrement ?</p>
                <p class="text-danger font-weight-bold">Cette action est irréversible !</p>
            </div>
            <div class="modal-footer">
                <form id="form-delete-{{ Str::slug($titre) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="button"
                            class="btn btn-secondary"
                            data-dismiss="modal">
                        <i class="fas fa-times mr-1"></i> Annuler
                    </button>
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-trash mr-1"></i> Supprimer
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

@push('css')
<style>
/* =============================================
   CUBIC BANK — Styles du composant CRUD
   ============================================= */

.card-cubic {
    border: none;
    border-radius: 8px;
    box-shadow: 0 2px 15px rgba(0,0,0,0.08);
    overflow: hidden;
}

.cubic-card-header {
    background: linear-gradient(135deg, #1a3a5c 0%, #2196a6 100%);
    color: white;
    border-bottom: none;
    padding: 12px 20px;
}

.cubic-card-header .card-title {
    color: white;
    font-weight: 600;
    font-size: 1rem;
    margin: 0;
}

.cubic-card-header .input-group input {
    border-radius: 20px 0 0 20px;
    border: none;
    background: rgba(255,255,255,0.15);
    color: white;
}

.cubic-card-header .input-group input::placeholder {
    color: rgba(255,255,255,0.7);
}

.cubic-card-header .input-group input:focus {
    background: rgba(255,255,255,0.25);
    box-shadow: none;
    color: white;
}

.cubic-card-header .input-group-append .btn {
    border-radius: 0 20px 20px 0;
    border: none;
    background: rgba(255,255,255,0.15);
    color: white;
}

/* Tableau */
.cubic-table {
    margin-bottom: 0;
    font-size: 0.875rem;
}

.cubic-thead tr {
    background: #f0f4f8;
}

.cubic-th {
    background: #1a3a5c !important;
    color: white !important;
    font-weight: 600;
    font-size: 0.8rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    padding: 10px 12px;
    border-color: #2a4a6c !important;
    white-space: nowrap;
}

.cubic-tr {
    transition: background-color 0.15s ease;
}

.cubic-tr:hover {
    background-color: #e8f4f8 !important;
}

.cubic-tr:nth-child(even) {
    background-color: #f8fbfd;
}

.cubic-td {
    padding: 8px 12px;
    vertical-align: middle;
    border-color: #e8eef3 !important;
    color: #2c3e50;
}

/* Boutons d'action */
.btn-cubic-edit {
    background: #2196a6;
    color: white;
    border: none;
    border-radius: 4px;
    padding: 3px 8px;
    transition: all 0.2s;
}

.btn-cubic-edit:hover {
    background: #1a7a87;
    color: white;
    transform: translateY(-1px);
}

.btn-cubic-details {
    background: #6c757d;
    color: white;
    border: none;
    border-radius: 4px;
    padding: 3px 8px;
    transition: all 0.2s;
}

.btn-cubic-details:hover {
    background: #545b62;
    color: white;
    transform: translateY(-1px);
}

.btn-cubic-delete {
    background: #dc3545;
    color: white;
    border: none;
    border-radius: 4px;
    padding: 3px 8px;
    transition: all 0.2s;
}

.btn-cubic-delete:hover {
    background: #bd2130;
    color: white;
    transform: translateY(-1px);
}

/* Boutons pied de carte */
.cubic-card-footer {
    background: #f8fbfd;
    border-top: 1px solid #e8eef3;
    padding: 10px 20px;
}

.btn-cubic-nouveau {
    background: linear-gradient(135deg, #1a3a5c, #2196a6);
    color: white;
    border: none;
    border-radius: 20px;
    padding: 6px 18px;
    font-weight: 600;
    font-size: 0.85rem;
    transition: all 0.2s;
    box-shadow: 0 2px 8px rgba(33,150,166,0.3);
}

.btn-cubic-nouveau:hover {
    color: white;
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(33,150,166,0.4);
}

.btn-cubic-imprimer {
    background: #6c757d;
    color: white;
    border: none;
    border-radius: 20px;
    padding: 6px 18px;
    font-weight: 600;
    font-size: 0.85rem;
    margin-left: 8px;
    transition: all 0.2s;
}

.btn-cubic-imprimer:hover {
    background: #545b62;
    color: white;
    transform: translateY(-1px);
}

/* Ligne surlignée (sélectionnée) */
.cubic-tr.selected {
    background-color: #d4eef5 !important;
    border-left: 3px solid #2196a6;
}

/* Responsive */
@media (max-width: 768px) {
    .cubic-th, .cubic-td {
        font-size: 0.75rem;
        padding: 6px 8px;
    }
}
</style>
@endpush

@push('js')
<script>
/**
 * CUBIC BANK — Fonctions JS du composant CRUD
 */

// Recherche en temps réel dans le tableau
function cubicSearch(input) {
    const filter = input.value.toLowerCase();
    const tableId = input.id.replace('cubic-search-', 'tbody-');
    const tbody = document.getElementById(tableId);
    if (!tbody) return;

    const rows = tbody.getElementsByTagName('tr');
    let count = 0;

    Array.from(rows).forEach(row => {
        const text = row.textContent.toLowerCase();
        if (text.includes(filter)) {
            row.style.display = '';
            count++;
        } else {
            row.style.display = 'none';
        }
    });

    // Mettre à jour le compteur
    const countEl = input.id.replace('cubic-search-', 'count-');
    const countSpan = document.getElementById(countEl);
    if (countSpan) countSpan.textContent = count;
}

// Confirmation avant suppression
function cubicConfirmDelete(url, titre) {
    const slug = titre.toLowerCase().replace(/[^a-z0-9]/g, '-');
    const modal = $('#modal-delete-' + slug);
    const form = document.getElementById('form-delete-' + slug);
    if (form) form.action = url;
    modal.modal('show');
}

// Sélection de ligne au clic
document.querySelectorAll('.cubic-tr').forEach(row => {
    row.addEventListener('click', function(e) {
        if (e.target.closest('.btn-group')) return;
        const table = this.closest('table');
        table.querySelectorAll('.cubic-tr').forEach(r => r.classList.remove('selected'));
        this.classList.add('selected');
    });
});
</script>
@endpush
