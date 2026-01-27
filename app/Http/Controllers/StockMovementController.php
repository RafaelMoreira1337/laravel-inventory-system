<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StockMovementController extends Controller
{
    // Lista todos os movimentos de stock (com produto e utilizador)
    public function index()
    {
        // Carrega os movimentos com relações e ordena do mais recente para o mais antigo
        $movements = StockMovement::with(['product', 'user'])
            ->latest()
            ->get();

        // Envia os movimentos para a view de listagem
        return view('stock.index', compact('movements'));
    }

    // Mostra o formulário para criar um novo movimento de stock
    public function create()
    {
        // Vai buscar todos os produtos para o select no formulário
        $products = Product::all();

        return view('stock.create', compact('products'));
    }

    // Regista um novo movimento de stock e atualiza o stock do produto
    public function store(Request $request)
    {
        // Validação dos dados do formulário
        $request->validate([
            'product_id' => 'required|exists:products,id', // Produto tem de existir
            'type' => 'required|in:in,out,adjust',         // Tipo: entrada, saída ou ajuste
            'quantity' => 'required|integer|min:1',        // Quantidade >= 1
            'reason' => 'nullable|string',                  // Motivo opcional
        ]);

        try {
            // Usa transação para garantir que stock e movimento ficam consistentes
            DB::transaction(function () use ($request) {

                // Bloqueia o produto para evitar alterações concorrentes ao stock
                $product = Product::lockForUpdate()->find($request->product_id);

                // Entrada de stock: soma a quantidade
                if ($request->type === 'in') {
                    $product->stock += $request->quantity;

                // Saída de stock: valida e subtrai a quantidade
                } elseif ($request->type === 'out') {
                    if ($product->stock < $request->quantity) {
                        throw new \RuntimeException('Stock insuficiente para esta saída.');
                    }
                    $product->stock -= $request->quantity;

                // Ajuste: define o stock para o valor indicado
                } elseif ($request->type === 'adjust') {
                    $product->stock = $request->quantity;
                }

                // Guarda o novo valor de stock no produto
                $product->save();

                // Cria o registo do movimento de stock
                StockMovement::create([
                    'product_id' => $product->id,     // Produto afetado
                    'user_id' => auth()->id(),        // Utilizador autenticado
                    'type' => $request->type,         // Tipo de movimento
                    'quantity' => $request->quantity, // Quantidade movimentada
                    'reason' => $request->reason,     // Motivo (opcional)
                ]);
            });

        // Captura a exceção quando não há stock suficiente (ou outra RuntimeException)
        } catch (\RuntimeException $e) {
            // Volta ao formulário, mantém os dados e mostra o erro associado ao campo quantity
            return back()
                ->withInput()
                ->withErrors(['quantity' => $e->getMessage()]);
        }

        // Redireciona para a listagem com mensagem de sucesso
        return redirect()->route('stock-movements.index')
            ->with('success', 'Movimento de stock registado!');
    }
}
