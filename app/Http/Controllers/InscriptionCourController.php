<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class InscriptionCourController extends Controller
{
    // Afficher les inscris
    public function page_inscription()
    {
        return view('inscription-cour.page_inscription');
    }
}
