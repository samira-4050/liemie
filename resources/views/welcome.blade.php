@extends('layouts.site')

@section('title', 'Accueil LIEMIE')

@section('content')
    <section class="hero">
        <div class="hero-text">
            <h1>Bienvenue sur le site LIEMIE</h1>
            <p>
                LIEMIE est une application web permettant la gestion des patients,
                des infirmières et des visites du cabinet infirmier.
            </p>

            <div class="hero-actions">
                <a href="/login" class="btn btn-primary">Se connecter</a>
                <a href="/equipe" class="btn btn-secondary">Découvrir l’équipe</a>
            </div>
        </div>

        <div class="hero-card">
            <h3>Cabinet infirmier</h3>
            <p>
                Cette plateforme permet d’organiser les visites, de gérer les patients
                et les infirmières, et d’améliorer le suivi des interventions.
            </p>
        </div>
    </section>
@endsection