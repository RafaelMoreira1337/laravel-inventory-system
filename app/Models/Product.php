<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    // Campos que podem ser preenchidos em massa (mass assignment)
    protected $fillable = [
        'category_id', // ID da categoria associada
        'sku',         // Código único do produto
        'name',        // Nome do produto
        'description', // Descrição do produto
        'stock',       // Quantidade em stock
        'price'        // Preço do produto
    ];

    // Relação: um produto tem muitos movimentos de stock
    public function stockMovements()
    {
        return $this->hasMany(StockMovement::class);
    }

    // Relação: um produto pertence a uma categoria
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
