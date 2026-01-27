<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StockMovementApiController extends Controller
{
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
                        throw new \RuntimeException('Stock insuficiente');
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
            return response()->json([
                'message' => $e->getMessage()
            ], 400);
        }

        return response()->json([
            'message' => 'Movimento registado com sucesso'
        ]);
    }
}
