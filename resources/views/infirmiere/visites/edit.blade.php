@extends('layouts.dashboard-infirmiere')

@section('title', 'Modifier une Visite')

@section('content')
<div class="visite-container">
    <div class="visite-header">
        <div>
            <h1 class="visite-title">✏️ Modifier une Visite</h1>
            <p class="visite-subtitle">Mettez à jour les détails du rendez-vous</p>
        </div>
        <a href="{{ route('infirmiere.planning') }}" class="btn-back">
            <i class="fas fa-arrow-left"></i> Retour
        </a>
    </div>

    <div class="form-container">
        <form action="{{ route('infirmiere.visites.update', $visite->id) }}" method="POST" class="visite-form">
            @csrf
            @method('PUT')

            <!-- Patient -->
            <div class="form-group">
                <label for="patient_id">
                    <i class="fas fa-user"></i> Patient *
                </label>
                <select name="patient_id" id="patient_id" required>
                    <option value="">-- Sélectionnez un patient --</option>
                    @foreach($patients as $patient)
                        <option value="{{ $patient->id }}" {{ $visite->patient_id == $patient->id ? 'selected' : '' }}>
                            {{ $patient->nom }} {{ $patient->prenom }}
                        </option>
                    @endforeach
                </select>
                @error('patient_id')
                    <span class="error">{{ $message }}</span>
                @enderror
            </div>

            <!-- Date -->
            <div class="form-group">
                <label for="date_visite">
                    <i class="fas fa-calendar"></i> Date de la visite *
                </label>
                <input type="date" name="date_visite" id="date_visite" required value="{{ $visite->date_visite }}">
                @error('date_visite')
                    <span class="error">{{ $message }}</span>
                @enderror
            </div>

            <!-- Heure -->
            <div class="form-group">
                <label for="heure_visite">
                    <i class="fas fa-clock"></i> Heure de la visite *
                </label>
                <input type="time" name="heure_visite" id="heure_visite" required value="{{ substr($visite->heure_visite, 0, 5) }}">
                @error('heure_visite')
                    <span class="error">{{ $message }}</span>
                @enderror
            </div>

            <!-- Durée -->
            <div class="form-group">
                <label for="duree">
                    <i class="fas fa-hourglass-half"></i> Durée (minutes) *
                </label>
                <input type="number" name="duree" id="duree" min="5" step="5" required value="{{ $visite->duree }}">
                <small>Minimum 5 minutes</small>
                @error('duree')
                    <span class="error">{{ $message }}</span>
                @enderror
            </div>

            <!-- Commentaire -->
            <div class="form-group">
                <label for="commentaire">
                    <i class="fas fa-comment"></i> Commentaire (optionnel)
                </label>
                <textarea name="commentaire" id="commentaire" rows="4" placeholder="Notes ou détails supplémentaires...">{{ $visite->commentaire }}</textarea>
                @error('commentaire')
                    <span class="error">{{ $message }}</span>
                @enderror
            </div>

            <!-- Boutons -->
            <div class="form-actions">
                <button type="submit" class="btn-primary">
                    <i class="fas fa-save"></i> Mettre à jour
                </button>
                <form action="{{ route('infirmiere.visites.destroy', $visite->id) }}" method="POST" style="flex: 1;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-danger" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette visite ?')">
                        <i class="fas fa-trash"></i> Supprimer
                    </button>
                </form>
                <a href="{{ route('infirmiere.planning') }}" class="btn-secondary">
                    <i class="fas fa-times"></i> Annuler
                </a>
            </div>
        </form>
    </div>
</div>

<style>
    .visite-container {
        padding: 40px;
        max-width: 600px;
        margin: 0 auto;
    }

    .visite-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 40px;
    }

    .visite-title {
        font-size: 32px;
        font-weight: 700;
        color: #1a1a1a;
        margin: 0 0 8px 0;
    }

    .visite-subtitle {
        font-size: 14px;
        color: #666;
        margin: 0;
    }

    .btn-back {
        background: white;
        border: 1px solid #e0e0e0;
        padding: 10px 16px;
        border-radius: 8px;
        text-decoration: none;
        color: #333;
        font-size: 14px;
        transition: all 0.3s;
    }

    .btn-back:hover {
        background: #f5f5f5;
        border-color: #999;
    }

    .form-container {
        background: white;
        border: 1px solid #e0e0e0;
        border-radius: 12px;
        padding: 30px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    }

    .visite-form {
        display: flex;
        flex-direction: column;
        gap: 24px;
    }

    .form-group {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .form-group label {
        font-size: 14px;
        font-weight: 600;
        color: #1a1a1a;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .form-group label i {
        color: #3498db;
        font-size: 16px;
    }

    .form-group input[type="text"],
    .form-group input[type="email"],
    .form-group input[type="date"],
    .form-group input[type="time"],
    .form-group input[type="number"],
    .form-group select,
    .form-group textarea {
        padding: 12px;
        border: 1px solid #e0e0e0;
        border-radius: 8px;
        font-size: 14px;
        font-family: inherit;
        transition: all 0.3s;
    }

    .form-group input:focus,
    .form-group select:focus,
    .form-group textarea:focus {
        outline: none;
        border-color: #3498db;
        box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
    }

    .form-group small {
        font-size: 12px;
        color: #999;
    }

    .error {
        color: #e74c3c;
        font-size: 12px;
        margin-top: 4px;
    }

    .form-actions {
        display: flex;
        gap: 12px;
        margin-top: 24px;
        padding-top: 24px;
        border-top: 1px solid #e0e0e0;
    }

    .btn-primary,
    .btn-secondary,
    .btn-danger {
        flex: 1;
        padding: 12px 20px;
        border: none;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        text-decoration: none;
    }

    .btn-primary {
        background: #3498db;
        color: white;
    }

    .btn-primary:hover {
        background: #2980b9;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(52, 152, 219, 0.3);
    }

    .btn-danger {
        background: #e74c3c;
        color: white;
    }

    .btn-danger:hover {
        background: #c0392b;
    }

    .btn-secondary {
        background: white;
        color: #333;
        border: 1px solid #e0e0e0;
    }

    .btn-secondary:hover {
        background: #f5f5f5;
        border-color: #999;
    }

    @media (max-width: 768px) {
        .visite-container {
            padding: 20px;
        }

        .visite-header {
            flex-direction: column;
            gap: 16px;
            align-items: flex-start;
        }

        .form-container {
            padding: 20px;
        }

        .form-actions {
            flex-direction: column;
        }
    }
</style>
@endsection