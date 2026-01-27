<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    // Mostra a lista de categorias
    public function index()
    {
        // Vai buscar todas as categorias à base de dados
        $categories = Category::all();

        // Envia as categorias para a view
        return view('categories.index', compact('categories'));
    }

    // Mostra o formulário para criar uma nova categoria
    public function create()
    {
        return view('categories.create');
    }

    // Guarda uma nova categoria na base de dados
    public function store(Request $request)
    {
        // Validação dos dados recebidos do formulário
        $request->validate([
            'name' => 'required|string|max:255' // O nome é obrigatório, texto e até 255 caracteres
        ]);

        // Cria a categoria apenas com o campo 'name'
        Category::create($request->only('name'));

        // Redireciona para a lista de categorias com mensagem de sucesso
        return redirect()->route('categories.index')
            ->with('success', 'Categoria criada com sucesso!');
    }

    // Mostra o formulário para editar uma categoria existente
    public function edit(Category $category)
    {
        // Envia a categoria para a view de edição
        return view('categories.edit', compact('category'));
    }

    // Atualiza os dados de uma categoria existente
    public function update(Request $request, Category $category)
    {
        // Validação dos dados recebidos do formulário
        $request->validate([
            'name' => 'required|string|max:255' // O nome é obrigatório, texto e até 255 caracteres
        ]);

        // Atualiza apenas o campo 'name'
        $category->update($request->only('name'));

        // Redireciona para a lista de categorias com mensagem de sucesso
        return redirect()->route('categories.index')
            ->with('success', 'Categoria atualizada!');
    }

    // Remove uma categoria da base de dados
    public function destroy(Category $category)
    {
        // Apaga a categoria
        $category->delete();

        // Redireciona para a lista de categorias com mensagem de sucesso
        return redirect()->route('categories.index')
            ->with('success', 'Categoria removida!');
    }
}
