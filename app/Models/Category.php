<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    use HasFactory;

    // Seuls ces champs peuvent être remplis ensemble avec create() ou update().
    protected $fillable = ['name', 'slug', 'description', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];

    // Une catégorie possède plusieurs produits, reliés par products.category_id.
    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }
}
