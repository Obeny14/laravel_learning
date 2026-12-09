<?php

namespace App\Http\Requests;

use App\Models\Category;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            // La catégorie sélectionnée doit exister avant d'écrire la clé étrangère.
            'category_id' => ['required', 'integer', Rule::exists(Category::class, 'id')],
            'description' => ['nullable', 'string', 'max:5000'],
            // La migration utilise un décimal (8, 2) et un entier non signé pour le stock.
            'price' => ['required', 'numeric', 'between:0,999999.99', 'decimal:0,2'],
            'stock' => ['required', 'integer', 'between:0,4294967295'],
            'image' => ['nullable', 'string', 'max:255', 'url:http,https'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Saisissez le nom du produit.',
            'name.string' => 'Le nom doit être un texte.',
            'name.max' => 'Le nom peut contenir 255 caractères au maximum.',
            'category_id.required' => 'Choisissez une catégorie.',
            'category_id.integer' => 'Choisissez une catégorie existante.',
            'category_id.exists' => 'Choisissez une catégorie existante.',
            'description.string' => 'La description doit être un texte.',
            'description.max' => 'La description peut contenir 5 000 caractères au maximum.',
            'price.required' => 'Saisissez un prix.',
            'price.numeric' => 'Le prix doit être un nombre.',
            'price.between' => 'Le prix doit être compris entre 0 et 999 999,99.',
            'price.decimal' => 'Le prix accepte deux décimales au maximum.',
            'stock.required' => 'Saisissez la quantité en stock.',
            'stock.integer' => 'Le stock doit être un nombre entier.',
            'stock.between' => 'Le stock doit être compris entre 0 et 4 294 967 295.',
            'image.string' => 'L’URL de l’image doit être un texte.',
            'image.max' => 'L’URL de l’image peut contenir 255 caractères au maximum.',
            'image.url' => 'Saisissez une URL commençant par http:// ou https://.',
        ];
    }
}
