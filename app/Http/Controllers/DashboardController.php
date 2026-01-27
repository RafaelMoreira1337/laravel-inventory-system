<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    // Mostra o dashboard com métricas e movimentos recentes
    public function index()
    {
        // Total de produtos registados
        $totalProducts = Product::count();

        // Total de categorias registadas
        $totalCategories = Category::count();

        // Soma total das unidades em stock (todos os produtos)
        $totalStock = Product::sum('stock');

        // Valor total do inventário (stock * preço), somado para todos os produtos
        $inventoryValue = Product::sum(DB::raw('stock * price'));

        // Quantidade de produtos com stock baixo (<= 5 unidades)
        $lowStockCount = Product::where('stock', '<=', 5)->count();

        // Últimos 8 movimentos de stock, com produto e utilizador associados
        $recentMovements = StockMovement::with(['product', 'user'])
            ->latest()   // ordena por created_at desc (por defeito)
            ->take(8)    // limita a 8 registos
            ->get();

        // Envia os dados para a view do dashboard
        return view('pages.home', compact(
            'totalProducts',
            'totalCategories',
            'totalStock',
            'inventoryValue',
            'lowStockCount',
            'recentMovements'
        ));
    }
}
