@extends('layouts.dashboard-infirmiere')

@section('title', 'Ajouter une Visite')

@section('content')
<div class="visite-container">
    <div class="visite-header">
        <div>
            <h1 class="visite-title">➕ Ajouter une Visite</h1>
            <p class="visite-subtitle">Créez un nouveau rendez-vous</p>
        </div>
        <a href="{{ route('infirmiere.planning') }}" class="btn-back">
            <i class="fas fa-arrow-left"></i> Retour
        </a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>⚠️ Erreur !</strong>
            <ul style="margin: 8px 0 0 0; padding-left: 20px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="form-container">
        <form action="{{ route('infirmiere.visites.store') }}" method="POST" class="visite-form">
            @csrf

            <!-- Patient -->
            <div class="form-group">
                <label for="patient_id">
                    <i class="fas fa-user"></i> Patient *
                </label>
                <select name="patient_id" id="patient_id" required>
                    <option value="">-- Sélectionnez un patient --</option>
                    @foreach($patients as $patient)
                        <option value="{{ $patient->id }}" {{ old('patient_id') == $patient->id ? 'selected' : '' }}>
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
                <input type="date" name="date_visite" id="date_visite" required value="{{ old('date_visite') }}">
                @error('date_visite')
                    <span class="error">{{ $message }}</span>
                @enderror
            </div>

            <!-- Heure -->
            <div class="form-group">
                <label for="heure_visite">
                    <i class="fas fa-clock"></i> Heure de la visite *
                </label>
                <input type="time" name="heure_visite" id="heure_visite" required value="{{ old('heure_visite') }}">
                @error('heure_visite')
                    <span class="error">{{ $message }}</span>
                @enderror
            </div>

            <!-- Durée -->
            <div class="form-group">
                <label for="duree">
                    <i class="fas fa-hourglass-half"></i> Durée (minutes) *
                </label>
                <input type="number" name="duree" id="duree" min="30" step="5" required value="{{ old('duree', 30) }}">
                <small>Minimum 30 minutes</small>
                @error('duree')
                    <span class="error">{{ $message }}</span>
                @enderror
            </div>

            <!-- Commentaire -->
            <div class="form-group">
                <label for="commentaire">
                    <i class="fas fa-comment"></i> Commentaire (optionnel)
                </label>
                <textarea name="commentaire" id="commentaire" rows="4" placeholder="Notes ou détails supplémentaires...">{{ old('commentaire') }}</textarea>
                @error('commentaire')
                    <span class="error">{{ $message }}</span>
                @enderror
            </div>

            <!-- Boutons -->
            <div class="form-actions">
                <button type="submit" class="btn-primary">
                    <i class="fas fa-save"></i> Ajouter la visite
                </button>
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

    .alert {
        padding: 12px 16px;
        border-radius: 8px;
        margin-bottom: 20px;
        border-left: 4px solid;
    }

    .alert-danger {
        background: #ffebee;
        border-left-color: #e74c3c;
        color: #c62828;
    }

    .alert strong {
        display: block;
        margin-bottom: 8px;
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

    .form-group input,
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
    }

    .form-actions {
        display: flex;
        gap: 12px;
        margin-top: 24px;
        padding-top: 24px;
        border-top: 1px solid #e0e0e0;
    }

    .btn-primary,
    .btn-secondary {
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

        .form-container {
            padding: 20px;
        }

        .form-actions {
            flex-direction: column;
        }
    }
</style>
@endsection