<?php

namespace App\Http\Requests;

use App\Models\Category;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        // L'accès au catalogue est déjà contrôlé par le middleware auth.
        return true;
    }

    protected function prepareForValidation(): void
    {
        $name = $this->input('name');

        // Si le slug est laissé vide, on le construit à partir du nom avant de le valider.
        if ($this->input('slug') === null && is_string($name)) {
            $this->merge(['slug' => Str::slug($name)]);
        }
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            // Sur une modification, le slug peut rester celui de la catégorie chargée par la route.
            'slug' => ['required', 'string', 'max:255', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/D', Rule::unique(Category::class)->ignore($this->route('category'))],
            'description' => ['nullable', 'string', 'max:5000'],
            'is_active' => ['required', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Saisissez le nom de la catégorie.',
            'name.string' => 'Le nom doit être un texte.',
            'name.max' => 'Le nom peut contenir 255 caractères au maximum.',
            'slug.required' => 'Saisissez un identifiant avec des lettres ou des chiffres.',
            'slug.string' => 'L’identifiant doit être un texte.',
            'slug.max' => 'L’identifiant peut contenir 255 caractères au maximum.',
            'slug.regex' => 'Utilisez des minuscules ou des chiffres, séparés si besoin par un tiret.',
            'slug.unique' => 'Identifiant déjà utilisé par une catégorie.',
            'description.string' => 'La description doit être un texte.',
            'description.max' => 'La description peut contenir 5 000 caractères au maximum.',
            'is_active.required' => 'Indiquez si la catégorie est active.',
            'is_active.boolean' => 'Le statut de la catégorie est invalide.',
        ];
    }
}
