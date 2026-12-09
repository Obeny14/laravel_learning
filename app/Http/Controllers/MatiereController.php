<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MatiereController extends Controller
{
    //Traiter l'affichage des matiere
    public function index_mat()
    {
        return view('matiere.index_mat');
    }

    public function create_mat()
    {
        return view('matiere.create_mat');
    }


}
