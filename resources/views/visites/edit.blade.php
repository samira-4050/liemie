@extends('layouts.dashboard')

@section('title', 'Modifier une visite')
@section('page-title', 'Modifier une visite')

@section('content')
    <form method="POST" action="/visites/{{ $visite->id }}" class="crud-form">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Patient</label>
            <select name="patient_id">
                @foreach($patients as $patient)
                    <option value="{{ $patient->id }}" {{ $visite->patient_id == $patient->id ? 'selected' : '' }}>
                        {{ $patient->nom }} {{ $patient->prenom }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>Infirmière</label>
            <select name="infirmiere_id">
                @foreach($infirmieres as $infirmiere)
                    <option value="{{ $infirmiere->id }}" {{ $visite->infirmiere_id == $infirmiere->id ? 'selected' : '' }}>
                        {{ $infirmiere->nom }} {{ $infirmiere->prenom }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>Date</label>
            <input type="date" name="date_visite" value="{{ $visite->date_visite }}">
        </div>

        <div class="form-group">
            <label>Heure</label>
            <input type="time" name="heure_visite" value="{{ $visite->heure_visite }}">
        </div>

        <div class="form-group">
            <label>Durée</label>
            <input type="number" name="duree" value="{{ $visite->duree }}" min="30" required>
        </div>

        <div class="form-group">
            <label>Commentaire</label>
            <textarea name="commentaire">{{ $visite->commentaire }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary">Enregistrer</button>
       

        @if ($errors->any())
    <div style="background:#fee2e2; color:#b91c1c; padding:12px; border-radius:10px; margin-bottom:15px;">
        <ul style="margin:0; padding-left:20px;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif


    </form>
@endsection