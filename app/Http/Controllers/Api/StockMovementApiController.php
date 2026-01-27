<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StockMovementApiController extends Controller
{
    // Regista um novo movimento de stock (entrada, saída ou ajuste)
    public function store(Request $request)
    {
        // Validação dos dados recebidos na requisição
        $request->validate([
            'product_id' => 'required|exists:products,id', // O produto tem de existir na base de dados
            'type' => 'required|in:in,out,adjust',         // Tipo de movimento: entrada, saída ou ajuste
            'quantity' => 'required|integer|min:1',        // Quantidade deve ser um inteiro >= 1
            'reason' => 'nullable|string',                  // Motivo é opcional
        ]);

        try {
            // Inicia uma transação para garantir consistência dos dados
            DB::transaction(function () use ($request) {

                // Bloqueia o registo do produto para evitar conflitos de concorrência
                $product = Product::lockForUpdate()->find($request->product_id);

                // Caso seja uma entrada de stock
                if ($request->type === 'in') {
                    $product->stock += $request->quantity;

                // Caso seja uma saída de stock
                } elseif ($request->type === 'out') {
                    // Verifica se existe stock suficiente
                    if ($product->stock < $request->quantity) {
                        throw new \RuntimeException('Stock insuficiente');
                    }
                    $product->stock -= $request->quantity;

                // Caso seja um ajuste direto de stock
                } elseif ($request->type === 'adjust') {
                    $product->stock = $request->quantity;
                }

                // Guarda as alterações ao produto
                $product->save();

                // Regista o movimento de stock na tabela stock_movements
                StockMovement::create([
                    'product_id' => $product->id,           // ID do produto
                    'user_id' => $request->user()->id,      // ID do utilizador autenticado
                    'type' => $request->type,               // Tipo de movimento
                    'quantity' => $request->quantity,       // Quantidade movimentada
                    'reason' => $request->reason,           // Motivo (opcional)
                ]);
            });

        // Captura exceções relacionadas com stock insuficiente
        } catch (\RuntimeException $e) {
            return response()->json([
                'message' => $e->getMessage()
            ], 400);
        }

        // Resposta de sucesso
        return response()->json([
            'message' => 'Movimento registado com sucesso'
        ]);
    }
}
