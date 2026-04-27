@extends('layouts.dashboard-infirmiere')

@section('title', 'Mon Planning')
@section('page-title', 'Mon Planning')

@section('content')
    <link href='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.css' rel='stylesheet' />
    <script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js'></script>

    <!-- 🔵 BOUTON AJOUTER UNE VISITE -->
    <div style="margin-bottom: 20px;">
        <a href="{{ route('infirmiere.visites.create') }}" style="background: #3498db; color: white; padding: 12px 20px; border-radius: 8px; text-decoration: none; font-weight: 600; display: inline-flex; align-items: center; gap: 8px;">
            <i class="fas fa-plus"></i> Ajouter une visite
        </a>
    </div>

    <div id='calendar' style="background: white; padding: 20px; border-radius: 12px;"></div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var calendarEl = document.getElementById('calendar');
            var calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: 'dayGridMonth',
                headerToolbar: {
                    left: 'prev,next today',
                    center: 'title',
                    right: 'dayGridMonth,timeGridWeek,timeGridDay,listMonth'
                },
                events: '/infirmiere/planning/api',
                locale: 'fr',
                eventClick: function(info) {
                    alert('Visite: ' + info.event.title);
                }
            });
            calendar.render();
        });
    </script>
@endsection