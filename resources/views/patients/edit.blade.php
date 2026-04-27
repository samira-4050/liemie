@extends('layouts.dashboard')

@section('title', 'Modifier un patient')
@section('page-title', 'Modifier un patient')

@section('content')
    <form method="POST" action="/patients/{{ $patient->id }}" class="crud-form">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Nom</label>
            <input type="text" name="nom" value="{{ $patient->nom }}">
        </div>

        <div class="form-group">
            <label>Prénom</label>
            <input type="text" name="prenom" value="{{ $patient->prenom }}">
        </div>

        <div class="form-group">
            <label>Téléphone</label>
            <input type="text" name="telephone" value="{{ $patient->telephone }}">
        </div>

        <div class="form-group">
            <label>Adresse</label>
            <input type="text" name="adresse" value="{{ $patient->adresse }}">
        </div>

        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" value="{{ $patient->email }}">
        </div>

        <button type="submit" class="btn btn-primary">Enregistrer</button>
    </form>
@endsection