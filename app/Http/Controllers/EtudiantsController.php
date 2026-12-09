<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class EtudiantsController extends Controller
{
    // Afficher la liste des étudiants
    public function index()
    {
        return view('etudiant.indesx');
    }

    // Afficher le formulaire de création
    public function create()
    {
        return view('etudiant.create');
    }

    // Afficher le formulaire de modification
    public function edit($id)
    {
        return view('etudiant.edite');
    }

    // Traiter la demande de mise à jour
    public function update(Request $request, $id)
    {
        // Nous apprendrons le traitement des données ensuite
        return redirect('/etudiant');
    }
}
