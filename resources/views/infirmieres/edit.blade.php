@extends('layouts.dashboard')  {{-- On utilise le layout principal "dashboard" --}}

@section('title', 'Modifier une infirmière')  {{-- Définition du titre de la page (onglet navigateur) --}}
@section('page-title', 'Modifier une infirmière')  {{-- Définition du titre principal affiché sur la page --}}

@section('content')
{{-- Formulaire pour éditer une infirmière existante, envoie les données à l’URL de mise à jour --}}
    <form method="POST" action="/infirmieres/{{ $infirmiere->id }}" class="crud-form">
        @csrf  {{-- Protection contre les attaques CSRF --}}
        @method('PUT')  {{-- Précise à Laravel d'utiliser la méthode HTTP PUT pour la mise à jour --}}

        <div class="form-group">
            <label>Nom</label>
            <input type="text" name="nom" value="{{ $infirmiere->nom }}">
        </div>

        <div class="form-group">
            <label>Prénom</label>
            <input type="text" name="prenom" value="{{ $infirmiere->prenom }}">
        </div>

        <div class="form-group">
            <label>Téléphone</label>
            <input type="text" name="telephone" value="{{ $infirmiere->telephone }}">
        </div>

        <div class="form-group">
            <label>Adresse</label>
            <input type="text" name="adresse" value="{{ $infirmiere->adresse }}">
        </div>

        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" value="{{ $infirmiere->email }}">
        </div>

        <div class="form-group">
            <label>Spécialité</label>
            <input type="text" name="specialite" value="{{ $infirmiere->specialite }}">
        </div>

        {{-- Bouton pour envoyer le formulaire et enregistrer les modifications --}}
        <button type="submit" class="btn btn-primary">Enregistrer</button>
    </form>
@endsection