@extends('layouts.dashboard')  {{-- On indique que ce template hérite du layout "dashboard" --}}

@section('title', 'Infirmières') {{-- On définit la section "title" qui sera affichée dans le <title> de la page --}}
@section('page-title', 'Gestion des infirmières')  {{-- On définit le titre principal de la page --}}

@section('content')    {{-- Début de la section principale du contenu --}}
   
   {{-- En-tête de la page : titre + bouton pour ajouter une nouvelle infirmière --}}
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
        <h2>Liste des infirmières</h2>
        <a href="/infirmieres/create" class="btn btn-primary">Ajouter une infirmière</a>
    </div>
    
    {{-- Tableau pour afficher la liste des infirmières --}}
    <table class="crud-table">
        <thead>
            <tr>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Téléphone</th>
                <th>Adresse</th>
                <th>Email</th>
                <th>Spécialité</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>

        {{-- Boucle sur chaque infirmière passée depuis le contrôleur --}}
        @foreach($infirmieres as $infirmiere)
            <tr>
                <td>{{ $infirmiere->nom }}</td>
                <td>{{ $infirmiere->prenom }}</td>
                <td>{{ $infirmiere->telephone }}</td>
                <td>{{ $infirmiere->adresse }}</td>
                <td>{{ $infirmiere->email }}</td>
                <td>{{ $infirmiere->specialite }}</td>
                <td>

                 {{-- Bouton pour aller sur le formulaire de modification de l'infirmière --}}
                    <div style="display:flex; gap:10px;">
                        <a href="/infirmieres/{{ $infirmiere->id }}/edit" class="btn btn-secondary">Modifier</a>

                         {{-- Formulaire pour supprimer l'infirmière (méthode DELETE) --}}
                        <form action="/infirmieres/{{ $infirmiere->id }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Supprimer</button>
                        </form>
                    </div>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
@endsection