<?php

namespace App\Http\Controllers;

use App\Http\Requests\CategoryRequest;
use App\Models\Category;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(Request $request): View
    {
        $query = $request->query('q');
        $search = is_string($query) ? trim($query) : '';
        $searchSlug = Str::slug($search);

        // withCount ajoute products_count sans charger tous les produits.
        $categories = Category::query()
            ->withCount('products')
            ->when($search !== '', function (Builder $query) use ($search, $searchSlug): void {
                $query->where(function (Builder $match) use ($search, $searchSlug): void {
                    $match->whereLike('name', "%{$search}%")
                        ->when($searchSlug !== '', fn (Builder $query): Builder => $query->orWhereLike('slug', "%{$searchSlug}%"));
                });
            })
            ->orderBy('name')
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        return view('catalogue.categories.index', compact('categories', 'search'));
    }

    public function create(): View
    {
        return view('catalogue.categories.form', ['category' => new Category(['is_active' => true])]);
    }

    public function store(CategoryRequest $request): RedirectResponse
    {
        // Le FormRequest valide les données avant l'entrée dans cette méthode.
        $category = Category::create($request->validated());

        return to_route('categories.show', $category)->with('success', 'Catégorie créée.');
    }

    // Laravel résout {category} par son ID et renvoie une 404 si la catégorie est absente.
    public function show(Category $category): View
    {
        $category->loadCount('products');

        return view('catalogue.categories.show', compact('category'));
    }

    public function edit(Category $category): View
    {
        // Le même formulaire reçoit ici la catégorie enregistrée pour préremplir ses champs.
        return view('catalogue.categories.form', compact('category'));
    }

    public function update(CategoryRequest $request, Category $category): RedirectResponse
    {
        $category->update($request->validated());

        return to_route('categories.show', $category)->with('success', 'Catégorie mise à jour.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        // La clé étrangère de la migration supprime aussi les produits de cette catégorie.
        $category->delete();

        return to_route('categories.index')->with('success', 'Catégorie supprimée.');
    }
}
