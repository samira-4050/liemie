<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Soin;

class SoinController extends Controller
{
    public function __construct()
    {
        if (!auth()->check() || auth()->user()->role !== 'admin') {
            abort(403, 'Accès interdit');
        }
    }

    public function index()
    {
        $soins = Soin::all();
        return view('soins.index', compact('soins'));
    }

    public function create()
    {
        return view('soins.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'libelle' => 'required',
            'type_soin' => 'nullable',
            'description' => 'nullable',
        ]);

        Soin::create($request->all());

        return redirect('/soins');
    }

    public function edit($id)
    {
        $soin = Soin::findOrFail($id);
        return view('soins.edit', compact('soin'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'libelle' => 'required',
            'type_soin' => 'nullable',
            'description' => 'nullable',
        ]);

        $soin = Soin::findOrFail($id);
        $soin->update($request->all());

        return redirect('/soins');
    }

    public function destroy($id)
    {
        $soin = Soin::findOrFail($id);
        $soin->delete();

        return redirect('/soins');
    }
}