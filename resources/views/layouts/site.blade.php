<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'LIEMIE')</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <header class="topbar">
        <div class="container topbar-content">
            <div class="logo">
                <a href="/">LIEMIE</a>
            </div>

            <nav class="nav">
                <a href="/">Accueil</a>
                <a href="/equipe">Équipe</a>
                <a href="/temoignages">Témoignages</a>
                <a href="/mentions-legales">Mentions légales</a>
            </nav>

            <div class="actions">
                <a href="/login" class="btn btn-outline">Connexion</a>
            </div>
        </div>
    </header>

    <main class="page">
        <div class="container">
            @yield('content')
        </div>
    </main>
</body>
</html>