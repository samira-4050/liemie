@extends('layouts.dashboard-patient')

@section('title', 'Dashboard Patient')
@section('page-title', 'Dashboard Patient')

@section('content')
    <p>Bienvenue dans votre espace patient.</p>

    <div style="margin-top: 20px;">
        <a href="/profile" class="btn btn-primary">Mon profil</a>
    </div>

    <div style="margin-top: 25px;">
        <p>
            Depuis cet espace, vous pouvez consulter vos informations
            personnelles et accéder à vos fonctionnalités.
        </p>
    </div>
@endsection