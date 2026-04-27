@extends('layouts.dashboard')

@section('title', 'Soins')
@section('page-title', 'Gestion des soins')

@section('content')
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
        <h2>Liste des soins</h2>
        <a href="/soins/create" class="btn btn-primary">Ajouter un soin</a>
    </div>

    <table class="crud-table">
        <thead>
            <tr>
                <th>Libellé</th>
                <th>Type</th>
                <th>Description</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        @foreach($soins as $soin)
            <tr>
                <td>{{ $soin->libelle }}</td>
                <td>{{ $soin->type_soin }}</td>
                <td>{{ $soin->description }}</td>
                <td>
                    <div style="display:flex; gap:10px;">
                        <a href="/soins/{{ $soin->id }}/edit" class="btn btn-secondary">Modifier</a>

                        <form action="/soins/{{ $soin->id }}" method="POST">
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