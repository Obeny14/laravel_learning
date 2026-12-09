<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    use HasFactory;

    protected $fillable = ['category_id', 'name', 'description', 'price', 'stock', 'image'];

    // Eloquent lit le prix sous forme de chaîne décimale à deux chiffres.
    protected $casts = ['price' => 'decimal:2', 'stock' => 'integer'];

    // Relation inverse : category_id désigne la catégorie du produit.
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}
