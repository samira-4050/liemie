@extends('layouts.dashboard-infirmiere')

@section('content')
<div class="indisponibilites-container">
    <!-- Header -->
    <div class="indisponibilites-header">
        <div>
            <h1 class="indisponibilites-title">Mes Indisponibilités</h1>
            <p class="indisponibilites-subtitle">Gérez vos absences, vacances et indisponibilités</p>
        </div>
        <button type="button" class="btn-nouveau" id="toggleForm">
            <i class="fas fa-plus"></i> Nouvelle indisponibilité
        </button>
    </div>

    <!-- Messages de succès -->
    @if (session('success'))
        <div class="alert-success-custom">
            <i class="fas fa-check-circle"></i>
            {{ session('success') }}
        </div>
    @endif

    <!-- Formulaire Ajouter (Caché par défaut) -->
    <div class="form-container" id="formContainer" style="display: none;">
        <form action="{{ route('infirmiere.indisponibilites.store') }}" method="POST" class="form-inline">
            @csrf
            <div class="form-group">
                <label class="form-label">Type *</label>
                <select name="type" class="form-select custom-select" required>
                    <option value="">Sélectionnez un type</option>
                    <option value="Vacances">Vacances</option>
                    <option value="Maladie">Maladie</option>
                    <option value="Événement">Événement</option>
                    <option value="Autre">Autre</option>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label">Motif</label>
                <input type="text" name="motif" class="form-control custom-input" placeholder="Ex: Vacances d'été">
            </div>

            <div class="form-group">
                <label class="form-label">Date de début *</label>
                <input type="date" name="date_debut" class="form-control custom-input" required>
            </div>

            <div class="form-group">
                <label class="form-label">Date de fin *</label>
                <input type="date" name="date_fin" class="form-control custom-input" required>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-enregistrer">
                    <i class="fas fa-check"></i> Enregistrer
                </button>
            </div>
        </form>
    </div>

    <!-- Contenu -->
    <div class="indisponibilites-content">
        @forelse ($indisponibilites as $indisponibilite)
            <div class="indisponibilite-item">
                <!-- Badge Type -->
                <div class="indisponibilite-badge {{ strtolower($indisponibilite->type) }}">
                    {{ $indisponibilite->type }}
                </div>

                <!-- Détails -->
                <div class="indisponibilite-details">
                    <h3>{{ $indisponibilite->motif ?? $indisponibilite->type }}</h3>
                    <div class="indisponibilite-date">
                        <i class="fas fa-calendar"></i>
                        Du {{ $indisponibilite->date_debut->format('d') }} 
                        {{ ucfirst($indisponibilite->date_debut->translatedFormat('F')) }} 
                        {{ $indisponibilite->date_debut->format('Y') }} 
                        au {{ $indisponibilite->date_fin->format('d') }} 
                        {{ ucfirst($indisponibilite->date_fin->translatedFormat('F')) }} 
                        {{ $indisponibilite->date_fin->format('Y') }}
                    </div>
                </div>

                <!-- Actions (Cachées au départ, apparaissent au hover) -->
                <div class="indisponibilite-actions">
                    <button type="button" class="btn-action edit" data-bs-toggle="modal" data-bs-target="#editModal{{ $indisponibilite->id }}" title="Modifier">
                        <i class="fas fa-edit"></i>
                    </button>
                    <form action="{{ route('infirmiere.indisponibilites.destroy', $indisponibilite->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-action delete" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette indisponibilité ?')" title="Supprimer">
                            <i class="fas fa-trash"></i>
                        </button>
                    </form>
                </div>
            </div>

            <!-- Modal Edit -->
            <div class="modal fade" id="editModal{{ $indisponibilite->id }}" tabindex="-1">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content modal-custom">
                        <div class="modal-header modal-header-custom">
                            <h5 class="modal-title">Modifier l'indisponibilité</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <form action="{{ route('infirmiere.indisponibilites.update', $indisponibilite->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="modal-body">
                                <div class="form-group">
                                    <label class="form-label">Type *</label>
                                    <select name="type" class="form-select custom-select" required>
                                        <option value="Vacances" {{ $indisponibilite->type === 'Vacances' ? 'selected' : '' }}>Vacances</option>
                                        <option value="Maladie" {{ $indisponibilite->type === 'Maladie' ? 'selected' : '' }}>Maladie</option>
                                        <option value="Événement" {{ $indisponibilite->type === 'Événement' ? 'selected' : '' }}>Événement</option>
                                        <option value="Autre" {{ $indisponibilite->type === 'Autre' ? 'selected' : '' }}>Autre</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Motif</label>
                                    <input type="text" name="motif" class="form-control custom-input" value="{{ $indisponibilite->motif }}">
                                </div>
                                <div class="form-row">
                                    <div class="form-group">
                                        <label class="form-label">Date de début *</label>
                                        <input type="date" name="date_debut" class="form-control custom-input" required value="{{ $indisponibilite->date_debut->format('Y-m-d') }}">
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label">Date de fin *</label>
                                        <input type="date" name="date_fin" class="form-control custom-input" required value="{{ $indisponibilite->date_fin->format('Y-m-d') }}">
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer modal-footer-custom">
                                <button type="button" class="btn-cancel" data-bs-dismiss="modal">Annuler</button>
                                <button type="submit" class="btn-save">Enregistrer</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="empty-state">
                <i class="fas fa-inbox"></i>
                <h3>Aucune indisponibilité</h3>
                <p>Vous n'avez pas encore déclaré d'indisponibilité.</p>
            </div>
        @endforelse
    </div>
