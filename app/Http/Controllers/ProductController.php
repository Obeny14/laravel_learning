<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductRequest;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $query = $request->query('q');
        $search = is_string($query) ? trim($query) : '';
        $categoryId = filter_var($request->query('categorie'), FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) ?: null;

        // with charge les catégories en une fois, au lieu d'une requête pour chaque ligne.
        $products = Product::query()
            ->with('category')
            ->when($search !== '', fn (Builder $query): Builder => $query->whereLike('name', "%{$search}%"))
            ->when($categoryId, fn (Builder $query): Builder => $query->where('category_id', $categoryId))
            ->orderBy('name')
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        $categories = $this->categoriesForSelect();

        return view('catalogue.products.index', compact('products', 'categories', 'search', 'categoryId'));
    }

    public function create(): View
    {
        return view('catalogue.products.form', [
            'product' => new Product(['stock' => 0]),
            'categories' => $this->categoriesForSelect(),
        ]);
    }

    public function store(ProductRequest $request): RedirectResponse
    {
        $product = Product::create($request->validated());

        // Une redirection évite de soumettre le formulaire une deuxième fois en actualisant.
        return to_route('produits.show', $product)->with('success', 'Produit créé.');
    }

    public function show(Product $product): View
    {
        $product->load('category');

        return view('catalogue.products.show', compact('product'));
    }

    public function edit(Product $product): View
    {
        return view('catalogue.products.form', [
            'product' => $product,
            'categories' => $this->categoriesForSelect(),
        ]);
    }

    public function update(ProductRequest $request, Product $product): RedirectResponse
    {
        $product->update($request->validated());

        return to_route('produits.show', $product)->with('success', 'Produit mis à jour.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $product->delete();

        return to_route('produits.index')->with('success', 'Produit supprimé.');
    }

    /** @return Collection<int, Category> */
    private function categoriesForSelect(): Collection
    {
        return Category::query()->orderBy('name')->get(['id', 'name', 'is_active']);
    }
}
