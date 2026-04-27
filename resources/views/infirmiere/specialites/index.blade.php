@extends('layouts.dashboard-infirmiere')

@section('title', 'Mes Spécialités')
@section('page-title', 'Mes Spécialités')

@section('content')
    <p style="color: #666; margin-bottom: 30px;">Gérez vos compétences et certifications spécialisées</p>

    {{-- Message de succès --}}
    @if(session('success'))
        <div style="background: #d1fae5; color: #065f46; padding: 15px; border-radius: 10px; margin-bottom: 20px; display: flex; align-items: center;">
            <span style="margin-right: 10px;">✓</span>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    {{-- Formulaire des spécialités --}}
    <form method="POST" action="/infirmiere/specialites">
        @csrf

        {{-- Section "Spécialités disponibles" --}}
        <div style="background: #f0f9ff; padding: 20px; border-radius: 12px; margin-bottom: 25px; border-left: 4px solid #2563eb;">
            <div style="display: flex; align-items: center; margin-bottom: 10px;">
                <span style="font-size: 24px; margin-right: 10px;">📌</span>
                <div>
                    <h3 style="margin: 0; font-size: 18px; font-weight: bold;">Spécialités disponibles</h3>
                    <p style="margin: 5px 0 0 0; color: #666; font-size: 14px;">Sélectionnez les spécialités pour lesquelles vous êtes qualifiée</p>
                </div>
            </div>
        </div>

        {{-- Liste des checkboxes --}}
        <div style="display: flex; flex-direction: column; gap: 12px; margin-bottom: 30px;">
            @foreach($toutesSpecialites as $specialite)
                <label style="display: flex; align-items: center; padding: 15px; background: white; border: 1px solid #e5e7eb; border-radius: 10px; cursor: pointer; transition: 0.2s;">
                    <input 
                        type="checkbox" 
                        name="specialites[]" 
                        value="{{ $specialite->id }}"
                        @if(in_array($specialite->id, $mesSpecialites)) checked @endif
                        style="width: 20px; height: 20px; cursor: pointer; margin-right: 12px;"
                    >
                    <div style="flex: 1;">
                        <strong style="font-size: 16px;">{{ $specialite->nom }}</strong>
                        @if($specialite->description)
                            <p style="margin: 5px 0 0 0; color: #666; font-size: 14px;">{{ $specialite->description }}</p>
                        @endif
                    </div>
                    @if(in_array($specialite->id, $mesSpecialites))
                        <span style="background: #1f2937; color: white; padding: 6px 12px; border-radius: 20px; font-size: 12px; font-weight: bold;">
                            ✓ Activée
                        </span>
                    @endif
                </label>
            @endforeach
        </div>

        {{-- Boutons d'action --}}
        <div style="display: flex; gap: 12px;">
            <button type="submit" class="btn btn-primary">Enregistrer les modifications</button>
            <a href="/infirmiere/dashboard" class="btn btn-secondary" style="background: white; color: #111827; border: 1px solid #d1d5db; text-decoration: none; display: inline-block; padding: 10px 18px; border-radius: 10px; font-weight: bold;">
                Annuler
            </a>
        </div>
    </form>

    {{-- Section d'information --}}
    <div style="margin-top: 40px; padding: 20px; background: #eff6ff; border-radius: 12px; border-left: 4px solid #0284c7;">
        <h4 style="margin: 0 0 10px 0; color: #0c4a6e;">À propos des spécialités</h4>
        <p style="margin: 0; color: #0c4a6e; font-size: 14px;">
            Les spécialités que vous sélectionnez ici seront visibles dans votre profil et permettront à l'administration d'affecter les visites adaptées à vos compétences.
        </p>
    </div>
@endsection