<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard Infirmière')</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <div class="dashboard-wrapper">
        <aside class="sidebar">
            <div class="sidebar-logo">LIEMIE</div>

            <nav class="sidebar-nav">
                <a href="/infirmiere/dashboard">Dashboard</a>
                <a href="/profile">Mon profil</a>
                <a href="/infirmiere/planning">Mon Planning</a>          
                <a href="/infirmiere/indisponibilites">Indisponibilités</a> 
                <a href="/infirmiere/specialites">Mes Spécialités</a> 
                <a href="/">Retour site</a>
            </nav>
        </aside>

        <main class="dashboard-content">
            <div class="dashboard-topbar">
                <h1>@yield('page-title', 'Dashboard Infirmière')</h1>
                <a href="/profile" class="btn btn-outline">Mon profil</a>
            </div>

            <div class="dashboard-card">
                @yield('content')
            </div>
        </main>
    </div>
</body>
</html>