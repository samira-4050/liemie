@extends('layouts.dashboard')

@section('title', 'Ajouter un patient')
@section('page-title', 'Ajouter un patient')

@section('content')
    <form method="POST" action="/patients" class="crud-form">
        @csrf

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

        <button type="submit" class="btn btn-primary">Ajouter</button>
    </form>
@endsection