@extends('layouts.dashboard')

@section('title', 'Visites')
@section('page-title', 'Gestion des visites')

@section('content')
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
        <h2>Liste des visites</h2>
        <a href="/visites/create" class="btn btn-primary">Ajouter une visite</a>
    </div>

    <table class="crud-table">
        <thead>
            <tr>
                <th>Patient</th>
                <th>Infirmière</th>
                <th>Date</th>
                <th>Heure</th>
                <th>Durée</th>
                <th>Commentaire</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        @foreach($visites as $visite)
            <tr>
                <td>{{ $visite->patient->nom }} {{ $visite->patient->prenom }}</td>
                <td>{{ $visite->infirmiere->nom }} {{ $visite->infirmiere->prenom }}</td>
                <td>{{ $visite->date_visite }}</td>
                <td>{{ $visite->heure_visite }}</td>
                <td>{{ $visite->duree }} min</td>
                <td>{{ $visite->commentaire }}</td>
                <td>
                    <div style="display:flex; gap:10px;">
                        <a href="/visites/{{ $visite->id }}/edit" class="btn btn-secondary">Modifier</a>

                        <form action="/visites/{{ $visite->id }}" method="POST">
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