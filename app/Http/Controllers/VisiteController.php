<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Visite;
use App\Models\Patient;
use App\Models\Infirmiere;

class VisiteController extends Controller
{
     public function __construct()
    {
    }

    public function index()
    {
        $visites = Visite::with('patient', 'infirmiere')->get();
        return view('visites.index', compact('visites'));
    }

    public function create()
    {
        $patients = Patient::all();
        $infirmiere = auth()->user()->infirmiere; // Récupère l'infirmière connectée

        return view('infirmiere.visites.create', compact('patients', 'infirmiere'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'date_visite' => 'required|date',
            'heure_visite' => 'required|date_format:H:i',
            'duree' => 'required|integer|min:30',
            'commentaire' => 'nullable'
        ]);

        $infirmiere = auth()->user()->infirmiere;

        // Vérifier le nombre de visites par jour
        $nbVisitesJour = Visite::where('infirmiere_id', $infirmiere->id)
            ->where('date_visite', $request->date_visite)
            ->count();

        if ($nbVisitesJour >= 10) {
            return back()
                ->withInput()
                ->withErrors([
                    'date_visite' => 'Vous avez déjà 10 visites ce jour-là.'
                ]);
        }

        Visite::create([
            'patient_id' => $request->patient_id,
            'infirmiere_id' => $infirmiere->id,
            'date_visite' => $request->date_visite,
            'heure_visite' => $request->heure_visite,
            'duree' => $request->duree,
            'commentaire' => $request->commentaire,
        ]);

        return redirect()->route('infirmiere.planning')
            ->with('success', ' Visite ajoutée avec succès !');
    }

    public function edit($id)
    {
        $visite = Visite::findOrFail($id);
        $patients = Patient::all();

        // Vérifier que c'est la visite de l'infirmière connectée
        if ($visite->infirmiere_id !== auth()->user()->infirmiere->id) {
            abort(403, 'Vous ne pouvez pas modifier cette visite');
        }

        return view('infirmiere.visites.edit', compact('visite', 'patients'));
    }

    public function update(Request $request, $id)
    {
        $visite = Visite::findOrFail($id);

        // Vérifier l'accès
        if ($visite->infirmiere_id !== auth()->user()->infirmiere->id) {
            abort(403, 'Vous ne pouvez pas modifier cette visite');
        }

        $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'date_visite' => 'required|date',
            'heure_visite' => 'required|date_format:H:i',
            'duree' => 'required|integer|min:30',
            'commentaire' => 'nullable'
        ]);

        $nbVisitesJour = Visite::where('infirmiere_id', $visite->infirmiere_id)
            ->where('date_visite', $request->date_visite)
            ->where('id', '!=', $id)
            ->count();

        if ($nbVisitesJour >= 10) {
            return back()
                ->withInput()
                ->withErrors([
                    'date_visite' => 'Vous avez déjà 10 visites ce jour-là.'
                ]);
        }

        $visite->update($request->all());

        return redirect()->route('infirmiere.planning')
            ->with('success', ' Visite modifiée avec succès !');
    }

    public function destroy($id)
    {
        $visite = Visite::findOrFail($id);

        // Vérifier l'accès
        if ($visite->infirmiere_id !== auth()->user()->infirmiere->id) {
            abort(403, 'Vous ne pouvez pas supprimer cette visite');
        }

        $visite->delete();

        return redirect()->route('infirmiere.planning')
            ->with('success', ' Visite supprimée avec succès !');
    }
}