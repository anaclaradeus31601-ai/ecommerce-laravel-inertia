<?php

namespace App\Http\Controllers;

use App\Models\Avaliacao;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AvaliacaoController extends Controller
{
    public function index($produtoId)
    {
        $avaliacoes = Avaliacao::where('produto_id', $produtoId)
            ->where('status', 'APROVADO')
            ->with('user', 'fotos')
            ->latest()
            ->paginate(10);
            
        return response()->json($avaliacoes);
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        
        $validated = $request->validate([
            'produto_id' => 'required|exists:produtos,id',
            'pedido_item_id' => 'nullable|exists:pedido_items,id',
            'nota' => 'required|in:1,2,3,4,5',
            'titulo' => 'required|string|max:255',
            'comentario' => 'nullable|string',
        ]);

        // Verificar se já avaliou este produto
        $avaliacaoExistente = Avaliacao::where('user_id', $user->id)
            ->where('produto_id', $validated['produto_id'])
            ->first();
            
        if ($avaliacaoExistente) {
            return response()->json(['error' => 'Você já avaliou este produto'], 400);
        }

        $avaliacao = Avaliacao::create(array_merge($validated, [
            'user_id' => $user->id,
            'status' => 'PENDENTE'
        ]));
        
        return response()->json($avaliacao, 201);
    }

    public function votar(Request $request, $id)
    {
        $user = Auth::user();
        $avaliacao = Avaliacao::findOrFail($id);
        
        $validated = $request->validate([
            'util' => 'required|boolean'
        ]);

        // Verificar se já votou
        $votoExistente = $avaliacao->votos()->where('user_id', $user->id)->first();
        
        if ($votoExistente) {
            return response()->json(['error' => 'Você já votou nesta avaliação'], 400);
        }

        // Criar voto
        $avaliacao->votos()->create([
            'user_id' => $user->id,
            'util' => $validated['util']
        ]);

        // Atualizar contadores
        if ($validated['util']) {
            $avaliacao->increment('votos_uteis');
        } else {
            $avaliacao->increment('votos_inuteis');
        }
        
        return response()->json(['message' => 'Voto registrado']);
    }

    public function adminIndex(Request $request)
    {
        $status = $request->input('status', 'PENDENTE');
        
        $avaliacoes = Avaliacao::with(['user', 'produto'])
            ->when($status, function ($query, $status) {
                return $query->where('status', $status);
            })
            ->latest()
            ->paginate(20);
            
        return response()->json($avaliacoes);
    }

    public function aprovar($id)
    {
        $avaliacao = Avaliacao::findOrFail($id);
        $avaliacao->update([
            'status' => 'APROVADO',
            'data_aprovacao' => now()
        ]);
        
        return response()->json(['message' => 'Avaliação aprovada']);
    }

    public function rejeitar($id)
    {
        $avaliacao = Avaliacao::findOrFail($id);
        $avaliacao->update(['status' => 'REJEITADO']);
        
        return response()->json(['message' => 'Avaliação rejeitada']);
    }
}