</div>

<style>
    /* Conteneur Principal */
    .indisponibilites-container {
        padding: 40px;
        max-width: 1200px;
        margin: 0 auto;
    }

    /* Header */
    .indisponibilites-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 30px;
    }

    .indisponibilites-title {
        font-size: 32px;
        font-weight: 700;
        color: #1a1a1a;
        margin: 0 0 8px 0;
    }

    .indisponibilites-subtitle {
        font-size: 14px;
        color: #666;
        margin: 0;
    }

    /* Bouton Nouveau */
    .btn-nouveau {
        background: #1a1a1a;
        color: white;
        border: none;
        padding: 10px 20px;
        border-radius: 6px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .btn-nouveau:hover {
        background: #333;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    }

    /* Alert Success */
    .alert-success-custom {
        background: #d4edda;
        border-left: 4px solid #28a745;
        color: #155724;
        padding: 12px 16px;
        border-radius: 4px;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    /* Formulaire Container */
    .form-container {
        background: #f8f9fa;
        border: 1px solid #e0e0e0;
        border-radius: 8px;
        padding: 24px;
        margin-bottom: 30px;
        animation: slideDown 0.3s ease-out;
    }

    @keyframes slideDown {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .form-inline {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 16px;
        align-items: flex-end;
    }

    .form-group {
        display: flex;
        flex-direction: column;
    }

    .form-label {
        font-size: 13px;
        font-weight: 600;
        color: #1a1a1a;
        margin-bottom: 6px;
    }

    .custom-input,
    .custom-select {
        width: 100%;
        padding: 10px 12px;
        border: 1px solid #e0e0e0;
        border-radius: 6px;
        font-size: 13px;
        font-family: inherit;
        background: white;
        transition: all 0.3s;
    }

    .custom-input:focus,
    .custom-select:focus {
        outline: none;
        border-color: #3498db;
        box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
    }

    .form-actions {
        display: flex;
        justify-content: flex-start;
    }

    .btn-enregistrer {
        background: #1a1a1a;
        color: white;
        border: none;
        padding: 10px 20px;
        border-radius: 6px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .btn-enregistrer:hover {
        background: #333;
    }

    /* Contenu */
    .indisponibilites-content {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    /* Item */
    .indisponibilite-item {
        background: white;
        border: 1px solid #e0e0e0;
        border-radius: 8px;
        padding: 16px;
        display: flex;
        align-items: center;
        gap: 16px;
        transition: all 0.3s;
    }

    .indisponibilite-item:hover {
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        border-color: #d0d0d0;
    }

    /* Badge */
    .indisponibilite-badge {
        display: inline-block;
        padding: 8px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        color: white;
        white-space: nowrap;
        flex-shrink: 0;
    }

    .indisponibilite-badge.vacances {
        background: #3498db;
    }

    .indisponibilite-badge.maladie {
        background: #e74c3c;
    }

    .indisponibilite-badge.événement {
        background: #f39c12;
    }

    .indisponibilite-badge.autre {
        background: #95a5a6;
    }

    /* Détails */
    .indisponibilite-details {
        flex: 1;
    }

    .indisponibilite-details h3 {
        font-size: 16px;
        font-weight: 600;
        color: #1a1a1a;
        margin: 0 0 6px 0;
    }

    .indisponibilite-date {
        font-size: 13px;
        color: #666;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    /* Actions - CACHÉES PAR DÉFAUT, AFFICHÉES AU HOVER */
    .indisponibilite-actions {
        display: flex;
        gap: 8px;
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .indisponibilite-item:hover .indisponibilite-actions {
        opacity: 1;
    }

    .btn-action {
        width: 36px;
        height: 36px;
        border: 1px solid #e0e0e0;
        border-radius: 6px;
        background: white;
        color: #666;
        cursor: pointer;
        transition: all 0.3s;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
    }

    .btn-action:hover {
        background: #f5f5f5;
        border-color: #999;
    }

    .btn-action.edit:hover {
        color: #3498db;
        border-color: #3498db;
    }

    .btn-action.delete:hover {
        color: #e74c3c;
        border-color: #e74c3c;
    }

    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 60px 20px;
    }

    .empty-state i {
        font-size: 48px;
        color: #ddd;
        margin-bottom: 20px;
    }

    .empty-state h3 {
        font-size: 20px;
        font-weight: 600;
        color: #333;
        margin: 0 0 8px 0;
    }

    .empty-state p {
        color: #999;
        margin: 0;
    }

    /* Modal Custom */
    .modal-custom {
        border: none;
        box-shadow: 0 10px 40px rgba(0,0,0,0.15);
    }

    .modal-header-custom {
        border-bottom: 1px solid #e0e0e0;
        padding: 24px;
    }

    .modal-header-custom .modal-title {
        font-size: 20px;
        font-weight: 600;
        color: #1a1a1a;
    }

    .modal-body {
        padding: 24px;
    }

    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 12px;
    }

    .modal-footer-custom {
        border-top: 1px solid #e0e0e0;
        padding: 16px 24px;
        display: flex;
        gap: 12px;
        justify-content: flex-end;
    }

    .btn-cancel {
        background: #f5f5f5;
        color: #333;
        border: 1px solid #e0e0e0;
        padding: 8px 16px;
        border-radius: 6px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s;
    }

    .btn-cancel:hover {
        background: #e0e0e0;
    }

    .btn-save {
        background: #1a1a1a;
        color: white;
        border: none;
        padding: 8px 16px;
        border-radius: 6px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s;
    }

    .btn-save:hover {
        background: #333;
    }

    /* Responsive */
    @media (max-width: 1024px) {
        .form-inline {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 768px) {
        .indisponibilites-container {
            padding: 20px;
        }

        .indisponibilites-header {
            flex-direction: column;
            gap: 20px;
        }

        .form-inline {
            grid-template-columns: 1fr;
        }

        .indisponibilite-item {
            flex-wrap: wrap;
        }

        .indisponibilite-actions {
            opacity: 1 !important;
        }

        .form-row {
            grid-template-columns: 1fr;
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const toggleFormBtn = document.getElementById('toggleForm');
        const formContainer = document.getElementById('formContainer');

        toggleFormBtn.addEventListener('click', function() {
            formContainer.style.display = formContainer.style.display === 'none' ? 'block' : 'none';
            
            if (formContainer.style.display === 'block') {
                setTimeout(() => {
                    formContainer.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }, 100);
            }
        });
    });
</script>
@endsection