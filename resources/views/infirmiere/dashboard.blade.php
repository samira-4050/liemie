@extends('layouts.dashboard-infirmiere')

@section('title', 'Dashboard Infirmière')

@section('content')
<div class="dashboard-container">
    <!-- Header avec Bienvenue -->
    <div class="dashboard-header">
        <div>
            <h1 class="dashboard-title">Tableau de bord</h1>
            <p class="dashboard-greeting">Bienvenue {{ auth()->user()->infirmiere->prenom }} {{ auth()->user()->infirmiere->nom }}</p>
        </div>
    </div>

    <!-- Cartes Statistiques -->
    <div class="stats-grid">
        <!-- Aujourd'hui -->
        <div class="stat-card">
            <div class="stat-icon today-icon">
                📅
            </div>
            <div class="stat-text">
                <p class="stat-label">Aujourd'hui</p>
                <p class="stat-value">0</p>
            </div>
        </div>

        <!-- Demain -->
        <div class="stat-card">
            <div class="stat-icon tomorrow-icon">
                ⏰
            </div>
            <div class="stat-text">
                <p class="stat-label">Demain</p>
                <p class="stat-value">0</p>
            </div>
        </div>

        <!-- Patients -->
        <div class="stat-card">
            <div class="stat-icon patients-icon">
                👥
            </div>
            <div class="stat-text">
                <p class="stat-label">Patients</p>
                <p class="stat-value">{{ auth()->user()->infirmiere->visites->count() }}</p>
            </div>
        </div>

        <!-- Spécialités -->
        <div class="stat-card">
            <div class="stat-icon specialties-icon">
                ⭐
            </div>
            <div class="stat-text">
                <p class="stat-label">Spécialités</p>
                <p class="stat-value">{{ auth()->user()->infirmiere->specialites->count() }}</p>
            </div>
        </div>
    </div>

    <!-- Actions Rapides -->
    <div class="quick-actions">
        <h2 class="actions-title">Actions rapides</h2>
        <div class="actions-grid">
            <a href="{{ route('infirmiere.planning') }}" class="action-button">
                <i class="fas fa-calendar-alt"></i>
                <span>Voir mon planning</span>
            </a>
            <a href="{{ route('infirmiere.indisponibilites.index') }}" class="action-button">
                <i class="fas fa-ban"></i>
                <span>Gérer mes absences</span>
            </a>
            <a href="{{ route('infirmiere.specialites.index') }}" class="action-button">
                <i class="fas fa-star"></i>
                <span>Mes spécialités</span>
            </a>
        </div>
    </div>
</div>

<style>
    .dashboard-container {
        padding: 40px;
        max-width: 1200px;
        margin: 0 auto;
    }

    /* Header */
    .dashboard-header {
        margin-bottom: 40px;
    }

    .dashboard-title {
        font-size: 32px;
        font-weight: 700;
        color: #1a1a1a;
        margin: 0 0 8px 0;
    }

    .dashboard-greeting {
        font-size: 14px;
        color: #666;
        margin: 0;
    }

    /* Stats Grid */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
        margin-bottom: 40px;
    }

    .stat-card {
        background: white;
        border: 1px solid #e0e0e0;
        border-radius: 12px;
        padding: 24px;
        display: flex;
        align-items: center;
        gap: 16px;
        transition: all 0.3s ease;
    }

    .stat-card:hover {
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        border-color: #d0d0d0;
    }

    /* Icônes */
    .stat-icon {
        width: 64px;
        height: 64px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 40px;
        flex-shrink: 0;
    }

    .stat-icon.today-icon {
        background: #e3f2fd;
    }

    .stat-icon.tomorrow-icon {
        background: #e8f5e9;
    }

    .stat-icon.patients-icon {
        background: #f3e5f5;
    }

    .stat-icon.specialties-icon {
        background: #fff3e0;
    }

    .stat-text {
        flex: 1;
    }

    .stat-label {
        font-size: 10px;
        color: #999;
        margin: 0 0 2px 0;
        font-weight: 400;
        letter-spacing: 0.3px;
    }

    .stat-value {
        font-size: 28px;
        font-weight: 700;
        color: #2196f3;
        margin: 0;
    }

    /* Actions Rapides */
    .quick-actions {
        background: white;
        border-radius: 12px;
        padding: 30px;
        border: 1px solid #e0e0e0;
    }

    .actions-title {
        font-size: 20px;
        font-weight: 700;
        color: #1a1a1a;
        margin: 0 0 24px 0;
    }

    .actions-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
    }

    .action-button {
        background: white;
        border: 1px solid #e0e0e0;
        border-radius: 8px;
        padding: 20px;
        text-align: center;
        text-decoration: none;
        color: #333;
        transition: all 0.3s ease;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 12px;
        font-weight: 500;
    }

    .action-button:hover {
        background: #f8f9fa;
        border-color: #1a1a1a;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }

    .action-button i {
        font-size: 24px;
        color: #3498db;
    }

    .action-button:hover i {
        color: #1a1a1a;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .dashboard-container {
            padding: 20px;
        }

        .stats-grid {
            grid-template-columns: 1fr;
            gap: 12px;
        }

        .dashboard-title {
            font-size: 24px;
        }

        .actions-grid {
            grid-template-columns: 1fr;
        }

        .stat-card {
            padding: 16px;
        }

        .stat-icon {
            width: 56px;
            height: 56px;
            font-size: 32px;
        }

        .stat-value {
            font-size: 24px;
        }
    }
</style>
@endsection