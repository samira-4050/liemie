<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Visite;

class PlanningApiController extends Controller
{
    public function getVisites(Request $request)
    {
        $infirmiere = auth()->user()->infirmiere;
        
        if (!$infirmiere) {
            return response()->json([]);
        }

        // Récupère les visites de l'infirmière
        $visites = Visite::where('infirmiere_id', $infirmiere->id)
            ->get();

        $events = [];

        foreach ($visites as $visite) {
            $events[] = [
                'id' => $visite->id,
                'title' => 'Visite - ' . $visite->patient->nom . ' ' . $visite->patient->prenom,
                'start' => $visite->date_visite . 'T' . $visite->heure_visite,
                'duration' => $visite->duree . 'm',
                'description' => $visite->commentaire ?? 'Aucun commentaire',
                'extendedProps' => [
                    'patient' => $visite->patient->nom . ' ' . $visite->patient->prenom,
                    'duration' => $visite->duree . ' min',
                    'comment' => $visite->commentaire ?? 'N/A',
                    'visite_id' => $visite->id,
                ],
                'backgroundColor' => '#3498db',
                'borderColor' => '#2980b9',
            ];
        }

        return response()->json($events);
    }
}