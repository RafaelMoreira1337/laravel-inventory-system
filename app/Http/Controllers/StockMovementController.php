<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StockMovementController extends Controller
{
    public function index()
    {
        $movements = StockMovement::with('product')
            ->latest()
            ->get();

        return view('stock.index', compact('movements'));
    }

    public function create()
    {
        $products = Product::all();
        return view('stock.create', compact('products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'type' => 'required|in:in,out,adjust',
            'quantity' => 'required|integer|min:1',
            'reason' => 'nullable|string',
        ]);

        try {
            DB::transaction(function () use ($request) {
                $product = Product::lockForUpdate()->find($request->product_id);

                if ($request->type === 'in') {
                    $product->stock += $request->quantity;
                } elseif ($request->type === 'out') {
                    if ($product->stock < $request->quantity) {
                        throw new \RuntimeException('Stock insuficiente para esta saída.');
                    }
                    $product->stock -= $request->quantity;
                } elseif ($request->type === 'adjust') {
                    $product->stock = $request->quantity;
                }

                $product->save();

                StockMovement::create([
                    'product_id' => $product->id,
                    'type' => $request->type,
                    'quantity' => $request->quantity,
                    'reason' => $request->reason,
                ]);
            });
        } catch (\RuntimeException $e) {
            return back()
                ->withInput()
                ->withErrors(['quantity' => $e->getMessage()]);
        }

        // (opcional) podes redirecionar para a lista de movimentos
        return redirect()->route('stock-movements.index')
            ->with('success', 'Movimento de stock registado!');
    }
}
