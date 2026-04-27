@extends('layouts.dashboard')  {{-- On utilise le layout principal "dashboard" --}}

@section('title', 'Ajouter une infirmière') {{-- Définition du titre de la page (onglet navigateur) --}}
@section('page-title', 'Ajouter une infirmière')  {{-- Définition du titre principal affiché sur la page --}}

@section('content')
 
    {{-- Formulaire pour éditer une infirmière existante, envoie les données à l’URL de mise à jour --}}
    <form method="POST" action="/infirmieres" class="crud-form">
        @csrf  {{-- Protection contre les attaques CSRF --}}

        <div class="form-group">
            <label>Nom</label>
            <input type="text" name="nom">
        </div>

        <div class="form-group">
            <label>Prénom</label>
            <input type="text" name="prenom">
        </div>

        <div class="form-group">
            <label>Téléphone</label>
            <input type="text" name="telephone">
        </div>

        <div class="form-group">
            <label>Adresse</label>
            <input type="text" name="adresse">
        </div>

        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email">
        </div>

        <div class="form-group">
            <label>Spécialité</label>
            <input type="text" name="specialite">
        </div>

        {{-- Bouton pour envoyer le formulaire et enregistrer les modifications --}}
        <button type="submit" class="btn btn-primary">Ajouter</button>
    </form>
@endsection