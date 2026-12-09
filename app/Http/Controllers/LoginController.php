<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class LoginController extends Controller
{
    // ---------- AFFICHAGE DES PAGES ----------

    public function showConnexion()
    {
        return view('connection');
    }

    public function showInscription()
    {
        return view('inscription');
    }

    public function dashboard(): View
    {
        return view('dashbord');
    }

    // ---------- INSCRIPTION ----------

    public function inscription(Request $request)
    {
        // 1. Vérifier les données envoyées par le formulaire
        $donnees = $request->validate([
            'name' => 'required|string|min:8||max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
        ], [
            'name.required' => 'Le nom est obligatoire.',
            'email.required' => "L'adresse e-mail est obligatoire.",
            'email.email' => "L'adresse e-mail n'est pas valide.",
            'email.unique' => 'Cette adresse e-mail est déjà utilisée.',
            'password.required' => 'Le mot de passe est obligatoire.',
            'password.min' => 'Le mot de passe doit contenir au moins 8 caractères.',
            'password.confirmed' => 'Les deux mots de passe ne correspondent pas.',
        ]);

        // 2. Enregistrer l'utilisateur dans la base avec le hachage du mot de passe.
        User::create([
            'name' => $donnees['name'],
            'email' => $donnees['email'],
            'password' => Hash::make($donnees['password']),
        ]);

        // 3. Rediriger vers la page de connexion avec un message
        return redirect('/connexion')->with('success', 'Compte créé avec succès. Vous pouvez vous connecter.');
    }

    // ---------- CONNEXION ----------

    public function connexion(Request $request)
    {
        // 1. Vérifier les champs
        $identifiants = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ], [
            'email.required' => "L'adresse e-mail est obligatoire.",
            'email.email' => "L'adresse e-mail n'est pas valide.",
            'password.required' => 'Le mot de passe est obligatoire.',
        ]);

        // 2. Tenter la connexion (Auth vérifie le mot de passe à l'aide du hachage enregistré).
        if (Auth::attempt($identifiants, $request->boolean('remember'))) {
            // Sécurité : régénérer la session après connexion
            $request->session()->regenerate();

            return redirect()->intended(route('dashboard'))->with('success', 'Connexion réussie.');
        }

        // 3. Échec : revenir au formulaire en gardant l'e-mail saisi
        return back()
            ->with('error', 'E-mail ou mot de passe incorrect.')
            ->onlyInput('email');
    }

    // ---------- DÉCONNEXION ----------

    public function deconnexion(Request $request)
    {
        Auth::logout();

        // Sécurité : vider la session et régénérer le jeton CSRF
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/connexion');
    }
}
