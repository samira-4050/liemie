@extends('layouts.dashboard')

@section('title', 'Dashboard Admin')
@section('page-title', 'Dashboard Administrateur')

@section('content')

    <div style="display:flex; gap:20px; flex-wrap:wrap;">

        <div class="stat-card">
            <h3>Patients</h3>
            <p>{{ $nbPatients }}</p>
        </div>

        <div class="stat-card">
            <h3>Infirmières</h3>
            <p>{{ $nbInfirmieres }}</p>
        </div>

        <div class="stat-card">
            <h3>Visites</h3>
            <p>{{ $nbVisites }}</p>
        </div>

    </div>

@endsection