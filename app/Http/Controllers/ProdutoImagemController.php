<?php

namespace App\Http\Controllers;

use App\Models\ProdutoImagem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProdutoImagemController extends Controller
{
    public function index($produtoId)
    {
        $imagens = ProdutoImagem::where('produto_id', $produtoId)
            ->orderBy('ordem')
            ->get();
            
        return response()->json($imagens);
    }

    public function store(Request $request, $produtoId)
    {
        $validated = $request->validate([
            'url_imagem' => 'required|string|max:500',
            'ordem' => 'integer',
            'principal' => 'boolean',
            'legenda' => 'nullable|string|max:200'
        ]);

        // Se for principal, desmarca outras
        if ($validated['principal'] ?? false) {
            ProdutoImagem::where('produto_id', $produtoId)
                ->update(['principal' => false]);
        }

        $imagem = ProdutoImagem::create(array_merge($validated, ['produto_id' => $produtoId]));
        
        return response()->json($imagem, 201);
    }

    public function update(Request $request, $id)
    {
        $imagem = ProdutoImagem::findOrFail($id);
        
        $validated = $request->validate([
            'url_imagem' => 'string|max:500',
            'ordem' => 'integer',
            'principal' => 'boolean',
            'legenda' => 'nullable|string|max:200'
        ]);

        // Se for principal, desmarca outras
        if ($validated['principal'] ?? false) {
            ProdutoImagem::where('produto_id', $imagem->produto_id)
                ->where('id', '!=', $imagem->id)
                ->update(['principal' => false]);
        }

        $imagem->update($validated);
        
        return response()->json($imagem);
    }

    public function destroy($id)
    {
        $imagem = ProdutoImagem::findOrFail($id);
        
        // Opcional: deletar arquivo físico
        // Storage::delete($imagem->url_imagem);
        
        $imagem->delete();
        
        return response()->json(['message' => 'Imagem excluída com sucesso']);
    }

    public function reordenar(Request $request)
    {
        $validated = $request->validate([
            'imagens' => 'required|array',
            'imagens.*.id' => 'required|exists:produto_imagens,id',
            'imagens.*.ordem' => 'required|integer'
        ]);

        foreach ($validated['imagens'] as $item) {
            ProdutoImagem::where('id', $item['id'])->update(['ordem' => $item['ordem']]);
        }
        
        return response()->json(['message' => 'Imagens reordenadas']);
    }
}