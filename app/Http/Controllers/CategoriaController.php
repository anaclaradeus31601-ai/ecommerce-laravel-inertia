<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoriaController extends Controller
{
    public function index()
    {
        $categorias = Categoria::with('parent', 'children')
            ->orderBy('ordem')
            ->get();
            
        return response()->json($categorias);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nome' => 'required|string|max:255|unique:categorias',
            'descricao' => 'nullable|string',
            'imagem_url' => 'nullable|url|max:500',
            'categoria_pai_id' => 'nullable|exists:categorias,id',
            'ordem' => 'nullable|integer',
            'ativa' => 'boolean'
        ]);

        $categoria = Categoria::create([
            'nome' => $validated['nome'],
            'slug' => Str::slug($validated['nome']),
            'descricao' => $validated['descricao'] ?? null,
            'imagem_url' => $validated['imagem_url'] ?? null,
            'categoria_pai_id' => $validated['categoria_pai_id'] ?? null,
            'ordem' => $validated['ordem'] ?? 0,
            'ativa' => $validated['ativa'] ?? true
        ]);

        return response()->json($categoria, 201);
    }

    public function show($id)
    {
        $categoria = Categoria::with(['parent', 'children', 'produtos'])
            ->findOrFail($id);
            
        return response()->json($categoria);
    }

    public function update(Request $request, $id)
    {
        $categoria = Categoria::findOrFail($id);
        
        $validated = $request->validate([
            'nome' => 'string|max:255|unique:categorias,nome,' . $categoria->id,
            'descricao' => 'nullable|string',
            'imagem_url' => 'nullable|url|max:500',
            'categoria_pai_id' => 'nullable|exists:categorias,id',
            'ordem' => 'nullable|integer',
            'ativa' => 'boolean'
        ]);

        if (isset($validated['nome']) && $validated['nome'] !== $categoria->nome) {
            $validated['slug'] = Str::slug($validated['nome']);
        }

        $categoria->update($validated);
        
        return response()->json($categoria);
    }

    public function destroy($id)
    {
        $categoria = Categoria::findOrFail($id);
        
        // Verificar se tem produtos associados
        if ($categoria->produtos()->exists()) {
            return response()->json(['error' => 'Não é possível excluir categoria com produtos associados'], 400);
        }
        
        // Verificar se tem subcategorias
        if ($categoria->children()->exists()) {
            return response()->json(['error' => 'Não é possível excluir categoria com subcategorias'], 400);
        }
        
        $categoria->delete();
        
        return response()->json(['message' => 'Categoria excluída com sucesso']);
    }

    public function ativas()
    {
        $categorias = Categoria::where('ativa', true)
            ->with('parent')
            ->orderBy('ordem')
            ->get();
            
        return response()->json($categorias);
    }
}

