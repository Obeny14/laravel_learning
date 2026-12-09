<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FormationController extends Controller
{
    // Afficher la liste des formations
    public function index()
    {
        return view('formation.index_for');
    }

    // Afficher le formulaire de création
    public function create()
    {
        return view('formation.create_for');
    }

    // Afficher le formulaire de modification
    public function edit($id)
    {
        return view('formation.edite_for');
    }

    // Traiter la demande de mise à jour
    public function update(Request $request, $id)
    {
        // Nous apprendrons le traitement des données ensuite
        return redirect('/formation');
    }
}
