<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // Lista todos os produtos (com a categoria associada)
    public function index()
    {
        // Carrega os produtos e faz eager loading da relação 'category'
        $products = Product::with('category')->get();

        // Envia os dados para a view de listagem
        return view('products.index', compact('products'));
    }

    // Mostra o detalhe de um produto (com categoria e movimentos de stock)
    public function show(Product $product)
    {
        // Carrega a categoria e os movimentos de stock (ordenados do mais recente para o mais antigo)
        // e, para cada movimento, carrega também o utilizador associado
        $product->load([
            'category',
            'stockMovements' => function ($q) {
                $q->latest()->with('user');
            }
        ]);

        // Envia o produto para a view de detalhe
        return view('products.show', compact('product'));
    }

    // Mostra o formulário para criar um novo produto
    public function create()
    {
        // Vai buscar todas as categorias para preencher o select
        $categories = Category::all();

        return view('products.create', compact('categories'));
    }

    // Guarda um novo produto na base de dados
    public function store(Request $request)
    {
        // Validação dos dados do formulário
        $request->validate([
            'category_id' => 'required|exists:categories,id', // Categoria tem de existir
            'sku' => 'required|unique:products,sku',          // SKU obrigatório e único
            'name' => 'required|string|max:255',              // Nome obrigatório
            'price' => 'required|numeric|min:0',              // Preço >= 0
            'stock' => 'required|integer|min:0',              // Stock >= 0
            'description' => 'nullable|string',               // Descrição opcional
        ]);

        // Cria o produto com os dados recebidos
        // (pressupõe que o modelo Product tem $fillable definido)
        Product::create($request->all());

        // Redireciona para a listagem com mensagem de sucesso
        return redirect()->route('products.index')
            ->with('success', 'Produto criado!');
    }

    // Mostra o formulário para editar um produto existente
    public function edit(Product $product)
    {
        // Vai buscar categorias para o select
        $categories = Category::all();

        // Envia produto e categorias para a view
        return view('products.edit', compact('product', 'categories'));
    }

    // Atualiza um produto existente
    public function update(Request $request, Product $product)
    {
        // Validação dos dados do formulário
        $request->validate([
            'category_id' => 'required|exists:categories,id',      // Categoria tem de existir
            'sku' => 'required|unique:products,sku,' . $product->id, // SKU único, ignorando o produto atual
            'name' => 'required|string|max:255',                  // Nome obrigatório
            'price' => 'required|numeric|min:0',                  // Preço >= 0
            'stock' => 'required|integer|min:0',                  // Stock >= 0
            'description' => 'nullable|string',                   // Descrição opcional
        ]);

        // Atualiza o produto com os dados recebidos
        $product->update($request->all());

        // Redireciona para a listagem com mensagem de sucesso
        return redirect()->route('products.index')
            ->with('success', 'Produto atualizado!');
    }

    // Remove um produto
    public function destroy(Product $product)
    {
        // Apaga o registo do produto
        $product->delete();

        // Redireciona para a listagem com mensagem de sucesso
        return redirect()->route('products.index')
            ->with('success', 'Produto removido!');
    }
}
