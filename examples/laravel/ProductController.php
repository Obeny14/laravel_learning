<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

/**
 * Exemple de contrôleur pour une API de produits.
 * Dans cet exemple, la route GET /api/products appelle la méthode index().
 * Le modèle Product doit définir la relation category() et le scope
 * scopeInStock(), qui ajoute $query->where('stock', '>', 0).
 */
class ProductController extends Controller
{
    public function index(Request $request)
    {
        // $request contient les paramètres envoyés après le « ? » dans l’URL.
        // Exemple : /api/products?category_id=3&in_stock=1&page=2
        // Cette URL demande la page 2 des produits en stock de la catégorie 3.

        // Product est le modèle Eloquent qui représente la table products.
        // with('category') demande à Laravel de charger aussi les catégories via
        // la relation category() du modèle Product. Laravel récupère ces catégories
        // en une fois pour la page, ce qui évite une requête par produit.
        $products = Product::with('category')
            // when(valeur, fonction) agit comme un « if ». Si la valeur est
            // considérée comme vraie par PHP, Laravel appelle la fonction courte fn.
            // $q représente la requête en cours de construction et $id reçoit
            // la valeur du paramètre category_id. Avec category_id=3, where garde
            // les lignes dont la colonne category_id vaut 3. Si le paramètre est
            // absent, sa valeur est null et Laravel passe à l’étape suivante.
            ->when($request->category_id, fn ($q, $id) => $q->where('category_id', $id))
            // boolean() interprète le paramètre in_stock comme un booléen.
            // Avec in_stock=1, inStock() appelle le scopeInStock() défini dans
            // Product, qui ajoute la condition stock > 0 à la requête.
            // Avec in_stock=0 ou si le paramètre est absent, ce filtre est ignoré.
            // Si les deux filtres s’appliquent, un produit doit respecter les deux.
            ->when($request->boolean('in_stock'), fn ($q) => $q->inStock())
            // latest() trie les résultats par created_at, du plus récent au plus ancien.
            ->latest()
            // paginate() exécute la requête et récupère jusqu’à 15 produits pour
            // la page demandée avec « page ». Sans ce paramètre, Laravel prend la page 1.
            // Laravel calcule aussi le nombre total de produits correspondant aux filtres.
            ->paginate(15);

        // Le JSON contient les produits sous « data » et des informations de
        // pagination comme « current_page », « last_page » et « total ».
        return response()->json($products);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'price'       => 'required|numeric|min:0',
            'stock'       => 'integer|min:0',
            'image'       => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $product = Product::create($data);

        return response()->json($product->load('category'), 201);
    }

    public function show(Product $product)
    {
        return response()->json($product->load('category'));
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'category_id' => 'sometimes|exists:categories,id',
            'name'        => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'price'       => 'sometimes|numeric|min:0',
            'stock'       => 'sometimes|integer|min:0',
        ]);

        $product->update($data);

        return response()->json($product->load('category'));
    }

    public function destroy(Product $product)
    {
        $product->delete(); // soft delete

        return response()->json(null, 204);
    }
}
