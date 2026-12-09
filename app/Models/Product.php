<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;


class Product extends Model
{
    //
    use HasFactory, SoftDeletes;

    protected $fillable = ['category_id', 'name', 'description', 'price', 'stock', 'image'];

    protected $casts = ['price'=>'decimal:2', 'stock'=>'integer'];

    //le sens inverse d'une relation genre un produit appartient a une categorie
    public function category(): BelongsTo
    {
        return $this->belongsTo(category::class);
    }
}
