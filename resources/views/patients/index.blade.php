@extends('layouts.dashboard')

@section('title', 'Patients')
@section('page-title', 'Gestion des patients')

@section('content')
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
        <h2>Liste des patients</h2>
        <a href="/patients/create" class="btn btn-primary">Ajouter un patient</a>
    </div>

    <table class="crud-table">
        <thead>
            <tr>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Téléphone</th>
                <th>Adresse</th>
                <th>Email</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        @foreach($patients as $patient)
            <tr>
                <td>{{ $patient->nom }}</td>
                <td>{{ $patient->prenom }}</td>
                <td>{{ $patient->telephone }}</td>
                <td>{{ $patient->adresse }}</td>
                <td>{{ $patient->email }}</td>
                <td>
                    <div style="display:flex; gap:10px;">
                        <a href="/patients/{{ $patient->id }}/edit" class="btn btn-secondary">Modifier</a>

                        <form action="/patients/{{ $patient->id }}" method="POST">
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