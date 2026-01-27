<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockMovement extends Model
{
    use HasFactory;

    // Campos que podem ser preenchidos em massa (mass assignment)
    protected $fillable = [
        'product_id', // ID do produto associado ao movimento
        'user_id',    // ID do utilizador que efetuou o movimento
        'type',       // Tipo de movimento: in, out ou adjust
        'quantity',   // Quantidade movimentada
        'reason',     // Motivo do movimento (opcional)
    ];

    // Relação: um movimento de stock pertence a um utilizador
    public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    }

    // Relação: um movimento de stock pertence a um produto
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
