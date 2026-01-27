<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductApiController extends Controller
{
    // Lista os produtos com filtros e paginação
    public function index(Request $request)
    {
        // Define o número de registos por página (por defeito 10)
        $perPage = (int) $request->query('per_page', 10);

        // Garante que o valor está entre 1 e 50
        $perPage = max(1, min($perPage, 50)); // limite 1..50

        // Cria a query base, carregando a categoria associada e ordenando por ID descrescente
        $query = Product::query()->with('category')->orderByDesc('id');

        // Filtro por categoria, se for fornecido category_id
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->query('category_id'));
        }

        // Filtro para produtos com stock baixo (<= 5)
        if ($request->boolean('low_stock')) {
            $query->where('stock', '<=', 5);
        }

        // Filtro de pesquisa por nome ou SKU
        if ($request->filled('search')) {
            $s = $request->query('search');

            // Agrupa as condições OR dentro de uma função anónima
            $query->where(function ($q) use ($s) {
                $q->where('name', 'like', "%{$s}%")   // Pesquisa pelo nome
                  ->orWhere('sku', 'like', "%{$s}%"); // Pesquisa pelo SKU
            });
        }

        // Devolve os resultados paginados em formato JSON
        return response()->json($query->paginate($perPage));
    }

    // Mostra um produto específico
    public function show(Product $product)
    {
        // Carrega as relações: categoria e movimentos de stock
        $product->load('category', 'stockMovements');

        // Devolve o produto em formato JSON
        return response()->json($product);
    }
}
